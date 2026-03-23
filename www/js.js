// Menu mobile
const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
const mainNav = document.querySelector('.main-nav');

mobileMenuToggle.addEventListener('click', () => {
    mainNav.classList.toggle('active');
    mobileMenuToggle.innerHTML = mainNav.classList.contains('active') 
        ? '<i class="fas fa-times"></i>' 
        : '<i class="fas fa-bars"></i>';
});

// Sélection de rôle dans l'inscription
const roleBtns = document.querySelectorAll('.role-btn');
const restaurantFields = document.querySelector('.restaurant-fields');

roleBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        roleBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        
        if (btn.dataset.role === 'restaurant') {
            restaurantFields.style.display = 'block';
        } else {
            restaurantFields.style.display = 'none';
        }
    });
});

// Panier de commande
const addToCartBtns = document.querySelectorAll('.add-to-cart');
const orderSummary = document.querySelector('.order-summary');
const orderItems = document.querySelector('.order-items');
const emptyCart = document.querySelector('.empty-cart');
const totalAmount = document.querySelector('.total-amount');
const checkoutBtn = document.querySelector('.checkout-btn');

let cart = [];
let total = 0;

if (addToCartBtns.length > 0) {
    orderSummary.classList.add('active');
    
    addToCartBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const menuItem = btn.closest('.menu-item');
            const itemName = menuItem.querySelector('h4').textContent;
            const itemPrice = parseFloat(menuItem.querySelector('.item-price').textContent.replace('€', ''));
            
            // Ajouter au panier
            cart.push({
                name: itemName,
                price: itemPrice
            });
            
            // Mettre à jour le total
            total += itemPrice;
            totalAmount.textContent = total.toFixed(2) + '€';
            
            // Mettre à jour l'affichage du panier
            updateCartDisplay();
            
            // Activer le bouton de commande
            checkoutBtn.disabled = false;
        });
    });
}

function updateCartDisplay() {
    if (cart.length === 0) {
        emptyCart.style.display = 'block';
        orderItems.innerHTML = '';
    } else {
        emptyCart.style.display = 'none';
        
        let itemsHTML = '';
        cart.forEach(item => {
            itemsHTML += `
                <div class="order-item">
                    <span class="item-name">${item.name}</span>
                    <span class="item-price">${item.price.toFixed(2)}€</span>
                </div>
            `;
        });
        
        orderItems.innerHTML = itemsHTML;
    }
}

// Ajouter ce CSS pour les éléments de commande
const style = document.createElement('style');
style.textContent = `
    .order-item {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        border-bottom: 1px solid var(--light-gray);
    }
    
    .order-item:last-child {
        border-bottom: none;
    }
    
    .item-name {
        color: var(--gray-color);
    }
    
    .item-price {
        font-weight: 500;
    }
`;
document.head.appendChild(style);