<?php

namespace App\Livewire\Modules;

use App\Services\TicketBooking\TicketBookingAggregator;
use App\Services\TicketBooking\TicketBookingServiceFactory;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;
use Livewire\Component;

class SearchTrip extends Component
{
    // Данные для выбора пунктов отправления и назначения
    public array $from = [];
    public array $to = [];

    // Выбранные значения
    public ?string $fromSelected = null;
    public ?string $toSelected = null;
    public string $tripDateSelected;

    // Состояние компонента
    public bool $inSearchState = false;
    
    // UI свойства
    public string $title = 'Купить билеты на автобус';

    /**
     * Рендеринг компонента
     */
    public function render()
    {
        return view('livewire.modules.search-trip');
    }

    /**
     * Инициализация компонента
     * 
     * @param TicketBookingAggregator $aggregator
     * @param string|null $fromSelected
     */
    public function mount(TicketBookingAggregator $aggregator, ?string $fromSelected = null): void
    {
        $this->from = $aggregator->from();
        $this->tripDateSelected = now()->addDay()->format('Y-m-d');
        
        $this->initializeSelectedValues($fromSelected);
    }

    /**
     * Вызывается после рендеринга компонента
     */
    public function rendered(): void
    {
        $this->dispatch('search-trip-updated-from');
    }

    /**
     * Инициализация выбранных значений из параметров или сессии
     */
    private function initializeSelectedValues(?string $fromSelected): void
    {
        $sessionFromSelected = $this->getFromSession();
        $sessionToSelected = $this->getToSession();
        
        if ($fromSelected) {
            $this->fromSelected = $fromSelected;
            $this->updateToList($fromSelected);
        } elseif ($sessionFromSelected) {
            $this->fromSelected = $sessionFromSelected['_selector'] ?? null;
            $this->updateToList($this->fromSelected);
        }
        
        if ($sessionToSelected) {
            $this->toSelected = $sessionToSelected['_selector'] ?? null;
        }
    }

    /**
     * Получить данные пункта отправления из сессии
     */
    private function getFromSession(): ?array
    {
        return session('trip-from-selected');
    }

    /**
     * Получить данные пункта назначения из сессии
     */
    private function getToSession(): ?array
    {
        return session('trip-to-selected');
    }

    /**
     * Сохранить выбранный пункт отправления в сессию
     */
    private function saveFromToSession(string $fromId): void
    {
        $fromSelectedItem = $this->findItemBySelector($this->from, $fromId);
        if ($fromSelectedItem) {
            session()->put('trip-from-selected', $fromSelectedItem);
        }
    }

    /**
     * Сохранить выбранный пункт назначения в сессию
     */
    private function saveToToSession(string $toId): void
    {
        $toSelectedItem = $this->findItemBySelector($this->to, $toId);
        if ($toSelectedItem) {
            session()->put('trip-to-selected', $toSelectedItem);
        }
    }

    /**
     * Найти элемент в массиве по селектору
     */
    private function findItemBySelector(array $items, string $selector): ?array
    {
        return Arr::first($items, function($value) use($selector) {
            return $value['_selector'] == $selector;
        });
    }

    /**
     * Обновить список пунктов назначения при изменении пункта отправления
     */
    public function updatedFromSelected($fromSelected): void
    {
        $this->updateToList($fromSelected);
    }

    /**
     * Обновить список пунктов назначения
     */
    private function updateToList($fromSelected): void
    {
        if (is_array($fromSelected)) {
            $fromSelected = $fromSelected['_selector'] ?? '';
        }
        
        if (empty($fromSelected)) {
            $this->to = [];
            return;
        }
        
        try {
            $aggregator = app(TicketBookingAggregator::class);
            $this->to = $aggregator->to($fromSelected);
        } catch (\Exception $e) {
            Log::error('Ошибка при получении списка пунктов назначения', [
                'fromSelected' => $fromSelected,
                'error' => $e->getMessage()
            ]);
            $this->to = [];
        }
    }

    /**
     * Поиск по параметрам (вызывается извне)
     */
    #[On('start-search-trip')]
    public function searchByParams(string $fromId, string $toId, string $tripDate): void
    {
        if (!$this->validateSearchParams($fromId, $toId, $tripDate)) {
            return;
        }
        
        $this->updateToList($fromId);
        $this->fromSelected = $fromId;
        $this->toSelected = $toId;
        $this->tripDateSelected = $tripDate;
        
        $this->saveSelectedItemsToSession();
        $this->search();
    }

    /**
     * Завершение поиска
     */
    #[On('done-search-trip')]
    public function doneSearchTrips(): void
    {
        $this->inSearchState = false;
    }

    /**
     * Выполнить поиск рейсов
     */
    public function search(): void
    {
        if (!$this->canSearch()) {
            return;
        }
        
        $this->inSearchState = true;
        $this->saveSelectedItemsToSession();
        $this->dispatch('show-trip-list', $this->fromSelected, $this->toSelected, $this->tripDateSelected);
    }

    /**
     * Валидация параметров поиска
     */
    private function validateSearchParams(string $fromId, string $toId, string $tripDate): bool
    {
        if (empty($fromId) || empty($toId) || empty($tripDate)) {
            Log::warning('Неполные параметры поиска', [
                'fromId' => $fromId,
                'toId' => $toId,
                'tripDate' => $tripDate
            ]);
            return false;
        }
        
        if ($fromId === $toId) {
            Log::warning('Пункт отправления и назначения одинаковые', [
                'fromId' => $fromId,
                'toId' => $toId
            ]);
            return false;
        }
        
        return true;
    }

    /**
     * Проверить возможность выполнения поиска
     */
    private function canSearch(): bool
    {
        return !empty($this->fromSelected) && 
               !empty($this->toSelected) && 
               !empty($this->tripDateSelected) &&
               $this->fromSelected !== $this->toSelected;
    }

    /**
     * Сохранить выбранные пункты в сессию
     */
    private function saveSelectedItemsToSession(): void
    {
        if ($this->fromSelected) {
            $this->saveFromToSession($this->fromSelected);
        }
        
        if ($this->toSelected) {
            $this->saveToToSession($this->toSelected);
        }
    }

}

