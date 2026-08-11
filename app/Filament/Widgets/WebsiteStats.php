<?php

namespace App\Filament\Widgets;

use App\Models\Client;
use App\Models\ContactEnquiry;
use App\Models\Portfolio;
use App\Models\Service;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class WebsiteStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(
                'Services',
                Service::count()
            )
                ->description('Total services')
                ->descriptionIcon('heroicon-m-briefcase'),

            Stat::make(
                'Portfolio Projects',
                Portfolio::count()
            )
                ->description('Total projects')
                ->descriptionIcon('heroicon-m-folder'),

            Stat::make(
                'Clients',
                Client::count()
            )
                ->description('Total clients')
                ->descriptionIcon('heroicon-m-users'),

            Stat::make(
                'Enquiries',
                ContactEnquiry::count()
            )
                ->description('Customer enquiries')
                ->descriptionIcon('heroicon-m-envelope'),
        ];
    }

    protected function getColumns(): int
    {
        return 4;
    }
}