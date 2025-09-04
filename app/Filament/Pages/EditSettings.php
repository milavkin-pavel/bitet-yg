<?php

namespace App\Filament\Pages;

use App\Models\Settings as SettingsModel;
use App\Services\SettingsService;
use Filament\Forms\Components\Actions\Action as FormAction;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\HtmlString;

class EditSettings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static string $view = 'filament.pages.edit-settings';
    protected static ?string $title = 'Основные настройки';

    protected static ?string $navigationGroup = 'Настройки';
    
    public ?array $data = [];

    public function mount(): void
    {
        $settingsService = app(SettingsService::class);
        $settings = $settingsService->getSettings();
        $data = $settings->toArray();
        
        // Если enabled_providers не задан, используем значения из конфига
        if (!isset($data['enabled_providers']) || empty($data['enabled_providers'])) {
            $data['enabled_providers'] = config('app.enabled_providers', []);
        }
        
        $this->form->fill($data);
    }

    protected function getFormActions(): array
    {
        return [
            FormAction::make('save')
                ->label('Сохранить настройки')
                ->submit('save')
                ->color('primary')
                ->icon('heroicon-o-check')
                ->keyBindings(['mod+s']),
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                // Основные настройки системы
                Section::make('🔧 Основные настройки')
                    ->description('Базовые параметры работы системы')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->schema([
                        CheckboxList::make('enabled_providers')
                            ->label('Активные провайдеры')
                            ->options(function () {
                                $settingsService = app(SettingsService::class);
                                return $settingsService->getAvailableProviders();
                            })
                            ->columns(2)
                            ->required()
                            ->descriptions([
                                'nalchik' => 'Нальчик Северный',
                                'nalchik_south' => 'Нальчик Южный', 
                                'krasnodar' => 'Краснодар',
                                'regionbilet' => 'РегионБилет',
                            ])
                            ->helperText('Выберите провайдеров для поиска билетов. Отметьте провайдеров, которые должны быть активны для поиска билетов'),
                    ])
                    ->collapsible(),

                // Настройки билетов и ценообразования
                Section::make('🎫 Настройки билетов')
                    ->description('Параметры ценообразования и обработки билетов')
                    ->icon('heroicon-o-ticket')
                    ->schema([
                        TextInput::make('extra_charge_ticket')
                            ->label('Наценка на билет')
                            ->suffix('%')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->autocomplete(false)
                            ->required()
                            ->helperText('Процент наценки, добавляемый к стоимости билета')
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                // Платежная система
                Section::make('💳 Платежная система')
                    ->description('Настройки интеграции с ЮKassa')
                    ->icon('heroicon-o-credit-card')
                    ->schema([
                        TextInput::make('yk_shop_id')
                            ->label('Shop ID')
                            ->autocomplete(false)
                            ->required()
                            ->helperText('Идентификатор магазина в системе ЮKassa'),
                        TextInput::make('yk_secret_key')
                            ->label('Secret Key')
                            ->autocomplete(false)
                            ->password()
                            ->revealable()
                            ->required()
                            ->helperText('Секретный ключ для авторизации в ЮKassa'),
                    ])
                    ->collapsible()
                    ->collapsed(),

                // Уведомления и коммуникации
                Section::make('📧 Уведомления')
                    ->description('Настройки email уведомлений и контактов')
                    ->icon('heroicon-o-envelope')
                    ->schema([
                        TextInput::make('manager_email')
                            ->label('Email менеджера')
                            ->autocomplete(false)
                            ->email()
                            ->required()
                            ->helperText('Email адрес для отправки уведомлений менеджеру')
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->collapsed(),

                // API настройки - группируем по провайдерам
                Section::make('🔌 API настройки')
                    ->description('Конфигурация подключений к внешним API')
                    ->icon('heroicon-o-link')
                    ->schema([
                        // Нальчик Северный
                        Section::make('Нальчик Северный')
                            ->icon('heroicon-o-building-office')
                            ->schema([
                                TextInput::make('ticket_api_url')
                                    ->label('API URL')
                                    ->autocomplete(false)
                                    ->url()
                                    ->required()
                                    ->helperText('Базовый URL API Нальчик Северный'),
                                TextInput::make('ticket_api_login')
                                    ->label('Логин')
                                    ->autocomplete(false)
                                    ->required(),
                                TextInput::make('ticket_api_password')
                                    ->label('Пароль')
                                    ->autocomplete(false)
                                    ->password()
                                    ->revealable()
                                    ->required(),
                            ])
                            ->collapsible()
                            ->collapsed(),

                        // Нальчик Южный
                        Section::make('Нальчик Южный')
                            ->icon('heroicon-o-building-office-2')
                            ->schema([
                                TextInput::make('nalchik_south_api_url')
                                    ->label('API URL')
                                    ->autocomplete(false)
                                    ->url()
                                    ->required()
                                    ->helperText('Базовый URL API Нальчик Южный'),
                                TextInput::make('nalchik_south_api_login')
                                    ->label('Логин')
                                    ->autocomplete(false)
                                    ->required(),
                                TextInput::make('nalchik_south_api_password')
                                    ->label('Пароль')
                                    ->autocomplete(false)
                                    ->password()
                                    ->revealable()
                                    ->required(),
                            ])
                            ->collapsible()
                            ->collapsed(),

                        // Краснодар
                        Section::make('Краснодар')
                            ->icon('heroicon-o-building-office')
                            ->schema([
                                TextInput::make('krasnodar_api_url')
                                    ->label('API URL')
                                    ->autocomplete(false)
                                    ->url()
                                    ->required()
                                    ->helperText('Базовый URL API Краснодар'),
                                TextInput::make('krasnodar_api_login')
                                    ->label('Логин')
                                    ->autocomplete(false)
                                    ->required(),
                                TextInput::make('krasnodar_api_password')
                                    ->label('Пароль')
                                    ->autocomplete(false)
                                    ->password()
                                    ->revealable()
                                    ->required(),
                            ])
                            ->collapsible()
                            ->collapsed(),

                        // РегионБилет
                        Section::make('РегионБилет')
                            ->icon('heroicon-o-building-office-2')
                            ->schema([
                                TextInput::make('regionbilet_api_url')
                                    ->label('API URL')
                                    ->autocomplete(false)
                                    ->url()
                                    ->required()
                                    ->helperText('Базовый URL API РегионБилет'),
                                TextInput::make('regionbilet_api_user')
                                    ->label('Пользователь')
                                    ->autocomplete(false)
                                    ->required(),
                                TextInput::make('regionbilet_api_skey')
                                    ->label('SKey')
                                    ->autocomplete(false)
                                    ->required()
                                    ->helperText('Секретный ключ для авторизации в API'),
                            ])
                            ->collapsible()
                            ->collapsed(),
                    ])
                    ->collapsible(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();
            
            $settingsService = app(SettingsService::class);
            $settings = $settingsService->updateSettings($data);
            
            // Очищаем все виды кеша Laravel
            Cache::flush();
            Artisan::call('cache:clear');
            
            $this->form->fill($settings->toArray());

            Notification::make()
                ->title('Настройки сохранены')
                ->body('Все изменения успешно применены. Кеш системы очищен.')
                ->success()
                ->icon('heroicon-o-check-circle')
                ->send();
                
        } catch (\Exception $e) {
            Notification::make()
                ->title('Ошибка сохранения')
                ->body('Произошла ошибка при сохранении настроек: ' . $e->getMessage())
                ->danger()
                ->icon('heroicon-o-exclamation-triangle')
                ->send();
        }
    }

    public static function getNavigationLabel(): string
    {
        return 'Основные настройки';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('test_connections')
                ->label('Тест подключений')
                ->icon('heroicon-o-wifi')
                ->color('info')
                ->action('testConnections')
                ->visible(fn () => $this->hasApiSettings()),
        ];
    }

    public function testConnections(): void
    {
        // Здесь можно добавить логику тестирования API подключений
        Notification::make()
            ->title('Тест подключений')
            ->body('Функция тестирования подключений будет реализована в следующих версиях')
            ->info()
            ->icon('heroicon-o-information-circle')
            ->send();
    }

    protected function hasApiSettings(): bool
    {
        $data = $this->form->getState();
        return !empty($data['ticket_api_url']) || 
               !empty($data['nalchik_south_api_url']) || 
               !empty($data['krasnodar_api_url']) || 
               !empty($data['regionbilet_api_url']);
    }
}
