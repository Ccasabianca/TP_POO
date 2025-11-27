<?php

namespace CCasa\TP_POO;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $pdo = null;

    public static function getConnection(): PDO
    {
        if (!self::$pdo) {
            $dsn = "mysql:host=" . Config::get('db_host') . ";dbname=" . Config::get('db_name');
            $user = Config::get('db_user');
            $pass = Config::get('db_password');

            try {
                self::$pdo = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } catch (PDOException $e) {
                die("Erreur BDD : " . $e->getMessage());
            }
        }

        return self::$pdo;
    }
}
