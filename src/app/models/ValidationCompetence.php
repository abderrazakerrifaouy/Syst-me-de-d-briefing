<?php

namespace App\Models;

class ValidationCompetence
{
    private string $id;
    private string $etudiantId;
    private string $competenceId;
    private string $niveau;
    private bool $isValid;
    private ?string $formateurId;

    public function __construct(
        string $id,
        string $etudiantId,
        string $competenceId,
        string $niveau,
        bool $isValid,
        ?string $formateurId
    ) {
        $this->id = $id;
        $this->etudiantId = $etudiantId;
        $this->competenceId = $competenceId;
        $this->niveau = $niveau;
        $this->isValid = $isValid;
        $this->formateurId = $formateurId;
    }
}
