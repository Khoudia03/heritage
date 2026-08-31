<?php

namespace App\DTO;

class CommandeDTO
{
    public function __construct(
        public readonly float $prix_final,
        public readonly bool $reduction_appliquee 
    ){}
}