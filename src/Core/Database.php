<?php
namespace Core;


class Database {
    private static $connection = null;

    private function __construct($host, $dbName, $username, $password) {
        self::$connection = new \PDO(
            "pgsql:host=$host;port=5432;dbname=$dbName",
            $username,
            $password
        );
        self::$connection->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
    }

    public static function getInstance() {
        if (self::$connection === null) {
            new self("postgres_db", "mydb", "admin", "admin123");
        }
        return self::$connection;
    }
}
