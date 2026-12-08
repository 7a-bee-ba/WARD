const API_BASE_URL = new URL("backend/public/api", window.location.href)
    .toString()
    .replace(/\/$/, "");
const API_PUBLIC_URL = new URL("backend/public", window.location.href)
    .toString()
    .replace(/\/$/, "");

let products = [];
let categories = [];
let currentSearchRequest = 0;
let searchTimer = null;

async function apiRequest(url, options = {}) {
    const response = await fetch(url, {
        ...options,
        headers: {
            Accept: "application/json",
            ...(options.headers || {})
        }
    });

    let result;
    try {
        result = await response.json();
    } catch {
        throw new Error("The server returned an invalid response. Check the PHP API URL.");
    }

    if (!response.ok || result.success === false) {
        const validationErrors = result.errors
            ? Object.values(result.errors).join("\n")
            : "";
        throw new Error(validationErrors || result.message || "Something went wrong.");
    }

    return result;
}

function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
    })[character]);
}

function resolveImageUrl(imagePath) {
    if (!imagePath) return "";

    const value = String(imagePath).trim();
    if (/^https?:\/\//i.test(value)) return value;

    if (value.startsWith("/uploads/products/")) {
        return `${API_PUBLIC_URL}${value}`;
    }

    return new URL(value, window.location.href).toString();
}

function showTableMessage(message) {
    const list = document.getElementById("productList");
    list.innerHTML = "";

    const row = document.createElement("tr");
    const cell = document.createElement("td");
    cell.colSpan = 6;
    cell.textContent = message;
    cell.style.textAlign = "center";
    cell.style.padding = "25px";
    row.appendChild(cell);
    list.appendChild(row);
}

function renderProducts() {
    const list = document.getElementById("productList");
    list.innerHTML = "";

    if (products.length === 0) {
        showTableMessage("No products found.");
        return;
    }

    products.forEach(product => {
        const row = document.createElement("tr");

        const imageCell = document.createElement("td");
        if (product.image) {
            const image = document.createElement("img");
            image.src = resolveImageUrl(product.image);
            image.alt = product.name;
            image.loading = "lazy";
            image.onerror = () => {
                image.style.visibility = "hidden";
            };
            imageCell.appendChild(image);
        } else {
            imageCell.textContent = "No image";
        }

        const nameCell = document.createElement("td");
        nameCell.textContent = product.name;

        const categoryCell = document.createElement("td");
        categoryCell.textContent = product.category;

        const priceCell = document.createElement("td");
        priceCell.textContent = `${Number(product.price).toLocaleString("en-US")} EGP`;

        const stockCell = document.createElement("td");
        stockCell.textContent = product.stock;

        const actionsCell = document.createElement("td");
        const editButton = document.createElement("button");
        editButton.type = "button";
        editButton.className = "edit-btn";
        editButton.textContent = "Edit";
        editButton.addEventListener("click", () => editProduct(Number(product.id)));

        const deleteButton = document.createElement("button");
        deleteButton.type = "button";
        deleteButton.className = "delete-btn";
        deleteButton.textContent = "Delete";
        deleteButton.addEventListener("click", () => deleteProduct(Number(product.id)));

        actionsCell.append(editButton, deleteButton);
        row.append(imageCell, nameCell, categoryCell, priceCell, stockCell, actionsCell);
        list.appendChild(row);
    });
}

async function loadCategories() {
    const result = await apiRequest(`${API_BASE_URL}/categories`);
    categories = result.data.categories || [];

    const select = document.getElementById("category");
    const selectedValue = select.value;
    select.innerHTML = '<option value="">Select Category</option>';

    categories.forEach(category => {
        const option = document.createElement("option");
        option.value = category.id;
        option.textContent = category.name;
        select.appendChild(option);
    });

    if (selectedValue) select.value = selectedValue;
}

async function loadStats() {
    const result = await apiRequest(`${API_BASE_URL}/products/stats`);
    const stats = result.data;

    document.getElementById("totalProducts").textContent = stats.total_products ?? 0;
    document.getElementById("totalCategories").textContent = stats.total_categories ?? 0;
    document.getElementById("lowStock").textContent = stats.low_stock ?? 0;
}

async function loadProducts() {
    const requestNumber = ++currentSearchRequest;
    const search = document.getElementById("search").value.trim();
    const query = search ? `?search=${encodeURIComponent(search)}` : "";

    try {
        const result = await apiRequest(`${API_BASE_URL}/products${query}`);
        if (requestNumber !== currentSearchRequest) return;

        products = result.data.products || [];
        renderProducts();
        await loadStats();
    } catch (error) {
        if (requestNumber !== currentSearchRequest) return;
        console.error(error);
        showTableMessage(`Could not load products: ${error.message}`);
    }
}

// Kept as a global function because the original HTML calls it from the search input.
function displayProducts() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(loadProducts, 250);
}

