<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Patient;

class PatientTypeOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Cats', Patient::query()->where('type', 'cat')->count())
                ->description('Number of cats')
                ->color('primary'),
            Stat::make('Dogs', Patient::query()->where('type', 'dog')->count())
                ->description('Number of dogs')
                ->color('success'),
            Stat::make('Birds', Patient::query()->where('type', 'bird')->count())
                ->description('Number of birds')
                ->color('warning'),
            Stat::make('Others', Patient::query()->where('type', 'other')->count())
                ->description('Number of other types')
                ->color('danger')
                ->extraAttributes([
                'class' => 'cursor-pointer',
                'wire:click' => "\$dispatch('setStatusFilter', { filter: 'processed' })",
            ]),
        ];
    }
}
