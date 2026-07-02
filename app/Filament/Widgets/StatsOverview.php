<?php

namespace App\Filament\Widgets;

use App\Models\Link;
use App\Models\Transition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    /**
     * Build the stats array for the authenticated user's cabinet dashboard.
     *
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $userId = auth()->id();

        // Get user's link count.
        $linksCount = Link::where('user_id', $userId)->count();

        // Get total transitions across all of this user's links.
        $totalClicks = Transition::whereHas('link', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->count();

        // Calculate average clicks.
        $avgClicks = $linksCount > 0 ? round($totalClicks / $linksCount, 1) : 0;

        return [
            Stat::make('Total Links', $linksCount)
                ->description('Short links you have created')
                ->descriptionIcon('heroicon-m-link')
                ->color('primary'),
            Stat::make('Total Clicks', $totalClicks)
                ->description('Total redirects recorded')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
            Stat::make('Average Clicks', $avgClicks)
                ->description('Average redirects per link')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('info'),
        ];
    }
}
