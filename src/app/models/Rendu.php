<?php

namespace App\Models;

class Rendu
{
    private string $id;
    private string $etudiantId;
    private string $briefId;
    private string $lien;
    private \DateTime $dateSoumission;

    public function __construct(
        string $id,
        string $etudiantId,
        string $briefId,
        string $lien,
        \DateTime $dateSoumission
    ) {
        $this->id = $id;
        $this->etudiantId = $etudiantId;
        $this->briefId = $briefId;
        $this->lien = $lien;
        $this->dateSoumission = $dateSoumission;
    }
}
