<?php

namespace App\Filament\Resources\LinkResource\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class ClicksOverTimeChart extends ChartWidget
{
    protected static ?string $heading = 'Clicks Over Time (Last 30 Days)';

    protected static ?string $pollingInterval = null;

    protected int | string | array $columnSpan = 'full';

    /**
     * The record passed from the ViewLink page.
     */
    public $record;

    /**
     * Build the chart data for clicks over the last 30 days.
     *
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        if (! $this->record) {
            return ['datasets' => [], 'labels' => []];
        }

        $startDate = Carbon::now()->subDays(29)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        // Fetch grouped data from the database.
        $clicks = $this->record->transitions()
            ->where('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        // Fill in missing dates with zero.
        $labels = [];
        $data = [];
        $current = $startDate->copy();

        while ($current->lte($endDate)) {
            $dateKey = $current->format('Y-m-d');
            $labels[] = $current->format('M d');
            $data[] = $clicks[$dateKey] ?? 0;
            $current->addDay();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Clicks',
                    'data' => $data,
                    'borderColor' => '#6366f1',
                    'backgroundColor' => 'rgba(99, 102, 241, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    /**
     * @return string
     */
    protected function getType(): string
    {
        return 'line';
    }
}
