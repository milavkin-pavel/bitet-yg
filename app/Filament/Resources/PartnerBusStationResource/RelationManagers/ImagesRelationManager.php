<?php

namespace App\Filament\Resources\PartnerBusStationResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ImagesRelationManager extends RelationManager
{
    protected static string $relationship = 'images';
    protected static ?string $title = 'Изображения';
    protected static ?string $label = 'Изображение';
    protected static ?string $pluralLabel = 'Изображения';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('path')
                    ->label('Изображение автовокзала')
                    ->required()
                    ->image()
                    ->disk('public')
                    ->directory('partner-bus-stations')
                    ->visibility('public')
                    ->columnSpanFull(),

                Forms\Components\TextInput::make('alt')
                    ->label('Alt текст')
                    ->required()
                    ->placeholder('Описание автовокзала для SEO')
                    ->maxLength(255),

                Forms\Components\TextInput::make('title')
                    ->label('Title изображения')
                    ->placeholder('Заголовок изображения при наведении')
                    ->maxLength(255),

                Forms\Components\TextInput::make('order')
                    ->label('Порядок')
                    ->numeric()
                    ->default(0)
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('alt')
            ->columns([
                Tables\Columns\ImageColumn::make('path')
                    ->label('Изображение')
                    ->disk('public')
                    ->width(100)
                    ->height(100)
                    ->square(),

                Tables\Columns\TextColumn::make('alt')
                    ->label('Alt текст')
                    ->searchable()
                    ->limit(50),

                Tables\Columns\TextColumn::make('title')
                    ->label('Title')
                    ->limit(50)
                    ->toggleable(),

                Tables\Columns\TextColumn::make('order')
                    ->label('Порядок')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Добавить изображение'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->reorderable('order')
            ->defaultSort('order');
    }
}