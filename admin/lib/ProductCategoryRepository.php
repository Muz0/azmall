<?php

declare(strict_types=1);

namespace Azmall\Admin;

use PDO;

class ProductCategoryRepository
{
    private const LANGUAGES = ['az', 'ru', 'en'];

    public function __construct(private PDO $db)
    {
    }

    public function all(): array
    {
        $stmt = $this->db->query(
            'SELECT * FROM product_categories ORDER BY sort_order ASC, name_az ASC'
        );

        return $stmt->fetchAll();
    }

    public function tree(): array
    {
        $all = $this->all();
        $map = [];
        $tree = [];

        foreach ($all as &$cat) {
            $cat['children'] = [];
            $map[$cat['id']] = &$cat;
        }
        unset($cat);

        foreach ($all as &$cat) {
            if ($cat['parent_id'] && isset($map[$cat['parent_id']])) {
                $map[$cat['parent_id']]['children'][] = &$cat;
            } else {
                $tree[] = &$cat;
            }
        }

        return $tree;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM product_categories WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);

        $category = $stmt->fetch();

        return $category ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO product_categories (name_az, name_ru, name_en, slug, parent_id, sort_order)
             VALUES (:name_az, :name_ru, :name_en, :slug, :parent_id, :sort_order)'
        );
        $stmt->execute([
            ':name_az'    => $data['name_az'],
            ':name_ru'    => $data['name_ru'] ?? null,
            ':name_en'    => $data['name_en'] ?? null,
            ':slug'       => $data['slug'],
            ':parent_id'  => $data['parent_id'] ?: null,
            ':sort_order' => (int)($data['sort_order'] ?? 0),
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE product_categories
             SET name_az = :name_az, name_ru = :name_ru, name_en = :name_en,
                 slug = :slug, parent_id = :parent_id, sort_order = :sort_order
             WHERE id = :id'
        );

        return $stmt->execute([
            ':name_az'    => $data['name_az'],
            ':name_ru'    => $data['name_ru'] ?? null,
            ':name_en'    => $data['name_en'] ?? null,
            ':slug'       => $data['slug'],
            ':parent_id'  => $data['parent_id'] ?: null,
            ':sort_order' => (int)($data['sort_order'] ?? 0),
            ':id'         => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM product_categories WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }

    public function existsBySlug(string $slug, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM product_categories WHERE slug = :slug';
        $params = [':slug' => $slug];

        if ($ignoreId !== null) {
            $sql .= ' AND id != :id';
            $params[':id'] = $ignoreId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn() > 0;
    }

    public function countAll(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM product_categories')->fetchColumn();
    }

    /**
     * All categories with published product counts in a single query.
     * Each row gets an extra 'product_count' field.
     */
    public function allWithCounts(): array
    {
        $stmt = $this->db->query(
            "SELECT c.*, COALESCE(counts.cnt, 0) AS product_count
             FROM product_categories c
             LEFT JOIN (
                 SELECT pcp.category_id, COUNT(DISTINCT pcp.product_id) AS cnt
                 FROM product_category_pivot pcp
                 INNER JOIN products p ON p.id = pcp.product_id AND p.status = 'published'
                 GROUP BY pcp.category_id
             ) counts ON counts.category_id = c.id
             ORDER BY c.sort_order ASC, c.name_az ASC"
        );

        return $stmt->fetchAll();
    }
}
