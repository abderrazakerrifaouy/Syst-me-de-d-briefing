<?php

namespace App\Models;

class Message
{
    private string $id;
    private string $message;
    private string $expediteurId;
    private string $renduId;

    public function __construct(
        string $id,
        string $message,
        string $expediteurId,
        string $renduId
    ) {
        $this->id = $id;
        $this->message = $message;
        $this->expediteurId = $expediteurId;
        $this->renduId = $renduId;
    }
}
