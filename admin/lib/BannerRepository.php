<?php

declare(strict_types=1);

namespace Azmall\Admin;

use PDO;

class BannerRepository
{
    private const FIELDS = [
        'subtitle_az', 'subtitle_ru', 'subtitle_en',
        'title_az',    'title_ru',    'title_en',
        'description_az', 'description_ru', 'description_en',
        'button_url',
        'button_text_az', 'button_text_ru', 'button_text_en',
        'image_path',
        'sort_order',
        'is_active',
    ];

    public function __construct(private PDO $db)
    {
    }

    public function all(): array
    {
        $stmt = $this->db->query(
            'SELECT id, title_az, title_ru, title_en, image_path, sort_order, is_active
             FROM banners
             ORDER BY sort_order ASC, id ASC'
        );
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM banners WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $fields = array_intersect_key($data, array_flip(self::FIELDS));
        $cols   = implode(', ', array_keys($fields));
        $phs    = implode(', ', array_map(fn($k) => ":$k", array_keys($fields)));
        $params = [];
        foreach ($fields as $k => $v) {
            $params[":$k"] = $this->coerce($k, $v);
        }
        $this->db->prepare("INSERT INTO banners ($cols) VALUES ($phs)")->execute($params);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $fields = array_intersect_key($data, array_flip(self::FIELDS));
        $sets   = implode(', ', array_map(fn($k) => "$k = :$k", array_keys($fields)));
        $params = [':id' => $id];
        foreach ($fields as $k => $v) {
            $params[":$k"] = $this->coerce($k, $v);
        }
        $this->db->prepare("UPDATE banners SET $sets, updated_at = NOW() WHERE id = :id")->execute($params);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM banners WHERE id = ?');
        $stmt->execute([$id]);
    }

    /** Returns active banners ordered by sort_order for the frontend slider. */
    public function active(): array
    {
        $stmt = $this->db->query(
            'SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order ASC, id ASC'
        );
        return $stmt->fetchAll();
    }

    private function coerce(string $field, mixed $value): mixed
    {
        if ($field === 'sort_order') {
            return (int)$value;
        }
        if ($field === 'is_active') {
            return $value ? 1 : 0;
        }
        $str = trim((string)$value);
        return $str !== '' ? $str : null;
    }
}
