<x-mail::message>
# Hi {{ $user->name }},

This is a friendly reminder that you have unread messages in your conversation with
@foreach($participants as $participant)
@if($participant->id !== auth()->id())
{{ $participant->name }} @if(!$loop->last) and @endif
@endif
@endforeach

## Latest Message
@isset($latestMessage->body)
<x-mail::panel>
{{ $latestMessage->body }}
</x-mail::panel>
@endisset

Check your conversation to see the latest messages.

<x-mail::button :url="$url">
Show Conversation
</x-mail::button>

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
