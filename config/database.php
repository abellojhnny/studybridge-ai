
<?php

/**
 * STUDYBRIDGE AI
 * Database Connection
 */

require_once __DIR__ . '/config.php';

class Database
{
    private static ?PDO $connection = null;

    /**
     * Get database connection.
     */
    public static function connect(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $dsn = 'mysql:host=' . DB_HOST
            . ';port=' . DB_PORT
            . ';dbname=' . DB_NAME
            . ';charset=utf8mb4';

        try {
            self::$connection = new PDO(
                $dsn,
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );

            return self::$connection;

        } catch (PDOException $exception) {
            error_log(
                'STUDYBRIDGE AI Database Error: '
                . $exception->getMessage()
            );

            throw new RuntimeException(
                'Database connection failed. Please check your database configuration.',
                0,
                $exception
            );
        }
    }
}
