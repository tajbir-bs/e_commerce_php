const BASE_URL = '/e_commerce';

document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();

    // Setup search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchProducts();
            }
        });
    }
});

function searchProducts() {
    const query = document.getElementById('searchInput').value.trim();

    if (query.length === 0) {
        return;
    }

    window.location.href = `${BASE_URL}/home/search?q=${encodeURIComponent(query)}`;
}

function addToCart(productId, quantity = 1) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);

    fetch(`${BASE_URL}/cart/add`, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            updateCartCount();
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred. Please try again.', 'error');
    });
}

function updateCartCount() {
    fetch(`${BASE_URL}/cart/count`)
    .then(response => response.json())
    .then(data => {
        const cartCountElement = document.getElementById('cartCount');
        if (cartCountElement) {
            cartCountElement.textContent = data.count || 0;
        }
    })
    .catch(error => {
        console.error('Error updating cart count:', error);
    });
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 25px;
        background-color: ${type === 'success' ? '#27ae60' : type === 'error' ? '#e74c3c' : '#3498db'};
        color: white;
        border-radius: 4px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 9999;
        animation: slideIn 0.3s ease-out;
    `;

    document.body.appendChild(notification);

    // Remove after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

function filterProducts(searchTerm) {
    const products = document.querySelectorAll('.product-card');
    const lowerCaseSearch = searchTerm.toLowerCase();

    products.forEach(product => {
        const productName = product.querySelector('h3').textContent.toLowerCase();
        const productCategory = product.querySelector('.product-category').textContent.toLowerCase();

        if (productName.includes(lowerCaseSearch) || productCategory.includes(lowerCaseSearch)) {
            product.style.display = 'block';
        } else {
            product.style.display = 'none';
        }
    });
}


function setupLiveSearch() {
    const searchInput = document.getElementById('searchInput');
    if (!searchInput) return;

    let searchTimeout;

    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();

        if (query.length >= 2) {
            searchTimeout = setTimeout(() => {
                performLiveSearch(query);
            }, 300);
        }
    });
}


function performLiveSearch(query) {
    fetch(`${BASE_URL}/home/search?q=${encodeURIComponent(query)}`)
    .then(response => response.json())
    .then(data => {
        if (data.success && data.products) {
            updateProductsGrid(data.products);
        }
    })
    .catch(error => {
        console.error('Live search error:', error);
    });
}

function updateProductsGrid(products) {
    const productsGrid = document.getElementById('productsGrid');
    if (!productsGrid) return;

    if (products.length === 0) {
        productsGrid.innerHTML = '<p style="grid-column: 1/-1; text-align: center;">No products found</p>';
        return;
    }

    let html = '';
    products.forEach(product => {
        html += `
            <div class="product-card">
                <div class="product-image">
                    <img src="${BASE_URL}/public/images/${escapeHtml(product.image)}" 
                         alt="${escapeHtml(product.name)}">
                </div>
                <div class="product-info">
                    <h3>${escapeHtml(product.name)}</h3>
                    <p class="product-category">${escapeHtml(product.category_name)}</p>
                    <p class="product-price">$${parseFloat(product.price).toFixed(2)}</p>
                    <p class="product-stock">Stock: ${product.stock}</p>
                    <div class="product-actions">
                        <a href="${BASE_URL}/product/view/${product.id}" class="btn btn-secondary">View Details</a>
                        ${product.stock > 0 ? `<button onclick="addToCart(${product.id})" class="btn btn-primary">Add to Cart</button>` : ''}
                    </div>
                </div>
            </div>
        `;
    });

    productsGrid.innerHTML = html;
}

function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

window.addToCart = addToCart;
window.updateCartCount = updateCartCount;
window.searchProducts = searchProducts;
window.showNotification = showNotification;

