<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;


class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationLabel = 'Produk';
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationGroup = 'Manajemen Toko';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama_produk')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('harga')
                ->numeric()
                ->required(),

            Forms\Components\TextInput::make('stok')
                ->numeric()
                ->required(),

            Forms\Components\TextInput::make('kategori')
                ->required(),

            Forms\Components\Textarea::make('deskripsi')
                ->columnSpanFull(),

             FileUpload::make('gambar')
            ->label('Gambar Produk')
            ->image()
            ->imageEditor()
            ->directory('produk')
            ->disk('public')
            ->maxSize(2048)
            ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                ImageColumn::make('gambar')
                ->label('Gambar')
                ->disk('public')
                ->height(60)
                ->circular(),

                Tables\Columns\TextColumn::make('nama_produk')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('harga')
                    ->money('IDR'),

                Tables\Columns\TextColumn::make('stok')
                    ->badge()
                    ->color(fn ($state) => $state < 5 ? 'danger' : 'success'),

                Tables\Columns\TextColumn::make('kategori'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
