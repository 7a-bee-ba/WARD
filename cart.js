const SHIPPING = 100;

const cartItemsContainer = document.getElementById("cart-items");
const emptyCartMessage = document.getElementById("empty-cart");
const checkoutPanel = document.getElementById("checkout-panel");
const checkoutForm = document.getElementById("checkout-form");
const checkoutMessage = document.getElementById("checkout-message");
const placeOrderButton = document.getElementById("place-order-btn");

function escapeCartHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
    })[character]);
}

function renderCart() {
    const cart = getWardCart();
    cartItemsContainer.innerHTML = "";
    emptyCartMessage.hidden = cart.length > 0;

    let subtotal = 0;
    cart.forEach((item, index) => {
        const price = Number(item.price) || 0;
        const quantity = Number(item.quantity) || 1;
        const lineTotal = price * quantity;
        subtotal += lineTotal;

        const row = document.createElement("div");
        row.className = "cart-item";
        row.innerHTML = `
            <div class="product-info">
                <img src="${escapeCartHTML(resolveWardImage(item.image))}" alt="${escapeCartHTML(item.name)}">
                <div><h3>${escapeCartHTML(item.name)}</h3><small>${escapeCartHTML(item.category || "Ward Collection")}</small></div>
            </div>
            <span class="item-price">${formatWardPrice(price)}</span>
            <div class="quantity-control">
                <button type="button" class="minus" aria-label="Decrease quantity">−</button>
                <span>${quantity}</span>
                <button type="button" class="plus" aria-label="Increase quantity">+</button>
            </div>
            <strong class="item-total">${formatWardPrice(lineTotal)}</strong>
            <button type="button" class="remove-btn" aria-label="Remove ${escapeCartHTML(item.name)}">×</button>
        `;

        row.querySelector(".minus").disabled = quantity <= 1;
        row.querySelector(".plus").disabled = quantity >= Number(item.stock ?? 99);
        row.querySelector(".minus").addEventListener("click", () => {
            const updated = getWardCart();
            updated[index].quantity = Math.max(1, Number(updated[index].quantity) - 1);
            saveWardCart(updated);
            renderCart();
        });
        row.querySelector(".plus").addEventListener("click", () => {
            const updated = getWardCart();
            const stock = Number(updated[index].stock ?? 99);
            if (Number(updated[index].quantity) >= stock) {
                alert(`Only ${stock} item(s) are available.`);
                return;
            }
            updated[index].quantity = Number(updated[index].quantity) + 1;
            saveWardCart(updated);
            renderCart();
        });
        row.querySelector(".remove-btn").addEventListener("click", () => {
            const updated = getWardCart();
            updated.splice(index, 1);
            saveWardCart(updated);
            renderCart();
        });
        cartItemsContainer.appendChild(row);
    });

    const shipping = cart.length ? SHIPPING : 0;
    document.getElementById("subtotal").textContent = formatWardPrice(subtotal);
    document.getElementById("shipping").textContent = formatWardPrice(shipping);
    document.getElementById("total").textContent = formatWardPrice(subtotal + shipping);
    updateWardCartCount();
}

document.getElementById("checkout").addEventListener("click", () => {
    const cart = getWardCart();
    if (cart.length === 0) {
        alert("Your cart is empty!");
        return;
    }
    const missingProductId = cart.some(item => !Number(item.id ?? item.product_id));
    if (missingProductId) {
        alert("One or more cart items are outdated. Please remove them and add the products again from the shop.");
        return;
    }
    checkoutPanel.hidden = false;
    checkoutMessage.textContent = "";
    checkoutMessage.className = "checkout-message";
    placeOrderButton.textContent = "Place Order";
    checkoutPanel.scrollIntoView({ behavior: "smooth", block: "center" });
});

document.getElementById("checkout-close").addEventListener("click", () => {
    checkoutPanel.hidden = true;
});

checkoutForm.addEventListener("submit", async event => {
    event.preventDefault();
    const cart = getWardCart();
    if (!cart.length) return;

    const form = new FormData(checkoutForm);
    const payload = {
        customer: {
            name: String(form.get("name") || "").trim(),
            email: String(form.get("email") || "").trim(),
            phone: String(form.get("phone") || "").trim(),
            address: String(form.get("address") || "").trim()
        },
        notes: String(form.get("notes") || "").trim(),
        items: cart.map(item => ({ product_id: Number(item.id ?? item.product_id), quantity: Number(item.quantity) }))
    };

    placeOrderButton.disabled = true;
    placeOrderButton.textContent = "Placing order...";
    checkoutMessage.textContent = "";
    checkoutMessage.className = "checkout-message";

    try {
        const response = await fetch(`${WARD_API_BASE_URL}/orders`, {
            method: "POST",
            headers: { "Content-Type": "application/json", Accept: "application/json" },
            body: JSON.stringify(payload)
        });
        const result = await response.json();
        if (!response.ok || !result.success) {
            const validation = result.errors ? Object.values(result.errors).join(" ") : "";
            throw new Error(validation || result.message || "Could not place your order.");
        }

        const order = result.data.order;
        saveWardCart([]);
        renderCart();
        checkoutForm.reset();
        checkoutPanel.hidden = false;
        checkoutMessage.className = "checkout-message success";
        checkoutMessage.textContent = `Thank you! Your order ${order.order_number} has been placed. Total: ${formatWardPrice(order.total)}.`;
        placeOrderButton.textContent = "Order Placed";
    } catch (error) {
        checkoutMessage.className = "checkout-message error";
        checkoutMessage.textContent = error.message;
    } finally {
        placeOrderButton.disabled = false;
        if (!checkoutMessage.classList.contains("success")) placeOrderButton.textContent = "Place Order";
    }
});

renderCart();
