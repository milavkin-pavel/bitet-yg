<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Enums\MaxWidth;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Guava\FilamentNestedResources\Concerns\NestedRelationManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Livewire;

class TicketsRelationManager extends RelationManager
{
    use NestedRelationManager;
    
    protected static string $relationship = 'tickets';
    protected static ?string $label = 'Билеты';
    protected static ?string $pluralLabel = 'Билеты';
    protected static ?string $modelLabel = 'Билеты';
    protected static ?string $pluralModelLabel = 'Билеты';
    protected static ?string $title = 'Билеты';

    public function form(Form $form): Form
    {
        return $form
            ->columns(1)
            ->schema([
                Livewire::make(\App\Livewire\Admin\Ticket::class),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('idVedomost')
            ->columns([
                Tables\Columns\TextColumn::make('idVedomost')
                    ->searchable()
                    ->label('№ Билета'),

                TextColumn::make('created_at')
                    ->sortable()
                    ->label('Дата'),

                TextColumn::make('price')
                    ->sortable()
                    ->alignment('end') // Выравнивание по правому краю
                    ->formatStateUsing(fn ($state) => number_format($state, 0, ' ', ' ') . ' ₽')
                    ->label('Стоимость'),

                TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->formatStateUsing(function ($state, $record) {
                        if ($state === 'Возвращен') {
                            $formattedAmount = number_format($record->totalReturn, 0, ' ', ' ');
                            return "Возвращено ($formattedAmount руб.)";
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
                //
            ])
            ->headerActions([
                // Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->modal()
                    ->modalWidth(MaxWidth::SevenExtraLarge)
                    ->url(null)
                    ->modalSubmitAction(false)
                    ->modalCancelAction(false)
                    ->label('Смотреть'),
                // Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ])
            ->defaultPaginationPageOption(25)
            ->defaultSort('id', 'desc');
    }
}
