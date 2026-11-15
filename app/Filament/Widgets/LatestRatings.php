<?php

namespace App\Filament\Widgets;

use App\Models\Ticket;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Carbon;

class LatestRatings extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Ticket::whereNotNull('rating_kepuasan')
                    ->when($this->filters['startDate'] ?? null, fn ($query, $date) => $query->whereDate('updated_at', '>=', Carbon::parse($date)))
                    ->when($this->filters['endDate'] ?? null, fn ($query, $date) => $query->whereDate('updated_at', '<=', Carbon::parse($date)))
                    ->when($this->filters['department'] ?? null, fn ($query, $dept) => $query->where('department', $dept))
                    ->latest('updated_at')
            )
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID Tiket'),
                Tables\Columns\TextColumn::make('title')->label('Judul Tiket'),
                Tables\Columns\TextColumn::make('reporter.name')->label('Pelapor'),
                Tables\Columns\TextColumn::make('rating_kepuasan')
                    ->label('Kepuasan')
                    ->badge()
                    ->color(fn ($state) => $state >= 4 ? 'success' : ($state >= 3 ? 'warning' : 'danger')),
                Tables\Columns\TextColumn::make('rating_respon')
                    ->label('Respon')
                    ->badge()
                    ->color(fn ($state) => $state >= 4 ? 'success' : ($state >= 3 ? 'warning' : 'danger')),
                Tables\Columns\TextColumn::make('rating_kualitas')
                    ->label('Kualitas')
                    ->badge()
                    ->color(fn ($state) => $state >= 4 ? 'success' : ($state >= 3 ? 'warning' : 'danger')),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Tanggal Selesai')
                    ->dateTime(),
            ]);
    }
}
