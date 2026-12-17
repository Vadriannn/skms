<?php

namespace App\Mail;

use App\Models\Faq;
use App\Models\QuestionSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FaqAnsweredMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param QuestionSubmission $submission
     * @param Faq $faq
     * @param string $scenario 'new_faq' | 'existing_faq'
     */
    public function __construct(
        public QuestionSubmission $submission,
        public Faq $faq,
        public string $scenario = 'new_faq'
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subjectPrefix = $this->scenario === 'new_faq'
            ? '[SKMS UBAYA] Pertanyaan Anda Telah Diterbitkan Menjadi FAQ Resmi'
            : '[SKMS UBAYA] Jawaban Resmi untuk Pertanyaan Anda';

        return new Envelope(
            subject: "{$subjectPrefix} (Tiket #{$this->submission->id})",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $allFollowups = $this->submission->relationLoaded('followups')
            ? $this->submission->followups->sortBy('id')->values()
            : ($this->submission->exists
                ? $this->submission->followups()->with(['user', 'faq'])->oldest('id')->get()
                : collect());

        $latestFollowup = $allFollowups->where('sender_type', 'student')->sortByDesc('id')->first();

        // Riwayat tanya-jawab sebelumnya (kecuali balasan staf terbaru yang sedang dikirim)
        $lastItem = $allFollowups->last();
        $previousThread = ($lastItem && $lastItem->sender_type === 'staff')
            ? $allFollowups->slice(0, -1)->values()
            : $allFollowups;

        $followupUrl = $this->submission->student_followup_count < \App\Models\QuestionSubmission::MAX_STUDENT_FOLLOWUPS
            ? $this->submission->followup_url
            : null;

        return new Content(
            view: 'emails.faq_answered',
            with: [
                'submission'     => $this->submission,
                'faq'            => $this->faq,
                'scenario'       => $this->scenario,
                'studentEmail'   => $this->submission->student_email,
                'followupUrl'    => $followupUrl,
                'latestFollowup' => $latestFollowup,
                'previousThread' => $previousThread,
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
