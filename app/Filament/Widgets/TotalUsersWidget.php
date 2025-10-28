<?php

namespace App\Filament\Widgets;

use App\Models\FoodTruck;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TotalUsersWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            'users' => Stat::make('total_users', User::count())
                ->label(__('widget.Total Users'))
                ->value(User::count())
                ->description(__('widget.Total number of registered users'))
                ->color('primary'),

            'food_trucks' => Stat::make('total_food_trucks', FoodTruck::count())
                ->label(__('widget.Total Food Trucks'))
                ->value(FoodTruck::count())
                ->description(__('widget.Total number of registered food trucks'))
                ->color('success'),
            'active_food_trucks' => Stat::make('active_food_trucks', FoodTruck::where('status', 'active')->count())
                ->label(__('widget.Active Food Trucks'))
                ->value(FoodTruck::where('status', 1)->count())
                ->description(__('widget.Total number of active food trucks'))
                ->color('warning'),
            'inactive_food_trucks' => Stat::make('inactive_food_trucks', FoodTruck::where('status', 'inactive')->count())
                ->label(__('widget.Inactive Food Trucks'))
                ->value(FoodTruck::where('status', '!=', 1)->count())
                ->description(__('widget.Total number of inactive food trucks'))
                ->color('danger'),



        ];
    }
}
