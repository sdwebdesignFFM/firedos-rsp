<x-mail::message>
# {{ $sharedBy->name }} has shared a file with you.

{{ $shareable->name }}

@isset($message)
{{ $message }}
@endisset

Click the button below to view the file.

<x-mail::button :url="$fileOrFolderUrl">
Show {{ $fileOrFolder }}
</x-mail::button>

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
