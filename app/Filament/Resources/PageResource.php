<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Filament\Resources\PageResource\RelationManagers;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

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
                    ->required(),

                TextInput::make('slug')
                    ->disabledOn('edit')
                    ->label('URL')
                    ->required(),

                Forms\Components\FileUpload::make('images')
                    ->label('Изображение')
                    ->required()
                    ->multiple()
                    ->maxWidth(300)
                    ->reorderable()
                    ->appendFiles()
                    ->minFiles(1)
                    ->panelLayout('grid'),

                Textarea::make('description')
                    ->label('Краткое описание')
                    ->autosize(),

                RichEditor::make('content')
                    ->label('Содержимое страницы')
                    ->required()
                    ->toolbarButtons([
                        'blockquote',
                        'bold',
                        'bulletList',
                        'codeBlock',
                        'h1',  // Добавляем H1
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
                    ->schema([
                        TextInput::make('seo_title')
                            ->label('SEO заголовок')
                            ->required(),
                        Textarea::make('seo_description')
                            ->label('SEO описание')
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('images')
                    ->label('Изображение')
                    ->width(120)
                    ->height(120)
                    ->stacked()
                    ->limit(1)
                    ->limitedRemainingText()
                    ->square(),
                    
                TextColumn::make('title')
                    ->label('Название'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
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
