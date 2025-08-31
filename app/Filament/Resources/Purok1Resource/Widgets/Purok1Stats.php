<?php

namespace App\Filament\Resources\Purok1Resource\Widgets;

use App\Models\Purok1;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class Purok1Stats extends ChartWidget
{


    protected static ?string $heading = 'Purok 1 Monthly Residents Added ';
    protected static string $color = 'primary';

    public ?string $year = null;
    protected function getData(): array
    {


        $year = $this->year ?? now()->year;
        $data = DB::table('purok1s')
            ->selectRaw('strftime("%m", created_at) as month, COUNT(*) as total')

            ->whereYear('created_at', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $months = collect(range(1, 12))->map(function ($month) {
            return Carbon::create()->month($month)->format('F');
        });

        $totals = $months->map(function ($monthName, $index) use ($data) {
            $monthKey = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
            return $data->firstWhere('month', $monthKey)->total ?? 0;
        });

        return [
            'datasets' => [
                [
                    'label' => 'Total Residents Added',
                    'data' => $totals,
                ],
            ],
            'labels' => $months->toArray(),
        ];
    }

    protected function getFilters(): ?array
    {
        $years = DB::table('purok1s')
            ->selectRaw('DISTINCT strftime("%Y", created_at) as year')
            ->orderByDesc('year')
            ->pluck('year')
            ->toArray();

        return collect($years)->mapWithKeys(fn($year) => [$year => $year])->toArray();
    }

    public function updated($name, $value)
    {
        if ($name === 'year') {
            $this->year = $value;
        }
    }

    protected function getType(): string
    {
        // Return the chart type, e.g., 'line', 'bar', etc.
        return 'line';
    }
}
