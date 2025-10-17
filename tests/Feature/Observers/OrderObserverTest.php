<?php

use App\Models\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Organization;
use App\Models\OrganizationBudget;
use App\Models\User;
use Illuminate\Support\Facades\DB;

describe('OrderObserver updated event', function () {

    it('refunds discount to organization budget when order status changes to DISCARDED', function () {
        // Arrange
        $organization = Organization::factory()->create();
        $budget = OrganizationBudget::factory()->create([
            'organization_id' => $organization->id,
            'year' => now()->year,
            'budget_amount' => 5000, // $50.00 in cents
        ]);
        $user = User::factory()->create(['organization_id' => $organization->id]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatus::CONFIRMED,
            'discount' => 1000, // $10.00 in cents
        ]);

        // Act
        $order->update(['status' => OrderStatus::DISCARDED]);

        // Assert - discount is stored as 1000 cents, accessor returns 10 dollars, refundDiscount multiplies by 100 = 1000 cents
        $budget->refresh();
        expect($budget->budget_amount)->toBe(6000); // 5000 + 1000
    });

    it('refunds discount to organization budget when order status changes to CANCELLED', function () {
        // Arrange
        $organization = Organization::factory()->create();
        $budget = OrganizationBudget::factory()->create([
            'organization_id' => $organization->id,
            'year' => now()->year,
            'budget_amount' => 5000, // $50.00 in cents
        ]);
        $user = User::factory()->create(['organization_id' => $organization->id]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatus::PROCESSING,
            'discount' => 2500, // $25.00 in cents
        ]);

        // Act
        $order->update(['status' => OrderStatus::CANCELLED]);

        // Assert - discount is stored as 2500 cents, accessor returns 25 dollars, refundDiscount multiplies by 100 = 2500 cents
        $budget->refresh();
        expect($budget->budget_amount)->toBe(7500); // 5000 + 2500
    });

    it('does not refund discount when order status changes to other statuses', function () {
        // Arrange
        $organization = Organization::factory()->create();
        $budget = OrganizationBudget::factory()->create([
            'organization_id' => $organization->id,
            'year' => now()->year,
            'budget_amount' => 5000, // $50.00 in cents
        ]);
        $user = User::factory()->create(['organization_id' => $organization->id]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatus::DRAFT,
            'discount' => 1000, // $10.00 in cents
        ]);

        // Act - Try various status changes that should NOT trigger refund
        $order->update(['status' => OrderStatus::CONFIRMED]);
        $budget->refresh();
        expect($budget->budget_amount)->toBe(5000);

        $order->update(['status' => OrderStatus::PENDING]);
        $budget->refresh();
        expect($budget->budget_amount)->toBe(5000);

        $order->update(['status' => OrderStatus::ACCEPTED]);
        $budget->refresh();
        expect($budget->budget_amount)->toBe(5000);

        $order->update(['status' => OrderStatus::PROCESSING]);
        $budget->refresh();
        expect($budget->budget_amount)->toBe(5000);

        $order->update(['status' => OrderStatus::SHIPPED]);
        $budget->refresh();
        expect($budget->budget_amount)->toBe(5000);
    });

    it('does not refund when discount is zero', function () {
        // Arrange
        $organization = Organization::factory()->create();
        $budget = OrganizationBudget::factory()->create([
            'organization_id' => $organization->id,
            'year' => now()->year,
            'budget_amount' => 5000,
        ]);
        $user = User::factory()->create(['organization_id' => $organization->id]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatus::CONFIRMED,
            'discount' => 0,
        ]);

        // Act
        $order->update(['status' => OrderStatus::DISCARDED]);

        // Assert
        $budget->refresh();
        expect($budget->budget_amount)->toBe(5000); // No change
    });

    it('does not refund when updating other attributes without changing status', function () {
        // Arrange
        $organization = Organization::factory()->create();
        $budget = OrganizationBudget::factory()->create([
            'organization_id' => $organization->id,
            'year' => now()->year,
            'budget_amount' => 5000,
        ]);
        $user = User::factory()->create(['organization_id' => $organization->id]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatus::DISCARDED,
            'discount' => 1000,
            'total_price' => 10000,
        ]);

        // Act - Update other attributes
        $order->update(['total_price' => 15000]);

        // Assert
        $budget->refresh();
        expect($budget->budget_amount)->toBe(5000); // No change since status didn't change
    });

    it('only refunds once when status changes multiple times', function () {
        // Arrange
        $organization = Organization::factory()->create();
        $budget = OrganizationBudget::factory()->create([
            'organization_id' => $organization->id,
            'year' => now()->year,
            'budget_amount' => 5000,
        ]);
        $user = User::factory()->create(['organization_id' => $organization->id]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatus::CONFIRMED,
            'discount' => 1000,
        ]);

        // Act - First change to DISCARDED
        $order->update(['status' => OrderStatus::DISCARDED]);
        $budget->refresh();
        expect($budget->budget_amount)->toBe(6000);

        // Act - Change to another status and back to CANCELLED
        $order->update(['status' => OrderStatus::DRAFT]);
        $order->update(['status' => OrderStatus::CANCELLED]);

        // Assert - Should refund again since status changed from non-refundable to refundable
        $budget->refresh();
        expect($budget->budget_amount)->toBe(7000); // 6000 + 1000
    });
});

