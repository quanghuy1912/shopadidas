<?php

namespace App\Mail;

use App\Models\DonHang;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DatHangThanhCongEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $donhang;

    /**
     * Create a new message instance.
     */
    public function __construct(DonHang $dh) // 3. Nhận dữ liệu từ Controller [cite: 1734]
    {
        $this->donhang = $dh; // 4. Gán dữ liệu vào biến class [cite: 1735]
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            // 5. Đặt tiêu đề Email (Subject) [cite: 1743]
            subject: 'Đặt hàng thành công tại ' . config('app.name', 'Laravel'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.dathangthanhcong',
            // 6. Truyền dữ liệu sang View [cite: 1747-1748]
            with: [
                'donhang' => $this->donhang,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}