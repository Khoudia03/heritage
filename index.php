<?php

require_once __DIR__ . "/vendor/autoload.php";

use App\DTO\CommandeDTO as CDTO;
use App\Model\CommandeRepository as CR;
use App\Entity\Commande as C;

$commande = [
    'prix_final' => 1800,
    'reduction_appliquee' => true
];

$dto = new CDTO(
    $commande['prix_final'],
    $commande['reduction_appliquee']
);

$entity = new C(1800, false);

$repository = new CR();

$id = $repository->saveCommande($dto);

echo "Commande enregistrée avec l'id : " . $id;