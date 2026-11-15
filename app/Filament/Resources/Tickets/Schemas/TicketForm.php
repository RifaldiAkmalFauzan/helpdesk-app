<?php

namespace App\Filament\Resources\Tickets\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Hidden;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class TicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Permintaan Perbaikan')
                    ->description('Silakan lengkapi detail keluhan atau permintaan Anda di bawah ini.')
                    ->columnSpanFull()
                    ->schema([
                        Select::make('department')
                            ->label('Ditujukan Ke')
                            ->options([
                                'IT' => 'IT (Information Technology)',
                                'GA' => 'GA (General Affairs)',
                            ])
                            ->required()
                            ->default('IT')
                            ->live()
                            ->columnSpanFull(),
                        Grid::make(4)
                            ->schema([
                                TextInput::make('user_name')
                                    ->label('Nama Pelapor')
                                    ->default(fn () => auth()->user()?->name)
                                    ->disabled()
                                    ->dehydrated(false),
                                DatePicker::make('request_date')
                                    ->label('Tanggal Request')
                                    ->default(now())
                                    ->disabled()
                                    ->dehydrated(),
                                Select::make('priority')
                                    ->label('Prioritas')
                                    ->options([
                                        'Low' => 'Low',
                                        'Medium' => 'Medium',
                                        'High' => 'High',
                                        'Urgent' => 'Urgent',
                                    ])
                                    ->required()
                                    ->default('Medium'),
                                TextInput::make('phone_number')
                                    ->label('No HP / WhatsApp')
                                    ->tel()
                                    ->placeholder('0812xxxx')
                                    ->required(),
                            ]),

                        Grid::make(2)
                            ->schema([
                                Select::make('category')
                                    ->label('Kategori')
                                    ->options([
                                        'Hardware' => 'Hardware',
                                        'Software' => 'Software',
                                    ])
                                    ->required()
                                    ->live()
                                    ->visible(fn ($get) => $get('department') === 'IT'),
                                Select::make('asset_id')
                                    ->label('Pilih Aset')
                                    ->relationship('asset', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->visible(fn ($get) => $get('department') === 'IT' && $get('category') === 'Hardware'),
                            ])
                            ->visible(fn ($get) => $get('department') === 'IT'),

                        TextInput::make('title')
                            ->label('Area Kerja / Lokasi')
                            ->required()
                            ->placeholder('Contoh: Ruang HRD, Lantai 2, Kantor Cabang'),

                        Textarea::make('description')
                            ->label('Yang Di Kerjakan')
                            ->placeholder('Jelaskan detail masalah atau permintaan Anda...')
                            ->required()
                            ->rows(4),
                    ]),

                Hidden::make('user_id')
                    ->default(fn () => auth()->id())
                    ->required(),
                
                Hidden::make('status')
                    ->default('Open'),
            ]);
    }
}
