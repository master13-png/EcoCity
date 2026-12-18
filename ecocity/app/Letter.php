<?php

namespace App;

use Illuminate\Mail\Mailable;

class Letter extends Mailable
{
    public function __construct(public string $contentText) {}

    public function build()
    {
        return $this->subject('Новости EcoCity')->view('letter');
    }
}
