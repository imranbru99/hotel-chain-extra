<?php

namespace App\Filament\Books;

use App\Filament\Books\HotelChainExtraRecordResource\Pages;
use App\Models\HotelChainExtraRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HotelChainExtraRecordResource extends Resource
{
    protected static ?string $model = HotelChainExtraRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Hotel Chain Extra';

    protected static ?string $modelLabel = 'Hotel Chain Extra';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('folio_no')->label('Folio')->required()->maxLength(180),
                Forms\Components\TextInput::make('room_code')->label('Room')->required()->maxLength(180),
                Forms\Components\TextInput::make('room_rate')->label('Rate')->numeric(),
                Forms\Components\TextInput::make('qty_done')->label('Quantity')->numeric(),
                Forms\Components\Select::make('priority_band')->label('Priority')->options(['low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'])->required(),
                Forms\Components\DateTimePicker::make('window_start')->label('Window start'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('folio_no')->label('Folio')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('room_code')->label('Room')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('room_rate')->label('Rate')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('qty_done')->label('Quantity')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('priority_band')->label('Priority')->badge()->searchable(),
                Tables\Columns\TextColumn::make('window_start')->label('Window start')->date()->sortable(),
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
