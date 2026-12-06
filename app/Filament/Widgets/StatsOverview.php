<?php

namespace App\Filament\Widgets;

use App\Enums\CompanyStatus;
use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\Application;
use App\Models\Company;
use App\Models\JobPost;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** FR14: số liệu tổng quan cho Admin. */
class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Ứng viên', User::where('role', Role::Candidate)->count()),
            Stat::make('Công ty', Company::count())
                ->description(Company::where('status', CompanyStatus::Pending)->count().' chờ duyệt')
                ->color('warning'),
            Stat::make('Tin đang hiển thị', JobPost::visible()->count())
                ->description(JobPost::where('status', JobStatus::Pending)->count().' tin chờ duyệt')
                ->color('warning'),
            Stat::make('Hồ sơ ứng tuyển', Application::count())
                ->description(Application::where('created_at', '>=', now()->subDays(7))->count().' hồ sơ trong 7 ngày')
                ->color('success'),
        ];
    }
}
