<x-filament-panels::page>
    <form wire:submit="create">
        {{ $this->form }}

        <div class="flex gap-2">
            <x-filament::button type="submit">
                Submit
            </x-filament::button>
            <x-filament::button wire:click="clear" outlined>
                Clear Form
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
