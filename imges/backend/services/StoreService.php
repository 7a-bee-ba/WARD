<?php
declare(strict_types=1);

final class StoreConflictException extends RuntimeException
{
}

final class StoreService
{
    public const SHIPPING_FEE = 10.00;
    private const ORDER_STATUSES = ['pending', 'processing', 'shipped', 'completed', 'cancelled'];

    public function __construct(private PDO $db)
    {
    }

    public function getDashboardStats(): array
    {
        $productCount = (int) $this->db->query('SELECT COUNT(*) FROM products')->fetchColumn();
        $orderStats = $this->db->query(
            "SELECT COUNT(*) AS total_orders,
                    COALESCE(SUM(CASE WHEN status <> 'cancelled' THEN total ELSE 0 END), 0) AS total_revenue,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_orders
             FROM orders"
        )->fetch();
        $customerCount = (int) $this->db->query('SELECT COUNT(*) FROM customers')->fetchColumn();
        $unreadMessages = (int) $this->db->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn();
        $lowStock = (int) $this->db->query('SELECT COUNT(*) FROM products WHERE stock <= 4')->fetchColumn();

        return [
            'total_products' => $productCount,
            'total_orders' => (int) ($orderStats['total_orders'] ?? 0),
            'total_revenue' => (float) ($orderStats['total_revenue'] ?? 0),
            'pending_orders' => (int) ($orderStats['pending_orders'] ?? 0),
            'total_customers' => $customerCount,
            'unread_messages' => $unreadMessages,
            'low_stock' => $lowStock,
        ];
    }

