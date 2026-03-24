<?php

declare(strict_types=1);

namespace Azmall\Admin;

use PDO;

class ProductRepository
{
    private const LANGUAGES = ['az', 'ru', 'en'];

    public function __construct(private PDO $db)
    {
    }

    public function countAll(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM products')->fetchColumn();
    }

    public function countPublished(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM products WHERE status = 'published'")->fetchColumn();
    }

    public function countDrafts(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM products WHERE status = 'draft'")->fetchColumn();
    }

    public function latest(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM products ORDER BY created_at DESC LIMIT :limit'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        $products = $stmt->fetchAll();
        $this->attachCategories($products);

        return $products;
    }

    public function paginate(int $page = 1, int $perPage = 10, array $filters = [], bool $lightweight = false): array
    {
        $page = max(1, $page);
        $perPage = max(1, $perPage);
        $offset = ($page - 1) * $perPage;

        [$whereSql, $params] = $this->buildWhereClause($filters);

        $countStmt = $this->db->prepare('SELECT COUNT(*) FROM products ' . $whereSql);
        $this->bindAll($countStmt, $params);
        $countStmt->execute();
        $total = (int)$countStmt->fetchColumn();

        [$orderSql, $orderParams] = $this->buildOrderClause($filters);
        $columns = $lightweight
            ? 'id, slug, name_az, name_ru, name_en, price, sale_price, cover, stock_status'
            : '*';

        $stmt = $this->db->prepare(
            'SELECT ' . $columns . ' FROM products ' . $whereSql .
            ' ORDER BY ' . $orderSql . ' LIMIT :limit OFFSET :offset'
        );
        $this->bindAll($stmt, array_merge($params, $orderParams));
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $items = $stmt->fetchAll();

        if (!$lightweight) {
            $this->attachCategories($items);
        }

        return [
            'data'      => $items,
            'total'     => $total,
            'page'      => $page,
            'per_page'  => $perPage,
            'last_page' => (int)ceil($total / $perPage),
        ];
    }

    /**
     * Get the min and max effective price across published products.
     */
    public function priceRange(): array
    {
        $stmt = $this->db->query(
            "SELECT MIN(COALESCE(sale_price, price)) AS min_price,
                    MAX(COALESCE(sale_price, price)) AS max_price
             FROM products WHERE status = 'published'"
        );

        $row = $stmt->fetch();

        return [
            'min' => (float)($row['min_price'] ?? 0),
            'max' => (float)($row['max_price'] ?? 0),
        ];
    }

    /**
     * Count published products per category.
     * Returns [category_id => count].
     */
    public function countByCategory(): array
    {
        $stmt = $this->db->query(
            "SELECT pcp.category_id, COUNT(DISTINCT pcp.product_id) AS cnt
             FROM product_category_pivot pcp
             INNER JOIN products p ON p.id = pcp.product_id
             WHERE p.status = 'published'
             GROUP BY pcp.category_id"
        );

        $counts = [];
        while ($row = $stmt->fetch()) {
            $counts[(int)$row['category_id']] = (int)$row['cnt'];
        }

        return $counts;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);

        $product = $stmt->fetch();

        if (!$product) {
            return null;
        }

        $pid = (int)$product['id'];
        $product['categories'] = $this->fetchCategoriesForProducts([$pid])[$pid] ?? [];
        $product['images'] = $this->fetchImages($pid);
        $product['variants'] = $this->fetchVariants($pid);
        $product['attributes'] = $this->fetchAttributes($pid);

        return $product;
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM products WHERE slug = :slug LIMIT 1');
        $stmt->execute([':slug' => $slug]);

        $product = $stmt->fetch();

        if (!$product) {
            return null;
        }

        $pid = (int)$product['id'];
        $product['categories'] = $this->fetchCategoriesForProducts([$pid])[$pid] ?? [];
        $product['images'] = $this->fetchImages($pid);
        $product['variants'] = $this->fetchVariants($pid);
        $product['attributes'] = $this->fetchAttributes($pid);