function openForm() {
    document.getElementById("productForm").reset();
    document.getElementById("editId").value = "";
    document.getElementById("formTitle").textContent = "Add New Product";
    document.getElementById("productModal").style.display = "flex";
}

function closeForm() {
    document.getElementById("productModal").style.display = "none";
}

async function editProduct(id) {
    const product = products.find(item => Number(item.id) === Number(id));
    if (!product) {
        alert("Product not found. Refresh the page and try again.");
        return;
    }

    document.getElementById("productForm").reset();
    document.getElementById("editId").value = product.id;
    document.getElementById("name").value = product.name || "";
    document.getElementById("category").value = String(product.category_id || "");
    document.getElementById("price").value = product.price;
    document.getElementById("stock").value = product.stock;
    document.getElementById("image").value = product.image || "";
    document.getElementById("description").value = product.description || "";
    document.getElementById("formTitle").textContent = "Edit Product";
    document.getElementById("productModal").style.display = "flex";
}

async function deleteProduct(id) {
    const product = products.find(item => Number(item.id) === Number(id));
    if (!product) return;

    if (!confirm(`Are you sure you want to delete "${product.name}"?`)) return;

    try {
        await apiRequest(`${API_BASE_URL}/products/${id}`, { method: "DELETE" });
        await loadProducts();
    } catch (error) {
        alert(error.message);
    }
}

document.getElementById("productForm").addEventListener("submit", async function (event) {
    event.preventDefault();

    const editId = document.getElementById("editId").value;
    const formData = new FormData();
    formData.append("name", document.getElementById("name").value.trim());
    formData.append("category_id", document.getElementById("category").value);
    formData.append("price", document.getElementById("price").value);
    formData.append("stock", document.getElementById("stock").value);
    formData.append("description", document.getElementById("description").value.trim());

    const imageUrl = document.getElementById("image").value.trim();
    if (imageUrl) formData.append("image_url", imageUrl);

    const imageFile = document.getElementById("imageFile").files[0];
    if (imageFile) formData.append("image", imageFile);

    const saveButton = document.querySelector(".save-btn");
    saveButton.disabled = true;
    saveButton.textContent = "Saving...";

    try {
        const url = editId
            ? `${API_BASE_URL}/products/${encodeURIComponent(editId)}`
            : `${API_BASE_URL}/products`;

        // PHP reads multipart updates from POST and uses _method=PUT.
        if (editId) formData.append("_method", "PUT");

        await apiRequest(url, {
            method: "POST",
            body: formData
        });

        closeForm();
        await loadProducts();
    } catch (error) {
        alert(error.message);
    } finally {
        saveButton.disabled = false;
        saveButton.textContent = "Save Product";
    }
});

document.getElementById("productModal").addEventListener("click", function (event) {
    if (event.target === this) closeForm();
});

(async function initializeManageProducts() {
    try {
        await loadCategories();
        await loadProducts();
    } catch (error) {
        console.error(error);
        showTableMessage(`Could not connect to the backend: ${error.message}`);
    }
})();
