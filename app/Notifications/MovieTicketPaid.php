<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use NotificationChannels\WhatsApp\Component;
use NotificationChannels\WhatsApp\WhatsAppChannel;
use NotificationChannels\WhatsApp\WhatsAppTemplate;

class MovieTicketPaid extends Notification
{
    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return [WhatsAppChannel::class];
    }

    public function toWhatsapp($notifiable)
    {
        return WhatsAppTemplate::create()
            ->name('boo') // Name of your configured template
            ->header(Component::image('https://dashboard.vip-ksa.net/storage/media/2024/10/1/15/003.png'))
            ->body(Component::text('مصطفي سويدان'))
            ->body(Component::text('02-11'))
            ->body(Component::text('02:00 PM'))
            ->body(Component::text('(N)-20'))
            ->body(Component::text('أبها - طريق الملك فهد، قرى آل غليظ، أبها 62586'))
            ->body(Component::text('8 صباحاً - 9 مساءاً ما عد يوم الجمعة'))
            ->body(Component::text('https://booking.vip-ksa.net/invoice/5143f5fc-dbf0-4686-b3aa-a4005e567193'))
            ->body(Component::text('https://maps.app.goo.gl/nBpCB3cPLZysWj1c6'))
            ->to('201283541206');
    }
}