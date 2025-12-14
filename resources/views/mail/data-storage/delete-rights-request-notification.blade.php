<x-mail::message>
# Anfrage auf Löschrechte

{{ $requester->name }} hat Löschrechte für den folgenden Ordner angefordert:

**Ordner:** {{ $folder->name }}

Bitte gehen Sie in den Datastorage und vergeben Sie die entsprechenden Rechte oder nehmen Sie Kontakt auf, um eine Lösung zu finden.

<x-mail::button :url="route('folders.show', $folder)">
Ordner anzeigen
</x-mail::button>

Regards,<br>
{{ config('app.name') }}
</x-mail::message>
