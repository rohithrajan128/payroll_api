<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array   
     */
    protected $commands = [
        Commands\ScheduleFinancialYear::class,
        Commands\EmployeeLeaveCalculation::class,
        Commands\EmployeeAppliedLeaveCalculation::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('financialyear:daily');
        $schedule->command('employee:leaveCalculation');
        $schedule->command('employee:appliedleave');
        //->dailyAt(’13:00′);
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
