<?php

namespace App\Http\Livewire\Utilities;

use Illuminate\Support\Arr;
use Livewire\Component;

class Combobox extends Component
{
    /**
     * The label for the combobox.
     */
    public string $label = 'Select an option';

    /**
     * An array of items to display in the combobox. Each item should have a name and id property.
     */
    public array $items = [];

    /**
     * An array of items to display in the combobox after filtering.
     */
    public array $filteredItems = [];

    /**
     * The name of the property to use as the label for the items.
     */
    public string $bindLabel = 'name';

    /**
     * The name of the property to use as the value for the items.
     */
    public string $bindValue = 'id';

    /**
     * The placeholder for the combobox.
     */
    public string $placeholder = '';

    /**
     * The placeholder for the combobox.
     */
    public bool $showLabel = true;

    public $selectedItem = null;

    public string $value = '';

    public function mount()
    {
        $this->filteredItems = $this->items;
    }

    public function render()
    {
        return view('livewire.utilities.combobox');
    }

    public function updatingValue($value)
    {
        $this->filteredItems = array_values(array_filter($this->items, function ($item) use ($value) {
            return str_contains(strtolower($item[$this->bindLabel]), strtolower($value));
        }));

        if ($value === '') {
            $this->filteredItems = $this->items;
        }
    }

    public function select(string $value)
    {
        $this->selectedItem = Arr::first($this->items, function ($item) use ($value) {
            return (string) $item[$this->bindValue] === $value;
        });
        $this->value = $this->selectedItem[$this->bindLabel];

        $this->emit('selected', $this->selectedItem);
    }
}
