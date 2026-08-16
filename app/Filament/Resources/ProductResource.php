<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Support\RawJs;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        // Section 1: Informasi Dasar
                        Forms\Components\Section::make('Informasi Dasar Produk')
                            ->description('Nama, kategori, ketersediaan stok, dan status produk')
                            ->schema([
                                Forms\Components\Grid::make(2)
                                    ->schema([
                                        Forms\Components\Select::make('category_id')
                                            ->relationship('category', 'name')
                                            ->label('Kategori Produk')
                                            ->required(),
                                        Forms\Components\TextInput::make('name')
                                            ->label('Nama Produk')
                                            ->required()
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn ($set, $state) => $set('slug', \Illuminate\Support\Str::slug($state))),
                                        Forms\Components\TextInput::make('slug')
                                            ->label('Slug URL')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true),
                                        Forms\Components\TextInput::make('stock')
                                            ->label('Stok Produk')
                                            ->numeric()
                                            ->minValue(0)
                                            ->default(0)
                                            ->required()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function ($set, $state) {
                                                $val = (int) $state;
                                                if ($val <= 0) {
                                                    $set('status', 'SOLD OUT');
                                                } else {
                                                    $set('status', 'AVAILABLE');
                                                }
                                            }),
                                        Forms\Components\Select::make('status')
                                            ->label('Status Ketersediaan')
                                            ->options([
                                                'AVAILABLE' => 'AVAILABLE (Tersedia)',
                                                'SOLD OUT' => 'SOLD OUT (Habis)',
                                            ])
                                            ->default('AVAILABLE')
                                            ->required(),
                                        Forms\Components\Toggle::make('is_best_seller')
                                            ->label('Tandai sebagai Best Seller (Tampil di Beranda)')
                                            ->default(false)
                                            ->inline(false),
                                    ]),
                            ]),

                        // Section 2: Profil Kopi (01 / Coffee Profile)
                        Forms\Components\Section::make('☕ Profil & Karakteristik Kopi (01 / Coffee Profile)')
                            ->description('Spesifikasi roastery yang tampil pada accordion profil kopi di halaman produk')
                            ->schema([
                                Forms\Components\Grid::make(2)
                                    ->schema([
                                        Forms\Components\Select::make('bean_type')
                                            ->label('Varietas / Jenis Biji (Bean Variety)')
                                            ->options([
                                                'Arabika' => 'Arabika',
                                                'Robusta' => 'Robusta',
                                                'Liberika' => 'Liberika',
                                                'Excelsa' => 'Excelsa',
                                                'Signature Blend' => 'Signature Blend',
                                            ])
                                            ->searchable()
                                            ->createOptionForm([
                                                Forms\Components\TextInput::make('custom_bean_type')
                                                    ->label('Tulis Jenis Biji Baru')
                                                    ->required(),
                                            ])
                                            ->createOptionUsing(fn (array $data): string => $data['custom_bean_type'])
                                            ->placeholder('Pilih / Cari Jenis Biji'),

                                        Forms\Components\Select::make('roast_level')
                                            ->label('Tingkat Roasting (Roast Level)')
                                            ->options([
                                                'Light' => 'Light',
                                                'Medium-Light' => 'Medium-Light',
                                                'Medium' => 'Medium',
                                                'Medium-Dark' => 'Medium-Dark',
                                                'Dark' => 'Dark',
                                                'Omni Roast' => 'Omni Roast',
                                            ])
                                            ->searchable()
                                            ->createOptionForm([
                                                Forms\Components\TextInput::make('custom_roast')
                                                    ->label('Roast Level Baru (Custom)')
                                                    ->required(),
                                            ])
                                            ->createOptionUsing(fn (array $data): string => $data['custom_roast'])
                                            ->placeholder('Pilih / Cari Roast Level'),

                                        Forms\Components\TextInput::make('altitude')
                                            ->label('Ketinggian Tanam (Altitude)')
                                            ->placeholder('Contoh: 600 - 850 MASL atau 1400 - 1700 MASL')
                                            ->maxLength(100),

                                        Forms\Components\TextInput::make('region')
                                            ->label('Wilayah Asal (Region)')
                                            ->placeholder('Contoh: Dampit, Jawa Timur atau Kerinci, Jambi')
                                            ->maxLength(150),

                                        Forms\Components\Select::make('process')
                                            ->label('Proses Pascapanen (Process)')
                                            ->options([
                                                'Natural' => 'Natural',
                                                'Fully Washed' => 'Fully Washed',
                                                'Washed' => 'Washed',
                                                'Honey' => 'Honey',
                                                'Yellow Honey' => 'Yellow Honey',
                                                'Red Honey' => 'Red Honey',
                                                'Black Honey' => 'Black Honey',
                                                'Anaerobic Natural' => 'Anaerobic Natural',
                                                'Anaerobic Washed' => 'Anaerobic Washed',
                                                'Extended Fermentation' => 'Extended Fermentation',
                                                'Wet Hulled (Giling Basah)' => 'Wet Hulled (Giling Basah)',
                                            ])
                                            ->searchable()
                                            ->createOptionForm([
                                                Forms\Components\TextInput::make('custom_process')
                                                    ->label('Tulis Proses Baru')
                                                    ->required(),
                                            ])
                                            ->createOptionUsing(fn (array $data): string => $data['custom_process'])
                                            ->placeholder('Pilih / Tulis Proses'),

                                        Forms\Components\TextInput::make('varietal')
                                            ->label('Varietal Tanaman (Varietal)')
                                            ->placeholder('Contoh: Mix, Typica, Bourbon, Ateng Super, Kartika')
                                            ->maxLength(150),
                                    ]),
                            ]),

                        // Section 3: Catatan Rasa & Deskripsi
                        Forms\Components\Section::make('🍒 Catatan & Profil Rasa (Sensory & Tasting Notes)')
                            ->description('Catatan rasa singkat dan narasi profil rasa mendalam')
                            ->schema([
                                Forms\Components\TextInput::make('sensory_notes')
                                    ->label('Catatan Rasa Utama (Sensory Notes)')
                                    ->placeholder('Contoh: Dark Chocolate, Brown Sugar, Nutty')
                                    ->maxLength(255),
                                Forms\Components\Textarea::make('description')
                                    ->label('Profil & Narasi Rasa Lengkap (Tasting Note Profile)')
                                    ->placeholder('Tuliskan deskripsi mendalam mengenai pengalaman seduh, aroma, keasaman, dan kelembutan rasa kopi ini...')
                                    ->rows(4)
                                    ->maxLength(2000),
                            ]),

                        // Section 4: Foto Produk
                        Forms\Components\Section::make('📸 Foto & Galeri Produk')
                            ->description('Foto kemasan produk dan tampilan sisi lain')
                            ->schema([
                                Forms\Components\FileUpload::make('image_path')
                                    ->image()
                                    ->imageEditor()
                                    ->disk('public')
                                    ->directory('images/products')
                                    ->visibility('public')
                                    ->label('Foto Utama Produk (Product Image)')
                                    ->maxSize(10240)
                                    ->columnSpanFull()
                                    ->nullable(),
                                Forms\Components\Repeater::make('images')
                                    ->relationship('images')
                                    ->schema([
                                        Forms\Components\FileUpload::make('image_path')
                                            ->image()
                                            ->directory('images/products/gallery')
                                            ->label('Foto Sisi Lain')
                                            ->maxSize(10240)
                                            ->nullable(),
                                        Forms\Components\TextInput::make('sort_order')
                                            ->numeric()
                                            ->default(0)
                                            ->required()
                                            ->label('Urutan'),
                                    ])
                                    ->grid(3)
                                    ->label('Galeri Foto Tambahan (Tampilan Sisi Lain)')
                                    ->default([]),
                            ]),
                    ])->columnSpan(2),

                // Column 2: Sizes & Pricing
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('📦 Packaging Varian Size & Price')
                            ->description('Daftar ukuran kemasan dan harga per varian')
                            ->schema([
                                Forms\Components\Repeater::make('sizes')
                                    ->schema([
                                        Forms\Components\TextInput::make('size')
                                            ->required()
                                            ->placeholder('e.g. 100gr, 500gr, 1kg')
                                            ->helperText('Contoh: 100gr, 200gr, 250gr, 500gr, 1kg'),
                                        Forms\Components\TextInput::make('price')
                                            ->prefix('Rp')
                                            ->placeholder('150.000')
                                            ->mask(RawJs::make('$money($input, \',\', \'.\', 0)'))
                                            ->formatStateUsing(function ($state) {
                                                if (blank($state)) return '';
                                                $val = (float) str_replace(['.', ','], '', (string) $state);
                                                if ($val > 0 && $val < 1000) {
                                                    $val *= 1000;
                                                }
                                                return (int) $val;
                                            })
                                            ->dehydrateStateUsing(function ($state) {
                                                if (blank($state)) return 0;
                                                $clean = str_replace(['.', ','], '', (string) $state);
                                                return (float) $clean;
                                            })
                                            ->required(),
                                    ])
                                    ->default([
                                        ['size' => '100gr', 'price' => 0]
                                    ])
                                    ->columns(2)
                                    ->label('Daftar Varian'),
                            ]),
                    ])->columnSpan(1)
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_path')
                    ->label('Image'),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('category.name')
                    ->sortable(),
                Tables\Columns\TextColumn::make('price')
                    ->numeric(decimalPlaces: 0, decimalSeparator: ',', thousandsSeparator: '.')
                    ->prefix('Rp ')
                    ->sortable(),
                Tables\Columns\TextColumn::make('stock')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'AVAILABLE' => 'success',
                        'SOLD OUT' => 'danger',
                        default => 'neutral'
                    })
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_best_seller')
                    ->boolean()
                    ->label('Best Seller')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->relationship('category', 'name'),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'AVAILABLE' => 'AVAILABLE',
                        'SOLD OUT' => 'SOLD OUT',
                    ])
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
            //
        ];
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
