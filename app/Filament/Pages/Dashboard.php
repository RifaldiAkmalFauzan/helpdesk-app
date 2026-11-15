<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use App\Filament\Resources\Tickets\TicketResource;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;
    
    public function mount()
    {
        if (auth()->user()?->role !== \App\Enums\UserRole::Admin) {
            return redirect(TicketResource::getUrl());
        }
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->role === \App\Enums\UserRole::Admin;
    }

    public function filtersForm(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return $schema
            ->schema([
                Section::make()
                    ->columnSpanFull()
                    ->schema([
                        DatePicker::make('startDate')
                            ->label('Dari Tanggal'),
                        DatePicker::make('endDate')
                            ->label('Sampai Tanggal'),
                        \Filament\Forms\Components\Select::make('department')
                            ->label('Departemen')
                            ->options([
                                'IT' => 'IT',
                                'GA' => 'GA',
                            ])
                            ->placeholder('Semua Departemen'),
                    ])
                    ->columns(3),
            ]);
    }
}
