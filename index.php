<?php

require_once __DIR__ . "/vendor/autoload.php";

use App\DTO\CommandeDTO;
use App\Model\CommandeRepository;
use App\Service\CommandeService;

$commande = [
    'prix_final' => 1800,
    'reduction_appliquee' => true
];

$dto = new CommandeDTO(
    $commande['prix_final'],
    $commande['reduction_appliquee']
);

$repository = new CommandeRepository();

$service = CommandeService::getInstance($repository);

$commande = $service->creerCommande($dto);

echo "Commande enregistrée avec l'id : " . $commande->getId();