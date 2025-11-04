// Retrieve cart from localStorage or create an empty array if not found
let cart = JSON.parse(localStorage.getItem('cart')) || [];

// Function to render the cart items in the table
function renderCart() {
    const cartItemsContainer = document.getElementById('cart-items');
    cartItemsContainer.innerHTML = ''; // Clear the table body

    if (cart.length === 0) {
        cartItemsContainer.innerHTML = '<tr><td colspan="5">Your cart is empty</td></tr>';
        document.getElementById('cart-total').textContent = '0.00';
        return;
    }

    let totalPrice = 0;

    // Loop through the cart and create table rows for each item
    cart.forEach((item, index) => {
        const row = document.createElement('tr');

        row.innerHTML = `
            <td>${item.name}</td>
            <td>$${item.price.toFixed(2)}</td>
            <td>
                <input type="number" value="${item.quantity}" min="1" data-index="${index}" class="quantity-input">
            </td>
            <td>$${(item.price * item.quantity).toFixed(2)}</td>
            <td><button data-index="${index}" class="remove-btn">Remove</button></td>
        `;

        cartItemsContainer.appendChild(row);

        // Calculate total price
        totalPrice += item.price * item.quantity;
    });

    // Update total price in the summary
    document.getElementById('cart-total').textContent = totalPrice.toFixed(2);
}

// Function to update the cart quantity
function updateQuantity(index, newQuantity) {
    cart[index].quantity = parseInt(newQuantity);
    if (cart[index].quantity < 1) {
        cart[index].quantity = 1;
    }

    // Save updated cart to localStorage
    localStorage.setItem('cart', JSON.stringify(cart));
    renderCart(); // Re-render the cart
}

// Function to remove an item from the cart
function removeFromCart(index) {
    cart.splice(index, 1); // Remove the item at the specified index

    // Save the updated cart to localStorage
    localStorage.setItem('cart', JSON.stringify(cart));
    renderCart(); // Re-render the cart
}

// Event listeners for quantity input changes and remove buttons
document.addEventListener('DOMContentLoaded', () => {
    renderCart();

    // Listen for changes in item quantity
    document.getElementById('cart-items').addEventListener('change', function(event) {
        if (event.target.classList.contains('quantity-input')) {
            const index = event.target.getAttribute('data-index');
            const newQuantity = event.target.value;
            updateQuantity(index, newQuantity);
        }
    });

    // Listen for clicks on remove buttons
    document.getElementById('cart-items').addEventListener('click', function(event) {
        if (event.target.classList.contains('remove-btn')) {
            const index = event.target.getAttribute('data-index');
            removeFromCart(index);
        }
    });
});



// JavaScript to handle add to cart functionality
document.querySelectorAll('.add-to-cart').forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault(); // Prevent default link action
        
        const productId = this.getAttribute('data-id');
        const productName = this.getAttribute('data-name');
        const productPrice = this.getAttribute('data-price');
        const productType = this.getAttribute('data-type');

        // Create a form to send data to cart.php
        const form = new FormData();
        form.append('id', productId);
        form.append('name', productName);
        form.append('price', productPrice);
        form.append('type', productType);

        // Send the data to cart.php using fetch API
        fetch('cart.php', {
            method: 'POST',
            body: form
        })
        .then(response => response.text())
        .then(data => {
            alert(data); // Show success message or handle response
            // Optionally, you can refresh the cart count or update UI here
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });
});




// Function to add items to cart
let cart1 = [];

function addToCart(productName, productPrice) {
    // Check if the product already exists in the cart
    const productIndex = cart.findIndex(item => item.name === productName);

    if (productIndex === -1) {
        // If not found, add new product to cart
        cart.push({
            name: productName,
            price: productPrice,
            quantity: 1
        });
    } else {
        // If found, increase quantity
        cart[productIndex].quantity += 1;
    }

    displayCartItems();
}

// Function to display cart items
function displayCartItems() {
    const cartItemsContainer = document.getElementById("cart-items");
    const cartTotalPrice = document.getElementById("cart-total");

    // Clear the current cart display
    cartItemsContainer.innerHTML = "";

    let total = 0;

    cart.forEach((item, index) => {
        const itemTotalPrice = item.price * item.quantity;
        total += itemTotalPrice;

        // Create row for each cart item
        cartItemsContainer.innerHTML += `
            <tr>
                <td>${item.name}</td>
                <td>₹${item.price}</td>
                <td>${item.quantity}</td>
                <td>₹${itemTotalPrice}</td>
                <td><button onclick="removeFromCart(${index})">Remove</button></td>
            </tr>
        `;
    });

    // Update total price
    cartTotalPrice.textContent = total.toFixed(2);
}

// Function to remove items from cart
function removeFromCart(index) {
    cart.splice(index, 1);
    displayCartItems();
}
