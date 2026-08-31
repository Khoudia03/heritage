<?php

namespace App\Entity;

use App\Core\AbstractEntity;

class Commande extends AbstractEntity
{
    public function __construct(
        private float $prix_final,
        private bool $reduction_appliquee,
        ?int $id = null,
        ?\DateTime $date_creation = null
    ) {
        parent::__construct(
            $id = null,
            $date_creation ?? new \DateTime(),
            
        );
    }

    public function getPrixFinal(): float
    {
        return $this->prix_final;
    }

    public function getReductionAppliquee(): bool
    {
        return $this->reduction_appliquee;
    }

    public function setPrixFinal(float $prix_final): void
    {
        $this->prix_final = $prix_final;
    }

    public function setReductionAppliquee(bool $reduction_appliquee): void
    {
        $this->reduction_appliquee = $reduction_appliquee;
    }
}