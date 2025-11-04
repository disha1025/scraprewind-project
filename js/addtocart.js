<script>
    // Array to hold cart items
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    // Function to add item to cart
    function addToCart(id, name, price, type) {
        // Convert price to a number just in case it's stored as a string
        price = parseFloat(price)

        // Create an item object
        const item = { id, name, price, type, quantity: 1 };

        // Check if the item already exists in the cart
        const existingItem = cart.find(product = product.id === id);

        if (existingItem) {
            // If the item exists, increase the quantity
            existingItem.quantity += 1
        } else {
            // If the item doesn't exist, add it to the cart
            cart.push(item)
        }

        // Save the updated cart to localStorage
        localStorage.setItem('cart', JSON.stringify(cart));

        // Notify the user
        alert(`${name} added to cart!`);
    }

    // Function to initialize add-to-cart buttons
    function initAddToCartButtons() {
        // Select all the "add-to-cart" buttons
        const addToCartButtons = document.querySelectorAll('.add-to-cart');
        
        addToCartButtons.forEach(button = {
            button.addEventListener('click', function(event) {
                event.preventDefault();

                // Get product details from data attributes
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const price = this.getAttribute('data-price');
                const type = this.getAttribute('data-type');

                // Call addToCart function to add the item to the cart
                addToCart(id, name, price, type);
            })
        })
    }

    // Initialize add-to-cart buttons after the DOM is fully loaded
    document.addEventListener('DOMContentLoaded', initAddToCartButtons);
</script>
