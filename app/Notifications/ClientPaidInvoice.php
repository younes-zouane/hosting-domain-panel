<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
use App\Models\Invoice;

class ClientPaidInvoice extends Notification
{
    use Queueable;

    public $invoice;

    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'client_name'   => $this->invoice->clientService->client->name,
            'service_name'  => $this->invoice->clientService->name,
            'amount'        => $this->invoice->amount,
            'invoice_id'    => $this->invoice->id,
        ];
    }
}
