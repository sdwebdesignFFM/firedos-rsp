<div class="flex items-end space-x-6">
    @foreach ($openConversationIds as $openConversationId)
        @livewire('conversation.conversation-component', ['conversationId' => $openConversationId], key($openConversationId))
    @endforeach
    <div
         class="@if ($showConversations) translate-y-0 @else translate-y-[calc(100%-3rem)] @endif pointer-events-auto z-30 h-[calc(100vh-100px)] w-72 rounded-t-md bg-white text-sm shadow transition-transform">
        <header class="flex h-12 cursor-pointer select-none items-center border-b border-gray-200 px-2 hover:bg-gray-50"
                wire:click="$toggle('showConversations')">
            {{-- <div class="mr-3 h-9 w-9 rounded-full bg-gray-100"></div> --}}
            <img class="mr-3 h-8 w-8 rounded-full bg-gray-50"
                 src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                 alt="">
            <h3 class="font-bold text-gray-700">Unterhaltungen</h3>
            @if ($this->conversations)
                <span class="ml-2 flex h-3 w-3 items-center justify-center rounded-full bg-green-500"></span>
            @endif
            <div class="ml-auto flex items-center space-x-1">
                <button class="icon h-8 w-8 rounded-md text-base hover:bg-gray-200"
                        wire:click.stop="createNewConversation">
                    <i class="fal fa-plus"></i>
                </button>
                <button class="icon h-8 w-8 rounded-md text-base hover:bg-gray-200"
                        class="h-6 w-6"
                        wire:click.stop="$toggle('showConversations')">
                    @if ($showConversations)
                        <i class="fal fa-angle-down"></i>
                    @else
                        <i class="fal fa-angle-up"></i>
                    @endif
                </button>
            </div>
        </header>
        <section class="">
            <ul class="divide-y-2 divide-gray-100">
                @forelse ($this->conversations as $conversation)
                    <li class="@if (!$conversation->messages->last()?->read_at) font-bold @else font-semibold @endif flex cursor-pointer items-start px-2 py-3 hover:bg-gray-100"
                        wire:click="openConversation({{ $conversation->id }})"
                        wire:key="{{ $conversation->id }}">
                        <div class="mr-2 h-12 w-12 rounded-full bg-gray-100"></div>
                        <div class="flex flex-1 flex-col">
                            <div class="flex items-center">
                                <span
                                      class="line-clamp-1 text-gray-700">{{ $conversation->participants->first()->name }}</span>
                                <span class="ml-auto text-xs">{{ $conversation->updated_at->diffForHumans() }}</span>
                            </div>
                            <div class="line-clamp-2 text-xs">
                                @if ($conversation->messages->last()?->sender?->id === Auth::id())
                                    <span>Du: </span>
                                @endif
                                {{ $conversation->messages->last()->body ?? 'Keine Nachrichten vorhanden' }}
                            </div>
                        </div>
                    </li>
                @empty
                    <div class="flex h-12 items-center px-3">
                        <h3 class="font-semibold text-gray-700">Keine Unterhaltungen vorhanden</h3>
                    </div>
                @endforelse
            </ul>
        </section>
    </div>
</div>
