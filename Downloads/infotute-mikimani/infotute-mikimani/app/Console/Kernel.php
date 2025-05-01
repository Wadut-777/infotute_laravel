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
        //Commands\AttendanceIn::class
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {


        //in attendance student teacher staff
        $schedule->call('App\Http\Controllers\RFID\RFIDController@rfidAttendanceIn')->cron('*/3 6-17 * * *');

        //in controller
        $schedule->call('App\Http\Controllers\RFID\RFIDController@rfidAttendanceControllerIn')->cron('*/3 6-14 * * *');
        $schedule->call('App\Http\Controllers\RFID\RFIDController@biometricAttendanceInOut')->cron('*/3 6-18 * * *');
        //out controller
        $schedule->call('App\Http\Controllers\RFID\RFIDController@rfidAttendanceControllerOut')->cron('10,20,30,40,50,59 12-18 * * *');
        //birthday
        $schedule->call('App\Http\Controllers\SMS\SMSController@SendBirthdayNotification')->cron('45 7 * * *');
        //holiday
        $schedule->call('App\Http\Controllers\SMS\SMSController@SendHolidayNotification')->cron('30 15 * * *');


        //late fees fine
        $schedule->call('App\Http\Controllers\Finance\FeesController@allInvoiceLateFine')->cron('1 1 * * *');

        //student absent
        $schedule->call('App\Http\Controllers\RFID\RFIDController@automaticUnavailableAttendance')->twiceDaily(16,17);
        //teacher $ staff absent
        $schedule->call('App\Http\Controllers\RFID\RFIDController@automaticEmployeeUnavailableAttendance')->twiceDaily(16,17);


        //teacher & staff attendance
        //in
        //$schedule->call('App\Http\Controllers\RFID\RFIDController@automaticEmployeeAttendance')->cron('48 7 * * *');


        //out attendance
        //$schedule->call('App\Http\Controllers\RFID\RFIDController@rfidAttendanceOut')->cron('30 3 * * *');

        //period attendance
        //$schedule->call('App\Http\Controllers\RFID\RFIDController@automaticPeriodAttendance')->dailyAt('7:50');

        //period unavailable attendance
        //$schedule->call('App\Http\Controllers\RFID\RFIDController@automaticPeriodUnavailableAttendance')->dailyAt('8:01');

        //$schedule->command('attendance:in')->hourly();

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
