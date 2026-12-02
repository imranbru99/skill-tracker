<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SkillMarkResource\Pages;
use App\Models\SkillMark;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SkillMarkResource extends Resource
{
    protected static ?string $model = SkillMark::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Skills';

    protected static ?string $modelLabel = 'Skill Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('skill')->label('Skill')->required()->maxLength(180),
                Forms\Components\Select::make('level')->label('Level')->options(['new' => 'New', 'shaky' => 'Shaky', 'steady' => 'Steady', 'fluent' => 'Fluent'])->required(),
                Forms\Components\DatePicker::make('practiced_on')->label('Last practice'),
                Forms\Components\TextInput::make('next_drill')->label('Next drill')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('skill')->label('Skill')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('level')->label('Level')->badge()->searchable(),
                Tables\Columns\TextColumn::make('practiced_on')->label('Last practice')->date()->sortable(),
                Tables\Columns\TextColumn::make('next_drill')->label('Next drill')->searchable()->sortable(),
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
