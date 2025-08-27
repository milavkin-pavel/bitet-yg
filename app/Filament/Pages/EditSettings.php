<?php

namespace App\Filament\Pages;

use App\Models\Settings as SettingsModel;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Blade;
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
        $settings = SettingsModel::query()->first();
        $this->form->fill($settings ? $settings->toArray() : []);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Сохранить настройки')
                ->submit('save')
                ->color('success')
                ->icon('heroicon-o-check-circle')
                ->size('lg'),
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('🎫 Настройки билетов')
                    ->description('Настройте параметры для продажи билетов и тарификации')
                    ->icon('heroicon-o-ticket')
                    ->collapsed()
                    ->schema([
                        TextInput::make('extra_charge_ticket')
                            ->label('Наценка на билет')
                            ->suffix('%')
                            ->helperText('Процент наценки, который будет добавлен к стоимости билета')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->autocomplete(false)
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('💳 Настройки ЮKassa')
                    ->description('Конфигурация платежной системы для приема оплаты')
                    ->icon('heroicon-o-credit-card')
                    ->collapsed()
                    ->schema([
                        TextInput::make('yk_shop_id')
                            ->label('Shop ID')
                            ->helperText('Уникальный идентификатор магазина в системе ЮKassa')
                            ->autocomplete(false)
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('yk_secret_key')
                            ->label('Секретный ключ')
                            ->helperText('Секретный ключ для подписи запросов к API ЮKassa')
                            ->autocomplete(false)
                            ->password()
                            ->revealable()
                            ->required()
                            ->columnSpanFull(),
                    ]),
                
                Section::make('📧 Настройки уведомлений')
                    ->description('Email адреса для отправки системных уведомлений')
                    ->icon('heroicon-o-envelope')
                    ->collapsed()
                    ->schema([
                        TextInput::make('manager_email')
                            ->label('Email менеджера')
                            ->helperText('Основной email для получения уведомлений о заказах и проблемах')
                            ->autocomplete(false)
                            ->email()
                            ->required()
                            ->columnSpanFull(),
                    ]),
                
                Section::make('🚌 API Нальчик Северный')
                    ->description('Интеграция с API автовокзала Нальчик Северный')
                    ->icon('heroicon-o-truck')
                    ->collapsed()
                    ->schema([
                        TextInput::make('ticket_api_url')
                            ->label('API URL')
                            ->helperText('Базовый URL для обращения к API автовокзала')
                            ->autocomplete(false)
                            ->url()
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('ticket_api_login')
                            ->label('Логин API')
                            ->helperText('Имя пользователя для авторизации в API')
                            ->autocomplete(false)
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('ticket_api_password')
                            ->label('Пароль API')
                            ->helperText('Пароль для авторизации в API')
                            ->autocomplete(false)
                            ->password()
                            ->revealable()
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('🚌 API Нальчик Южный')
                    ->description('Интеграция с API автовокзала Нальчик Южный')
                    ->icon('heroicon-o-truck')
                    ->collapsed()
                    ->schema([
                        TextInput::make('nalchik_south_api_url')
                            ->label('API URL')
                            ->helperText('Базовый URL для обращения к API автовокзала')
                            ->autocomplete(false)
                            ->url()
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('nalchik_south_api_login')
                            ->label('Логин API')
                            ->helperText('Имя пользователя для авторизации в API')
                            ->autocomplete(false)
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('nalchik_south_api_password')
                            ->label('Пароль API')
                            ->helperText('Пароль для авторизации в API')
                            ->autocomplete(false)
                            ->password()
                            ->revealable()
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('🚌 API Краснодар')
                    ->description('Интеграция с API автовокзала Краснодар')
                    ->icon('heroicon-o-truck')
                    ->collapsed()
                    ->schema([
                        TextInput::make('krasnodar_api_url')
                            ->label('API URL')
                            ->helperText('Базовый URL для обращения к API автовокзала')
                            ->autocomplete(false)
                            ->url()
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('krasnodar_api_login')
                            ->label('Логин API')
                            ->helperText('Имя пользователя для авторизации в API')
                            ->autocomplete(false)
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('krasnodar_api_password')
                            ->label('Пароль API')
                            ->helperText('Пароль для авторизации в API')
                            ->autocomplete(false)
                            ->password()
                            ->revealable()
                            ->required()
                            ->columnSpanFull(),
                    ]),
            ])
            ->statePath('data')
            ->columns(1);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        
        $settings = SettingsModel::query()->firstOrNew();
        $settings->fill($data);
        $settings->save();
        
        $this->form->fill($settings->toArray());

        Notification::make()
            ->title('✅ Настройки сохранены')
            ->body('Все настройки успешно обновлены и применены')
            ->success()
            ->send();
    }

    public static function getNavigationLabel(): string
    {
        return 'Основные настройки';
    }
}
