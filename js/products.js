// Product List to Store Cart Items
let cart = [];

// Function to Add Item to Cart
function add(productId) {
    let productDetails = productId.split("||"); // Extract name and price
    let productName = productDetails[0].trim();
    let productPrice = productDetails[1].trim();
    
    // Add Product to Cart
    cart.push({ name: productName, price: productPrice });

    // Update Cart UI
    updateCart();
}

// Function to Update Cart Display
function updateCart() {
    let cartList = document.getElementById("ul_pr");
    cartList.innerHTML = ""; // Clear Previous List

    cart.forEach((item, index) => {
        let li = document.createElement("li");
        li.innerHTML = `${item.name} - ${item.price} 
        <button onclick="removeItem(${index})">❌</button>`;
        cartList.appendChild(li);
    });
}

// Function to Remove Item from Cart
function removeItem(index) {
    cart.splice(index, 1); // Remove from Array
    updateCart(); // Refresh Cart UI
}

// Function to Clear Entire Cart
function emptyList() {
    cart = [];
    updateCart();
}

// Function to Show Product Details in Modal
function showProductDetails(img) {
    let productId = img.id;
    let productDetails = productId.split("||");
    let productName = productDetails[0].trim();
    let productPrice = productDetails[1].trim();
    
    let modal = document.createElement("div");
    modal.classList.add("modal");
    modal.innerHTML = `
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h2>${productName}</h2>
            <img src="${img.src}" alt="${productName}">
            <p>Price: <b>${productPrice}</b></p>
            <button onclick="add('${productId}')">Add to Cart</button>
        </div>
    `;
    
    document.body.appendChild(modal);
}

// Function to Close Modal
function closeModal() {
    document.querySelector(".modal").remove();
}

// Attach Event Listener to Product Images
document.querySelectorAll(".kurti img, .western img, .g-shoes img, .heels img, .shirts img, .jeans img, .joggers img, .shoes img").forEach(img => {
    img.addEventListener("click", function() {
        showProductDetails(this);
    });
});
