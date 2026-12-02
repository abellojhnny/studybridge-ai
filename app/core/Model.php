<?php

declare(strict_types=1);

require_once CONFIG_PATH . '/database.php';

/**
 * Base model that supplies every model with a shared PDO connection.
 */
abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }
}
