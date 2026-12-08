<?php
declare(strict_types=1);

final class ProductController
{
    public function __construct(private ProductService $products)
    {
    }

    public function index(): void
    {
        $search = trim((string) ($_GET['search'] ?? ''));
        $categoryId = isset($_GET['category_id']) && $_GET['category_id'] !== ''
            ? filter_var($_GET['category_id'], FILTER_VALIDATE_INT)
            : null;

        if (isset($_GET['category_id']) && $_GET['category_id'] !== '' && $categoryId === false) {
            $this->json(['success' => false, 'message' => 'category_id must be a valid integer.'], 422);
            return;
        }

        $lowStockOnly = filter_var($_GET['low_stock'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $items = $this->products->getAll($search, $categoryId === false ? null : $categoryId, $lowStockOnly);

        $this->json([
            'success' => true,
            'data' => ['products' => $items],
        ]);
    }

    public function show(int $id): void
    {
        $product = $this->products->findById($id);
        if ($product === null) {
            $this->json(['success' => false, 'message' => 'Product not found.'], 404);
            return;
        }

        $this->json(['success' => true, 'data' => ['product' => $product]]);
    }

    public function stats(): void
    {
        $this->json(['success' => true, 'data' => $this->products->getStats()]);
    }

    public function categories(): void
    {
        $this->json(['success' => true, 'data' => ['categories' => $this->products->getCategories()]]);
    }

    public function store(): void
    {
        $data = $this->readRequestData();
        $validated = $this->validateProductData($data, false);

        if (isset($validated['errors'])) {
            $this->json(['success' => false, 'message' => 'Validation failed.', 'errors' => $validated['errors']], 422);
            return;
        }

        $productData = $validated['data'];
        $imagePath = $this->saveUploadedImage();
        if ($imagePath === null && array_key_exists('image', $productData)) {
            $imagePath = $productData['image'];
        }
        unset($productData['image']);

        try {
            $id = $this->products->create($productData, $imagePath);
            $product = $this->products->findById($id);
            $this->json([
                'success' => true,
                'message' => 'Product created successfully.',
                'data' => ['product' => $product],
            ], 201);
        } catch (Throwable $exception) {
            $this->removeImage($imagePath);
            throw $exception;
        }
    }

    public function update(int $id): void
    {
        $data = $this->readRequestData();
        $validated = $this->validateProductData($data, true);

        if (isset($validated['errors'])) {
            $this->json(['success' => false, 'message' => 'Validation failed.', 'errors' => $validated['errors']], 422);
            return;
        }

        $productData = $validated['data'];
        $imagePath = $this->saveUploadedImage();
        if ($imagePath === null && array_key_exists('image', $productData)) {
            $imagePath = $productData['image'];
        }
        unset($productData['image']);

        try {
            $oldImagePath = $this->products->update($id, $productData, $imagePath);

            if ($oldImagePath === null) {
                $this->removeImage($imagePath);
                $this->json(['success' => false, 'message' => 'Product not found.'], 404);
                return;
            }

            if ($imagePath !== null && $oldImagePath !== '' && $oldImagePath !== $imagePath) {
                $this->removeImage($oldImagePath);
            }

            $product = $this->products->findById($id);
            $this->json([
                'success' => true,
                'message' => 'Product updated successfully.',
                'data' => ['product' => $product],
            ]);
        } catch (Throwable $exception) {
            $this->removeImage($imagePath);
            throw $exception;
        }
    }

    public function destroy(int $id): void
    {
        $product = $this->products->delete($id);
        if ($product === null) {
            $this->json(['success' => false, 'message' => 'Product not found.'], 404);
            return;
        }

        $this->removeImage($product['image'] ?? null);
        $this->json(['success' => true, 'message' => 'Product deleted successfully.']);
    }

    private function readRequestData(): array
    {
        $contentType = strtolower((string) ($_SERVER['CONTENT_TYPE'] ?? ''));

        if (str_contains($contentType, 'application/json')) {
            $raw = file_get_contents('php://input');
            if ($raw === false || trim($raw) === '') {
                return [];
            }

            $decoded = json_decode($raw, true);
            return is_array($decoded) ? $decoded : [];
        }

        return $_POST;
    }

    private function validateProductData(array $input, bool $isUpdate): array
    {
        $data = [];
        $errors = [];

        if (!$isUpdate) {
            foreach (['name', 'category_id', 'price', 'stock'] as $required) {
                if (!isset($input[$required]) || trim((string) $input[$required]) === '') {
                    $errors[$required] = "{$required} is required.";
                }
            }
        }

        if (array_key_exists('name', $input)) {
            $name = trim((string) $input['name']);
            if ($name === '' || (function_exists('mb_strlen') ? mb_strlen($name) : strlen($name)) > 150) {
                $errors['name'] = 'Name is required and must not exceed 150 characters.';
            } else {
                $data['name'] = $name;
            }
        }

        if (array_key_exists('category_id', $input)) {
            $categoryId = filter_var($input['category_id'], FILTER_VALIDATE_INT);
            if ($categoryId === false || $categoryId < 1) {
                $errors['category_id'] = 'category_id must be a positive integer.';
            } else {
                $data['category_id'] = $categoryId;
            }
        }

        if (array_key_exists('price', $input)) {
            if (!is_numeric($input['price']) || !is_finite((float) $input['price']) || (float) $input['price'] < 0 || (float) $input['price'] > 99999999.99) {
                $errors['price'] = 'Price must be between 0 and 99,999,999.99 EGP.';
            } else {
                $data['price'] = number_format((float) $input['price'], 2, '.', '');
            }
        }

        if (array_key_exists('stock', $input)) {
            $stock = filter_var($input['stock'], FILTER_VALIDATE_INT);
            if ($stock === false || $stock < 0) {
                $errors['stock'] = 'Stock must be a non-negative integer.';
            } else {
                $data['stock'] = $stock;
            }
        }

        if (array_key_exists('description', $input)) {
            $data['description'] = trim((string) $input['description']);
        }

        // Existing frontend images may be an external HTTPS URL or a relative
        // path inside the frontend's imges directory. Uploaded files use `image`.
        if (array_key_exists('image_url', $input)) {
            $image = trim((string) $input['image_url']);
            if ($image !== '') {
                $isHttpUrl = filter_var($image, FILTER_VALIDATE_URL)
                    && in_array(strtolower((string) parse_url($image, PHP_URL_SCHEME)), ['http', 'https'], true);
                $isLocalAsset = str_starts_with($image, 'imges/') && !str_contains($image, '..');
                $isUploadedAsset = str_starts_with($image, '/uploads/products/') && !str_contains($image, '..');

                if (!$isHttpUrl && !$isLocalAsset && !$isUploadedAsset) {
                    $errors['image_url'] = 'Image must be an HTTP/HTTPS URL, an imges/ path, or an uploaded product image path.';
                } elseif (strlen($image) > 255) {
                    $errors['image_url'] = 'Image path must not exceed 255 characters.';
                } else {
                    $data['image'] = $image;
                }
            }
        }

        if ($isUpdate && $data === [] && !$this->hasUploadedImage()) {
            $errors['product'] = 'Send at least one field or a new image to update.';
        }

        return $errors === [] ? ['data' => $data] : ['errors' => $errors];
    }

    private function hasUploadedImage(): bool
    {
        return isset($_FILES['image'])
            && is_array($_FILES['image'])
            && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    }

    /** Saves an optional uploaded image and returns its public relative path. */
    private function saveUploadedImage(): ?string
    {
        if (!$this->hasUploadedImage()) {
            return null;
        }

        $file = $_FILES['image'];
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Image upload failed.');
        }

        if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
            throw new RuntimeException('Image size must not exceed 5 MB.');
        }

        $temporaryPath = (string) ($file['tmp_name'] ?? '');
        if ($temporaryPath === '' || !is_uploaded_file($temporaryPath)) {
            throw new RuntimeException('Invalid uploaded image.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($temporaryPath);
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($extensions[$mimeType])) {
            throw new RuntimeException('Image must be JPG, PNG, or WEBP.');
        }

        $uploadDirectory = __DIR__ . '/../public/uploads/products';
        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true) && !is_dir($uploadDirectory)) {
            throw new RuntimeException('Could not create the image upload directory.');
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $extensions[$mimeType];
        $destination = $uploadDirectory . '/' . $fileName;

        if (!move_uploaded_file($temporaryPath, $destination)) {
            throw new RuntimeException('Could not save the uploaded image.');
        }

        return '/uploads/products/' . $fileName;
    }

    private function removeImage(?string $imagePath): void
    {
        if (!$imagePath || !str_starts_with($imagePath, '/uploads/products/')) {
            return;
        }

        $fileName = basename($imagePath);
        $fullPath = __DIR__ . '/../public/uploads/products/' . $fileName;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    private function json(array $payload, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
