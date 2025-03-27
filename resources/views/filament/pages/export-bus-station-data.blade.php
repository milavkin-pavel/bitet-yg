<x-filament-panels::page>
    <x-filament-panels::form wire:submit="export">
        {{ $this->form }}
        
        @if($count)
            <div class="custom-info-block">
                <p class="custom-info-text">
                    Найдено записей: {{ $count }}
                </p>
            </div>
        @endif

        <x-filament-panels::form.actions
            :actions="$this->getHeaderActions()"
        />
        
    </x-filament-panels::form>
</x-filament-panels::page>