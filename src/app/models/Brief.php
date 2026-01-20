<?php

namespace App\Models;

class Brief
{
    private string $id;
    private string $nom;
    private ?string $description;
    private string $type;
    private string $sprintId;

    public function __construct(
        string $id,
        string $nom,
        ?string $description,
        string $type,
        string $sprintId
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->description = $description;
        $this->type = $type;
        $this->sprintId = $sprintId;
    }
}
