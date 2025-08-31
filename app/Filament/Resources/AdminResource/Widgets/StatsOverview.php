<?php

namespace App\Filament\Resources\AdminResource\Widgets;

use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    public function getHeading(): ?string
    {
        return 'Barangay Statistics Overview';
    }
    protected function getCards(): array
    {
        $purokModels = [
            \App\Models\Purok1::class,
            \App\Models\Purok1A::class,
            \App\Models\Purok1B::class,
            \App\Models\Purok2Kapilayan::class,
            \App\Models\Purok3Suwa::class,
            \App\Models\Purok4Urabangon::class,
            \App\Models\Purok5::class,
            \App\Models\Purok6Almria::class,
            \App\Models\Purok7Bingcongan::class,
            \App\Models\Purok8SanMiguel::class,
            \App\Models\Purok9BagongSilang::class,
            \App\Models\Purok10NewParadise::class,
        ];

        $totalResidents = 0;
        $totalFamilies = 0;
        $fourps = 0;

        foreach ($purokModels as $model) {
            // Count all residents
            $totalResidents += $model::count();

            // Count unique families by house_hold_no
            $totalFamilies += $model::distinct('house_hold_no')->count('house_hold_no');

            // Count removed residents (assuming a removed_at column; adjust if different)
            $fourps += $model::where('f4ps', 'yes')->count();
        }

        return [
            Stat::make('Total Residents in Barangay', $totalResidents)
                ->description('Total number of individuals across all Puroks')
                ->color('primary')
                ->descriptionIcon('heroicon-o-users'),

            Stat::make('Total Families in Barangay', $totalFamilies)
                ->description('Based on unique household numbers')
                ->color('success')
                ->descriptionIcon('heroicon-o-home'),

            Stat::make('Total Of 4ps Memeber', $fourps)
                ->description('Residents  part of the 4Ps program')
                ->color('info')
                ->descriptionIcon('heroicon-o-user-group'),
        ];
    }
}
