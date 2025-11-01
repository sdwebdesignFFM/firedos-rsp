<x-mail::message>
# {{ $sharedBy->name }} has shared a {{ strtolower($fileOrFolder) }} with you.

{{ $shareable->name }}

@isset($message)
{{ $message }}
@endisset

@if($fileOrFolder === 'Folder')
Click the button below to view the folder.
@else
Click the button below to view the file.
@endif

<x-mail::button :url="$fileOrFolderUrl">
Show {{ $fileOrFolder }}
</x-mail::button>

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
