<?php

namespace App\Filament\Resources\LinkResource\Widgets;

use Filament\Widgets\ChartWidget;

class BrowsersChart extends ChartWidget
{
    protected static ?string $heading = 'Browser Distribution';

    protected static ?string $pollingInterval = null;

    /**
     * The record passed from the ViewLink page.
     */
    public $record;

    /**
     * Build the chart data for browser distribution.
     *
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        if (! $this->record) {
            return ['datasets' => [], 'labels' => []];
        }

        $browsers = $this->record->transitions()
            ->selectRaw('browser, COUNT(*) as count')
            ->groupBy('browser')
            ->orderByDesc('count')
            ->limit(10)
            ->pluck('count', 'browser')
            ->toArray();

        $colors = [
            '#6366f1', '#f43f5e', '#10b981', '#f59e0b', '#3b82f6',
            '#8b5cf6', '#ec4899', '#14b8a6', '#f97316', '#64748b',
        ];

        return [
            'datasets' => [
                [
                    'data' => array_values($browsers),
                    'backgroundColor' => array_slice($colors, 0, count($browsers)),
                ],
            ],
            'labels' => array_keys($browsers),
        ];
    }

    /**
     * @return string
     */
    protected function getType(): string
    {
        return 'doughnut';
    }
}
