<?php

namespace App\Filament\Resources\LinkResource\Pages;

use App\Filament\Resources\LinkResource;
use App\Filament\Resources\LinkResource\Widgets\ClicksOverTimeChart;
use App\Filament\Resources\LinkResource\Widgets\BrowsersChart;
use App\Filament\Resources\LinkResource\Widgets\CountriesChart;
use App\Filament\Resources\LinkResource\Widgets\ReferrersChart;
use Filament\Actions;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewLink extends ViewRecord
{
    protected static string $resource = LinkResource::class;

    /**
     * @return array<Actions\Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * Define the infolist for the view page.
     *
     * @param Infolist $infolist
     * @return Infolist
     */
    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Link Details')
                    ->schema([
                        TextEntry::make('original_url')
                            ->label('Original URL')
                            ->url(fn ($record) => $record->original_url, true)
                            ->columnSpanFull(),
                        TextEntry::make('code')
                            ->label('Short URL')
                            ->formatStateUsing(fn (string $state): string => url($state))
                            ->copyable()
                            ->copyMessage('Copied!'),
                        TextEntry::make('transitions_count')
                            ->label('Total Clicks')
                            ->state(fn ($record) => $record->transitions()->count())
                            ->badge()
                            ->color('success'),
                        TextEntry::make('created_at')
                            ->label('Created')
                            ->dateTime('M d, Y H:i'),
                    ])
                    ->columns(3),
            ]);
    }

    /**
     * Register the chart widgets to display below the infolist.
     *
     * @return array<class-string>
     */
    protected function getFooterWidgets(): array
    {
        return [
            ClicksOverTimeChart::class,
            BrowsersChart::class,
            CountriesChart::class,
            ReferrersChart::class,
        ];
    }

    /**
     * Set the number of columns for the footer widget grid.
     *
     * @return int
     */
    public function getFooterWidgetsColumns(): int
    {
        return 2;
    }
}
