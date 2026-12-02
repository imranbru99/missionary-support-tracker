<?php

namespace App\Filament\DeskWidgets;

use App\Models\SentWorker;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Sent', (string) SentWorker::query()->count())
                ->description('Sentledger')
                ->color('primary'),
            Stat::make('Households', (string) CircleMember::query()->count())
                ->description('Christianity')
                ->color('success'),
        ];
    }
}
