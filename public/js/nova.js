/**
 * NOVA STORE - Modern Interactive Frontend
 * Handles Cart Drawer, Quick View Modal, Filters, Toast Notifications, and Mobile Menu
 */

// Cart Manager using localStorage
const Cart = {
    key: 'nova_store_cart',

    getItems() {
        try {
            const data = localStorage.getItem(this.key);
            return data ? JSON.parse(data) : [];
        } catch (e) {
            console.error('Error reading cart from localStorage', e);
            return [];
        }
    },

    saveItems(items) {
        try {
            localStorage.setItem(this.key, JSON.stringify(items));
            this.updateUI();
        } catch (e) {
            console.error('Error saving cart to localStorage', e);
        }
    },

    addItem(product) {
        const items = this.getItems();
        const existingIndex = items.findIndex(item => item.id === product.id);

        if (existingIndex > -1) {
            const newQty = items[existingIndex].quantity + (product.quantity || 1);
            if (product.stock && newQty > product.stock) {
                showToast(`Existencias máximas alcanzadas (${product.stock} uds.)`, 'warning');
                return;
            }
            items[existingIndex].quantity = newQty;
        } else {
            items.push({
                id: product.id,
                name: product.name,
                price: parseFloat(product.price),
                formattedPrice: product.formattedPrice || `${parseFloat(product.price).toFixed(2).replace('.', ',')} €`,
                image: product.image,
                category: product.category,
                stock: product.stock || 99,
                quantity: product.quantity || 1
            });
        }

        this.saveItems(items);
        showToast(`«${product.name}» añadido a tu cesta`, 'success');
        this.openDrawer();
    },

    updateQuantity(id, delta) {
        const items = this.getItems();
        const item = items.find(i => i.id === id);
        if (!item) return;

        const newQty = item.quantity + delta;
        if (newQty <= 0) {
            this.removeItem(id);
            return;
        }

        if (item.stock && newQty > item.stock) {
            showToast(`Máximo de existencias disponibles: ${item.stock}`, 'warning');
            return;
        }

        item.quantity = newQty;
        this.saveItems(items);
    },

    removeItem(id) {
        let items = this.getItems();
        const removed = items.find(i => i.id === id);
        items = items.filter(i => i.id !== id);
        this.saveItems(items);
        if (removed) {
            showToast(`«${removed.name}» eliminado`, 'info');
        }
    },

    clear() {
        this.saveItems([]);
        showToast('Cesta vaciada', 'info');
    },

    getTotal() {
        const items = this.getItems();
        return items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    },

    getCount() {
        const items = this.getItems();
        return items.reduce((sum, item) => sum + item.quantity, 0);
    },

    updateUI() {
        const count = this.getCount();
        const total = this.getTotal();
        const items = this.getItems();

        // Update header badges
        const badges = document.querySelectorAll('.cart-badge-count');
        badges.forEach(badge => {
            badge.textContent = count;
            badge.style.display = count > 0 ? 'inline-flex' : 'none';
        });

        // Update Drawer Content
        const container = document.getElementById('cartDrawerItems');
        const emptyState = document.getElementById('cartEmptyState');
        const footer = document.getElementById('cartDrawerFooter');
        const totalElem = document.getElementById('cartSubtotalAmount');
        const freeShippingBar = document.getElementById('freeShippingBar');
        const freeShippingText = document.getElementById('freeShippingText');

        if (!container) return;

        if (items.length === 0) {
            container.innerHTML = '';
            if (emptyState) emptyState.classList.remove('hidden');
            if (footer) footer.classList.add('hidden');
        } else {
            if (emptyState) emptyState.classList.add('hidden');
            if (footer) footer.classList.remove('hidden');

            // Render Cart items
            container.innerHTML = items.map(item => `
                <div class="flex items-center gap-4 py-4 border-b border-slate-100 last:border-0 group">
                    <img src="${item.image}" alt="${item.name}" 
                         onerror="this.src='https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=400&q=80'"
                         class="w-16 h-16 object-cover rounded-xl bg-slate-100 border border-slate-100 shrink-0">
                    <div class="flex-1 min-w-0">
                        <span class="text-xs font-semibold text-blue-600 tracking-wider uppercase">${item.category || 'General'}</span>
                        <h4 class="text-sm font-semibold text-slate-900 truncate">${item.name}</h4>
                        <div class="flex items-center justify-between mt-2">
                            <div class="inline-flex items-center border border-slate-200 rounded-lg overflow-hidden bg-slate-50">
                                <button onclick="Cart.updateQuantity(${item.id}, -1)" 
                                        class="w-7 h-7 flex items-center justify-center text-slate-500 hover:text-slate-900 hover:bg-slate-200 transition-colors text-sm font-bold"
                                        aria-label="Disminuir">-</button>
                                <span class="w-8 text-center text-xs font-bold text-slate-800">${item.quantity}</span>
                                <button onclick="Cart.updateQuantity(${item.id}, 1)" 
                                        class="w-7 h-7 flex items-center justify-center text-slate-500 hover:text-slate-900 hover:bg-slate-200 transition-colors text-sm font-bold"
                                        aria-label="Aumentar">+</button>
                            </div>
                            <span class="text-sm font-bold text-slate-900">
                                ${(item.price * item.quantity).toFixed(2).replace('.', ',')} €
                            </span>
                        </div>
                    </div>
                    <button onclick="Cart.removeItem(${item.id})" 
                            class="text-slate-400 hover:text-red-500 transition-colors p-1"
                            title="Eliminar producto">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </div>
            `).join('');

            // Subtotal
            if (totalElem) {
                totalElem.textContent = `${total.toFixed(2).replace('.', ',')} €`;
            }

            // Free shipping calculation (Free over 50€)
            const threshold = 50;
            if (freeShippingBar && freeShippingText) {
                const percentage = Math.min(100, (total / threshold) * 100);
                freeShippingBar.style.width = `${percentage}%`;

                if (total >= threshold) {
                    freeShippingText.innerHTML = `<span class="text-emerald-600 font-bold">¡Enhorabuena! Tienes Envío Gratis activado</span>`;
                    freeShippingBar.className = 'h-full bg-emerald-500 rounded-full transition-all duration-500';
                } else {
                    const remaining = (threshold - total).toFixed(2).replace('.', ',');
                    freeShippingText.innerHTML = `Te faltan <strong class="text-slate-900 font-bold">${remaining} €</strong> para envío gratis`;
                    freeShippingBar.className = 'h-full bg-blue-600 rounded-full transition-all duration-500';
                }
            }
        }
    },

    openDrawer() {
        const drawer = document.getElementById('cartDrawer');
        const overlay = document.getElementById('cartOverlay');
        if (drawer && overlay) {
            drawer.classList.remove('translate-x-full');
            overlay.classList.remove('opacity-0', 'pointer-events-none');
            document.body.classList.add('overflow-hidden');
        }
    },

    closeDrawer() {
        const drawer = document.getElementById('cartDrawer');
        const overlay = document.getElementById('cartOverlay');
        if (drawer && overlay) {
            drawer.classList.add('translate-x-full');
            overlay.classList.add('opacity-0', 'pointer-events-none');
            document.body.classList.remove('overflow-hidden');
        }
    }
};

