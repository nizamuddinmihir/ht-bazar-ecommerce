<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderCompletedNotification extends Notification
{
    // use Queueable;

    protected $order;

    public function __construct($order)
    {
        $this->order = $order; // Pass the order details
    }

    // Define how the notification is stored in the database
    public function via($notifiable)
    {
        return ['database']; // Store in database
    }

    public function toDatabase($notifiable)
    {
        return [
            'order_id' => $this->order->id,
            'title'    => 'Order Placed',
            'message'  => 'Order #' . $this->order->order_code . ' has been Placed.',
            'url'      => route('order.view', $this->order->id), // Link to the order details page
        ];
    }

    public function toArray($notifiable)
    {
        return [
            'order_id' => $this->order->id,
        ];
    }
}
