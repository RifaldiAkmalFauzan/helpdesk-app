<?php

namespace App\Filament\Widgets;

use App\Models\Ticket;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Carbon;

class SatisfactionStats extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $startDate = $this->filters['startDate'] ?? null;
        $endDate = $this->filters['endDate'] ?? null;
        $department = $this->filters['department'] ?? null;

        $query = Ticket::query();

        if ($startDate) {
            $query->whereDate('updated_at', '>=', Carbon::parse($startDate));
        }

        if ($endDate) {
            $query->whereDate('updated_at', '<=', Carbon::parse($endDate));
        }

        if ($department) {
            $query->where('department', $department);
        }

        $avgKepuasan = (clone $query)->whereNotNull('rating_kepuasan')->avg('rating_kepuasan') ?? 0;
        $avgRespon = (clone $query)->whereNotNull('rating_respon')->avg('rating_respon') ?? 0;
        $avgKualitas = (clone $query)->whereNotNull('rating_kualitas')->avg('rating_kualitas') ?? 0;

        return [
            Stat::make('Rata-rata Kepuasan', number_format($avgKepuasan, 1) . ' / 5.0')
                ->description('Kepuasan hasil pengerjaan')
                ->descriptionIcon('heroicon-m-face-smile')
                ->color('success'),
            Stat::make('Rata-rata Respon', number_format($avgRespon, 1) . ' / 5.0')
                ->description('Kecepatan respon IT')
                ->descriptionIcon('heroicon-m-bolt')
                ->color('warning'),
            Stat::make('Rata-rata Kualitas', number_format($avgKualitas, 1) . ' / 5.0')
                ->description('Kualitas hasil pengerjaan')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('info'),
        ];
    }
}
