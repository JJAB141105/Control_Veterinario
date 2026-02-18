<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Owner;

class BienvenidaOwner extends Mailable
{
    use Queueable, SerializesModels;

    public Owner $owner;
    public string $password;

    /**
     * Create a new message instance.
     */
    public function __construct(Owner $owner, string $password)
    {
        $this->owner = $owner;
        $this->password = $password;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(subject: '¡Bienvenido a nuestra App!');
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(view: 'emails.bienvenidaOwner', with:[
            'nombre'=>$this->owner->nombre,
            'apellido'=>$this->owner->apellido,
            'correo'=>$this->owner->correo,
            'password'=>$this->password
        ]) ; 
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
