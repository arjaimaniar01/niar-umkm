<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Blog;
use App\Models\User;
use App\Models\BlogComment;

use Filament\Widgets\StatsOverviewWidget as ChartWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;


class StatsOverview extends ChartWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Artikel', Blog::count())
            ->description('Artikel yang diterbitkan')
            ->color('success'),

            Stat::make('Total Pengguna', User::count())
            ->description('Pengguna yang terdaftar')
            ->color('primary'),

            Stat::make('Total Komentar', BlogComment::count())
            ->description('Komentar yang diterbitkan')
            ->color('warning'),

        ];
    }

    protected ?string $heading = 'Stats Overview';

    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
