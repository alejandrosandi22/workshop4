<?php

final class Course
{
    public static function all(): array
    {
        $sql = 'SELECT courses.*, careers.name AS career_name
                FROM courses
                INNER JOIN careers ON careers.id = courses.career_id
                ORDER BY courses.code';
        return Database::pdo()->query($sql)->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $statement = Database::pdo()->prepare('SELECT * FROM courses WHERE id = :id');
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    public static function validate(array $course): string
    {
        if ($course['name'] === '' || $course['code'] === '') {
            return 'El nombre y el código son obligatorios.';
        }
        if ($course['career_id'] < 1) {
            return 'Debe seleccionar una carrera.';
        }
        if ($course['credits'] < 1) {
            return 'Los créditos deben ser mayores a cero.';
        }
        return '';
    }

    public static function create(array $course): bool
    {
        $sql = 'INSERT INTO courses (name, code, career_id, credits, description)
                VALUES (:name, :code, :career_id, :credits, :description)';
        return self::save($sql, $course);
    }

    public static function update(int $id, array $course): bool
    {
        $sql = 'UPDATE courses
                SET name = :name, code = :code, career_id = :career_id,
                    credits = :credits, description = :description
                WHERE id = :id';
        return self::save($sql, $course + ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        $statement = Database::pdo()->prepare('DELETE FROM courses WHERE id = :id');
        $statement->execute(['id' => $id]);
    }

    private static function save(string $sql, array $params): bool
    {
        try {
            return Database::pdo()->prepare($sql)->execute($params);
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                return false;
            }
            throw $exception;
        }
    }
}
