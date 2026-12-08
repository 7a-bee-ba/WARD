<?php
declare(strict_types=1);

final class StoreController
{
    public function __construct(private StoreService $store)
    {
    }

    public function dashboard(): void
    {
        $this->json(['success' => true, 'data' => $this->store->getDashboardStats()]);
    }

    public function createOrder(): void
    {
        $input = $this->readJson();
        $customerInput = is_array($input['customer'] ?? null) ? $input['customer'] : [];
        $itemsInput = is_array($input['items'] ?? null) ? $input['items'] : [];
        $errors = [];

        $customer = [
            'name' => trim((string) ($customerInput['name'] ?? '')),
            'email' => trim((string) ($customerInput['email'] ?? '')),
            'phone' => trim((string) ($customerInput['phone'] ?? '')),
            'address' => trim((string) ($customerInput['address'] ?? '')),
        ];
        if ($customer['name'] === '' || strlen($customer['name']) > 150) $errors['name'] = 'Enter your name (up to 150 characters).';
        if (!filter_var($customer['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
        if ($customer['phone'] === '' || strlen($customer['phone']) > 40) $errors['phone'] = 'Enter a valid phone number.';
        if ($customer['address'] === '' || strlen($customer['address']) > 500) $errors['address'] = 'Enter your delivery address.';

        $items = [];
        foreach ($itemsInput as $index => $item) {
            if (!is_array($item)) {
                $errors['items'] = 'Invalid cart item.';
                break;
            }
            $productId = filter_var($item['product_id'] ?? $item['id'] ?? null, FILTER_VALIDATE_INT);
            $quantity = filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT);
            if ($productId === false || $productId === null || $productId < 1 || $quantity === false || $quantity === null || $quantity < 1 || $quantity > 100) {
                $errors['items'] = 'Each cart item needs a valid product ID and quantity (1–100).';
                break;
            }
            $items[] = ['product_id' => $productId, 'quantity' => $quantity];
        }
        if ($items === []) $errors['items'] = 'Your cart is empty.';

        $notes = trim((string) ($input['notes'] ?? ''));
        if (strlen($notes) > 1000) $errors['notes'] = 'Notes must not exceed 1000 characters.';
        if ($errors !== []) {
            $this->json(['success' => false, 'message' => 'Please check the checkout details.', 'errors' => $errors], 422);
            return;
        }

        try {
            $order = $this->store->createOrder($customer, $items, $notes);
            $this->json(['success' => true, 'message' => 'Your order was placed successfully.', 'data' => ['order' => $order]], 201);
        } catch (InvalidArgumentException $exception) {
            $this->json(['success' => false, 'message' => $exception->getMessage()], 422);
        } catch (StoreConflictException $exception) {
            $this->json(['success' => false, 'message' => $exception->getMessage()], 409);
        }
    }

    public function orders(): void
    {
        $status = trim((string) ($_GET['status'] ?? ''));
        $search = trim((string) ($_GET['search'] ?? ''));
        $allowedStatuses = ['', 'pending', 'processing', 'shipped', 'completed', 'cancelled'];
        if (!in_array($status, $allowedStatuses, true)) {
            $this->json(['success' => false, 'message' => 'Invalid order status.'], 422);
            return;
        }
        $this->json(['success' => true, 'data' => ['orders' => $this->store->getOrders($status, $search)]]);
    }

    public function order(int $id): void
    {
        $order = $this->store->getOrderById($id);
        if (!$order) {
            $this->json(['success' => false, 'message' => 'Order not found.'], 404);
            return;
        }
        $this->json(['success' => true, 'data' => ['order' => $order]]);
    }

    public function updateOrderStatus(int $id): void
    {
        $input = $this->readJson();
        $status = trim((string) ($input['status'] ?? ''));
        try {
            $order = $this->store->updateOrderStatus($id, $status);
            if (!$order) {
                $this->json(['success' => false, 'message' => 'Order not found.'], 404);
                return;
            }
            $this->json(['success' => true, 'message' => 'Order status updated.', 'data' => ['order' => $order]]);
        } catch (InvalidArgumentException $exception) {
            $this->json(['success' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function customers(): void
    {
        $search = trim((string) ($_GET['search'] ?? ''));
        $this->json(['success' => true, 'data' => ['customers' => $this->store->getCustomers($search)]]);
    }

    public function messages(): void
    {
        $unreadOnly = filter_var($_GET['unread'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $this->json(['success' => true, 'data' => ['messages' => $this->store->getMessages($unreadOnly)]]);
    }

    public function createMessage(): void
    {
        $input = $this->readJson();
        $message = [
            'name' => trim((string) ($input['name'] ?? '')),
            'email' => trim((string) ($input['email'] ?? '')),
            'phone' => trim((string) ($input['phone'] ?? '')),
            'subject' => trim((string) ($input['subject'] ?? '')),
            'message' => trim((string) ($input['message'] ?? '')),
        ];
        $errors = [];
        if ($message['name'] === '' || strlen($message['name']) > 150) $errors['name'] = 'Enter your name.';
        if (!filter_var($message['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
        if ($message['subject'] !== '' && strlen($message['subject']) > 180) $errors['subject'] = 'Subject is too long.';
        if ($message['message'] === '' || strlen($message['message']) > 5000) $errors['message'] = 'Message is required and must be under 5000 characters.';
        if ($errors !== []) {
            $this->json(['success' => false, 'message' => 'Please check the message details.', 'errors' => $errors], 422);
            return;
        }
        $id = $this->store->createMessage($message);
        $this->json(['success' => true, 'message' => 'Your message was sent successfully.', 'data' => ['id' => $id]], 201);
    }

    public function setMessageRead(int $id): void
    {
        $input = $this->readJson();
        $isRead = filter_var($input['is_read'] ?? true, FILTER_VALIDATE_BOOLEAN);
        if (!$this->store->setMessageRead($id, $isRead)) {
            $this->json(['success' => false, 'message' => 'Message not found.'], 404);
            return;
        }
        $this->json(['success' => true, 'message' => 'Message updated.']);
    }

    public function deleteMessage(int $id): void
    {
        if (!$this->store->deleteMessage($id)) {
            $this->json(['success' => false, 'message' => 'Message not found.'], 404);
            return;
        }
        $this->json(['success' => true, 'message' => 'Message deleted.']);
    }

    private function readJson(): array
    {
        $raw = file_get_contents('php://input');
        if ($raw === false || trim($raw) === '') return [];
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    private function json(array $payload, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