    public function createOrder(array $customer, array $items, string $notes = ''): array
    {
        if ($items === []) {
            throw new InvalidArgumentException('Your cart is empty.');
        }

        // Combine duplicate product IDs before reserving stock.
        $quantities = [];
        foreach ($items as $item) {
            $productId = (int) $item['product_id'];
            $quantities[$productId] = ($quantities[$productId] ?? 0) + (int) $item['quantity'];
        }

        $this->db->beginTransaction();
        try {
            $customerQuery = $this->db->prepare('SELECT id FROM customers WHERE email = :email LIMIT 1 FOR UPDATE');
            $customerQuery->execute(['email' => $customer['email']]);
            $customerId = $customerQuery->fetchColumn();

            if ($customerId) {
                $updateCustomer = $this->db->prepare(
                    'UPDATE customers SET full_name = :full_name, phone = :phone, address = :address, updated_at = CURRENT_TIMESTAMP WHERE id = :id'
                );
                $updateCustomer->execute([
                    'full_name' => $customer['name'],
                    'phone' => $customer['phone'],
                    'address' => $customer['address'],
                    'id' => $customerId,
                ]);
                $customerId = (int) $customerId;
            } else {
                $insertCustomer = $this->db->prepare(
                    'INSERT INTO customers (full_name, email, phone, address) VALUES (:full_name, :email, :phone, :address)'
                );
                $insertCustomer->execute([
                    'full_name' => $customer['name'],
                    'email' => $customer['email'],
                    'phone' => $customer['phone'],
                    'address' => $customer['address'],
                ]);
                $customerId = (int) $this->db->lastInsertId();
            }

            $productQuery = $this->db->prepare(
                'SELECT id, name, price, stock FROM products WHERE id = :id FOR UPDATE'
            );
            $updateStock = $this->db->prepare(
                'UPDATE products SET stock = stock - :quantity WHERE id = :id AND stock >= :quantity_check'
            );

            $orderLines = [];
            $subtotal = 0.0;
            foreach ($quantities as $productId => $quantity) {
                $productQuery->execute(['id' => $productId]);
                $product = $productQuery->fetch();
                if (!$product) {
                    throw new StoreConflictException("Product #{$productId} is no longer available.");
                }
                if ((int) $product['stock'] < $quantity) {
                    throw new StoreConflictException("Not enough stock for {$product['name']}. Available: {$product['stock']}.");
                }

                $unitPrice = (float) $product['price'];
                $lineTotal = round($unitPrice * $quantity, 2);
                $subtotal += $lineTotal;
                $orderLines[] = [
                    'product_id' => (int) $product['id'],
                    'product_name' => $product['name'],
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'line_total' => $lineTotal,
                ];

                $updateStock->execute([
                    'quantity' => $quantity,
                    'id' => $productId,
                    'quantity_check' => $quantity,
                ]);
                if ($updateStock->rowCount() !== 1) {
                    throw new StoreConflictException("Stock changed while placing the order for {$product['name']}. Please try again.");
                }
            }

            $shipping = self::SHIPPING_FEE;
            $total = round($subtotal + $shipping, 2);
            $orderNumber = 'WRD-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $insertOrder = $this->db->prepare(
                'INSERT INTO orders
                    (order_number, customer_id, customer_name, customer_email, customer_phone, shipping_address, notes, status, subtotal, shipping_fee, total)
                 VALUES
                    (:order_number, :customer_id, :customer_name, :customer_email, :customer_phone, :shipping_address, :notes, :status, :subtotal, :shipping_fee, :total)'
            );
            $insertOrder->execute([
                'order_number' => $orderNumber,
                'customer_id' => $customerId,
                'customer_name' => $customer['name'],
                'customer_email' => $customer['email'],
                'customer_phone' => $customer['phone'],
                'shipping_address' => $customer['address'],
                'notes' => $notes !== '' ? $notes : null,
                'status' => 'pending',
                'subtotal' => number_format($subtotal, 2, '.', ''),
                'shipping_fee' => number_format($shipping, 2, '.', ''),
                'total' => number_format($total, 2, '.', ''),
            ]);
            $orderId = (int) $this->db->lastInsertId();

            $insertLine = $this->db->prepare(
                'INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, line_total)
                 VALUES (:order_id, :product_id, :product_name, :unit_price, :quantity, :line_total)'
            );
            foreach ($orderLines as $line) {
                $insertLine->execute([
                    'order_id' => $orderId,
                    'product_id' => $line['product_id'],
                    'product_name' => $line['product_name'],
                    'unit_price' => number_format($line['unit_price'], 2, '.', ''),
                    'quantity' => $line['quantity'],
                    'line_total' => number_format($line['line_total'], 2, '.', ''),
                ]);
            }

            $this->db->commit();
            return $this->getOrderById($orderId) ?? [];
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function getOrders(string $status = '', string $search = ''): array
    {
        $conditions = [];
        $params = [];
        if ($status !== '') {
            $conditions[] = 'o.status = :status';
            $params['status'] = $status;
        }
        if ($search !== '') {
            $conditions[] = '(o.order_number LIKE :order_search OR o.customer_name LIKE :name_search OR o.customer_email LIKE :email_search)';
            $keyword = '%' . $search . '%';
            $params['order_search'] = $keyword;
            $params['name_search'] = $keyword;
            $params['email_search'] = $keyword;
        }

        $sql = 'SELECT o.id, o.order_number, o.customer_name, o.customer_email, o.customer_phone,
                       o.status, o.subtotal, o.shipping_fee, o.total, o.created_at,
                       (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS items_count
                FROM orders o';
        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql .= ' ORDER BY o.created_at DESC, o.id DESC';
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function getOrderById(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM orders WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $order = $statement->fetch();
        if (!$order) {
            return null;
        }
        $items = $this->db->prepare(
            'SELECT id, product_id, product_name, unit_price, quantity, line_total FROM order_items WHERE order_id = :order_id ORDER BY id ASC'
        );
        $items->execute(['order_id' => $id]);
        $order['items'] = $items->fetchAll();
        return $order;
    }

    public function updateOrderStatus(int $id, string $status): ?array
    {
        if (!in_array($status, self::ORDER_STATUSES, true)) {
            throw new InvalidArgumentException('Invalid order status.');
        }

        $this->db->beginTransaction();
        try {
            $query = $this->db->prepare('SELECT id, status FROM orders WHERE id = :id FOR UPDATE');
            $query->execute(['id' => $id]);
            $order = $query->fetch();
            if (!$order) {
                $this->db->rollBack();
                return null;
            }

            $currentStatus = (string) $order['status'];
            if ($currentStatus === 'cancelled' && $status !== 'cancelled') {
                throw new InvalidArgumentException('A cancelled order cannot be reopened.');
            }

            if ($currentStatus !== 'cancelled' && $status === 'cancelled') {
                $items = $this->db->prepare('SELECT product_id, quantity FROM order_items WHERE order_id = :order_id AND product_id IS NOT NULL');
                $items->execute(['order_id' => $id]);
                $restore = $this->db->prepare('UPDATE products SET stock = stock + :quantity WHERE id = :id');
                foreach ($items->fetchAll() as $item) {
                    $restore->execute(['quantity' => (int) $item['quantity'], 'id' => (int) $item['product_id']]);
                }
            }

            $update = $this->db->prepare('UPDATE orders SET status = :status, updated_at = CURRENT_TIMESTAMP WHERE id = :id');
            $update->execute(['status' => $status, 'id' => $id]);
            $this->db->commit();
            return $this->getOrderById($id);
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function getCustomers(string $search = ''): array
    {
        $sql = 'SELECT c.id, c.full_name, c.email, c.phone, c.address, c.created_at,
                       (SELECT COUNT(*) FROM orders o WHERE o.customer_id = c.id) AS orders_count,
                       COALESCE((SELECT SUM(o.total) FROM orders o WHERE o.customer_id = c.id AND o.status <> \'cancelled\'), 0) AS total_spent,
                       (SELECT MAX(o.created_at) FROM orders o WHERE o.customer_id = c.id) AS last_order_at
                FROM customers c';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE c.full_name LIKE :name_search OR c.email LIKE :email_search OR c.phone LIKE :phone_search';
            $keyword = '%' . $search . '%';
            $params = ['name_search' => $keyword, 'email_search' => $keyword, 'phone_search' => $keyword];
        }
        $sql .= ' ORDER BY c.created_at DESC';
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function createMessage(array $message): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO messages (name, email, phone, subject, message) VALUES (:name, :email, :phone, :subject, :message)'
        );
        $statement->execute([
            'name' => $message['name'],
            'email' => $message['email'],
            'phone' => $message['phone'] !== '' ? $message['phone'] : null,
            'subject' => $message['subject'] !== '' ? $message['subject'] : null,
            'message' => $message['message'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function getMessages(bool $unreadOnly = false): array
    {
        $sql = 'SELECT id, name, email, phone, subject, message, is_read, created_at FROM messages';
        if ($unreadOnly) {
            $sql .= ' WHERE is_read = 0';
        }
        $sql .= ' ORDER BY created_at DESC, id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function setMessageRead(int $id, bool $isRead): bool
    {
        $statement = $this->db->prepare('UPDATE messages SET is_read = :is_read WHERE id = :id');
        $statement->execute(['is_read' => $isRead ? 1 : 0, 'id' => $id]);
        return $statement->rowCount() > 0 || $this->messageExists($id);
    }

    public function deleteMessage(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM messages WHERE id = :id');
        $statement->execute(['id' => $id]);
        return $statement->rowCount() > 0;
    }

    private function messageExists(int $id): bool
    {
        $statement = $this->db->prepare('SELECT 1 FROM messages WHERE id = :id');
        $statement->execute(['id' => $id]);
        return (bool) $statement->fetchColumn();
    }
}
