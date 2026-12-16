<?php

namespace App\Mail;

use App\Models\QuestionSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class TicketDirectAnsweredMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public QuestionSubmission $submission
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[SKMS UBAYA] Jawaban untuk Pertanyaan Anda (Tiket #{$this->submission->id})",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $latestFollowup = $this->submission->relationLoaded('followups')
            ? $this->submission->followups->where('sender_type', 'student')->sortByDesc('id')->first()
            : ($this->submission->exists
                ? $this->submission->followups()->where('sender_type', 'student')->latest('id')->first()
                : null);

        $followupUrl = $this->submission->student_followup_count < \App\Models\QuestionSubmission::MAX_STUDENT_FOLLOWUPS
            ? $this->submission->followup_url
            : null;

        return new Content(
            view: 'emails.ticket_direct_answered',
            with: [
                'submission'     => $this->submission,
                'studentEmail'   => $this->submission->student_email,
                'followupUrl'    => $followupUrl,
                'latestFollowup' => $latestFollowup,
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
        if (
            !empty($this->submission->foto_lampiran)
            && Storage::disk('public')->exists($this->submission->foto_lampiran)
        ) {
            return [
                Attachment::fromStorageDisk('public', $this->submission->foto_lampiran)
                    ->as($this->submission->foto_nama_asli ?: basename($this->submission->foto_lampiran)),
            ];
        }

        return [];
    }
}
