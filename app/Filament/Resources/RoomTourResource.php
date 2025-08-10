<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoomTourResource\Pages;
use App\Models\RoomTour;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RoomTourResource extends Resource
{
    protected static ?string $model = RoomTour::class;

    protected static ?string $navigationIcon = 'heroicon-o-camera'; // Ikon bisa diganti
    protected static ?string $navigationGroup = 'Virtual Tours';
    protected static ?string $navigationLabel = 'Room Tours';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Title')
                    ->required()
                    ->maxLength(100),

                Forms\Components\FileUpload::make('image_detail')
                    ->label('Image Detail')
                    ->image()
                    ->directory('room_tours/details') // Folder penyimpanan
                    ->maxSize(10000) // 2MB
                    ->required(),

                Forms\Components\FileUpload::make('image_cover')
                    ->label('Image Cover')
                    ->image()
                    ->directory('room_tours/covers') // Folder penyimpanan
                    ->maxSize(10000) // 2MB
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\ImageColumn::make('image_detail')
                    ->label('Detail Image'),

                Tables\Columns\ImageColumn::make('image_cover')
                    ->label('Cover Image'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                // Bisa ditambahkan filter nanti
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

    public static function getRelations(): array
    {
        return [
            // Kalau nanti ada relasi bisa ditambahkan di sini
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRoomTours::route('/'),
            'create' => Pages\CreateRoomTour::route('/create'),
            'edit' => Pages\EditRoomTour::route('/{record}/edit'),
        ];
    }
}
