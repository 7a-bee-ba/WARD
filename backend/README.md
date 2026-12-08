# Ward - Manage Products API (PHP + MySQL)

The PHP API for Ward Store, including product management, product details, checkout, orders, customers, dashboard metrics, and contact messages. It uses the requested structure:

- `services/ProductService.php` - database queries and product operations.
- `controllers/ProductController.php` - request handling, validation, and JSON responses.
- `routes/api.php` - API route definitions.

It also includes a PDO database connection, SQL schema, and an upload folder for product images.

## 1. Requirements

- PHP 8.1+ with `pdo_mysql` and `fileinfo` enabled.
- MySQL / MariaDB (XAMPP is fine).
- Apache `mod_rewrite` enabled when using the `.htaccess` routing.

## 2. Setup with XAMPP

1. Copy the complete `ward-store-integrated` project folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** from XAMPP Control Panel.
3. Open phpMyAdmin and import `backend/database/schema.sql`.
4. Import `backend/database/seed_products.sql` to restore the 60 original frontend products.
5. Import `backend/database/commerce_schema.sql` to create customer, order, order-item, and message tables. Run it once; it does not drop existing product data.
6. The default database settings are in `backend/config/database.php`:
   - Database: `ward_store`
   - Username: `ward_app`
   - Password: `WardStore2026!`
   Change these defaults in `config/database.php` to the credentials configured on this computer. `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` environment variables override the file defaults.
7. Make sure `backend/public/uploads/products` is writable by the web server.

For an existing `ward_store` database that already has the product tables/data, do not re-import `schema.sql` or `seed_products.sql`; import only `database/commerce_schema.sql`.

The API base URL will be:

`http://localhost/ward-store-integrated/backend/public/api`

For example, open `http://localhost/ward-store-integrated/backend/public/api/products` in your browser.

You can also run it locally without Apache rewrite rules:

```bash
php -S 127.0.0.1:8000 -t public
```

Then use `http://127.0.0.1:8000/api` as the API base URL.

## 3. API endpoints

| Method | Endpoint | Purpose |
|---|---|---|
| GET | `/api/products` | Get all products |
| GET | `/api/products?search=rose` | Search by product name or category |
| GET | `/api/products?category_id=1` | Filter by category |
| GET | `/api/products?low_stock=true` | Only products with stock <= 4 |
| GET | `/api/products/{id}` | Get one product |
| GET | `/api/products/stats` | Total products, categories, and low-stock products |
| GET | `/api/categories` | Get categories for the form dropdown |
| GET | `/api/dashboard/stats` | Admin dashboard metrics |
| POST | `/api/orders` | Place order, save customer, and reduce stock atomically |
| GET | `/api/orders` | List/filter orders |
| GET | `/api/orders/{id}` | Read an order and its item snapshots |
| PATCH | `/api/orders/{id}/status` | Update status; cancelling returns stock |
| GET | `/api/customers` | List customers |
| POST | `/api/messages` | Save a public contact message |
| GET | `/api/messages` | Admin message inbox |
| PATCH | `/api/messages/{id}/read` | Mark message read/unread |
| DELETE | `/api/messages/{id}` | Delete a message |
| POST | `/api/products` | Add a product |
| PUT | `/api/products/{id}` | Edit a product (JSON body) |
| POST + `_method=PUT` | `/api/products/{id}` | Edit a product using `FormData`, including an image |
| DELETE | `/api/products/{id}` | Delete a product |

### Add product - JSON example

```json
{
  "name": "Garden Rose",
  "category_id": 1,
  "price": 45,
  "stock": 30,
  "description": "Fresh red roses"
}
```

### Add product - image upload

Use `multipart/form-data` with these fields: `name`, `category_id`, `price`, `stock`, optional `description`, optional `image_url` (HTTPS URL or `imges/...` frontend path), and optional file field named `image`.
Supported uploaded image formats: JPG, PNG, WEBP. Maximum image size: 5 MB. An uploaded file takes priority over `image_url`.

### Edit product with an image (FormData)

Send `POST /api/products/PRODUCT_ID` as `multipart/form-data` and include `_method=PUT`. Include the fields you want to update and optionally `image`.

For a JSON update, send the normal HTTP `PUT` method to `/api/products/PRODUCT_ID`.

## 4. Example JavaScript calls

Set the API base URL once:

```js
const API_BASE_URL = "http://localhost/ward-store-integrated/backend/public/api";
```

Get products and stats:

```js
const [productsResponse, statsResponse] = await Promise.all([
  fetch(`${API_BASE_URL}/products`).then((response) => response.json()),
  fetch(`${API_BASE_URL}/products/stats`).then((response) => response.json()),
]);

const products = productsResponse.data.products;
const stats = statsResponse.data;
```

Add a product with an image:

```js
const formData = new FormData();
formData.append("name", "Garden Rose");
formData.append("category_id", "1");
formData.append("price", "45");
formData.append("stock", "30");
formData.append("image", imageInput.files[0]);

const response = await fetch(`${API_BASE_URL}/products`, {
  method: "POST",
  body: formData,
});
const result = await response.json();
```

Edit a product with an image:

```js
const formData = new FormData();
formData.append("_method", "PUT");
formData.append("name", "Garden Rose Updated");
formData.append("category_id", "1");
formData.append("price", "50");
formData.append("stock", "25");
if (imageInput.files[0]) {
  formData.append("image", imageInput.files[0]);
}

const response = await fetch(`${API_BASE_URL}/products/PRODUCT_ID`, {
  method: "POST",
  body: formData,
});
const result = await response.json();
```

Delete a product:

```js
const response = await fetch(`${API_BASE_URL}/products/PRODUCT_ID`, {
  method: "DELETE",
});
const result = await response.json();
```

## 5. Response format

Successful product list response:

```json
{
  "success": true,
  "data": {
    "products": []
  }
}
```

The product's `category` field contains the category name. Its `image` field is a path such as `/uploads/products/abc123.jpg`. To display it when frontend and backend use different origins, prepend the backend public URL (the part before `/api`).

Stats response contains `total_products`, `total_categories`, `low_stock`, and `low_stock_threshold`. The low-stock rule matches the supplied frontend: `stock < 5` (implemented as `stock <= 4`). Change `ProductService::LOW_STOCK_THRESHOLD` if your design uses another threshold.

## Notes

- The seven categories shown in the supplied design are inserted by `database/schema.sql`.
- Import `database/seed_products.sql` after `schema.sql` to restore the 60 products from the supplied frontend.
- CORS is open for local development. Restrict it to your frontend origin before deployment.
- This backend does not include authentication / admin authorization. Add that before exposing product-management operations publicly.


## Store pages

- Clicking a product card in `shop.html` opens `products.html?id=PRODUCT_ID`. The details page calls `GET /api/products/{id}` directly.
- The product details page adds the chosen product to the shared local browser cart.
- `cart.html` posts checkout details and item IDs/quantities to `POST /api/orders`. The server fetches current prices, checks available stock, records the order, and decreases stock in one transaction.
- `contact.html` posts messages to `POST /api/messages`; the admin inbox is `messages.html`.
- Admin pages: `admin-dashboard.html`, `orders.html`, `users.html`, `messages.html`, and `manage-products.html`. The Users page lists customers created by checkout; there is no user registration/login feature yet.

For an existing database, import only `database/commerce_schema.sql` to add the new commerce tables without deleting the existing products. For a fresh install, import `schema.sql`, then `seed_products.sql`, then `commerce_schema.sql`.
