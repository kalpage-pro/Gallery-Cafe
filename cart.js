document.addEventListener('DOMContentLoaded', function () {
    const cartItemsContainer = document.querySelector('.cart-items');
    const totalValueSpan = document.querySelector('.total-value');
    const cart = JSON.parse(localStorage.getItem('cart')) || [];

    function renderCart() {
        cartItemsContainer.innerHTML = '';
        let totalValue = 0;

        cart.forEach((item, index) => {
            const itemElement = document.createElement('div');
            itemElement.classList.add('cart-item');
            itemElement.innerHTML = `
                <img src="${item.img}" alt="${item.name}" width="50px">
                <span>${item.name} - $${item.price} x ${item.quantity}</span>
                <button onclick="removeItem(${index})">Remove</button>
            `;
            cartItemsContainer.appendChild(itemElement);
            totalValue += item.price * item.quantity;
        });

        totalValueSpan.textContent = totalValue.toFixed(2);
    }

    window.removeItem = function (index) {
        cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCart();
    }

    window.clearCart = function () {
        cart.length = 0;
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCart();
    }

    renderCart();
});


