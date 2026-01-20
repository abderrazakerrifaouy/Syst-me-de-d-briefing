<?php

namespace App\Models;

class FormateurClasse
{
    private string $formateurId;
    private string $classeId;
    private bool $isPrincipal;

    public function __construct(
        string $formateurId,
        string $classeId,
        bool $isPrincipal
    ) {
        $this->formateurId = $formateurId;
        $this->classeId = $classeId;
        $this->isPrincipal = $isPrincipal;
    }
}
