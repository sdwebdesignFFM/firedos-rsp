<div x-data="{ open: false }"
     @click.away="open = false">
    @if ($showLabel)
        <label for="combobox"
               class="block text-sm font-medium leading-6 text-gray-900">{{ $label }}</label>
    @endif
    <div class="relative mt-2">
        <input id="combobox"
               class="w-full rounded-md border-0 bg-white py-1.5 pl-3 pr-12 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
               type="text"
               role="combobox"
               aria-controls="options"
               aria-expanded="false"
               placeholder="{{ $placeholder }}"
               wire:model="value"
               @click="open = true">
        <button type="button"
                class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none"
                @click="open = true">
            <svg class="h-5 w-5 text-gray-400"
                 viewBox="0 0 20 20"
                 fill="currentColor"
                 aria-hidden="true">
                <path fill-rule="evenodd"
                      d="M10 3a.75.75 0 01.55.24l3.25 3.5a.75.75 0 11-1.1 1.02L10 4.852 7.3 7.76a.75.75 0 01-1.1-1.02l3.25-3.5A.75.75 0 0110 3zm-3.76 9.2a.75.75 0 011.06.04l2.7 2.908 2.7-2.908a.75.75 0 111.1 1.02l-3.25 3.5a.75.75 0 01-1.1 0l-3.25-3.5a.75.75 0 01.04-1.06z"
                      clip-rule="evenodd" />
            </svg>
        </button>
        @if (count($filteredItems) > 0)
            <ul class="absolute z-10 mt-1 max-h-56 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm"
                id="options"
                role="listbox"
                x-cloak
                x-show="open">

                @foreach ($filteredItems as $item)
                    <li class="@if ($selectedItem && $selectedItem[$bindValue] === $item[$bindValue]) text-white bg-indigo-600 @else text-gray-900 hover:bg-gray-100 @endif relative cursor-pointer select-none py-2 pl-3 pr-9"
                        id="option-{{ $item[$bindValue] }}"
                        role="option"
                        tabindex="-1"
                        wire:click="select({{ $item[$bindValue] }})"
                        wire:key="{{ $item[$bindValue] }}"
                        @click="open = false">
                        <div class="flex items-center">
                            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                                 alt=""
                                 class="h-6 w-6 flex-shrink-0 rounded-full">
                            <span
                                  class="@if ($selectedItem && $selectedItem[$bindValue] === $item[$bindValue]) font-bold @endif ml-3 truncate">{{ $item[$bindLabel] }}</span>
                        </div>
                        @if ($selectedItem && $selectedItem[$bindValue] === $item[$bindValue])
                            <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-white">
                                <svg class="h-5 w-5"
                                     viewBox="0 0 20 20"
                                     fill="currentColor"
                                     aria-hidden="true">
                                    <path fill-rule="evenodd"
                                          d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                          clip-rule="evenodd" />
                                </svg>
                            </span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @else
            <div class="absolute z-10 mt-1 max-h-56 w-full overflow-auto rounded-md bg-white py-2 pl-3 pr-9 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm"
                 x-show="open">
                No results found
            </div>
        @endif
    </div>
</div>
