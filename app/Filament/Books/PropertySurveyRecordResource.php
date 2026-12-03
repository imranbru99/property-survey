<?php

namespace App\Filament\Books;

use App\Filament\Books\PropertySurveyRecordResource\Pages;
use App\Models\PropertySurveyRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PropertySurveyRecordResource extends Resource
{
    protected static ?string $model = PropertySurveyRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Property Survey';

    protected static ?string $modelLabel = 'Property Survey';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('property_code')->label('Property code')->required()->maxLength(180),
                Forms\Components\TextInput::make('address_line')->label('Address')->required()->maxLength(180),
                Forms\Components\DatePicker::make('available_on')->label('Available'),
                Forms\Components\Toggle::make('keys_ready')->label('Keys ready'),
                Forms\Components\Textarea::make('listing_note')->label('Listing note')->rows(4)->columnSpanFull(),
                Forms\Components\Textarea::make('condition_note')->label('Condition')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('property_code')->label('Property code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('address_line')->label('Address')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('available_on')->label('Available')->date()->sortable(),
                Tables\Columns\IconColumn::make('keys_ready')->label('Keys ready')->boolean(),
                Tables\Columns\TextColumn::make('listing_note')->label('Listing note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('condition_note')->label('Condition')->limit(40)->toggleable(),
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
