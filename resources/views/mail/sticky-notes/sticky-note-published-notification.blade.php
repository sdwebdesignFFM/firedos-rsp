<x-mail::message>
# Your Post Has Been Approved

Good news! Your post "{{ $stickyNote->title }}" has been approved and is now visible to everyone.

Here are the details:

- **Title:** {{ $stickyNote->title }}
- **Type:** {{ ucfirst($stickyNote->type->value) }}
- **Board:** {{ $stickyNote->board->name }}

<x-mail::button :url="route('sticky-notes.show', $stickyNote->id)">
View Post
</x-mail::button>

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
