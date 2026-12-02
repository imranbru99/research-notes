<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ResearchNoteResource\Pages;
use App\Models\ResearchNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ResearchNoteResource extends Resource
{
    protected static ?string $model = ResearchNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-magnifying-glass';

    protected static ?string $navigationLabel = 'Research';

    protected static ?string $modelLabel = 'Research Notes';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('claim')->label('Claim')->required()->maxLength(180),
                Forms\Components\TextInput::make('source')->label('Source')->required()->maxLength(180),
                Forms\Components\Textarea::make('quote')->label('Quote')->rows(4)->columnSpanFull(),
                Forms\Components\Toggle::make('checked')->label('Checked'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('claim')->label('Claim')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('source')->label('Source')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('quote')->label('Quote')->limit(40)->toggleable(),
                Tables\Columns\IconColumn::make('checked')->label('Checked')->boolean(),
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
