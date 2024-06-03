<?php

namespace App\Notifications;

use App\Exports\TradeShowRequestExport;
use App\Models\TradeShowRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Maatwebsite\Excel\Facades\Excel;

class TradeShowRequestCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public TradeShowRequest $tradeShowRequest)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $excelExport = $this->createExcelExport();

        return (new MailMessage)
            ->subject('Trade Show Request Created')
            ->attach($excelExport->getFile(), [
                'as' => 'trade-show-requests.xlsx',
                'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->markdown('mail.trade-show-request-created', [
                'tradeShowRequest' => $this->tradeShowRequest,
                'user' => $notifiable,
            ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }

    public function createExcelExport()
    {
        return Excel::download(new TradeShowRequestExport($this->tradeShowRequest), 'trade-show-requests.xlsx');
    }
}
