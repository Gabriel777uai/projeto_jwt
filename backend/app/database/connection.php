<?php
namespace app\database;

use PDO;

class Connection {

    public static function connect() {
        $conn = new PDO('pgsql:host=localhost;dbname=postgres;port=5432', 'postgres', 'gabriel', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ]);
        return $conn;
    }
}

