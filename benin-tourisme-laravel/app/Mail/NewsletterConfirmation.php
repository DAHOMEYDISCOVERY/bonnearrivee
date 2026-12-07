<?php

namespace App\Mail;

use App\Models\NewsletterSubscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewsletterConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public NewsletterSubscriber $abonne)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Confirmez votre inscription à la lettre de Bonne Arrivée');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.lettre-confirmation', with: [
            'lienConfirmer' => url('/lettre/confirmer/'.$this->abonne->token),
            'lienDesinscrire' => url('/lettre/desinscription/'.$this->abonne->token),
        ]);
    }
}
