(() => {
    const params = new URLSearchParams(window.location.search);
    const productId = Number(params.get("id"));
    const nameElement = document.getElementById("product-name");
    const descriptionElement = document.getElementById("product-description");
    const categoryElement = document.getElementById("product-family");
    const eyebrowElement = document.getElementById("product-category");
    const priceElement = document.getElementById("product-price");
    const imageElement = document.getElementById("product-image");
    const quantityElement = document.getElementById("quantity");
    const addButton = document.querySelector(".add-cart-btn");
    const stockElement = document.getElementById("product-stock");
    const minusButton = document.getElementById("minus");
    const plusButton = document.getElementById("plus");
    let currentProduct = null;
    let quantity = 1;

    function showMessage(message) {
        nameElement.textContent = message;
        descriptionElement.textContent = "Please return to the shop and choose another product.";
        addButton.disabled = true;
    }

    function setQuantity(value) {
        const maximum = Number(currentProduct?.stock || 1);
        quantity = Math.min(maximum, Math.max(1, Number(value) || 1));
        quantityElement.textContent = String(quantity);
        minusButton.disabled = quantity <= 1;
        plusButton.disabled = quantity >= maximum;
    }

    async function loadProduct() {
        if (!Number.isInteger(productId) || productId < 1) {
            showMessage("Product not found");
            return;
        }

        try {
            const response = await fetch(`${WARD_API_BASE_URL}/products/${productId}`, {
                headers: { Accept: "application/json" }
            });
            const result = await response.json();
            if (!response.ok || !result.success || !result.data?.product) {
                throw new Error(result.message || "Product could not be found.");
            }

            currentProduct = result.data.product;
            nameElement.textContent = currentProduct.name;
            descriptionElement.textContent = currentProduct.description || "A thoughtful Ward selection, prepared with care.";
            categoryElement.textContent = currentProduct.category || "WARD COLLECTION";
            eyebrowElement.textContent = `THE ${String(currentProduct.category || "WARD").toUpperCase()} COLLECTION`;
            priceElement.textContent = formatWardPrice(currentProduct.price);
            imageElement.src = resolveWardImage(currentProduct.image);
            imageElement.alt = currentProduct.name;
            imageElement.hidden = !currentProduct.image;
            document.title = `${currentProduct.name} | Ward`;

            const stock = Number(currentProduct.stock || 0);
            stockElement.textContent = stock > 0 ? `${stock} available` : "Out of stock";
            stockElement.classList.toggle("out-of-stock", stock < 1);
            addButton.disabled = stock < 1;
            addButton.textContent = stock < 1 ? "Out of Stock" : "♡ Add to Cart";
            setQuantity(1);
        } catch (error) {
            console.error("Product details error:", error);
            showMessage(error.message || "Could not load product");
        }
    }

    minusButton.addEventListener("click", () => setQuantity(quantity - 1));
    plusButton.addEventListener("click", () => setQuantity(quantity + 1));
    addButton.addEventListener("click", () => {
        if (!currentProduct) return;
        try {
            addWardCartItem(currentProduct, quantity);
            addButton.textContent = "✓ Added to Cart";
            window.setTimeout(() => {
                addButton.textContent = "♡ Add to Cart";
            }, 1200);
        } catch (error) {
            alert(error.message);
        }
    });

    loadProduct();
})();
