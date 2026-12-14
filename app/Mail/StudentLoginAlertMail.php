<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StudentLoginAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $nrp,
        public string $studentEmail,
        public string $loginTime,
        public string $device,
        public string $ipAddress,
        public string $facultyName = '',
        public string $studyProgramName = '',
        public ?int $angkatan = null,
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "New sign in to your SKMS UBAYA account (s{$this->nrp})",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.student_login_alert',
            with: [
                'nrp'              => $this->nrp,
                'studentEmail'     => $this->studentEmail,
                'loginTime'        => $this->loginTime,
                'device'           => $this->device,
                'ipAddress'        => $this->ipAddress,
                'facultyName'      => $this->facultyName,
                'studyProgramName' => $this->studyProgramName,
                'angkatan'         => $this->angkatan,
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
