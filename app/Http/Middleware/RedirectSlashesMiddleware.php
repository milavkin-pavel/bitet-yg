<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectSlashesMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->path();
        $uri = $request->getRequestUri();
        
        // Список конкретных дублей
        $duplicates = [
            'index.html',
            'index.php', 
            'home'
        ];
        
        // Проверяем конкретные дубли
        if (in_array($path, $duplicates)) {
            return redirect('/', 301);
        }
        
        // Редирект для корневого пути с знаком вопроса (но без trailing slash)
        if ($uri === '/?') {
            return redirect('/', 301);
        }
        
        // Проверяем множественные слеши в корне
        if (preg_match('/^\/{2,}$/', $uri)) {
            return redirect('/', 301);
        }
        
        // Нормализация множественных слешей в путях
        if (preg_match('/\/\/+/', $uri)) {
            $normalizedUri = preg_replace('/\/\/+/', '/', $uri);
            if ($normalizedUri !== $uri) {
                return redirect($normalizedUri, 301);
            }
        }
        
        return $next($request);
    }
}