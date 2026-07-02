<?php

namespace App\Filament\Resources\LinkResource\Widgets;

use Filament\Widgets\ChartWidget;

class CountriesChart extends ChartWidget
{
    protected static ?string $heading = 'Visitors by Country (GeoIP)';

    protected static ?string $pollingInterval = null;

    /**
     * The record passed from the ViewLink page.
     */
    public $record;

    /**
     * Build the chart data for country distribution.
     *
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        if (! $this->record) {
            return ['datasets' => [], 'labels' => []];
        }

        $countries = $this->record->transitions()
            ->selectRaw('country, COUNT(*) as count')
            ->groupBy('country')
            ->orderByDesc('count')
            ->limit(10)
            ->pluck('count', 'country')
            ->toArray();

        $colors = [
            '#3b82f6', '#10b981', '#f59e0b', '#f43f5e', '#8b5cf6',
            '#ec4899', '#14b8a6', '#f97316', '#6366f1', '#64748b',
        ];

        return [
            'datasets' => [
                [
                    'data' => array_values($countries),
                    'backgroundColor' => array_slice($colors, 0, count($countries)),
                ],
            ],
            'labels' => array_keys($countries),
        ];
    }

    /**
     * @return string
     */
    protected function getType(): string
    {
        return 'pie';
    }
}
