<?php

namespace App\Filament\Widgets;

use App\Models\Client;
use App\Models\ColdCall;
use App\Models\FollowUp;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $user = auth()->user();
        
        $clientCount = Client::count();
        $coldCallCount = ColdCall::whereDate('created_at', today())->count();
        $followUpCount = FollowUp::where('status', 'pending')->count();
        
        // Apply filters based on user role
        if ($user->role && $user->role->name === 'agent') {
            $coldCallCount = ColdCall::where('user_id', $user->id)
                ->whereDate('created_at', today())
                ->count();
                
            $followUpCount = FollowUp::where('user_id', $user->id)
                ->where('status', 'pending')
                ->count();
        }
        
        return [
            Stat::make('Total Clients', $clientCount)
                ->description('All clients in system')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
                
            Stat::make('Cold Calls Today', $coldCallCount)
                ->description('Calls made today')
                ->descriptionIcon('heroicon-m-phone')
                ->color('info'),
                
            Stat::make('Pending Follow-ups', $followUpCount)
                ->description('Require attention')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
                
            Stat::make('Conversion Rate', '12%')
                ->description('From cold calls to clients')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
        ];
    }
}