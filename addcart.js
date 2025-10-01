document.addEventListener('DOMContentLoaded', function () {
    const cart = [];
    const cartButton = document.querySelector('.cartimg');
    const quantitySpan = document.querySelector('.quantity');

    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function () {
            const name = this.dataset.name;
            const price = parseFloat(this.dataset.price);
            const img = this.dataset.img;
            const existingItem = cart.find(item => item.name === name);

            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({ name, price, img, quantity: 1 });
            }

            updateCart();
        });
    });

    function updateCart() {
        let totalItems = 0;
        cart.forEach(item => totalItems += item.quantity);
        quantitySpan.textContent = totalItems;

        localStorage.setItem('cart', JSON.stringify(cart));
    }

    cartButton.addEventListener('click', function () {
        const cartDetails = cart.map(item => `${item.name}: $${item.price} x ${item.quantity}`).join('\n');
        const totalValue = cart.reduce((total, item) => total + item.price * item.quantity, 0);
        alert(`Items:\n${cartDetails}\n\nTotal Value: $${totalValue.toFixed(2)}`);
    });

    function loadCart() {
        const storedCart = localStorage.getItem('cart');
        if (storedCart) {
            const parsedCart = JSON.parse(storedCart);
            parsedCart.forEach(item => cart.push(item));
            updateCart();
        }
    }

    loadCart();
});

/**/ 

// addcart.js

let cart = JSON.parse(localStorage.getItem('cart')) || [];

// Update cart quantity in the header
function updateCartQuantity() {
    const quantityElement = document.querySelector('.cartimg .quantity');
    quantityElement.textContent = cart.length;
}

// Update cart total price
function updateCartTotal() {
    const totalElement = document.getElementById('totalPrice');
    const total = cart.reduce((sum, item) => sum + item.price, 0);
    totalElement.textContent = total.toFixed(2);
}

// Render cart items
function renderCartItems() {
    const cartItemsContainer = document.querySelector('.cart-items');
    cartItemsContainer.innerHTML = '';

    cart.forEach((item, index) => {
        const cartItem = document.createElement('div');
        cartItem.classList.add('cart-item');

        cartItem.innerHTML = `
            <img src="${item.img}" alt="${item.name}">
            <div class="cart-item-detail">
                <h3>${item.name}</h3>
                <h3>$${item.price.toFixed(2)}</h3>
                <button class="remove-from-cart" data-index="${index}">Remove</button>
            </div>
        `;

        cartItemsContainer.appendChild(cartItem);
    });

    updateCartTotal();
}

// Add item to cart
function addToCart(event) {
    const button = event.target;
    const name = button.dataset.name;
    const price = parseFloat(button.dataset.price);
    const img = button.dataset.img;

    const item = { name, price, img };
    cart.push(item);

    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartQuantity();
}

// Remove item from cart
function removeFromCart(event) {
    const button = event.target;
    const index = parseInt(button.dataset.index, 10);

    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    renderCartItems();
    updateCartQuantity();
}

// Event listeners for adding items to cart
const addToCartButtons = document.querySelectorAll('.add-to-cart');
addToCartButtons.forEach(button => button.addEventListener('click', addToCart));

// Event listener for removing items from cart
document.addEventListener('click', (event) => {
    if (event.target.classList.contains('remove-from-cart')) {
        removeFromCart(event);
    }
});

// Initialize cart page
if (document.body.classList.contains('cart-page')) {
    renderCartItems();
}

// Update cart quantity on page load
updateCartQuantity();















 


/* brackfast */ 
// Add item to cart
function addToCart(name, price, imgSrc) {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const itemIndex = cart.findIndex(item => item.name === name);

    if (itemIndex > -1) {
        // Item exists, update quantity
        cart[itemIndex].quantity += 1;
    } else {
        // Add new item
        cart.push({ name, price, imgSrc, quantity: 1 });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartQuantity();
}

// Update cart quantity displayed on the button
function updateCartQuantity() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const quantity = cart.reduce((total, item) => total + item.quantity, 0);
    document.querySelector('.quantity').textContent = quantity;
}

