<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeftMessageResource\Pages;
use App\Filament\Resources\LeftMessageResource\RelationManagers;
use App\Models\LeftMessage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LeftMessageResource extends Resource
{
    protected static ?string $model = LeftMessage::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left';

    protected static ?string $label = 'Сообщения';
    protected static ?string $modelLabel = 'Сообщения';
    protected static ?string $navigationLabel = 'Сообщения';
    protected static ?string $pluralLabel = 'Сообщения';
    protected static ?string $pluralModelLabel = 'Сообщения';

    protected static ?string $navigationGroup = 'Запросы с сайта';

    public static function getNavigationBadge(): ?string
    {
        if ($countNew = static::getModel()::where('status', '=', 'Новая заявка')->count()) {
            return $countNew;
        }else{
            return null;
        }
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make("created_at")
                    ->label('Дата'),

                TextColumn::make("name")
                    ->label('Имя'),

                TextColumn::make("phone")
                    ->label('Телефон'),

                TextColumn::make("message")
                    ->label('Сообщение')
                    ->wrap(),

                SelectColumn::make("status")
                    ->label('Статус')
                    ->options([
                        'Новая заявка' => 'Новая заявка', 
                        'Обработана' => 'Обработана',
                    ])
                    ->selectablePlaceholder(false)
                    ->afterStateUpdated(function ($record, $state) {
                        $record->status = $state;
                        $record->save();
                    })
            ])
            ->filters([
                //
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
            ])
            ->defaultSort('id', 'desc')
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListLeftMessages::route('/'),
            // 'create' => Pages\CreateLeftMessage::route('/create'),
            // 'edit' => Pages\EditLeftMessage::route('/{record}/edit'),
        ];
    }
}
