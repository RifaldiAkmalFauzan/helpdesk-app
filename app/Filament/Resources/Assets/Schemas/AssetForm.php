<?php

namespace App\Filament\Resources\Assets\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class AssetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Aset')
                    ->description('Silakan isi detail data aset di bawah ini.')
                    ->columnSpanFull()
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                TextInput::make('asset_tag')
                                    ->label('Nomor Tag Aset')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->columnSpan(1),
                                TextInput::make('name')
                                    ->label('Nama Aset')
                                    ->required()
                                    ->columnSpan(2),
                                Select::make('type')
                                    ->label('Tipe Aset')
                                    ->options([
                                        'Laptop' => 'Laptop',
                                        'PC Desktop' => 'PC Desktop',
                                        'Monitor' => 'Monitor',
                                        'Printer' => 'Printer',
                                        'Scanner' => 'Scanner',
                                        'Smartphone' => 'Smartphone',
                                        'Tablet' => 'Tablet',
                                        'Router/Switch' => 'Router/Switch',
                                        'UPS' => 'UPS',
                                        'Lainnya' => 'Lainnya',
                                    ])
                                    ->searchable()
                                    ->required()
                                    ->columnSpan(1),
                            ]),

                        Grid::make(3)
                            ->schema([
                                TextInput::make('brand')
                                    ->label('Merk')
                                    ->placeholder('Dell, HP, dll'),
                                TextInput::make('model')
                                    ->label('Model')
                                    ->placeholder('Latitude 5420'),
                                TextInput::make('serial_number')
                                    ->label('Serial Number (S/N)')
                                    ->unique(ignoreRecord: true),
                            ]),

                        Grid::make(2)
                            ->schema([
                                Select::make('status')
                                    ->label('Status')
                                    ->options([
                                        'Available' => 'Tersedia',
                                        'Assigned' => 'Dipakai User',
                                        'Under Repair' => 'Sedang Diperbaiki',
                                        'Broken' => 'Rusak/Afkir',
                                        'Lost' => 'Hilang',
                                    ])
                                    ->default('Available')
                                    ->required(),
                                Select::make('user_id')
                                    ->label('Penanggung Jawab / User')
                                    ->relationship('user', 'name')
                                    ->searchable()
                                    ->preload(),
                            ]),

                        Grid::make(3)
                            ->schema([
                                TextInput::make('location')
                                    ->label('Lokasi Fisik')
                                    ->placeholder('Gedung Pusat, Lt 2'),
                                DatePicker::make('purchase_date')
                                    ->label('Tanggal Pembelian'),
                                DatePicker::make('warranty_expiry')
                                    ->label('Habis Masa Garansi'),
                            ]),

                        Textarea::make('specifications')
                            ->label('Spesifikasi Lengkap')
                            ->placeholder('Core i7, RAM 16GB, SSD 512GB, dll')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
