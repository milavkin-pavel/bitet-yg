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
        return match($provider) {
            'nalchik' => $this->createNalchikService(),
            'nalchik_south' => $this->createNalchikSouthService(),
            'krasnodar' => $this->createKrasnodarService(),
            'regionbilet' => $this->createRegionBiletService(),
            default => throw new \Exception("Unknown provider: $provider")
        };
    }
    
    public function createAll(): array
    {
        return [
            'nalchik' => $this->create('nalchik'),
            'nalchik_south' => $this->create('nalchik_south'),
            'krasnodar' => $this->create('krasnodar'),
            'regionbilet' => $this->create('regionbilet'),
        ];
    }
    
    protected function createNalchikService(): TicketBookingServiceInterface
    {
        $config = $this->getNalchikConfig();
        return $this->container->make(NalchikBookingService::class, ['config' => $config]);
    }
    
    protected function createNalchikSouthService(): TicketBookingServiceInterface
    {
        $config = $this->getNalchikSouthConfig();
        return $this->container->make(NalchikSouthBookingService::class, ['config' => $config]);
    }
    
    protected function createKrasnodarService(): TicketBookingServiceInterface
    {
        $config = $this->getKrasnodarConfig();
        return $this->container->make(KrasnodarBookingService::class, ['config' => $config]);
    }
    
    protected function createRegionBiletService(): TicketBookingServiceInterface
    {
        $config = $this->getRegionBiletConfig();
        return $this->container->make(RegionBiletBookingService::class, ['config' => $config]);
    }
    
    protected function getNalchikConfig(): array
    {
        $settings = $this->getSettings();
        
        return [
            'url' => $settings->ticket_api_url,
            'login' => $settings->ticket_api_login,
            'password' => $settings->ticket_api_password,
        ];
    }
    
    protected function getNalchikSouthConfig(): array
    {
        $settings = $this->getSettings();
        
        return [
            'url' => $settings->nalchik_south_api_url,
            'login' => $settings->nalchik_south_api_login,
            'password' => $settings->nalchik_south_api_password,
        ];
    }
    
    protected function getKrasnodarConfig(): array
    {
        $settings = $this->getSettings();
        
        return [
            'url' => $settings->krasnodar_api_url,
            'login' => $settings->krasnodar_api_login,
            'password' => $settings->krasnodar_api_password,
        ];
    }
    
    protected function getRegionBiletConfig(): array
    {
        $settings = $this->getSettings();
        
        return [
            'url' => $settings->regionbilet_api_url,
            'user' => $settings->regionbilet_api_user,
            'skey' => $settings->regionbilet_api_skey,
        ];
    }
    
    protected function getSettings(): Settings
    {
        return Settings::query()->first();
    }
}
