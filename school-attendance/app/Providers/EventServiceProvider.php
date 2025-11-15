<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\AttendanceRecorded;
use App\Listeners\SendAttendanceNotification;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        AttendanceRecorded::class => [
            SendAttendanceNotification::class,
        ],
        // Add more events if needed
    ];

    public function boot(): void
    {
        //
    }
}
