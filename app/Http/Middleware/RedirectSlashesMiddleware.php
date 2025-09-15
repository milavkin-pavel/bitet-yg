<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware для обработки редиректов связанных с лишними слешами и дублирующимися путями
 * 
 * Обрабатывает следующие случаи:
 * - Редирект с дублирующихся путей (index.html, index.php, home) на главную
 * - Нормализация множественных слешей в URL
 * - Очистка корневого пути от лишних символов
 */
class RedirectSlashesMiddleware
{
    /**
     * Список путей, которые должны редиректиться на главную страницу
     */
    private const DUPLICATE_PATHS = [
        'index.html',
        'index.php',
        'home',
    ];

    /**
     * Обработка входящего запроса
     *
     * @param Request $request
     * @param Closure $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->path();
        $uri = $request->getRequestUri();

        // Проверяем дублирующиеся пути
        if ($this->isDuplicatePath($path)) {
            return $this->redirectToHome();
        }

        // Обрабатываем корневой путь с лишними символами
        if ($this->hasRootPathIssues($uri)) {
            return $this->redirectToHome();
        }

        // Нормализуем множественные слеши
        $normalizedUri = $this->normalizeMultipleSlashes($uri);
        if ($normalizedUri !== $uri) {
            return $this->redirectTo($normalizedUri);
        }

        return $next($request);
    }

    /**
     * Проверяет, является ли путь дублирующимся
     *
     * @param string $path
     * @return bool
     */
    private function isDuplicatePath(string $path): bool
    {
        return in_array($path, self::DUPLICATE_PATHS, true);
    }

    /**
     * Проверяет проблемы с корневым путем
     *
     * @param string $uri
     * @return bool
     */
    private function hasRootPathIssues(string $uri): bool
    {
        // Корневой путь с знаком вопроса
        if ($uri === '/?') {
            return true;
        }

        // Множественные слеши в корне
        return preg_match('/^\/{2,}$/', $uri) === 1;
    }

    /**
     * Нормализует множественные слеши в URI
     *
     * @param string $uri
     * @return string
     */
    private function normalizeMultipleSlashes(string $uri): string
    {
        return preg_replace('/\/\/+/', '/', $uri);
    }

    /**
     * Выполняет редирект на главную страницу
     *
     * @return Response
     */
    private function redirectToHome(): Response
    {
        return redirect('/', 301);
    }

    /**
     * Выполняет редирект на указанный URI
     *
     * @param string $uri
     * @return Response
     */
    private function redirectTo(string $uri): Response
    {
        return redirect($uri, 301);
    }
}