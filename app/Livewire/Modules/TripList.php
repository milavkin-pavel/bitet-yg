<?php

namespace App\Livewire\Modules;

use App\Services\TicketBooking\TicketBookingAggregator;
use App\Services\TicketBooking\TicketBookingServiceFactory;
use App\Models\UserEvent;
use App\Models\Location;
use App\Models\LocationGroup;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Компонент для отображения списка доступных поездок
 * 
 * Обрабатывает поиск и отображение билетов между локациями
 * с поддержкой как отдельных локаций, так и групп локаций
 */
class TripList extends Component
{
    // Константы для типов локаций
    private const LOCATION_GROUP_PREFIX = 'location_group-';
    private const LOCATION_PREFIX = 'location-';
    private const SELECTION_SEPARATOR = '-';
    
    // Константы для валидации
    private const VALIDATION_RULES = [
        'fromId' => 'required|string|max:255',
        'toId' => 'required|string|max:255',
        'tripDate' => 'required|date|after_or_equal:today',
    ];
    
    private const VALIDATION_MESSAGES = [
        'fromId.required' => 'Выберите пункт отправления',
        'toId.required' => 'Выберите пункт назначения',
        'tripDate.required' => 'Выберите дату отправления',
        'tripDate.date' => 'Неверный формат даты',
        'tripDate.after_or_equal' => 'Дата не может быть в прошлом',
    ];

    #[Locked]
    public array $trips = [];

    public function render(): View
    {
        return view('livewire.modules.trip-list');
    }

    /**
     * Парсит строку выбора на части
     * 
     * @param string $selection Строка вида "prefix-id"
     * @return array Массив с префиксом и ID
     */
    private function parseSelection(string $selection): array
    {
        if (empty($selection)) {
            return ['', ''];
        }
        
        $parts = explode(self::SELECTION_SEPARATOR, $selection, 2);
        
        return count($parts) === 2 ? [$parts[0], $parts[1]] : ['', ''];
    }

    /**
     * Обрабатывает запрос на поиск поездок
     * 
     * @param string $fromId ID пункта отправления
     * @param string $toId ID пункта назначения  
     * @param string $tripDate Дата поездки
     * @param TicketBookingServiceFactory $bookingFactory Фабрика сервисов бронирования
     * @return void
     */
    #[On(event: 'show-trip-list')]
    public function showTripList(
        string $fromId, 
        string $toId, 
        string $tripDate, 
        TicketBookingServiceFactory $bookingFactory
    ): void {
        try {
            $this->dispatch('done-search-trip');
            
            // Валидация входных данных
            $this->validateSearchParameters($fromId, $toId, $tripDate);
            
            // Проверка прав пользователя
            if (!$this->canUserBuyTickets()) {
                return;
            }
            
            // Поиск поездок
            $this->trips = $this->searchTrips($fromId, $toId, $tripDate);
            
            // Проверка результатов поиска
            if (empty($this->trips)) {
                $this->addError('not-found-trips', 'Билетов не найдено. Попробуйте другую дату');
                return;
            }
            
            // Создание события поиска
            $this->createSearchEvent($fromId, $toId, $tripDate);
            
        } catch (ValidationException $e) {
            // Ошибки валидации уже обработаны в validateSearchParameters
            return;
        } catch (\Exception $e) {
            $this->addError('search-error', 'Произошла ошибка при поиске билетов. Попробуйте позже.');
            Log::error('Trip search error: ' . $e->getMessage(), [
                'fromId' => $fromId,
                'toId' => $toId,
                'tripDate' => $tripDate,
                'user_id' => Auth::id(),
            ]);
        }
    }

