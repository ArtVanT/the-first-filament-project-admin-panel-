<?php

namespace App\Filament\Resources\Posts\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PostsStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            //
            Stat::make('Total Posts', \App\Models\Post::count()),
            Stat::make('Updated Posts', \App\Models\Post::where('updated_at', '!=', null)->count()),
            // Stat::make('Draft Posts', \App\Models\Post::where('status', 'draft')->count()),
            Stat::make('Published Posts', \App\Models\Post::whereNotNull('published_at')->where('published_at', '<=', now())->count()),
        ];
    }
}
