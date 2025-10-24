<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class PostChart extends ChartWidget
{
    protected ?string $heading = 'Blog Posts';

    protected function getData(): array
    {
        return [
            //
            'datasets' => [
                [
                    'label' => 'Blog posts created',
                    'data' => DB::table('posts')->select(DB::raw('Day(created_at) as Day, COUNT(*) as count'))->groupBy('Day')->pluck('count', 'Day')->toArray(),
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
