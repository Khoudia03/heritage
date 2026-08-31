<?php

namespace App\Service;

use App\Entity\Commande;
use App\DTO\CommandeDTO;
use App\Model\CommandeRepository;

class CommandeService
{
    private static ?self $instance = null;

    private function __construct(
        private CommandeRepository $commandeRepository
    ) {}

    public static function getInstance(
        CommandeRepository $commandeRepository
    ): self {
        if (self::$instance === null) {
            self::$instance = new self($commandeRepository);
        }

        return self::$instance;
    }

    public function creerCommande(CommandeDTO $dto): Commande
    {
        $prixFinal = $dto->prix_final;

        if ($dto->reduction_appliquee === true) {
            $prixFinal = $prixFinal - ($prixFinal * 10 / 100);
        }

        $newCommande = new Commande(
            $prixFinal,
            $dto->reduction_appliquee
        );

        $this->commandeRepository->saveCommande($newCommande);

        return $newCommande;
    }
}