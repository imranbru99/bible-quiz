<?php

namespace App\Filament\Desk;

use App\Filament\Desk\QuizCardResource\Pages;
use App\Models\QuizCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QuizCardResource extends Resource
{
    protected static ?string $model = QuizCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Quiz';

    protected static ?string $modelLabel = 'Bible Quiz';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('question_text')->label('Question')->required()->maxLength(180),
                Forms\Components\TextInput::make('answer_verse')->label('Answer verse')->required()->maxLength(180),
                Forms\Components\Select::make('age_band')->label('Age')->options(['children' => 'Children', 'youth' => 'Youth', 'adults' => 'Adults'])->required(),
                Forms\Components\TextInput::make('points')->label('Points')->numeric(),
                Forms\Components\Toggle::make('reviewed')->label('Teacher reviewed'),
                Forms\Components\TextInput::make('book_name')->label('Book')->required()->maxLength(180),
                Forms\Components\Textarea::make('explanation')->label('Explanation')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('question_text')->label('Question')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('answer_verse')->label('Answer verse')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('age_band')->label('Age')->badge()->searchable(),
                Tables\Columns\TextColumn::make('points')->label('Points')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('reviewed')->label('Teacher reviewed')->boolean(),
                Tables\Columns\TextColumn::make('book_name')->label('Book')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('explanation')->label('Explanation')->limit(40)->toggleable(),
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
