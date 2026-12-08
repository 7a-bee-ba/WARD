<?php
declare(strict_types=1);

final class ProductService
{
    // Products with stock less than or equal to this value are considered low stock.
    public const LOW_STOCK_THRESHOLD = 4;

    public function __construct(private PDO $db)
    {
    }

    public function getAll(string $search = '', ?int $categoryId = null, bool $lowStockOnly = false): array
    {
        $conditions = [];
        $params = [];

        if ($search !== '') {
            $conditions[] = '(p.name LIKE :product_search OR c.name LIKE :category_search)';
            $keyword = '%' . $search . '%';
            $params['product_search'] = $keyword;
            $params['category_search'] = $keyword;
        }

        if ($categoryId !== null) {
            $conditions[] = 'p.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }

        if ($lowStockOnly) {
            $conditions[] = 'p.stock <= :low_stock_threshold';
            $params['low_stock_threshold'] = self::LOW_STOCK_THRESHOLD;
        }

        $sql = $this->baseSelect();
        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql .= ' ORDER BY p.id ASC';

        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $statement = $this->db->prepare($this->baseSelect() . ' WHERE p.id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $product = $statement->fetch();
        return $product ?: null;
    }

    public function getStats(): array
    {
        $totalProducts = (int) $this->db
            ->query('SELECT COUNT(*) FROM products')
            ->fetchColumn();

        $totalCategories = (int) $this->db
            ->query('SELECT COUNT(*) FROM categories')
            ->fetchColumn();

        $lowStockStatement = $this->db->prepare(
            'SELECT COUNT(*) FROM products WHERE stock <= :threshold'
        );
        $lowStockStatement->execute(['threshold' => self::LOW_STOCK_THRESHOLD]);
        $lowStockProducts = (int) $lowStockStatement->fetchColumn();

        return [
            'total_products' => $totalProducts,
            'total_categories' => $totalCategories,
            'low_stock' => $lowStockProducts,
            'low_stock_threshold' => self::LOW_STOCK_THRESHOLD,
        ];
    }

    public function getCategories(): array
    {
        $statement = $this->db->query('SELECT id, name FROM categories ORDER BY name ASC');
        return $statement->fetchAll();
    }

    public function create(array $data, ?string $imagePath): int
    {
        $sql = 'INSERT INTO products (name, category_id, price, stock, description, image)
                VALUES (:name, :category_id, :price, :stock, :description, :image)';

        $statement = $this->db->prepare($sql);
        $statement->execute([
            'name' => $data['name'],
            'category_id' => $data['category_id'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'description' => $data['description'] ?? null,
            'image' => $imagePath,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Updates only the fields supplied in $data. Returns the previous image path,
     * or null when the product does not exist / no image was replaced.
     */
    public function update(int $id, array $data, ?string $newImagePath = null): ?string
    {
        $current = $this->findById($id);
        if ($current === null) {
            return null;
        }

        $allowedFields = ['name', 'category_id', 'price', 'stock', 'description'];
        $sets = [];
        $params = ['id' => $id];

        foreach ($allowedFields as $field) {
            if (array_key_exists($field, $data)) {
                $sets[] = "{$field} = :{$field}";
                $params[$field] = $data[$field];
            }
        }

        if ($newImagePath !== null) {
            $sets[] = 'image = :image';
            $params['image'] = $newImagePath;
        }

        if ($sets === []) {
            return '';
        }

        $sets[] = 'updated_at = CURRENT_TIMESTAMP';
        $sql = 'UPDATE products SET ' . implode(', ', $sets) . ' WHERE id = :id';
        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return $newImagePath !== null ? ($current['image'] ?? null) : '';
    }

    /** Returns the deleted product row, or null when it does not exist. */
    public function delete(int $id): ?array
    {
        $product = $this->findById($id);
        if ($product === null) {
            return null;
        }

        $statement = $this->db->prepare('DELETE FROM products WHERE id = :id');
        $statement->execute(['id' => $id]);
        return $product;
    }

    private function baseSelect(): string
    {
        return 'SELECT
                    p.id,
                    p.name,
                    p.category_id,
                    c.name AS category,
                    p.price,
                    p.stock,
                    p.description,
                    p.image,
                    p.created_at,
                    p.updated_at
                FROM products p
                INNER JOIN categories c ON c.id = p.category_id';
    }
}
