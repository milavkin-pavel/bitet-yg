<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TicketResource\Pages;
use App\Filament\Resources\TicketResource\RelationManagers;
use App\Models\Ticket;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Livewire;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Enums\MaxWidth;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Guava\FilamentNestedResources\Ancestor;
use Guava\FilamentNestedResources\Concerns\NestedResource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TicketResource extends Resource
{
    use NestedResource;

    protected static ?string $model = Ticket::class;
    protected static ?string $navigationIcon = 'heroicon-o-ticket';
    protected static ?int $navigationSort = -11;

    protected static ?string $label = 'Билеты';
    protected static ?string $modelLabel = 'Билеты';
    protected static ?string $navigationLabel = 'Билеты';
    protected static ?string $pluralLabel = 'Билеты';
    protected static ?string $pluralModelLabel = 'Билеты';

    public static function getBreadcrumbRecordLabel(Model $record)
    {
        return $record->idVedomost;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->columns(1)
            ->schema([
                Livewire::make(\App\Livewire\Admin\Ticket::class),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('idVedomost')
                    ->searchable()
                    ->label('№ Билета'),
                TextColumn::make('user.name')
                    ->searchable()
                    ->sortable()
                    ->label('ФИО'),

                TextColumn::make('created_at')
                    ->sortable()
                    ->label('Дата'),

                TextColumn::make('price')
                    ->sortable()
                    ->alignment('end') // Выравнивание по правому краю
                    ->state(fn (Ticket $record) => $record->price * $record->getExtraChargeMultiFactor())
                    ->formatStateUsing(fn ($state) => number_format($state, 0, ' ', ' ') . ' ₽')
                    ->label('Стоимость'),

                TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->formatStateUsing(function ($state, $record) {
                        if ($state === 'Возвращен') {
                            $formattedAmount = number_format($record->totalReturn, 0, ' ', ' ');
                            return "Возвращено ($formattedAmount ₽)";
                        }
                        return $state;
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Черновик' => 'gray',
                        'Создан' => 'gray',
                        'Оплачен' => 'success',
                        'Возвращен' => 'danger',
                        'Отменен' => 'danger',
                    })

            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Статус')
                    ->options([
                        'Черновик' => 'Черновик',
                        'Создан' => 'Создан',
                        'Оплачен' => 'Оплачен',
                        'Возвращен' => 'Возвращен',
                        'Отменен' => 'Отменен',
                    ]),

                Filter::make('created_at')
                    ->form([
                        DatePicker::make('created_from')
                            ->label('Создан От'),
                        DatePicker::make('created_until')
                            ->label('Создан До'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $q) => $q->whereDate('created_at', '>=', $data['created_from'])
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $q) => $q->whereDate('created_at', '<=', $data['created_until'])
                            );
                    })
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->modal()
                    ->modalWidth(MaxWidth::SevenExtraLarge)
                    ->url(null)
                    ->modalSubmitAction(false)
                    ->modalCancelAction(false)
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTickets::route('/'),
            // 'create' => Pages\CreateTicket::route('/create'),
            // 'edit' => Pages\EditTicket::route('/{record}/edit'),
        ];
    }

    public static function getAncestor() : ?Ancestor
    {
        // Configure the ancestor (parent) relationship here
        return Ancestor::make(
            'tickets', // Relationship name
            'user', // Inverse relationship name
        );
    }

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

}
