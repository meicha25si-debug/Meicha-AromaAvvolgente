<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LowStockNotification extends Notification
{
    use Queueable;

    public function __construct(public $produk)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Peringatan Stok Produk Kue Menipis')
            ->greeting('Halo, Super Admin!')
            ->line('Terdapat produk kue dengan stok yang sudah menipis.')
            ->line('Nama produk: ' . $this->produk->nama_kue)
            ->line('Sisa stok: ' . $this->produk->stok)
            ->line('Segera lakukan penambahan stok produk.')
            ->salutation('Aroma Avvolgente');
    }
}