<?php

namespace App\Core;

use PDO;
use PDOException;
use PDOStatement;

abstract class Database
{
    private ?PDO $instance = null;

    public function __construct()
    {
    }

    private function getInstance(): PDO
    {
        if ($this->instance !== null) {
            return $this->instance;
        }

        try {
            $dsn = "pgsql:host=localhost;dbname=commandeheritage";

            $this->instance = new PDO(
                $dsn,
                "postgres",
                "Cisse0312@"
            );

            $this->instance->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $this->instance;

        } catch (PDOException $e) {
            error_log(
                "Connexion PostgreSQL échouée : " . $e->getMessage()
            );

            throw $e;
        }
    }

    public function query(string $sql, bool $single = true): mixed
    {
        $query = $this->getInstance()->query($sql);

        return $single
            ? $query->fetch(PDO::FETCH_OBJ)
            : $query->fetchAll(PDO::FETCH_OBJ);
    }

    private function prepare(string $sql, array $datas): PDOStatement
    {
        $prepare = $this->getInstance()->prepare($sql);
        $prepare->execute($datas);

        return $prepare;
    }

    public function executeQuery(
        string $sql,
        array $datas,
        bool $single = true
    ): mixed {
        $statement = $this->prepare($sql, $datas);

        return $single
            ? $statement->fetch(PDO::FETCH_OBJ)
            : $statement->fetchAll(PDO::FETCH_OBJ);
    }

    public function executeUpdate(
        string $sql,
        array $datas
    ): int {
        $statement = $this->prepare($sql, $datas);

        return $statement->rowCount();
    }

    public function getAllData(string $tableName): array
    {
        $sql = "SELECT * FROM $tableName";

        return $this->query($sql, false);
    }
}