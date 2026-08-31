<?php

namespace App\Model;

use App\DTO\CommandeDTO as CDTO;
use App\Core\Database as DB;

class CommandeRepository extends DB
{
    public function saveCommande(CDTO $dto): int
    {
        $sql = "INSERT INTO commandes(
                    prix_final,
                    reduction_appliquee
                )
                VALUES(
                    :prix_final,
                    :reduction_appliquee
                )
                RETURNING id";

        $commande = $this->executeQuery($sql, [
            'prix_final' => $dto->prix_final,
            'reduction_appliquee' => $dto->reduction_appliquee
        ]);

        return (int) $commande->id;
    }
}