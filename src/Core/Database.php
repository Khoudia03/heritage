<?php

namespace App\Core;

use PDO;
use PDOException;
use PDOStatement;

abstract class Database
{
    private function __construct()
    {
    }

    private static ?PDO $instance = null;

    private static function getInstance(): PDO
    {
        if (self::$instance === null) {

            try {

                $dsn = "pgsql:host=localhost;dbname=commandeheritage";

                self::$instance = new PDO(
                    $dsn,
                    "postgres",
                    "Cisse0312@"
                );

                self::$instance->setAttribute(
                    PDO::ATTR_ERRMODE,
                    PDO::ERRMODE_EXCEPTION
                );

            } catch (PDOException $e) {

                error_log(
                    "Connexion PostgreSQL échouée : " . $e->getMessage()
                );

                throw $e;
            }
        }

        return self::$instance;
    }

    public function query(string $sql, bool $single = true): mixed
    {
        $query = self::getInstance()->query($sql);

        return $single
            ? $query->fetch(PDO::FETCH_OBJ)
            : $query->fetchAll(PDO::FETCH_OBJ);
    }

    private function prepare(string $sql, array $datas): PDOStatement
    {
        $prepare = self::getInstance()->prepare($sql);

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
    ): int|string {

        $statement = $this->prepare($sql, $datas);

        return str_starts_with(
            strtoupper(trim($sql)),
            'INSERT'
        )
            ? self::getInstance()->lastInsertId()
            : $statement->rowCount();
    }

    public function getAllData(string $tableName): array
    {
        $sql = "SELECT * FROM $tableName";

        return $this->query($sql, false);
    }
}