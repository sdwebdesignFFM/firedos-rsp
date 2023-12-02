<?php

use App\Mail\ResetPasswordMail;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Mail;

it('should reset the password and notify the user', function () {
    Mail::fake();

    $user = User::factory()->create();
    $admin = User::factory()->create();

    $currentPassword = $user->password;

    $this->actingAs($admin)
        ->from(route('admin-center.index'))
        ->post(route('users.reset-password', $user->id))
        ->assertRedirect();

    expect($user->refresh()->password)->not->toBe($currentPassword);
    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'password_changed_at' => null,
    ]);

    Mail::assertQueued(ResetPasswordMail::class, function (Mailable $mail) use ($user) {
        return $mail->hasTo($user->email);
    });
});
