<?php

namespace App\Notifications;

use App\Models\StoreOffer;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StoreOfferNotification extends Notification
{
    use Queueable;

    public function __construct(
        public StoreOffer $offer
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Penawaran Baru',
            'message' => 'Toko mengirimkan penawaran pada postingan Anda.',
            'offer_id' => $this->offer->id,
            'post_id' => $this->offer->post_id,
            'store_id' => $this->offer->store_id,
        ];
    }
}
