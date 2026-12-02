<?php

declare(strict_types=1);

require_once APP_PATH . '/core/Model.php';

final class Lookup extends Model
{
    public function schools(): array
    {
        return $this->db->query(
            "SELECT id, name FROM schools WHERE status = 'active' ORDER BY name"
        )->fetchAll();
    }

    public function courses(): array
    {
        return $this->db->query(
            "SELECT id, name, code FROM courses WHERE status = 'active' ORDER BY name"
        )->fetchAll();
    }

    public function subjects(): array
    {
        return $this->db->query(
            "SELECT id, name, code FROM subjects WHERE status = 'active' ORDER BY name"
        )->fetchAll();
    }

    public function subjectName(int $id): string
    {
        $statement = $this->db->prepare('SELECT name FROM subjects WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $name = $statement->fetchColumn();

        return $name === false ? '' : (string) $name;
    }

    public function courseName(int $id): string
    {
        $statement = $this->db->prepare('SELECT name FROM courses WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $name = $statement->fetchColumn();

        return $name === false ? '' : (string) $name;
    }

    public function categories(): array
    {
        return $this->db->query(
            "SELECT id, name, slug FROM categories WHERE status = 'active' ORDER BY name"
        )->fetchAll();
    }
}
