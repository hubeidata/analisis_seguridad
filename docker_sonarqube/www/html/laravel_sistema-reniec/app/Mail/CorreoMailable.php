<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CorreoMailable extends Mailable
{
    use Queueable, SerializesModels;
 public $subject = "Acta de creacion - Convenio Reniec DIRIN";
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.correo')
            ->attach(public_path('correo/acta_creacion_2022.pdf'),[
            'as'=>'acta_de_creacion.pdf',
            'mine'=>'application/pdf',

        ]);
    }
}
