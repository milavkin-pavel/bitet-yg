<?php

namespace App\Console\Commands;

use App\Models\Image;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MigratePolymorphicImages extends Command
{
    protected $signature = 'migrate:polymorphic-images 
                            {models?* : Список моделей для миграции (например: Article Product)}
                            {--field=images : Поле с изображениями}
                            {--all : Мигрировать все модели с трейтом HasImages}
                            {--dry-run : Показать что будет мигрировано без выполнения}
                            {--chunk=100 : Размер чанка для обработки}';

    protected $description = 'Migrate images from JSON/array fields to polymorphic images table';

    protected array $migrationStats = [
        'processed_models' => 0,
        'processed_records' => 0,
        'created_images' => 0,
        'skipped_records' => 0,
        'errors' => 0,
    ];

    public function handle(): int
    {
        $this->info('🚀 Начинаем миграцию изображений в полиморфную структуру...');
        $this->newLine();

        try {
            $models = $this->getModelsToMigrate();
            
            if (empty($models)) {
                $this->warn('❌ Модели для миграции не найдены.');
                return self::FAILURE;
            }

            $this->info("📋 Найдено моделей для миграции: " . count($models));
            $this->displayModels($models);

            if (!$this->option('dry-run') && !$this->confirm('Продолжить миграцию?', true)) {
                $this->info('❌ Миграция отменена пользователем.');
                return self::SUCCESS;
            }

            $this->newLine();
            $this->info('🔄 Начинаем обработку...');

            foreach ($models as $modelClass) {
                $this->migrateModel($modelClass);
            }

            $this->displayResults();
            return self::SUCCESS;

        } catch (\Exception $e) {
            $this->error("❌ Ошибка во время миграции: " . $e->getMessage());
            $this->error("🔍 Трейс: " . $e->getTraceAsString());
            return self::FAILURE;
        }
    }

    protected function getModelsToMigrate(): array
    {
        $models = [];

        if ($this->option('all')) {
            $models = $this->findAllModelsWithHasImages();
        } elseif ($this->argument('models')) {
            $models = $this->validateAndPrepareModels($this->argument('models'));
        } else {
            $models = $this->askForModels();
        }

        return array_filter($models, [$this, 'validateModel']);
    }

    protected function findAllModelsWithHasImages(): array
    {
        $models = [];
        $modelsPath = app_path('Models');
        
        if (!is_dir($modelsPath)) {
            return $models;
        }

        $files = glob($modelsPath . '/*.php');
        
        foreach ($files as $file) {
            $content = file_get_contents($file);
            $className = 'App\\Models\\' . basename($file, '.php');
            
            // Проверяем, использует ли модель трейт HasImages
            if (strpos($content, 'use HasImages') !== false || 
                strpos($content, 'App\\Traits\\HasImages') !== false) {
                
                if (class_exists($className)) {
                    $models[] = $className;
                }
            }
        }

        return $models;
    }

    protected function validateAndPrepareModels(array $modelNames): array
    {
        $models = [];
        
        foreach ($modelNames as $modelName) {
            $className = $this->resolveModelClass($modelName);
            if ($className) {
                $models[] = $className;
            }
        }

        return $models;
    }

    protected function resolveModelClass(string $modelName): ?string
    {
        // Пробуем разные варианты имени класса
        $variants = [
            $modelName,
            'App\\Models\\' . $modelName,
            'App\\Models\\' . Str::studly($modelName),
            'App\\' . $modelName,
        ];

        foreach ($variants as $variant) {
            if (class_exists($variant)) {
                return $variant;
            }
        }

        $this->warn("⚠️  Модель '$modelName' не найдена.");
        return null;
    }

    protected function askForModels(): array
    {
        $availableModels = $this->findAllModelsWithHasImages();
        
        if (empty($availableModels)) {
            $this->warn('❌ Модели с трейтом HasImages не найдены.');
            return [];
        }

        $this->info('📋 Доступные модели с трейтом HasImages:');
        foreach ($availableModels as $index => $model) {
            $this->line("  {$index}. " . class_basename($model));
        }

        $selected = $this->ask(
            'Введите номера моделей через запятую (или "all" для всех)', 
            'all'
        );

        if ($selected === 'all') {
            return $availableModels;
        }

        $indices = array_map('trim', explode(',', $selected));
        $selectedModels = [];

        foreach ($indices as $index) {
            if (is_numeric($index) && isset($availableModels[$index])) {
                $selectedModels[] = $availableModels[$index];
            }
        }

        return $selectedModels;
    }

    protected function validateModel(string $modelClass): bool
    {
        if (!class_exists($modelClass)) {
            $this->warn("⚠️  Класс '$modelClass' не существует.");
            return false;
        }

        if (!is_subclass_of($modelClass, Model::class)) {
            $this->warn("⚠️  '$modelClass' не является Eloquent моделью.");
            return false;
        }

        // Проверяем, есть ли у модели трейт HasImages
        $uses = class_uses_recursive($modelClass);
        if (!in_array('App\\Traits\\HasImages', $uses)) {
            $this->warn("⚠️  Модель '$modelClass' не использует трейт HasImages.");
            return false;
        }

        return true;
    }

    protected function displayModels(array $models): void
    {
        foreach ($models as $model) {
            $count = $this->getRecordsWithImagesCount($model);
            $this->line("  📁 " . class_basename($model) . " ({$count} записей с изображениями)");
        }
        $this->newLine();
    }

    protected function getRecordsWithImagesCount(string $modelClass): int
    {
        $field = $this->option('field');
        
        return $modelClass::whereNotNull($field)
            ->where(function ($query) use ($field) {
                $query->where($field, '!=', '[]')
                      ->where($field, '!=', '""')
                      ->where($field, '!=', 'null');
            })
            ->count();
    }

    protected function migrateModel(string $modelClass): void
    {
        $modelName = class_basename($modelClass);
        $field = $this->option('field');
        $chunkSize = (int) $this->option('chunk');

        $this->info("🔄 Обрабатываем модель: {$modelName}");

        $query = $modelClass::whereNotNull($field)
            ->where(function ($query) use ($field) {
                $query->where($field, '!=', '[]')
                      ->where($field, '!=', '""')
                      ->where($field, '!=', 'null');
            });

        $totalRecords = $query->count();
        
        if ($totalRecords === 0) {
            $this->line("  ℹ️  Нет записей с изображениями для {$modelName}");
            return;
        }

        $this->line("  📊 Найдено записей: {$totalRecords}");
        
        $progressBar = $this->output->createProgressBar($totalRecords);
        $progressBar->setFormat('  %current%/%max% [%bar%] %percent:3s%% - %message%');
        $progressBar->setMessage('Инициализация...');

        $processedInModel = 0;
        $createdInModel = 0;

        $query->chunk($chunkSize, function ($records) use (
            $modelClass, 
            $field, 
            $progressBar, 
            &$processedInModel, 
            &$createdInModel
        ) {
            foreach ($records as $record) {
                try {
                    $result = $this->migrateRecord($record, $field, $modelClass);
                    $processedInModel++;
                    $createdInModel += $result['created'];
                    
                    if ($result['skipped']) {
                        $this->migrationStats['skipped_records']++;
                    }

                    $progressBar->setMessage("Обработано: {$processedInModel}, создано: {$createdInModel}");
                    $progressBar->advance();

                } catch (\Exception $e) {
                    $this->migrationStats['errors']++;
                    $this->newLine();
                    $this->error("  ❌ Ошибка при обработке записи ID {$record->id}: " . $e->getMessage());
                    $progressBar->advance();
                }
            }
        });

        $progressBar->finish();
        $this->newLine();
        
        $this->line("  ✅ {$modelName}: обработано {$processedInModel} записей, создано {$createdInModel} изображений");
        $this->newLine();

        $this->migrationStats['processed_models']++;
        $this->migrationStats['processed_records'] += $processedInModel;
        $this->migrationStats['created_images'] += $createdInModel;
    }

    protected function migrateRecord(Model $record, string $field, string $modelClass): array
    {
        $images = $this->parseImagesField($record->$field);
        $created = 0;
        $skipped = false;

        if (empty($images)) {
            return ['created' => 0, 'skipped' => true];
        }

        // Проверяем, не мигрированы ли уже изображения для этой записи
        if ($record->images()->exists()) {
            return ['created' => 0, 'skipped' => true];
        }

        if ($this->option('dry-run')) {
            return ['created' => count($images), 'skipped' => false];
        }

        DB::transaction(function () use ($record, $images, &$created, $modelClass) {
            foreach ($images as $index => $imageData) {
                $this->createImageRecord($record, $imageData, $index, $modelClass);
                $created++;
            }
        });

        return ['created' => $created, 'skipped' => $skipped];
    }

    protected function parseImagesField($imagesData): array
    {
        if (is_string($imagesData)) {
            $decoded = json_decode($imagesData, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $imagesData = $decoded;
            } else {
                // Если это просто строка с путем к файлу
                $imagesData = [$imagesData];
            }
        }

        if (!is_array($imagesData)) {
            return [];
        }

        $result = [];
        foreach ($imagesData as $index => $imageItem) {
            if (is_string($imageItem)) {
                // Простой путь к файлу
                $result[] = [
                    'path' => $imageItem,
                    'alt' => "Изображение " . ($index + 1),
                    'title' => null,
                    'order' => $index,
                ];
            } elseif (is_array($imageItem)) {
                // Объект с данными
                $result[] = [
                    'path' => $imageItem['path'] ?? $imageItem['url'] ?? $imageItem['src'] ?? '',
                    'alt' => $imageItem['alt'] ?? "Изображение " . ($index + 1),
                    'title' => $imageItem['title'] ?? null,
                    'order' => $imageItem['order'] ?? $index,
                ];
            }
        }

        return array_filter($result, fn($item) => !empty($item['path']));
    }

    protected function createImageRecord(Model $record, array $imageData, int $index, string $modelClass): void
    {
        // Проверяем существование файла
        if (!empty($imageData['path']) && !Storage::exists($imageData['path'])) {
            $this->warn("  ⚠️  Файл не найден: {$imageData['path']}");
        }

        Image::create([
            'path' => $imageData['path'],
            'alt' => $imageData['alt'],
            'title' => $imageData['title'],
            'order' => $imageData['order'],
            'imageable_type' => $modelClass,
            'imageable_id' => $record->id,
        ]);
    }

    protected function displayResults(): void
    {
        $this->newLine();
        $this->info('📊 Результаты миграции:');
        $this->line("  📁 Обработано моделей: " . $this->migrationStats['processed_models']);
        $this->line("  📄 Обработано записей: " . $this->migrationStats['processed_records']);
        $this->line("  🖼️  Создано изображений: " . $this->migrationStats['created_images']);
        $this->line("  ⏭️  Пропущено записей: " . $this->migrationStats['skipped_records']);
        
        if ($this->migrationStats['errors'] > 0) {
            $this->line("  ❌ Ошибок: " . $this->migrationStats['errors']);
        }

        if ($this->option('dry-run')) {
            $this->newLine();
            $this->warn('🔍 Это был пробный запуск. Данные НЕ были изменены.');
            $this->info('Для выполнения миграции запустите команду без флага --dry-run');
        } else {
            $this->newLine();
            $this->info('✅ Миграция завершена успешно!');
        }
    }
}