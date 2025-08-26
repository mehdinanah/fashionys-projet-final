<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class OrderStatusNotification extends Notification
{
    use Queueable;

    protected $order;

    public function __construct($order)
    {
        $this->order = $order;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject("ta7dit 7alat talabek #{$this->order->id}")
            ->line("tama ta7dit 7alat talabek ila: {$this->order->status}")
            ->action('3ard talab', url("/orders/{$this->order->id}"))
            ->line('chokra li istikhdamek tatbi9ina!');
    }

    public function toDatabase($notifiable)
    {
        return [
            'order_id' => $this->order->id,
            'status'   => $this->order->status,
            'message'  => "tama ta7dit 7alat talabek #{$this->order->id} ila {$this->order->status}",
        ];
    }
}
