<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Settings extends Model
{
    protected $fillable = [
        'yk_shop_id',
        'yk_secret_key',
        'manager_email',
        'ticket_api_url',
        'ticket_api_login',
        'ticket_api_password',
        'extra_charge_ticket',
        'nalchik_south_api_url',
        'nalchik_south_api_login',
        'nalchik_south_api_password',
        'krasnodar_api_url',
        'krasnodar_api_login',
        'krasnodar_api_password',
        'regionbilet_api_url',
        'regionbilet_api_user',
        'regionbilet_api_skey',
        'enabled_providers',
    ];

    // Все шифруемые поля
    protected $encrypted = [
        'yk_shop_id',
        'yk_secret_key', 
        'manager_email',
        'ticket_api_url',
        'ticket_api_login',
        'ticket_api_password',
        'nalchik_south_api_url',
        'nalchik_south_api_login',
        'nalchik_south_api_password',
        'krasnodar_api_url',
        'krasnodar_api_login',
        'krasnodar_api_password',   
        'regionbilet_api_url',
        'regionbilet_api_user',
        'regionbilet_api_skey',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'enabled_providers' => 'array',
    ];

    // Автоматическое шифрование при сохранении
    public function setAttribute($key, $value)
    {
        if (in_array($key, $this->encrypted) && !empty($value)) {
            $value = Crypt::encryptString($value);
        }
        
        return parent::setAttribute($key, $value);
    }

    // Автоматическая дешифровка при получении
    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);
        
        if (in_array($key, $this->encrypted) && !empty($value)) {
            try {
                $value = Crypt::decryptString($value);
            } catch (\Exception $e) {
                // В случае ошибки дешифровки возвращаем исходное значение
            }
        }
        
        return $value;
    }

    // Для правильной работы с массивами
    public function attributesToArray()
    {
        $attributes = parent::attributesToArray();
        
        foreach ($this->encrypted as $key) {
            if (isset($attributes[$key])) {
                try {
                    $attributes[$key] = Crypt::decryptString($attributes[$key]);
                } catch (\Exception $e) {
                    // Оставляем зашифрованное значение при ошибке
                }
            }
        }
        
        return $attributes;
    }

    /**
     * @return float
     */
    public function getExtraChargeMultiFactor()
    {
        return $this->extra_charge_ticket / 100;
    }

    public function getExtraChargeMultiFactor2()
    {
        return 1 + ($this->extra_charge_ticket / 100);
    }

    /**
     * Получить список активных провайдеров
     * Если в БД нет данных, возвращает значения из конфига
     */
    public function getEnabledProviders(): array
    {
        if ($this->enabled_providers && is_array($this->enabled_providers)) {
            return $this->enabled_providers;
        }
        
        return config('app.enabled_providers', []);
    }

    /**
     * Получить список всех доступных провайдеров из конфига
     */
    public static function getAvailableProviders(): array
    {
        $busStations = config('app.bus_stations', []);
        $providers = [];
        
        foreach ($busStations as $station) {
            $providers[$station['code']] = $station['name'];
        }
        
        return $providers;
    }
}
