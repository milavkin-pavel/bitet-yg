<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\Pages\ManageUserTickets;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Filament\Resources\UserResource\RelationManagers\TicketsRelationManager;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Enums\MaxWidth;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Guava\FilamentNestedResources\Ancestor;
use Guava\FilamentNestedResources\Concerns\NestedResource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    use NestedResource;

    protected static ?string $model = User::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?int $navigationSort = -10;

    protected static ?string $label = 'Пассажиры';
    protected static ?string $modelLabel = 'Пассажиры';
    protected static ?string $navigationLabel = 'Пассажиры';
    protected static ?string $pluralLabel = 'Пассажиры';
    protected static ?string $pluralModelLabel = 'Пассажиры';

    public static function getBreadcrumbRecordLabel(Model $record)
    {
        return $record->name;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->columns(1)
            ->schema([
                TextInput::make('name')
                    ->label('ФИО'),
                TextInput::make('email')
                    ->disabled()
                    ->label('Email'),

                Select::make('canBuyTickets')
                    ->label('Может покупать билеты?')
                    ->selectablePlaceholder(false)
                    ->options([
                        'Да' => 'Да',
                        'Нет' => 'Нет',
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->label('ФИО'),
                TextColumn::make('email')
                    ->searchable()
                    ->label('Email'),
                TextColumn::make('created_at')
                    ->sortable()
                    ->label('Дата'),

                TextColumn::make('canBuyTickets')
                    ->label('Может купить билет?')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Да' => 'gray',
                        'Нет' => 'danger',
                    })

            ])
            // ->recordClasses(fn (Model $record) => match ($record->canBuyTickets) {
            //     'draft' => 'opacity-30',
            //     'Да' => 'border-s-2 border-orange-600 dark:border-orange-300 2',
            //     'Нет' => 'border-s-2 border-green-600 dark:border-green-300',
            //     default => null,
            // })
            ->filters([
                SelectFilter::make('canBuyTickets')
                    ->label('Может купить билет?')
                    ->options([
                        'Да' => 'Да',
                        'Нет' => 'Нет',
                    ])
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    // ->modal()
                    // ->modalWidth(MaxWidth::SevenExtraLarge)
                    ->label('Смотреть'),
            ])
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ])
            ->defaultPaginationPageOption(50)
            ->defaultSort('id', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            TicketsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),

        ];
    }

    public static function getAncestor(): ?Ancestor
    {
        return null;
    }

}
