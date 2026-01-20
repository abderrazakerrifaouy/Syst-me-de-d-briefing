<?php

namespace App\Models;

class Classe
{
    private string $id;
    private string $name;
    private int $annee;
    private bool $isTermine;
    private int $maxEtudiants;

    public function __construct(
        string $id,
        string $name,
        int $annee,
        bool $isTermine,
        int $maxEtudiants
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->annee = $annee;
        $this->isTermine = $isTermine;
        $this->maxEtudiants = $maxEtudiants;
    }
}
