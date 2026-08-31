<?php

namespace App\Core;

abstract class AbstractEntity
{
    private ?int $id;
    private \DateTime $date_creation;

    public function __construct(?int $id = null, \DateTime $date_creation)
    {
        $this->date_creation = $date_creation;
        $this->id = $id;
    }
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getDateCreation(): \DateTime
    {
        return $this->date_creation;
    }
    public function setId(int $id): void
    {
        $this->id = $id;
    }
    public function setDateCreation(\DateTime $date_creation): void
    {
        $this->date_creation = $date_creation;
    }
}