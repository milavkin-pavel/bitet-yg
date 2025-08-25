@section('title', 'Страница не найдена')
<div>

    <!DOCTYPE html>
<html lang="ru">
<head>
    <style>

        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        .pulse-animation {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: .5; }
        }
    </style>

    <!-- 404 Контент -->
    <main class="min-h-screen flex items-center justify-center">
        <div class="max-w-4xl mx-auto text-center">
            <!-- Анимированная иллюстрация -->
            <div class="relative mb-8">
                <svg class="float-animation w-64 h-64 mx-auto" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Автобус -->
                    <rect x="100" y="150" width="200" height="100" rx="10" fill="#3B82F6" class="pulse-animation"/>
                    <rect x="110" y="160" width="60" height="40" rx="5" fill="#DBEAFE"/>
                    <rect x="180" y="160" width="60" height="40" rx="5" fill="#DBEAFE"/>
                    <rect x="250" y="160" width="40" height="40" rx="5" fill="#DBEAFE"/>
                    <circle cx="140" cy="260" r="20" fill="#1F2937"/>
                    <circle cx="260" cy="260" r="20" fill="#1F2937"/>
                    
                    <!-- Знак вопроса -->
                    <circle cx="320" cy="100" r="40" fill="#FEE2E2"/>
                    <text x="320" y="115" font-size="40" text-anchor="middle" fill="#EF4444" font-weight="bold">?</text>
                    
                    <!-- Дорога -->
                    <rect x="0" y="280" width="400" height="10" fill="#9CA3AF"/>
                    <rect x="40" y="283" width="30" height="4" fill="#FDE047"/>
                    <rect x="110" y="283" width="30" height="4" fill="#FDE047"/>
                    <rect x="180" y="283" width="30" height="4" fill="#FDE047"/>
                    <rect x="250" y="283" width="30" height="4" fill="#FDE047"/>
                    <rect x="320" y="283" width="30" height="4" fill="#FDE047"/>
                </svg>
            </div>

            <!-- Текст ошибки -->
            <div class="space-y-6">
                <h1 class="text-9xl font-bold bg-gradient-to-r from-blue-600 to-blue-400 bg-clip-text text-transparent">
                    404
                </h1>
                
                <div class="space-y-3">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900">
                        Упс! Маршрут не найден
                    </h2>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                        Похоже, этот автобус свернул не туда. Страница, которую вы ищете, не существует или была перемещена.
                    </p>
                </div>

                <!-- Кнопки действий -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center mt-8">
                    <a href="/" class="inline-flex items-center justify-center px-8 py-3 bg-white text-gray-900 font-medium rounded-lg  transition duration-200 hover:bg-gray-50">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        На главную
                    </a>
                    <a href="/" class="inline-flex items-center justify-center px-8 py-3 bg-white text-gray-900 font-medium rounded-lg border-2 border-gray-200 hover:bg-gray-50 transition duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Найти билеты
                    </a>
                </div>
                
            </div>
        </div>
    </main>

</div>
