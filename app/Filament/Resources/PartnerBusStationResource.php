<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PartnerBusStationResource\Pages;
use App\Filament\Resources\PartnerBusStationResource\RelationManagers;
use App\Models\PartnerBusStation;
use Filament\Forms;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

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

                RichEditor::make('content')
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
                    ->label('Содержимое страницы')
                    ->required(),
                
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
            ->modifyQueryUsing(fn ($query) => $query->withFirstImage())
            ->columns([
                Tables\Columns\ImageColumn::make('first_image_path')
                    ->label('Изображение')
                    ->width(120)
                    ->height(120)
                    ->square()
                    ->defaultImageUrl(asset('images/placeholder-bus-station.png')),

                Tables\Columns\TextColumn::make('title')
                    ->label('Автовокзал партнер')
                    ->searchable(),

                Tables\Columns\TextColumn::make('images_count')
                    ->label('Изображений')
                    ->counts('images')
                    ->badge(),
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
            ])
            ->defaultSort('id', 'desc');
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
            'index' => Pages\ListPartnerBusStations::route('/'),
            'create' => Pages\CreatePartnerBusStation::route('/create'),
            'edit' => Pages\EditPartnerBusStation::route('/{record}/edit'),
        ];
    }
}