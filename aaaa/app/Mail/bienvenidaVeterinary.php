<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Veterinary;

class BienvenidaVeterinary extends Mailable
{
    use Queueable, SerializesModels;

    public Veterinary $veterinary;
    public string $password;

    /**
     * Create a new message instance.
     */
    public function __construct(Veterinary $veterinary, string $password)
    {
        $this->veterinary = $veterinary;
        $this->password = $password;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Bienvenida Veterinary');
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(view: 'emails.bienvenidaVeterinary', with: [
                'nombre' => $this->veterinary->nombre,
                'apellido' => $this->veterinary->apellido,
                'correo' => $this->veterinary->correo,
                'password' => $this->password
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
        return [];
    }
}
