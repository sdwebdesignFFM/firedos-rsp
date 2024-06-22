<?php

namespace App\Mail;

use App\Exports\TradeShowRequestExport;
use App\Models\TradeShowRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Maatwebsite\Excel\Facades\Excel;

class TradeShowRequestCreatedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public TradeShowRequest $tradeShowRequest)
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Trade Show Request Created',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.trade-show-request-created-mail',
            with: [
                'tradeShowRequest' => $this->tradeShowRequest,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $excelExport = $this->createExcelExport();

        return [
            Attachment::fromData(
                fn () => $excelExport->getFile()->getContent(),
                'trade-show-requests.xlsx',
            )->withMime($excelExport->getFile()->getMimeType()),
        ];
    }

    public function createExcelExport()
    {
        return Excel::download(new TradeShowRequestExport($this->tradeShowRequest), 'trade-show-requests.xlsx');
    }
}
