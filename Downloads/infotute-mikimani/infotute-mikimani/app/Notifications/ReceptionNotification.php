<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ReceptionNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    protected $type;
    protected $not_type;
    protected $not_subject;
    protected $not_message;
    public function __construct($type,$not_type,$not_message,$not_subject){
        $this->type         =  $type;
        $this->not_type     =  $not_type;
        $this->not_subject  =  $not_subject;
        $this->not_message  =  $not_message;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable){
        //dd($this->type);
        return $this->type;
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->cc('abinasht613@gmail.com')
                    ->subject($this->not_subject)
                    ->greeting('Hello!')
                    ->line($this->not_message);

        /*return (new MailMessage)->view(
            'emails.name', ['invoice' => $this->invoice]
        );*/
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'type'     =>   $this->not_type,
            'subject'  =>   $this->not_subject,
            'message'  =>   $this->not_message,
        ];
    }
}
