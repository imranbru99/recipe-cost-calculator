<?php

namespace App\Filament\Books;

use App\Filament\Books\RecipeCostCalculatorRecordResource\Pages;
use App\Models\RecipeCostCalculatorRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RecipeCostCalculatorRecordResource extends Resource
{
    protected static ?string $model = RecipeCostCalculatorRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Recipe Cost Calculator';

    protected static ?string $modelLabel = 'Recipe Cost Calculator';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('recipe_name')->label('Recipe')->required()->maxLength(180),
                Forms\Components\TextInput::make('portion_count')->label('Portions')->numeric(),
                Forms\Components\TextInput::make('food_cost')->label('Food cost')->numeric(),
                Forms\Components\DatePicker::make('tested_on')->label('Tested on'),
                Forms\Components\TextInput::make('ticket_no')->label('Ticket')->required()->maxLength(180),
                Forms\Components\Toggle::make('approved_flag')->label('Approved'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('recipe_name')->label('Recipe')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('portion_count')->label('Portions')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('food_cost')->label('Food cost')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('tested_on')->label('Tested on')->date()->sortable(),
                Tables\Columns\TextColumn::make('ticket_no')->label('Ticket')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('approved_flag')->label('Approved')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
