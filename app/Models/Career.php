<?php

final class Career
{
    public static function all(): array
    {
        return Database::pdo()->query('SELECT * FROM careers ORDER BY id')->fetchAll();
    }
}
