<?php

namespace App\Models;

class Sprint
{
    private string $id;
    private string $nom;
    private \DateTime $dateDebut;
    private \DateTime $dateFin;

    public function __construct(
        string $id,
        string $nom,
        \DateTime $dateDebut,
        \DateTime $dateFin
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->dateDebut = $dateDebut;
        $this->dateFin = $dateFin;
    }
}
