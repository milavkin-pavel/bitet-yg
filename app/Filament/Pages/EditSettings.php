<?php

namespace App\Filament\Pages;

use App\Models\Settings as SettingsModel;
use App\Services\SettingsService;
use Filament\Forms\Components\Actions\Action;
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
            Action::make('save')
                ->label('Сохранить')
                ->submit('save')
                ->color('primary'),
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([

                Section::make('Активные провайдеры')
                    ->description('Выберите провайдеров, которые будут использоваться для поиска билетов')
                    ->schema([
                        CheckboxList::make('enabled_providers')
                            ->label('Провайдеры')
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
                            ->helperText('Отметьте провайдеров, которые должны быть активны для поиска билетов'),
                    ]),

                Section::make('Билеты')
                    ->schema([
                        TextInput::make('extra_charge_ticket')
                            ->label('Наценка на билет в процентах')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->autocomplete(false)
                            ->required(),
                    ]),

                Section::make('ЮKassa')
                    ->schema([
                        TextInput::make('yk_shop_id')
                            ->autocomplete(false)
                            ->label('Shop ID')
                            ->required(),
                        TextInput::make('yk_secret_key')
                            ->autocomplete(false)
                            ->label('Secret Key')
                            ->password()
                            ->revealable()
                            ->required(),
                    ]),
                
                Section::make('Уведомления')
                    ->schema([
                        TextInput::make('manager_email')
                            ->label('Email менеджера')
                            ->autocomplete(false)
                            ->email()
                            ->required(),
                    ]),
                
                Section::make('API Нальчик Северный')
                    ->collapsed()
                    ->schema([
                        TextInput::make('ticket_api_url')
                            ->label('API URL')
                            ->autocomplete(false)
                            ->url()
                            ->required(),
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
                    ]),

                Section::make('API Нальчик Южный')
                    ->collapsed()
                    ->schema([
                        TextInput::make('nalchik_south_api_url')
                            ->label('API URL')
                            ->autocomplete(false)
                            ->url()
                            ->required(),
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
                    ]),

                Section::make('API Краснодар')
                    ->collapsed()
                    ->schema([
                        TextInput::make('krasnodar_api_url')
                            ->label('API URL')
                            ->autocomplete(false)
                            ->url()
                            ->required(),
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
                    ]),

                Section::make('API РегионБилет')
                    ->collapsed()
                    ->schema([
                        TextInput::make('regionbilet_api_url')
                            ->label('API URL')
                            ->autocomplete(false)
                            ->url()
                            ->required(),
                        TextInput::make('regionbilet_api_user')
                            ->label('Пользователь')
                            ->autocomplete(false)
                            ->required(),
                        TextInput::make('regionbilet_api_skey')
                            ->label('SKey')
                            ->autocomplete(false)
                            ->required(),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        
        $settingsService = app(SettingsService::class);
        $settings = $settingsService->updateSettings($data);
        
        // Очищаем все виды кеша Laravel
        Cache::flush();
        Artisan::call('cache:clear');
        
        $this->form->fill($settings->toArray());

        Notification::make()
            ->title('Успешно')
            ->body('Настройки успешно сохранены и кеш очищен')
            ->success()
            ->send();
    }

    public static function getNavigationLabel(): string
    {
        return 'Основные настройки';
    }
}
