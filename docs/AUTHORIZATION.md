# Authorization Strategy Documentation

## Overview

This document outlines the standardized authorization strategy for the Firedos application, specifically focusing on folder permissions. All authorization checks should follow the patterns described here to ensure consistency and maintainability.

## Core Principles

1. **Policy-Based Authorization**: All authorization logic is centralized in Policy classes
2. **No Direct Permission Checks**: Never call permission methods directly on models or traits
3. **Consistent Error Messages**: Use standardized error messages for authorization failures
4. **Performance Optimization**: Relations are loaded once in the policy's `before()` method

## Authorization Flow

```
User Request → Controller → Policy → Authorization Decision
                ↓                        ↓
            authorize()           Private helper methods
                                  (userCanAccessFolder, etc.)
```

## Folder Permissions

### Permission Levels

1. **VIEW (Read)**: Can view folder and its contents
2. **WRITE**: Can modify folder, create subfolders, and upload files
3. **DELETE**: Can delete folder and its contents

### Permission Rules

#### Owner Permissions
- Owners have full permissions (VIEW, WRITE, DELETE) on their folders
- Owner permissions cannot be revoked

#### Shared Permissions
- **Direct Shares**: Explicitly shared with a specific user
- **Indirect Shares**: Shared via group membership
- Permissions are cumulative (highest permission wins)

### Special Folder Types

#### Root Folders
- Cannot be deleted
- Cannot be moved
- Automatically created for each user

#### Shared Root Folders
- Special folder for organizing shared content
- Cannot be modified, deleted, or moved
- Marked with `is_shared_root = true`

#### OneDrive Folders
- Synced from Microsoft OneDrive
- Cannot be modified or deleted via the application
- Changes must be made in OneDrive

## Implementation Guidelines

### Controller Layer

```php
// Always use authorize() method in controllers
public function update(FolderRequest $request, Folder $folder)
{
    $this->authorize('update', $folder);
    // ... implementation
}
```

### Policy Layer

```php
// FolderPolicy handles all folder authorization
public function update(User $user, Folder $folder): Response
{
    // Special case checks first
    if ($folder->isOneDriveFolder()) {
        return Response::deny('OneDrive folders cannot be modified.');
    }
    
    // Permission check using private helper
    if ($this->userCanWriteFolder($user, $folder)) {
        return Response::allow();
    }
    
    return Response::deny('You do not have permission to update this folder.');
}
```

### Frontend Integration

```vue
<!-- Use computed properties from backend -->
<template v-if="folder.can_write_by_user">
    <!-- Show edit options -->
</template>

<template v-if="folder.can_delete_by_user">
    <!-- Show delete options -->
</template>
```

### Model Attributes

```php
// Folder model uses policy checks for permission attributes
public function canWriteByUser(): Attribute
{
    return Attribute::make(
        get: fn() => auth()->user()?->can('update', $this) ?? false
    );
}
```

## Available Policy Methods

### FolderPolicy

- `view(User $user, Folder $folder)`: Check if user can view folder
- `create(User $user, ?Folder $parentFolder)`: Check if user can create folders
- `update(User $user, Folder $folder)`: Check if user can update folder
- `delete(User $user, Folder $folder)`: Check if user can delete folder
- `share(User $user, Folder $folder)`: Check if user can share folder
- `move(User $user, Folder $folder)`: Check if user can move folder

## Error Messages

Standardized error messages for consistency:

- **View**: "You do not have permission to view this folder."
- **Create**: "You do not have permission to create folders in this location."
- **Update**: "You do not have permission to update this folder."
- **Delete**: "You do not have permission to delete this folder."
- **Share**: "You do not have permission to share this folder."
- **Move**: "You do not have permission to move this folder."

Special cases:
- **OneDrive**: "OneDrive folders cannot be [modified/deleted/moved]."
- **Root**: "Root folders cannot be [deleted/moved]."
- **Shared Root**: "Shared root folders cannot be [modified/deleted/moved]."

## Testing Authorization

### Unit Tests
```php
it('prevents non-owners from updating folders without permission', function () {
    $folder = Folder::factory()->create();
    $user = User::factory()->create();
    
    actingAs($user)
        ->put(route('folders.update', $folder))
        ->assertForbidden();
});
```

### Feature Tests
```php
it('allows owners to update their folders', function () {
    $user = User::factory()->create();
    $folder = Folder::factory()->create(['owner_id' => $user->id]);
    
    actingAs($user)
        ->put(route('folders.update', $folder), ['name' => 'New Name'])
        ->assertRedirect();
});
```

## Migration Path

When updating existing code to use the standardized authorization:

1. Replace direct trait method calls (`$user->canWriteFolder()`) with policy checks (`$user->can('update', $folder)`)
2. Update tests to use policy-based assertions
3. Remove redundant permission checking logic from controllers
4. Ensure all new features follow the standardized pattern

## Performance Considerations

1. **Eager Loading**: The policy's `before()` method loads relationships once
2. **Caching**: Consider caching permission checks for frequently accessed folders
3. **Query Optimization**: Use indexed columns for permission lookups

## Security Best Practices

1. **Default Deny**: Always deny by default, explicitly allow when conditions are met
2. **Validate Input**: Ensure folder IDs and user IDs are validated before authorization
3. **Audit Logging**: Log all authorization failures for security monitoring
4. **Rate Limiting**: Implement rate limiting on sensitive operations

## Future Enhancements

- [ ] Role-based permissions (Admin, Manager, User)
- [ ] Time-based permissions (temporary shares)
- [ ] Audit trail for permission changes
- [ ] Bulk permission management
- [ ] Permission templates