<?php

namespace App\Model;

use App\DTO\CommandeDTO as CDTO;
use App\Entity\Commande as C;
use App\Core\Database as DB;

class CommandeRepository extends DB
{

    private static ?self $instance = null;
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    public function saveCommande(C $commande): int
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
            'prix_final' => $commande->getPrixFinal(),
            'reduction_appliquee' => $commande->getReductionAppliquee()
        ]);

        return (int) $commande->getId();
    }
}