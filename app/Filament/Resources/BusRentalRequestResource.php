<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BusRentalRequestResource\Pages;
use App\Filament\Resources\BusRentalRequestResource\RelationManagers;
use App\Models\BusRentalRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BusRentalRequestResource extends Resource
{
    protected static ?string $model = BusRentalRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    protected static ?string $label = 'Аренда автобуса';
    protected static ?string $modelLabel = 'Аренда автобуса';
    protected static ?string $navigationLabel = 'Аренда автобуса';
    protected static ?string $pluralLabel = 'Аренда автобуса';
    protected static ?string $pluralModelLabel = 'Аренда автобуса';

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
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ])
            // ->recordClasses(fn (Model $record) => match ($record->status) {
            //     'Новая заявка' => 'bg-blue-500',
            //     default => null,
            // })
            ->defaultSort('id', 'desc');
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
            'index' => Pages\ListBusRentalRequests::route('/'),
            // 'create' => Pages\CreateBusRentalRequest::route('/create'),
            // 'edit' => Pages\EditBusRentalRequest::route('/{record}/edit'),
        ];
    }
}
