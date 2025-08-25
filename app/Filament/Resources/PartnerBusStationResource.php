<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PartnerBusStationResource\Pages;
use App\Filament\Resources\PartnerBusStationResource\RelationManagers;
use App\Models\PartnerBusStation;
use Filament\Forms;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PartnerBusStationResource extends Resource
{
    protected static ?string $model = PartnerBusStation::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
    protected static ?string $label = 'Автовокзалы партнеры';
    protected static ?string $modelLabel = 'Автовокзалы партнеры';
    protected static ?string $navigationLabel = 'Автовокзалы партнеры';
    protected static ?string $pluralLabel = 'Автовокзалы партнеры';
    protected static ?string $pluralModelLabel = 'Автовокзалы партнеры';

    public static function form(Form $form): Form
    {
        return $form
            ->columns(1)
            ->schema([
                TextInput::make('title')
                    ->label('Автовокзал партнер')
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
                    ->label('Содержимое страницы')
                    ->required(),
                
                Section::make('SEO')
                    // ->description('Prevent abuse by limiting the number of requests per period')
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
                    ->label('Автовокзал партнер'),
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
            'index' => Pages\ListPartnerBusStations::route('/'),
            'create' => Pages\CreatePartnerBusStation::route('/create'),
            'edit' => Pages\EditPartnerBusStation::route('/{record}/edit'),
        ];
    }
}
