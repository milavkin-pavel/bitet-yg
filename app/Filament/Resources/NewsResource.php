<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsResource\Pages;
use App\Filament\Resources\NewsResource\RelationManagers;
use App\Models\News;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class NewsResource extends Resource
{
    protected static ?string $model = News::class;
    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $label = 'Новости';
    protected static ?string $modelLabel = 'Новости';
    protected static ?string $navigationLabel = 'Новости';
    protected static ?string $pluralLabel = 'Новости';
    protected static ?string $pluralModelLabel = 'Новости';

    public static function form(Form $form): Form
    {
        return $form
            ->columns(1)
            ->schema([

                TextInput::make('title')
                    ->label('Название')
                    ->required(),
                DatePicker::make('news_date')
                    ->label('Дата')
                    ->required()
                    ->default(date('d.m.Y')),

                RichEditor::make('content')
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
                Tables\Columns\TextColumn::make('title')
                    ->label('Название'),
                
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListNews::route('/'),
            'create' => Pages\CreateNews::route('/create'),
            'edit' => Pages\EditNews::route('/{record}/edit'),
        ];
    }
}
