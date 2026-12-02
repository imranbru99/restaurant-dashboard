<?php

namespace App\Filament\Books;

use App\Filament\Books\RestaurantDashboardPartyResource\Pages;
use App\Models\RestaurantDashboardParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RestaurantDashboardPartyResource extends Resource
{
    protected static ?string $model = RestaurantDashboardParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Restaurant Dashboard';

    protected static ?string $modelLabel = 'Accounts · Restaurant Dashboard';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('guest_name')->label('Guest')->required()->maxLength(180),
                Forms\Components\TextInput::make('favourite_dish')->label('Favourite dish')->required()->maxLength(180),
                Forms\Components\TextInput::make('cover_count')->label('Usual covers')->numeric(),
                Forms\Components\Textarea::make('guest_note')->label('Guest note')->rows(4)->columnSpanFull(),
                Forms\Components\Toggle::make('credit_ok')->label('Credit ok'),
                Forms\Components\DatePicker::make('renewal_on')->label('Renewal'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('guest_name')->label('Guest')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('favourite_dish')->label('Favourite dish')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cover_count')->label('Usual covers')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('guest_note')->label('Guest note')->limit(40)->toggleable(),
                Tables\Columns\IconColumn::make('credit_ok')->label('Credit ok')->boolean(),
                Tables\Columns\TextColumn::make('renewal_on')->label('Renewal')->date()->sortable(),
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