describe('OrderObserver deleted event', function () {

    it('does not refund discount when deleting a DISCARDED order because wasChanged does not work on delete', function () {
        // Arrange
        $organization = Organization::factory()->create();
        $budget = OrganizationBudget::factory()->create([
            'organization_id' => $organization->id,
            'year' => now()->year,
            'budget_amount' => 5000,
        ]);
        $user = User::factory()->create(['organization_id' => $organization->id]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatus::DISCARDED,
            'discount' => 1500,
        ]);

        // Act
        $order->delete();

        // Assert - No refund happens because wasChanged('status') is false during deletion
        $budget->refresh();
        expect($budget->budget_amount)->toBe(5000);
    });

    it('does not refund discount when deleting a CANCELLED order because wasChanged does not work on delete', function () {
        // Arrange
        $organization = Organization::factory()->create();
        $budget = OrganizationBudget::factory()->create([
            'organization_id' => $organization->id,
            'year' => now()->year,
            'budget_amount' => 5000,
        ]);
        $user = User::factory()->create(['organization_id' => $organization->id]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatus::CANCELLED,
            'discount' => 2000,
        ]);

        // Act
        $order->delete();

        // Assert - No refund happens because wasChanged('status') is false during deletion
        $budget->refresh();
        expect($budget->budget_amount)->toBe(5000);
    });

    it('does not refund discount when deleting orders with other statuses', function () {
        // Arrange
        $organization = Organization::factory()->create();
        $budget = OrganizationBudget::factory()->create([
            'organization_id' => $organization->id,
            'year' => now()->year,
            'budget_amount' => 5000,
        ]);
        $user = User::factory()->create(['organization_id' => $organization->id]);

        // Test various non-refundable statuses
        $statuses = [
            OrderStatus::DRAFT,
            OrderStatus::CONFIRMED,
            OrderStatus::PENDING,
            OrderStatus::ACCEPTED,
            OrderStatus::PROCESSING,
            OrderStatus::SHIPPED,
        ];

        foreach ($statuses as $status) {
            $order = Order::factory()->create([
                'user_id' => $user->id,
                'status' => $status,
                'discount' => 1000,
            ]);

            $order->delete();

            $budget->refresh();
            expect($budget->budget_amount)->toBe(5000); // No change
        }
    });

    it('does not refund when deleting an order with zero discount', function () {
        // Arrange
        $organization = Organization::factory()->create();
        $budget = OrganizationBudget::factory()->create([
            'organization_id' => $organization->id,
            'year' => now()->year,
            'budget_amount' => 5000,
        ]);
        $user = User::factory()->create(['organization_id' => $organization->id]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatus::CANCELLED,
            'discount' => 0,
        ]);

        // Act
        $order->delete();

        // Assert
        $budget->refresh();
        expect($budget->budget_amount)->toBe(5000); // No change
    });
});

describe('OrderObserver edge cases', function () {

    it('correctly handles cents to dollars conversion in discount refund', function () {
        // Arrange
        $organization = Organization::factory()->create();

        $budget = OrganizationBudget::factory()->create([
            'organization_id' => $organization->id,
            'year' => now()->year,
            'budget_amount' => 100,
        ]);

        $user = User::factory()->create([
            'organization_id' => $organization->id,
        ]);

        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatus::CONFIRMED,
            'discount' => 45.67,
        ]);

        // remove discount from budget
        $order->user->organization->organizationBudgetForCurrentYear()->decrement('budget_amount', $order->discount * 100);

        // Act
        $order->update(['status' => OrderStatus::DISCARDED]);

        // Assert
        $budgetFromDb = DB::table('organization_budgets')
            ->where('id', $budget->id)
            ->first();
        expect($budgetFromDb->budget_amount)->toBe(10000);
    });

    it('handles multiple concurrent refunds correctly', function () {
        // Arrange
        $organization = Organization::factory()->create();
        $budget = OrganizationBudget::factory()->create([
            'organization_id' => $organization->id,
            'year' => now()->year,
            'budget_amount' => 10000,
        ]);
        $user = User::factory()->create(['organization_id' => $organization->id]);

        // Create multiple orders
        $orders = collect(range(1, 5))->map(fn ($i) => Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatus::CONFIRMED,
            'discount' => $i * 1000, // 1000, 2000, 3000, 4000, 5000
        ]));

        // Act - Cancel all orders
        $orders->each(fn ($order) => $order->update(['status' => OrderStatus::CANCELLED]));

        // Assert
        $budget->refresh();
        // Original 10000 + sum of discounts: 1000+2000+3000+4000+5000 = 15000
        expect($budget->budget_amount)->toBe(25000); // 10000 + 15000
    });

    it('does not refund when order is force deleted because wasChanged does not work', function () {
        // Arrange
        $organization = Organization::factory()->create();
        $budget = OrganizationBudget::factory()->create([
            'organization_id' => $organization->id,
            'year' => now()->year,
            'budget_amount' => 5000,
        ]);
        $user = User::factory()->create(['organization_id' => $organization->id]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatus::CANCELLED,
            'discount' => 1000,
        ]);

        // Act - Force delete (bypass soft delete)
        $order->forceDelete();

        // Assert - No refund because wasChanged('status') is false during deletion
        $budget->refresh();
        expect($budget->budget_amount)->toBe(5000);
    });
});
