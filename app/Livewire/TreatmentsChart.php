<?php

namespace App\Livewire;

use App\Models\Treatment;
use Filament\Widgets\ChartWidget;
use Spatie\Trend\Trend;

class TreatmentsChart extends ChartWidget
{
    protected ?string $heading = 'Treatments Chart';

    protected function getData(): array
    {
            $data = Trend::model(Treatment::class)
                ->between(
                    start: now()->subDays(7),
                    end: now(),
                )
                ->perDay()
                ->count();
            
            return [
                'datasets' => [
                    [
                        'label' => 'Treatments',
                        'data' => $data->pluck('aggregate')->toArray(),
                    ],
                ],
                'labels' => $data->pluck('date')->toArray,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
