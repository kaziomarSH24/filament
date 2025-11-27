<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\Products\Schemas\ProductForm;
use App\Filament\Resources\Products\Tables\ProductsTable;

use App\Models\Product;
use BackedEnum;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $recordTitleAttribute = 'name';
    protected static int $globalSearchResultsLimit = 5;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ShoppingCart;
    protected static \UnitEnum|string|null $navigationGroup = 'Shop Management';
    public static function form(Schema $schema): Schema
    {
        return ProductForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([ // v4 এ schema([...]) এর বদলে components([...]) হতে পারে
                Section::make('Product Details')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                ImageEntry::make('image')
                                    ->hiddenLabel()
                                    ->circular(),

                                Grid::make(1)
                                    ->schema([
                                        TextEntry::make('name')
                                            ->weight('bold'),

                                        TextEntry::make('price')
                                            ->money('USD')
                                            ->color('success'),

                                        TextEntry::make('category.name')
                                            ->badge(),
                                    ])
                            ])
                    ])
            ]);
    }
}