// Toast Notifications
function showToast(message, type = 'info') {
    let container = document.getElementById('toastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toastContainer';
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = 'toast-item';

    let iconSvg = '';
    if (type === 'success') {
        iconSvg = `<svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>`;
    } else if (type === 'warning') {
        iconSvg = `<svg class="w-5 h-5 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>`;
    } else {
        iconSvg = `<svg class="w-5 h-5 text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`;
    }

    toast.innerHTML = `${iconSvg}<span>${message}</span>`;
    container.appendChild(toast);

    requestAnimationFrame(() => {
        toast.classList.add('show');
    });

    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 3200);
}

// Quick View Modal
const QuickView = {
    open(data) {
        const modal = document.getElementById('quickViewModal');
        const content = document.getElementById('quickViewContent');
        if (!modal) return;

        document.getElementById('qvImage').src = data.image;
        document.getElementById('qvImage').alt = data.name;
        document.getElementById('qvCategory').textContent = data.category;
        document.getElementById('qvName').textContent = data.name;
        document.getElementById('qvPrice').textContent = data.formattedPrice;
        document.getElementById('qvDescription').textContent = data.description;
        document.getElementById('qvStock').textContent = `${data.stock} unidades disponibles`;

        const badge = document.getElementById('qvFeaturedBadge');
        if (badge) {
            badge.style.display = data.isFeatured ? 'inline-block' : 'none';
        }

        const qtyInput = document.getElementById('qvQuantity');
        if (qtyInput) qtyInput.value = 1;

        // Set action for add button
        const addBtn = document.getElementById('qvAddToCartBtn');
        if (addBtn) {
            addBtn.onclick = () => {
                const qty = parseInt(qtyInput ? qtyInput.value : 1, 10) || 1;
                Cart.addItem({
                    id: data.id,
                    name: data.name,
                    price: data.price,
                    formattedPrice: data.formattedPrice,
                    image: data.image,
                    category: data.category,
                    stock: data.stock,
                    quantity: qty
                });
                QuickView.close();
            };
        }

        modal.classList.remove('hidden', 'opacity-0', 'pointer-events-none');
        setTimeout(() => {
            if (content) {
                content.classList.remove('scale-95', 'opacity-0');
            }
        }, 10);
        document.body.classList.add('overflow-hidden');
    },

    close() {
        const modal = document.getElementById('quickViewModal');
        const content = document.getElementById('quickViewContent');
        if (!modal) return;

        if (content) {
            content.classList.add('scale-95', 'opacity-0');
        }
        setTimeout(() => {
            modal.classList.add('hidden', 'opacity-0', 'pointer-events-none');
            document.body.classList.remove('overflow-hidden');
        }, 200);
    }
};

