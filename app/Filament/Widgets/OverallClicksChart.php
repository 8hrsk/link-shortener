<?php

namespace App\Filament\Widgets;

use App\Models\Transition;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class OverallClicksChart extends ChartWidget
{
    protected static ?string $heading = 'Combined Clicks Over Time (Last 30 Days)';

    protected static ?string $pollingInterval = null;

    protected int | string | array $columnSpan = 'full';

    /**
     * Build the chart data representing combined clicks on all links owned by the user.
     *
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        $userId = auth()->id();
        $startDate = Carbon::now()->subDays(29)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        // Get daily clicks for all links belonging to the user.
        $clicks = Transition::whereHas('link', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
        ->where('created_at', '>=', $startDate)
        ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
        ->groupByRaw('DATE(created_at)')
        ->orderBy('date')
        ->pluck('count', 'date')
        ->toArray();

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
                    'label' => 'Total Clicks',
                    'data' => $data,
                    'borderColor' => '#4f46e5',
                    'backgroundColor' => 'rgba(79, 70, 229, 0.1)',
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
