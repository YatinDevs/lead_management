<?php

namespace App\Filament\Widgets;

use App\Models\Client;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class ClientChart extends ChartWidget
{
    protected static ?string $heading = 'Client Growth';

    protected function getData(): array
    {
        // Get data for the last 30 days
        $data = Client::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Create arrays for labels and data
        $labels = [];
        $counts = [];

        // Fill in missing dates with 0
        $startDate = now()->subDays(30);
        $endDate = now();

        for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
            $dateString = $date->format('Y-m-d');
            $labels[] = $date->format('M j');
            
            $count = $data->firstWhere('date', $dateString);
            $counts[] = $count ? $count->count : 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Clients Registered',
                    'data' => $counts,
                    'backgroundColor' => '#0369a1',
                    'borderColor' => '#0369a1',
                    'fill' => false,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}