    /**
     * Валидирует параметры поиска
     * 
     * @param string $fromId
     * @param string $toId  
     * @param string $tripDate
     * @throws ValidationException
     */
    private function validateSearchParameters(string $fromId, string $toId, string $tripDate): void
    {
        $validator = Validator::make(
            [
                'fromId' => $fromId,
                'toId' => $toId,
                'tripDate' => $tripDate,
            ],
            self::VALIDATION_RULES,
            self::VALIDATION_MESSAGES
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->messages() as $field => $messages) {
                foreach ($messages as $message) {
                    $this->addError($field, $message);
                }
            }
            throw new ValidationException($validator);
        }
    }

    /**
     * Проверяет, может ли пользователь покупать билеты
     * 
     * @return bool
     */
    private function canUserBuyTickets(): bool
    {
        if (!Auth::check()) {
            return true; // Неавторизованные пользователи могут искать
        }

        $user = Auth::user();
        if ($user->canBuyTickets === 'Нет') {
            $this->addError('canBuyTickets', 'Вы не можете покупать билеты');
            return false;
        }

        return true;
    }

    /**
     * Выполняет поиск поездок через агрегатор
     * 
     * @param string $fromId
     * @param string $toId
     * @param string $tripDate
     * @return array
     */
    private function searchTrips(string $fromId, string $toId, string $tripDate): array
    {
        $aggregator = app(TicketBookingAggregator::class);
        
        return $aggregator->searchAllProviders([
            'from' => $fromId,
            'to' => $toId,
            'date' => $tripDate,
        ]);
    }

    /**
     * Создает событие поиска для аналитики
     * 
     * @param string $fromId
     * @param string $toId
     * @param string $tripDate
     */
    private function createSearchEvent(string $fromId, string $toId, string $tripDate): void
    {
        try {
            $fromName = $this->getLocationName($fromId);
            $toName = $this->getLocationName($toId);
            
            UserEvent::createSearchEvent([
                'from' => $fromName,
                'to' => $toName,
                'from_id' => $fromId,
                'to_id' => $toId,
                'date' => $tripDate,
                'results_count' => count($this->trips),
                'no_tickets' => count($this->trips) === 0,
            ], Auth::id());
        } catch (\Exception $e) {
            // Логируем ошибку, но не прерываем основной процесс
            Log::warning('Failed to create search event: ' . $e->getMessage(), [
                'fromId' => $fromId,
                'toId' => $toId,
                'tripDate' => $tripDate,
                'user_id' => Auth::id(),
            ]);
        }
    }

    /**
     * Получить название локации по ID с поддержкой групп локаций
     * 
     * @param string $locationId ID локации в формате "prefix-id"
     * @return string Название локации или оригинальный ID при ошибке
     */
    private function getLocationName(string $locationId): string
    {
        if (empty($locationId)) {
            return '';
        }

        try {
            // Обработка групп локаций
            if (str_starts_with($locationId, self::LOCATION_GROUP_PREFIX)) {
                return $this->getLocationGroupName($locationId);
            }
            
            // Обработка отдельных локаций
            if (str_starts_with($locationId, self::LOCATION_PREFIX)) {
                return $this->getSingleLocationName($locationId);
            }
            
            // Если формат не распознан, возвращаем оригинальный ID
            return $locationId;
            
        } catch (\Exception $e) {
            Log::warning('Failed to get location name: ' . $e->getMessage(), [
                'locationId' => $locationId,
            ]);
            return $locationId;
        }
    }

    /**
     * Получает название группы локаций
     * 
     * @param string $locationId
     * @return string
     */
    private function getLocationGroupName(string $locationId): string
    {
        $groupId = $this->extractIdFromLocationId($locationId, self::LOCATION_GROUP_PREFIX);
        
        if (!$groupId) {
            return $locationId;
        }

        $locationGroup = LocationGroup::find($groupId);
        
        if (!$locationGroup) {
            return $locationId;
        }

        return $locationGroup->name . ($locationGroup->region ? ', ' . $locationGroup->region : '');
    }

    /**
     * Получает название отдельной локации
     * 
     * @param string $locationId
     * @return string
     */
    private function getSingleLocationName(string $locationId): string
    {
        $id = $this->extractIdFromLocationId($locationId, self::LOCATION_PREFIX);
        
        if (!$id) {
            return $locationId;
        }

        $location = Location::find($id);
        
        if (!$location) {
            return $locationId;
        }

        return $location->display_name ?? $locationId;
    }

    /**
     * Извлекает ID из строки локации
     * 
     * @param string $locationId
     * @param string $prefix
     * @return int|null
     */
    private function extractIdFromLocationId(string $locationId, string $prefix): ?int
    {
        $idString = str_replace($prefix, '', $locationId);
        
        if (!is_numeric($idString)) {
            return null;
        }
        
        $id = (int) $idString;
        
        return $id > 0 ? $id : null;
    }

}
