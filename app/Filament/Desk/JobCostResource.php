<?php

namespace App\Filament\Desk;

use App\Filament\Desk\JobCostResource\Pages;
use App\Models\JobCost;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class JobCostResource extends Resource
{
    protected static ?string $model = JobCost::class;

    protected static ?string $navigationIcon = 'heroicon-o-calculator';

    protected static ?string $navigationLabel = 'Job cost';

    protected static ?string $modelLabel = 'Job Costing';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('job')->label('Job')->required()->maxLength(180),
                Forms\Components\TextInput::make('labor')->label('Labor')->numeric(),
                Forms\Components\TextInput::make('materials')->label('Materials')->numeric(),
                Forms\Components\TextInput::make('quoted')->label('Quoted')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('job')->label('Job')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('labor')->label('Labor')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('materials')->label('Materials')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('quoted')->label('Quoted')->searchable()->sortable(),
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
