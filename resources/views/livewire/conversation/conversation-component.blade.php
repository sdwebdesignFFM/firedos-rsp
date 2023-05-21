<div
     class="@if ($showConversation) translate-y-0 @else translate-y-full @endif pointer-events-auto z-30 flex h-[696px] max-h-[calc(100vh-100px)] w-[500px] cursor-pointer flex-col divide-y-2 divide-gray-200 rounded-t-md bg-white text-sm shadow">
    <header class="flex h-12 items-center px-2 hover:bg-gray-50">
        <h3 class="font-bold text-gray-700">Neue Unterhaltung</h3>
        <div class="ml-auto flex items-center space-x-1">
            <button class="icon h-8 w-8 rounded-md text-base hover:bg-gray-200"
                    wire:click.stop="closeConversation">
                <i class="fal fa-times"></i>
            </button>
        </div>
    </header>
    <section class="shrink-0 p-2">
        @livewire('utilities.combobox', [
            'placeholder' => 'Teilnehmer suchen...',
            'showLabel' => false,
            'items' => $users,
        ])
    </section>
    <section class="flex-1 overflow-y-auto">
        <ul class="flex flex-col space-y-2">
            @foreach ($messages as $message)
                <li class="flex items-center px-2 py-3"
                    wire:key="{{ $message['id'] }}">
                    <span class="mr-2 h-12 w-12 shrink-0 rounded-full bg-gray-100"></span>
                    <div class="flex flex-col text-sm">
                        <div class="flex items-center space-x-2">
                            <span class="font-semibold">{{ $message['sender']['name'] }}</span>
                            <span> - </span>
                            <span>{{ $message['created_at'] }}</span>
                        </div>
                        <p class="mt-2">{{ $message['body'] }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>
    <section class="shrink-0 p-2">
        <textarea wire:model.defer="message"
                  name="message"
                  class="h-full w-full resize-none rounded-md border border-none border-gray-200 bg-gray-50 text-sm outline-none"
                  placeholder="Schreibe eine Nachricht..."
                  id="message"
                  cols="30"
                  rows="5"></textarea>
    </section>
    <section class="flex shrink-0 p-2">
        <x-primary-button class="ml-auto"
                          wire:click="submit">Senden</x-primary-button>
    </section>
</div>
