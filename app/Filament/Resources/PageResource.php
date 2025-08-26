<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Filament\Resources\PageResource\RelationManagers;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';

    protected static ?string $label = 'Страницы';
    protected static ?string $modelLabel = 'Страницы';
    protected static ?string $navigationLabel = 'Страницы';
    protected static ?string $pluralLabel = 'Страницы';
    protected static ?string $pluralModelLabel = 'Страницы';

    public static function form(Form $form): Form
    {
        return $form
            ->columns(1)
            ->schema([
                TextInput::make('title')
                    ->label('Название')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (string $operation, $state, Forms\Set $set) {
                        if ($operation !== 'create') {
                            return;
                        }
                        $set('slug', Str::slug($state));
                    }),

                TextInput::make('slug')
                    ->label('URL (slug)')
                    ->required()
                    ->unique(Page::class, 'slug', ignoreRecord: true)
                    ->rules(['regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'])
                    ->helperText('Только строчные буквы, цифры и дефисы')
                    ->disabled(fn (string $operation): bool => $operation === 'edit'),

                Textarea::make('description')
                    ->label('Краткое описание')
                    ->rows(3)
                    ->helperText('Краткое описание страницы для превью'),

                RichEditor::make('content')
                    ->label('Содержимое страницы')
                    ->required()
                    ->toolbarButtons([
                        'blockquote',
                        'bold',
                        'bulletList',
                        'codeBlock',
                        'h1',
                        'h2',
                        'h3',
                        'h4',
                        'h5',
                        'h6',
                        'italic',
                        'link',
                        'orderedList',
                        'redo',
                        'strike',
                        'underline',
                        'undo',
                    ])
                    ->columnSpanFull(),

                Section::make('SEO')
                    ->description('Настройки поисковой оптимизации')
                    ->schema([
                        TextInput::make('seo_title')
                            ->label('SEO заголовок')
                            ->required()
                            ->maxLength(60)
                            ->helperText('Рекомендуемая длина: до 60 символов'),
                        
                        Textarea::make('seo_description')
                            ->label('SEO описание')
                            ->required()
                            ->rows(3)
                            ->maxLength(160)
                            ->helperText('Рекомендуемая длина: до 160 символов'),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->withFirstImage())
            ->columns([
                Tables\Columns\ImageColumn::make('first_image_path')
                    ->label('Изображение')
                    ->width(80)
                    ->height(80)
                    ->square()
                    ->defaultImageUrl(asset('images/placeholder-page.png')),
                    
                TextColumn::make('title')
                    ->label('Название')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('slug')
                    ->label('URL')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('URL скопирован!')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('images_count')
                    ->label('Изображений')
                    ->counts('images')
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Создано')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Обновлено')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\Filter::make('has_images')
                    ->label('С изображениями')
                    ->query(fn ($query) => $query->has('images')),
                
                Tables\Filters\Filter::make('without_images')
                    ->label('Без изображений')
                    ->query(fn ($query) => $query->doesntHave('images')),
            ])
            ->actions([
                // Tables\Actions\ViewAction::make()
                //     ->url(fn (Page $record): string => route('page.show', $record->slug))
                //     ->openUrlInNewTab(),
                
                Tables\Actions\EditAction::make(),
                
                // Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ImagesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}