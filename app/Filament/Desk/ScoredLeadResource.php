<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ScoredLeadResource\Pages;
use App\Models\ScoredLead;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ScoredLeadResource extends Resource
{
    protected static ?string $model = ScoredLead::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Scores';

    protected static ?string $modelLabel = 'Lead Scoring Simple';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('lead')->label('Lead')->required()->maxLength(180),
                Forms\Components\TextInput::make('score')->label('Score')->numeric(),
                Forms\Components\TextInput::make('reason')->label('Reason')->required()->maxLength(180),
                Forms\Components\Toggle::make('call_week')->label('Call this week'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('lead')->label('Lead')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('score')->label('Score')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('reason')->label('Reason')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('call_week')->label('Call this week')->boolean(),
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
