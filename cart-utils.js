// Shared cart helpers used by the home, shop, product details, and cart pages.
const WARD_CART_KEY = "bloomyCart";
const WARD_API_BASE_URL = new URL("backend/public/api", window.location.href).toString().replace(/\/$/, "");
const WARD_API_PUBLIC_URL = new URL("backend/public", window.location.href).toString().replace(/\/$/, "");

function getWardCart() {
    try {
        const value = JSON.parse(localStorage.getItem(WARD_CART_KEY) || "[]");
        return Array.isArray(value) ? value : [];
    } catch {
        return [];
    }
}

function saveWardCart(cart) {
    localStorage.setItem(WARD_CART_KEY, JSON.stringify(cart));
    updateWardCartCount();
}

function getWardCartCount() {
    return getWardCart().reduce((total, item) => total + Math.max(0, Number(item.quantity) || 0), 0);
}

function updateWardCartCount() {
    const count = getWardCartCount();
    document.querySelectorAll("#cart-count").forEach(element => {
        element.textContent = String(count);
    });
}

function resolveWardImage(imagePath) {
    if (!imagePath) return "";
    const value = String(imagePath).trim();
    if (/^https?:\/\//i.test(value)) return value;
    if (value.startsWith("/uploads/products/")) return `${WARD_API_PUBLIC_URL}${value}`;
    return new URL(value, window.location.href).toString();
}

function formatWardPrice(value) {
    return `${Number(value || 0).toLocaleString("en-EG", { maximumFractionDigits: 2 })} EGP`;
}

function addWardCartItem(product, quantity = 1) {
    const productId = Number(product.id);
    const amount = Math.max(1, Number(quantity) || 1);
    const availableStock = Number(product.stock ?? 0);
    if (!Number.isInteger(productId) || productId < 1) throw new Error("This product does not have a valid product ID.");
    if (availableStock < 1) throw new Error("This product is currently out of stock.");

    const cart = getWardCart();
    const existing = cart.find(item => Number(item.id ?? item.product_id) === productId);
    const currentQuantity = Number(existing?.quantity || 0);
    if (currentQuantity + amount > availableStock) {
        throw new Error(`Only ${availableStock} item(s) are available in stock.`);
    }

    const cartItem = {
        id: productId,
        product_id: productId,
        name: String(product.name || "Product"),
        category: String(product.category || ""),
        price: Number(product.price || 0),
        image: String(product.image || ""),
        stock: availableStock,
        quantity: currentQuantity + amount
    };

    if (existing) Object.assign(existing, cartItem);
    else cart.push(cartItem);
    saveWardCart(cart);
    return cart;
}

updateWardCartCount();