        return $product;
    }

    /**
     * Fetch related products (same categories, excluding current product).
     * Lightweight: only listing columns.
     */
    public function related(int $productId, array $categoryIds, int $limit = 4): array
    {
        if (empty($categoryIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));
        $sql = "SELECT DISTINCT p.id, p.slug, p.name_az, p.name_ru, p.name_en,
                       p.price, p.sale_price, p.cover, p.stock_status
                FROM products p
                INNER JOIN product_category_pivot pcp ON pcp.product_id = p.id
                WHERE p.status = 'published'
                  AND p.id != ?
                  AND pcp.category_id IN ({$placeholders})
                ORDER BY RAND()
                LIMIT " . (int)$limit;

        $params = array_merge([$productId], $categoryIds);
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare(
                'INSERT INTO products (
                    name_az, name_ru, name_en, slug,
                    description_az, description_ru, description_en,
                    price, sale_price, sku, brand, tags,
                    stock_status, status, cover, sort_order
                ) VALUES (
                    :name_az, :name_ru, :name_en, :slug,
                    :description_az, :description_ru, :description_en,
                    :price, :sale_price, :sku, :brand, :tags,
                    :stock_status, :status, :cover, :sort_order
                )'
            );

            $stmt->execute([
                ':name_az'         => $data['name_az'],
                ':name_ru'         => $data['name_ru'] ?? null,
                ':name_en'         => $data['name_en'] ?? null,
                ':slug'            => $data['slug'],
                ':description_az'  => $data['description_az'] ?? null,
                ':description_ru'  => $data['description_ru'] ?? null,
                ':description_en'  => $data['description_en'] ?? null,
                ':price'           => $data['price'] ?? 0,
                ':sale_price'      => $data['sale_price'] ?: null,
                ':sku'             => $data['sku'] ?? null,
                ':brand'           => $data['brand'] ?? null,
                ':tags'            => $data['tags'] ?: null,
                ':stock_status'    => $data['stock_status'] ?? 'in_stock',
                ':status'          => $data['status'] ?? 'draft',
                ':cover'           => $data['cover'] ?? null,
                ':sort_order'      => (int)($data['sort_order'] ?? 0),
            ]);

            $productId = (int)$this->db->lastInsertId();

            if (!empty($data['categories'])) {
                $this->syncCategories($productId, $data['categories']);
            }

            if (!empty($data['images'])) {
                $this->syncImages($productId, $data['images']);
            }

            if (!empty($data['variants'])) {
                $this->syncVariants($productId, $data['variants']);
            }

            if (!empty($data['attributes'])) {
                $this->syncAttributes($productId, $data['attributes']);
            }

            $this->db->commit();

            return $productId;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function update(int $id, array $data): bool
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare(
                'UPDATE products SET
                    name_az = :name_az, name_ru = :name_ru, name_en = :name_en,
                    slug = :slug,
                    description_az = :description_az, description_ru = :description_ru, description_en = :description_en,
                    price = :price, sale_price = :sale_price,
                    sku = :sku, brand = :brand, tags = :tags,
                    stock_status = :stock_status, status = :status,
                    cover = :cover, sort_order = :sort_order,
                    updated_at = NOW()
                 WHERE id = :id'
            );

            $updated = $stmt->execute([
                ':name_az'         => $data['name_az'],
                ':name_ru'         => $data['name_ru'] ?? null,
                ':name_en'         => $data['name_en'] ?? null,
                ':slug'            => $data['slug'],
                ':description_az'  => $data['description_az'] ?? null,
                ':description_ru'  => $data['description_ru'] ?? null,
                ':description_en'  => $data['description_en'] ?? null,
                ':price'           => $data['price'] ?? 0,
                ':sale_price'      => $data['sale_price'] ?: null,
                ':sku'             => $data['sku'] ?? null,
                ':brand'           => $data['brand'] ?? null,
                ':tags'            => $data['tags'] ?: null,
                ':stock_status'    => $data['stock_status'] ?? 'in_stock',
                ':status'          => $data['status'] ?? 'draft',
                ':cover'           => $data['cover'] ?? null,
                ':sort_order'      => (int)($data['sort_order'] ?? 0),
                ':id'              => $id,
            ]);

            if (array_key_exists('categories', $data)) {
                $this->syncCategories($id, $data['categories'] ?? []);
            }

            if (array_key_exists('images', $data)) {
                $this->syncImages($id, $data['images'] ?? []);
            }

            if (array_key_exists('variants', $data)) {
                $this->syncVariants($id, $data['variants'] ?? []);
            }

            if (array_key_exists('attributes', $data)) {
                $this->syncAttributes($id, $data['attributes'] ?? []);
            }

            $this->db->commit();

            return $updated;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }

    public function existsBySlug(string $slug, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM products WHERE slug = :slug';
        $params = [':slug' => $slug];

        if ($ignoreId !== null) {
            $sql .= ' AND id != :id';
            $params[':id'] = $ignoreId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn() > 0;
    }

    // ── Private helpers ─────────────────────────────────────────

    private function buildWhereClause(array $filters): array
    {
        $clauses = [];
        $params = [];

        if (!empty($filters['status']) && in_array($filters['status'], ['draft', 'published'], true)) {
            $clauses[] = 'status = :status';
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['search'])) {
            $clauses[] = '(name_az LIKE :search OR name_ru LIKE :search OR name_en LIKE :search
                        OR sku LIKE :search OR brand LIKE :search OR tags LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['category_id'])) {
            $clauses[] = 'EXISTS (SELECT 1 FROM product_category_pivot pcp WHERE pcp.product_id = products.id AND pcp.category_id = :category_id)';
            $params[':category_id'] = (int)$filters['category_id'];
        }

        if (!empty($filters['stock_status'])) {
            $clauses[] = 'stock_status = :stock_status';
            $params[':stock_status'] = $filters['stock_status'];
        }

        if (isset($filters['price_min']) && $filters['price_min'] !== '') {
            $clauses[] = 'COALESCE(sale_price, price) >= :price_min';
            $params[':price_min'] = (float)$filters['price_min'];
        }

        if (isset($filters['price_max']) && $filters['price_max'] !== '') {
            $clauses[] = 'COALESCE(sale_price, price) <= :price_max';
            $params[':price_max'] = (float)$filters['price_max'];
        }

        $whereSql = $clauses ? 'WHERE ' . implode(' AND ', $clauses) : '';

        return [$whereSql, $params];
    }

    private function buildOrderClause(array $filters): array
    {
        $sort   = $filters['sort'] ?? '';
        $search = $filters['search'] ?? '';

        $explicit = match ($sort) {
            'price_asc'  => 'COALESCE(sale_price, price) ASC',
            'price_desc' => 'COALESCE(sale_price, price) DESC',
            'newest'     => 'created_at DESC',
            'name_asc'   => 'name_az ASC',
            'name_desc'  => 'name_az DESC',
            default      => '',
        };

        if ($explicit !== '') {
            return [$explicit, []];
        }

        // Relevance ordering when there is a search term and no explicit sort.
        if ($search !== '') {
            $sql = 'CASE
                        WHEN name_az = :rel_exact OR name_ru = :rel_exact OR name_en = :rel_exact THEN 1
                        WHEN name_az LIKE :rel_starts OR name_ru LIKE :rel_starts OR name_en LIKE :rel_starts THEN 2
                        ELSE 3
                    END ASC, sort_order ASC, created_at DESC';

            return [$sql, [
                ':rel_exact'  => $search,
                ':rel_starts' => $search . '%',
            ]];
        }

        return ['sort_order ASC, created_at DESC', []];
    }

    private function bindAll(\PDOStatement $stmt, array $params): void
    {
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
    }

    private function syncCategories(int $productId, array $categoryIds): void
    {
        $this->db->prepare('DELETE FROM product_category_pivot WHERE product_id = :pid')
            ->execute([':pid' => $productId]);

        if (empty($categoryIds)) {
            return;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO product_category_pivot (product_id, category_id) VALUES (:pid, :cid)'
        );

        foreach ($categoryIds as $cid) {
            $stmt->execute([':pid' => $productId, ':cid' => (int)$cid]);
        }
    }

    private function syncImages(int $productId, array $images): void
    {
        $this->db->prepare('DELETE FROM product_images WHERE product_id = :pid')
            ->execute([':pid' => $productId]);

        if (empty($images)) {
            return;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO product_images (product_id, url, sort_order) VALUES (:pid, :url, :sort)'
        );

        foreach ($images as $i => $url) {
            if (is_string($url) && trim($url) !== '') {
                $stmt->execute([':pid' => $productId, ':url' => trim($url), ':sort' => $i]);
            }
        }
    }

    private function syncVariants(int $productId, array $variants): void
    {
        $this->db->prepare('DELETE FROM product_variants WHERE product_id = :pid')
            ->execute([':pid' => $productId]);

        if (empty($variants)) {
            return;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO product_variants (product_id, name_az, name_ru, name_en, sku, price, stock_status, sort_order)
             VALUES (:pid, :name_az, :name_ru, :name_en, :sku, :price, :stock_status, :sort)'
        );

        foreach ($variants as $i => $v) {
            if (empty($v['name_az'])) {
                continue;
            }
            $stmt->execute([
                ':pid'          => $productId,
                ':name_az'      => $v['name_az'],
                ':name_ru'      => $v['name_ru'] ?? null,
                ':name_en'      => $v['name_en'] ?? null,
                ':sku'          => $v['sku'] ?? null,
                ':price'        => ($v['price'] ?? '') !== '' ? (float)$v['price'] : null,
                ':stock_status' => $v['stock_status'] ?? 'in_stock',
                ':sort'         => $i,
            ]);
        }
    }

    private function syncAttributes(int $productId, array $attributes): void
    {
        $this->db->prepare('DELETE FROM product_attributes WHERE product_id = :pid')
            ->execute([':pid' => $productId]);

        if (empty($attributes)) {
            return;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO product_attributes (product_id, key_az, key_ru, key_en, value_az, value_ru, value_en, sort_order)
             VALUES (:pid, :key_az, :key_ru, :key_en, :value_az, :value_ru, :value_en, :sort)'
        );

        foreach ($attributes as $i => $attr) {
            if (empty($attr['key_az']) || empty($attr['value_az'])) {
                continue;
            }
            $stmt->execute([
                ':pid'      => $productId,
                ':key_az'   => $attr['key_az'],
                ':key_ru'   => $attr['key_ru'] ?? null,
                ':key_en'   => $attr['key_en'] ?? null,
                ':value_az' => $attr['value_az'],
                ':value_ru' => $attr['value_ru'] ?? null,
                ':value_en' => $attr['value_en'] ?? null,
                ':sort'     => $i,
            ]);
        }
    }

    private function fetchImages(int $productId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM product_images WHERE product_id = :pid ORDER BY sort_order ASC'
        );
        $stmt->execute([':pid' => $productId]);

        return $stmt->fetchAll();
    }

    private function fetchVariants(int $productId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM product_variants WHERE product_id = :pid ORDER BY sort_order ASC'
        );
        $stmt->execute([':pid' => $productId]);

        return $stmt->fetchAll();
    }

    private function fetchAttributes(int $productId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM product_attributes WHERE product_id = :pid ORDER BY sort_order ASC'
        );
        $stmt->execute([':pid' => $productId]);

        return $stmt->fetchAll();
    }

    private function attachCategories(array &$products): void
    {
        if (empty($products)) {
            return;
        }

        $ids = array_map(static fn($p) => (int)$p['id'], $products);
        $map = $this->fetchCategoriesForProducts($ids);

        foreach ($products as &$p) {
            $p['categories'] = $map[(int)$p['id']] ?? [];
        }
    }

    private function fetchCategoriesForProducts(array $productIds): array
    {
        if (empty($productIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($productIds), '?'));

        $stmt = $this->db->prepare(
            "SELECT pcp.product_id, c.id, c.name_az, c.name_ru, c.name_en, c.slug
             FROM product_category_pivot pcp
             INNER JOIN product_categories c ON c.id = pcp.category_id
             WHERE pcp.product_id IN ($placeholders)"
        );

        $stmt->execute($productIds);

        $map = [];
        while ($row = $stmt->fetch()) {
            $pid = (int)$row['product_id'];
            unset($row['product_id']);
            $map[$pid][] = $row;
        }

        return $map;
    }
}
