<x-mail::message>
# New Forum Thread Approval Request

A new forum thread has been created by {{ $thread->user->name }} that requires your approval.

You can view the thread and approve or reject it by clicking the button below.

Here are the details of the thread:

- **Title:** {{ $thread->title }}
- **Category:** {{ $thread->category->title }}
@if($thread->body)
- **Content:** {{ \Illuminate\Support\Str::limit(strip_tags($thread->body), 200) }}
@endif

<x-mail::button :url="route('admin-center.index', ['tab' => 'forum'])">
View in Admin Center
</x-mail::button>

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
