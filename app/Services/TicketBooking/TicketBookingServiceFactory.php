<?php

namespace App\Services\TicketBooking;

use App\Contracts\TicketBookingServiceInterface;
use App\Models\Settings;
use Illuminate\Container\Container;

class TicketBookingServiceFactory
{
    protected Container $container;
    
    public function __construct(Container $container)
    {
        $this->container = $container;
    }
    
    public function create(string $provider): TicketBookingServiceInterface
    {
        $settings = Settings::query()->first();

        $nalchikConfig = [
            'url' => $settings->ticket_api_url,
            'login' => $settings->ticket_api_login,
            'password' => $settings->ticket_api_password,
        ];

        $nalchikSouthConfig = [
            'url' => $settings->nalchik_south_api_url,
            'login' => $settings->nalchik_south_api_login,
            'password' => $settings->nalchik_south_api_password,
        ];

        $krasnodarConfig = [
            'url' => $settings->krasnodar_api_url,
            'login' => $settings->krasnodar_api_login,
            'password' => $settings->krasnodar_api_password,
        ];

        $regionBiletConfig = [
            'url' => $settings->regionbilet_api_url,
            'user' => $settings->regionbilet_api_user,
            'skey' => $settings->regionbilet_api_skey,
        ];

        return match($provider) {
            'nalchik' => $this->container->make(NalchikBookingService::class, [ 'config' => $nalchikConfig ]),
            'nalchik_south' => $this->container->make(NalchikSouthBookingService::class, [ 'config' => $nalchikSouthConfig ]),
            'krasnodar' => $this->container->make(KrasnodarBookingService::class, [ 'config' => $krasnodarConfig ]),
            'regionbilet' => $this->container->make(RegionBiletBookingService::class, [ 'config' => $regionBiletConfig ]),
            default => throw new \Exception("Unknown provider: $provider")
        };
    }
    
    public function createAll(): array
    {
        return [
            'nalchik' => $this->create('nalchik'),
            'nalchik_south' => $this->create('nalchik_south'),
            'krasnodar' => $this->create('krasnodar'),
        ];
    }
}
