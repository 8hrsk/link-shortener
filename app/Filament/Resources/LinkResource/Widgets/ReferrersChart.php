<?php

namespace App\Filament\Resources\LinkResource\Widgets;

use Filament\Widgets\ChartWidget;

class ReferrersChart extends ChartWidget
{
    protected static ?string $heading = 'Top Referrer Domains';

    protected static ?string $pollingInterval = null;

    /**
     * The record passed from the ViewLink page.
     */
    public $record;

    /**
     * Build the chart data for top referrer domains.
     *
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        if (! $this->record) {
            return ['datasets' => [], 'labels' => []];
        }

        $referrers = $this->record->transitions()
            ->selectRaw('referrer, COUNT(*) as count')
            ->groupBy('referrer')
            ->orderByDesc('count')
            ->limit(10)
            ->pluck('count', 'referrer')
            ->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Visits',
                    'data' => array_values($referrers),
                    'backgroundColor' => '#6366f1',
                    'borderColor' => '#6366f1',
                    'borderRadius' => 4,
                ],
            ],
            'labels' => array_keys($referrers),
        ];
    }

    /**
     * @return string
     */
    protected function getType(): string
    {
        return 'bar';
    }
}
