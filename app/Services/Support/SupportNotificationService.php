<?php

namespace App\Services\Support;

use App\Entities\SupportTicket;
use App\Entities\User;

class SupportNotificationService
{
    public function notifyCustomerTicketUpdated(SupportTicket $ticket, string $message): void
    {
        if ($ticket->customer) {
            send_notification($message, $ticket->customer);
        }
    }

    public function notifyAdminTicketUpdated(SupportTicket $ticket, string $message): void
    {
        if ($ticket->assignedAdmin) {
            send_notification($message, $ticket->assignedAdmin);
            return;
        }

        User::query()
            ->where('type', 3)
            ->chunkById(50, function ($admins) use ($message) {
                foreach ($admins as $admin) {
                    send_notification($message, $admin);
                }
            });
    }
}
