<?php

/**
 * Manté una única connexió PDO durant cada petició.
 */
class Database
{
    private static ?Database $instance = null;
    private PDO $connection;

    /**
     * Crea la connexió amb la configuració de l'entorn o els valors locals.
     */
    private function __construct()
    {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $database = getenv('DB_NAME') ?: 'mini_mvc';
        $username = getenv('DB_USER') ?: 'root';
        $password = getenv('DB_PASSWORD');

        if ($password === false) {
            $password = '';
        }

        $dsn = "mysql:host={$host};dbname={$database};charset=utf8mb4";
        $this->connection = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    /**
     * Retorna la instància compartida de Database.
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Retorna la connexió PDO que fan servir els models.
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }

    /**
     * Impedeix duplicar la instància del Singleton.
     */
    private function __clone()
    {
    }

    /**
     * Impedeix reconstruir el Singleton des d'una cadena serialitzada.
     */
    public function __wakeup(): void
    {
        throw new LogicException('No es pot deserialitzar el Singleton Database.');
    }
}
