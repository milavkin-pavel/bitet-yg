<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class IpRateLimiter
{
    public function handle($request, Closure $next)
    {
        $ip = $request->ip();
        
        // Уникальный ключ для текущей секунды
        $timeWindow = floor(microtime(true));
        $key = "request_count:{$ip}:{$timeWindow}";
        
        // Увеличиваем счетчик
        $count = Cache::increment($key, 1);
        
        // Устанавливаем TTL 2 секунды для перекрытия времени
        if ($count === 1) {
            Cache::put($key, 1, now()->addSeconds(2));
        }
        
        // Если больше 10 запросов - блокируем
        if ($count > 10) {
            Log::warning("IP {$ip} blocked for rate limiting, {$count} req/sec");
            
            // Блокируем IP на 1 час
            Cache::put("ip_blocked:{$ip}", true, now()->addHour());
            
            return response('Слишком много запросов. Повторите попытку позже.', 429);
        }
        
        // Проверяем, не был ли IP заблокирован ранее
        if (Cache::has("ip_blocked:{$ip}")) {
            return response('Ваш IP временно заблокирован.', 429);
        }
        
        return $next($request);
    }
}