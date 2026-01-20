<?php

namespace App\Models;

class EtudiantClasse
{
    private string $etudiantId;
    private string $classeId;

    public function __construct(string $etudiantId, string $classeId)
    {
        $this->etudiantId = $etudiantId;
        $this->classeId = $classeId;
    }
}