// Checkout simulation
function simulateCheckout() {
    const items = Cart.getItems();
    if (items.length === 0) {
        showToast('Tu cesta está vacía', 'warning');
        return;
    }
    Cart.closeDrawer();
    const modal = document.getElementById('checkoutModal');
    if (modal) {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }
}

function closeCheckoutModal() {
    const modal = document.getElementById('checkoutModal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
}

function confirmSimulatedOrder() {
    closeCheckoutModal();
    Cart.saveItems([]);
    showToast('¡Pedido completado con éxito! Gracias por tu compra simulada.', 'success');
}

// Copy Coupon Code
function copyCoupon(code) {
    navigator.clipboard.writeText(code).then(() => {
        showToast(`Código «${code}» copiado con 20% de descuento`, 'success');
    }).catch(() => {
        showToast(`Código: ${code}`, 'info');
    });
}

// Client-side instant filter & search
function filterProducts() {
    const searchInput = document.getElementById('liveSearchInput');
    const term = searchInput ? searchInput.value.toLowerCase().trim() : '';
    const activeCategoryBtn = document.querySelector('.filter-category-btn.active');
    const activeCategory = activeCategoryBtn ? activeCategoryBtn.getAttribute('data-category') : 'all';

    const cards = document.querySelectorAll('.product-grid-item');
    let visibleCount = 0;

    cards.forEach(card => {
        const name = (card.getAttribute('data-name') || '').toLowerCase();
        const category = card.getAttribute('data-category') || '';
        const description = (card.getAttribute('data-description') || '').toLowerCase();

        const matchesSearch = !term || name.includes(term) || description.includes(term) || category.toLowerCase().includes(term);
        const matchesCategory = activeCategory === 'all' || category === activeCategory;

        if (matchesSearch && matchesCategory) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    const noResults = document.getElementById('noResultsState');
    if (noResults) {
        noResults.style.display = visibleCount === 0 ? 'block' : 'none';
    }
}

// Initialize on DOMContentLoaded
document.addEventListener('DOMContentLoaded', () => {
    // Initialize Cart
    Cart.updateUI();

    // Header scroll effect
    const header = document.getElementById('mainHeader');
    window.addEventListener('scroll', () => {
        if (header) {
            if (window.scrollY > 20) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        }
    });

    // Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobileMenuToggle');
    const mobileMenu = document.getElementById('mobileMenuDrawer');
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Category Buttons interaction
    const categoryButtons = document.querySelectorAll('.filter-category-btn');
    categoryButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            categoryButtons.forEach(b => {
                b.classList.remove('active', 'bg-slate-900', 'text-white');
                b.classList.add('bg-white', 'text-slate-700', 'hover:bg-slate-100');
            });
            btn.classList.add('active', 'bg-slate-900', 'text-white');
            btn.classList.remove('bg-white', 'text-slate-700', 'hover:bg-slate-100');
            filterProducts();
        });
    });

    // Live search input
    const searchInput = document.getElementById('liveSearchInput');
    if (searchInput) {
        searchInput.addEventListener('input', filterProducts);
    }

    // Quick View image error fallback
    document.querySelectorAll('img').forEach(img => {
        img.addEventListener('error', function () {
            this.src = 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80';
        });
    });
});
