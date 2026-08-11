<?php

class Database
{
    private const DB_HOST = '127.0.0.1';
    private const DB_NAME = 'GamezoneDB';
    private const DB_USER = 'root';
    private const DB_PASSWORD = '';

    public static function getConnection(): mysqli
    {
        $connection = new mysqli(
            self::DB_HOST,
            self::DB_USER,
            self::DB_PASSWORD,
            self::DB_NAME
        );

        if ($connection->connect_error) {
            throw new RuntimeException('No fue posible conectarse a la base de datos.');
        }

        $connection->set_charset('utf8mb4');

        return $connection;
    }
}