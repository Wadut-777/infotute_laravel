<?php

namespace App\Jobs;

use App\Services\PushNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class PushNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $tries = 5;
    protected $to;
    protected $title;
    protected $body;
    private $module;
    private $sub_module;
    private $sub_module_id;
    private $notification_id;

    public function __construct($details,$module=null,$sub_module=null,$sub_module_id=null,$notification_id=null)
    {
        $this->to    =   $details['to'];
        $this->title   =   $details['title'];
        $this->body   =   $details['body'];
        $this->module   =   $module;
        $this->sub_module   =   $sub_module;
        $this->sub_module_id   =   $sub_module_id;
        $this->notification_id   =   $notification_id;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        PushNotificationService::send($this->to,$this->title,$this->body);
    }
}
