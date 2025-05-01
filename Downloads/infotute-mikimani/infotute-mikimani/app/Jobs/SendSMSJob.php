<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Services\SMSService;

class SendSMSJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $receiver;
    protected  $message;
    protected $details;

    public $tries = 5;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($details)
    {
        $this->receiver  =   $details['toSMS'];
        $this->message   =   $details['body'];
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //dd('aa');

        SMSService::sendCustomSMS($this->receiver,$this->message);


    }
}