// Update cart page
function updateCartPage() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const cartContainer = document.querySelector('.cart-container');
    cartContainer.innerHTML = '';

    let total = 0;

    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;

        cartContainer.innerHTML += `
            <div class="cart-item">
                <img src="${item.imgSrc}" alt="${item.name}" width="100px">
                <div class="item-details">
                    <h2>${item.name}</h2>
                    <p>$${item.price.toFixed(2)}</p>
                    <input type="number" min="1" max="10" value="${item.quantity}" 
                        onchange="updateItemQuantity('${item.name}', this.value)">
                    <button onclick="removeItem('${item.name}')">Remove</button>
                </div>
                <p>Subtotal: $${itemTotal.toFixed(2)}</p>
            </div>
        `;
    });

    document.getElementById('total').textContent = total.toFixed(2);
}

// Update item quantity
function updateItemQuantity(name, quantity) {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const itemIndex = cart.findIndex(item => item.name === name);
    
    if (itemIndex > -1) {
        cart[itemIndex].quantity = parseInt(quantity, 10);
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartPage();
    }
}

// Remove item from cart
function removeItem(name) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart = cart.filter(item => item.name !== name);
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartPage();
}

// Initialize cart page
document.addEventListener('DOMContentLoaded', updateCartPage);



/* dinner*/

// Add item to cart
function addToCart(name, price, imgSrc) {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const itemIndex = cart.findIndex(item => item.name === name);

    if (itemIndex > -1) {
        // Item exists, update quantity
        cart[itemIndex].quantity += 1;
    } else {
        // Add new item
        cart.push({ name, price, imgSrc, quantity: 1 });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartQuantity();
}

// Update cart quantity displayed on the button
function updateCartQuantity() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const quantity = cart.reduce((total, item) => total + item.quantity, 0);
    document.querySelector('.quantity').textContent = quantity;
}

// Update cart page
function updateCartPage() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const cartContainer = document.querySelector('.cart-container');
    cartContainer.innerHTML = '';

    let total = 0;

    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;

        cartContainer.innerHTML += `
            <div class="cart-item">
                <img src="${item.imgSrc}" alt="${item.name}" width="100px">
                <div class="item-details">
                    <h2>${item.name}</h2>
                    <p>$${item.price.toFixed(2)}</p>
                    <input type="number" min="1" max="10" value="${item.quantity}" 
                        onchange="updateItemQuantity('${item.name}', this.value)">
                    <button onclick="removeItem('${item.name}')">Remove</button>
                </div>
                <p>Subtotal: $${itemTotal.toFixed(2)}</p>
            </div>
        `;
    });

    document.getElementById('total').textContent = total.toFixed(2);
}

// Update item quantity
function updateItemQuantity(name, quantity) {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const itemIndex = cart.findIndex(item => item.name === name);
    
    if (itemIndex > -1) {
        cart[itemIndex].quantity = parseInt(quantity, 10);
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartPage();
    }
}

// Remove item from cart
function removeItem(name) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart = cart.filter(item => item.name !== name);
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartPage();
}

// Initialize cart page
document.addEventListener('DOMContentLoaded', updateCartPage);

// Initialize cart quantity on other pages
document.addEventListener('DOMContentLoaded', updateCartQuantity);


function addToCart(name, price, imgSrc) {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const itemIndex = cart.findIndex(item => item.name === name);

    if (itemIndex > -1) {
        cart[itemIndex].quantity += 1;
    } else {
        cart.push({ name, price, imgSrc, quantity: 1 });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartQuantity();
}

function updateCartPage() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const cartContainer = document.querySelector('.cart-container');
    cartContainer.innerHTML = '';

    let total = 0;

    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;

        cartContainer.innerHTML += `
            <div class="cart-item">
                <img src="${item.imgSrc}" alt="${item.name}" width="100px">
                <div class="item-details">
                    <h2>${item.name}</h2>
                    <p>$${item.price.toFixed(2)}</p>
                    <input type="number" min="1" max="10" value="${item.quantity}" 
                        onchange="updateItemQuantity('${item.name}', this.value)">
                    <button onclick="removeItem('${item.name}')">Remove</button>
                </div>
                <p>Subtotal: $${itemTotal.toFixed(2)}</p>
            </div>
        `;
    });

    document.getElementById('total').textContent = total.toFixed(2);
}








/*foods*/
