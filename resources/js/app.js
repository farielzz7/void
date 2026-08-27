// VOID POS — Modern Enterprise Point of Sale System
// Color Palette & Visual Theme inspired by the Dark Velvet & Neon Purple Sprout Mascot

class WebAudioFX {
    constructor() {
        this.ctx = null;
        this.enabled = true;
    }

    init() {
        if (!this.ctx) {
            const AudioContext = window.AudioContext || window.webkitAudioContext;
            if (AudioContext) {
                this.ctx = new AudioContext();
            }
        }
        if (this.ctx && this.ctx.state === 'suspended') {
            this.ctx.resume();
        }
    }

    playTone(freq, type = 'sine', duration = 0.08, gainVal = 0.15) {
        if (!this.enabled) return;
        try {
            this.init();
            if (!this.ctx) return;
            const osc = this.ctx.createOscillator();
            const gain = this.ctx.createGain();
            osc.type = type;
            osc.frequency.setValueAtTime(freq, this.ctx.currentTime);
            gain.gain.setValueAtTime(gainVal, this.ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, this.ctx.currentTime + duration);
            osc.connect(gain);
            gain.connect(this.ctx.destination);
            osc.start();
            osc.stop(this.ctx.currentTime + duration);
        } catch (e) {
            // Ignore audio context errors if blocked
        }
    }

    beep() {
        this.playTone(1200, 'sine', 0.06, 0.1);
    }

    click() {
        this.playTone(800, 'triangle', 0.04, 0.08);
    }

    pop() {
        this.playTone(450, 'sine', 0.09, 0.12);
    }

    chime() {
        if (!this.enabled) return;
        try {
            this.init();
            if (!this.ctx) return;
            const notes = [523.25, 659.25, 783.99, 1046.50]; // C5, E5, G5, C6
            notes.forEach((note, idx) => {
                setTimeout(() => {
                    this.playTone(note, 'sine', 0.35, 0.15);
                }, idx * 75);
            });
        } catch (e) {}
    }

    cashRegister() {
        if (!this.enabled) return;
        try {
            this.init();
            if (!this.ctx) return;
            this.playTone(987.77, 'triangle', 0.1, 0.15); // B5
            setTimeout(() => this.playTone(1318.51, 'sine', 0.45, 0.2), 90); // E6
        } catch (e) {}
    }
}

class ConfettiFX {
    constructor(canvasId) {
        this.canvas = document.getElementById(canvasId);
        this.ctx = this.canvas ? this.canvas.getContext('2d') : null;
        this.particles = [];
        this.animating = false;
        this.colors = ['#a855f7', '#c084fc', '#d946ef', '#ffffff', '#818cf8', '#38bdf8', '#facc15'];

        if (this.canvas) {
            this.resize();
            window.addEventListener('resize', () => this.resize());
        }
    }

    resize() {
        if (this.canvas) {
            this.canvas.width = window.innerWidth;
            this.canvas.height = window.innerHeight;
        }
    }

    explode(count = 90) {
        if (!this.canvas || !this.ctx) return;
        this.resize();
        const originX = this.canvas.width / 2;
        const originY = this.canvas.height / 2;

        for (let i = 0; i < count; i++) {
            const angle = Math.random() * Math.PI * 2;
            const speed = 6 + Math.random() * 14;
            this.particles.push({
                x: originX,
                y: originY,
                vx: Math.cos(angle) * speed,
                vy: Math.sin(angle) * speed - 4,
                color: this.colors[Math.floor(Math.random() * this.colors.length)],
                size: 4 + Math.random() * 7,
                rotation: Math.random() * 360,
                rotSpeed: (Math.random() - 0.5) * 12,
                opacity: 1,
                decay: 0.012 + Math.random() * 0.015,
                gravity: 0.28
            });
        }

        if (!this.animating) {
            this.animating = true;
            this.loop();
        }
    }

    loop() {
        if (!this.ctx || !this.canvas) return;
        this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);

        for (let i = this.particles.length - 1; i >= 0; i--) {
            const p = this.particles[i];
            p.x += p.vx;
            p.y += p.vy;
            p.vy += p.gravity;
            p.vx *= 0.98;
            p.rotation += p.rotSpeed;
            p.opacity -= p.decay;

            if (p.opacity <= 0 || p.y > this.canvas.height + 50) {
                this.particles.splice(i, 1);
                continue;
            }

            this.ctx.save();
            this.ctx.translate(p.x, p.y);
            this.ctx.rotate((p.rotation * Math.PI) / 180);
            this.ctx.globalAlpha = Math.max(0, p.opacity);
            this.ctx.fillStyle = p.color;
            this.ctx.fillRect(-p.size / 2, -p.size / 2, p.size, p.size * 1.5);
            this.ctx.restore();
        }

        if (this.particles.length > 0) {
            requestAnimationFrame(() => this.loop());
        } else {
            this.animating = false;
            this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
        }
    }
}

// Initial Sample Database for VOID POS
const INITIAL_CATEGORIES = [
    { id: 'all', name: '✨ Todos los Productos', icon: '⚡' },
    { id: 'cafeteria', name: '☕ Cafetería & Bebidas', icon: '☕' },
    { id: 'alimentos', name: '🍔 Cocina & Alimentos', icon: '🍔' },
    { id: 'postres', name: '🍰 Panadería & Postres', icon: '🍰' },
    { id: 'retail', name: '📦 Retail & Especialidad', icon: '📦' },
    { id: 'combos', name: '🏷️ Combos & Promos', icon: '🏷️' }
];

const INITIAL_PRODUCTS = [
    {
        id: 1,
        name: 'Espresso Doble Velvet',
        category: 'cafeteria',
        price: 48.00,
        sku: 'CAF-001',
        stock: 85,
        badge: 'Top Venta',
        image: 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=300&q=80',
        hasModifiers: true,
        modifierGroups: [
            {
                name: 'Tamaño',
                type: 'single',
                options: [
                    { name: 'Regular (2oz)', price: 0 },
                    { name: 'Largo (4oz)', price: 10 }
                ]
            },
            {
                name: 'Tipo de Grano',
                type: 'single',
                options: [
                    { name: 'Mezcla de la Casa (Chiapas)', price: 0 },
                    { name: 'Origen Único Geisha (+)', price: 20 }
                ]
            }
        ]
    },
    {
        id: 2,
        name: 'Flat White con Avena',
        category: 'cafeteria',
        price: 72.00,
        sku: 'CAF-002',
        stock: 64,
        badge: 'Favorito',
        image: 'https://images.unsplash.com/photo-1577968897966-3d4325b36b61?w=300&q=80',
        hasModifiers: true,
        modifierGroups: [
            {
                name: 'Tipo de Leche',
                type: 'single',
                options: [
                    { name: 'Leche de Avena Barista', price: 0 },
                    { name: 'Leche de Almendra', price: 5 },
                    { name: 'Leche Entera / Deslactosada', price: -5 }
                ]
            },
            {
                name: 'Extras',
                type: 'multiple',
                options: [
                    { name: 'Shot Extra de Café', price: 18 },
                    { name: 'Jarabe Vainilla Bourbon', price: 14 },
                    { name: 'Toque de Canela de Ceilán', price: 0 }
                ]
            }
        ]
    },
    {
        id: 3,
        name: 'Cold Brew Infusión Violet',
        category: 'cafeteria',
        price: 85.00,
        sku: 'CAF-003',
        stock: 32,
        badge: 'Especial Void',
        image: 'https://images.unsplash.com/photo-1517256064527-09c73fc73e38?w=300&q=80',
        hasModifiers: true,
        modifierGroups: [
            {
                name: 'Topping Cold Foam',
                type: 'single',
                options: [
                    { name: 'Crema Dulce de Lavanda & Vainilla', price: 0 },
                    { name: 'Cold Foam Caramelo Salado', price: 12 },
                    { name: 'Sin Crema (Negro Clásico)', price: 0 }
                ]
            }
        ]
    },
    {
        id: 4,
        name: 'Matcha Ceremonial Latte',
        category: 'cafeteria',
        price: 89.00,
        sku: 'CAF-004',
        stock: 45,
        badge: 'Orgánico',
        image: 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?w=300&q=80',
        hasModifiers: true,
        modifierGroups: [
            {
                name: 'Temperatura',
                type: 'single',
                options: [
                    { name: 'Caliente Espumoso', price: 0 },
                    { name: 'Frappé con Hielo', price: 10 }
                ]
            }
        ]
    },
    {
        id: 5,
        name: 'Hamburguesa Void Trufada',
        category: 'alimentos',
        price: 185.00,
        sku: 'ALI-001',
        stock: 28,
        badge: 'Chef Choice',
        image: 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=300&q=80',
        hasModifiers: true,
        modifierGroups: [
            {
                name: 'Término de la Carne',
                type: 'single',
                options: [
                    { name: 'Término Medio (Jugosa)', price: 0 },
                    { name: 'Tres Cuartos', price: 0 },
                    { name: 'Bien Cocida', price: 0 }
                ]
            },
            {
                name: 'Guarnición',
                type: 'single',
                options: [
                    { name: 'Papas Rústicas con Romero', price: 0 },
                    { name: 'Aros de Cebolla Crujientes', price: 20 },
                    { name: 'Ensalada Verde de la Huerta', price: 0 }
                ]
            }
        ]
    },
    {
        id: 6,
        name: 'Bagel de Salmón Ahumado',
        category: 'alimentos',
        price: 145.00,
        sku: 'ALI-002',
        stock: 19,
        badge: 'Fresco',
        image: 'https://images.unsplash.com/photo-1525351484163-7529414344d8?w=300&q=80',
        hasModifiers: false
    },
    {
        id: 7,
        name: 'Croissant Jamón Serrano & Brie',
        category: 'alimentos',
        price: 115.00,
        sku: 'ALI-003',
        stock: 22,
        badge: 'Popular',
        image: 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=300&q=80',
        hasModifiers: false
    },
    {
        id: 8,
        name: 'Cheesecake Frutos del Bosque',
        category: 'postres',
        price: 78.00,
        sku: 'POS-001',
        stock: 15,
        badge: 'Artesanal',
        image: 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?w=300&q=80',
        hasModifiers: false
    },
    {
        id: 9,
        name: 'Roll de Canela & Nuez Pecana',
        category: 'postres',
        price: 62.00,
        sku: 'POS-002',
        stock: 30,
        badge: 'Recién Horneado',
        image: 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=300&q=80',
        hasModifiers: false
    },
    {
        id: 10,
        name: 'Café de Especialidad Chiapas 500g',
        category: 'retail',
        price: 240.00,
        sku: 'RET-001',
        stock: 40,
        badge: 'Gourmet',
        image: 'https://images.unsplash.com/photo-1587734195503-904fca47e0e9?w=300&q=80',
        hasModifiers: true,
        modifierGroups: [
            {
                name: 'Molienda',
                type: 'single',
                options: [
                    { name: 'Grano Entero', price: 0 },
                    { name: 'Molido Espresso Fino', price: 0 },
                    { name: 'Molido Prensa Francesa / Filtro', price: 0 }
                ]
            }
        ]
    },
    {
        id: 11,
        name: 'Taza Térmica Void Neón 16oz',
        category: 'retail',
        price: 320.00,
        sku: 'RET-002',
        stock: 18,
        badge: 'Merch Oficial',
        image: 'https://images.unsplash.com/photo-1517256064527-09c73fc73e38?w=300&q=80',
        hasModifiers: false
    },
    {
        id: 12,
        name: 'Combo Desayuno Ejecutivo',
        category: 'combos',
        price: 155.00,
        sku: 'COM-001',
        stock: 50,
        badge: 'Ahorra 20%',
        image: 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=300&q=80',
        hasModifiers: true,
        modifierGroups: [
            {
                name: 'Bebida',
                type: 'single',
                options: [
                    { name: 'Café Americano Doble', price: 0 },
                    { name: 'Capuchino Artesanal', price: 15 },
                    { name: 'Jugo Natural Naranja & Zanahoria', price: 10 }
                ]
            },
            {
                name: 'Alimento',
                type: 'single',
                options: [
                    { name: 'Croissant Jamón Serrano & Queso', price: 0 },
                    { name: 'Bagel Salmón Ahumado (+)', price: 30 }
                ]
            }
        ]
    }
];

const INITIAL_TABLES = [
    { id: 1, name: 'Mesa 01', area: 'Salón Principal', status: 'busy', capacity: 4, elapsed: '34 min', currentTotal: 345.00 },
    { id: 2, name: 'Mesa 02', area: 'Salón Principal', status: 'free', capacity: 2, elapsed: null, currentTotal: 0 },
    { id: 3, name: 'Mesa 03', area: 'Salón Principal', status: 'billing', capacity: 4, elapsed: '58 min', currentTotal: 520.00 },
    { id: 4, name: 'Mesa 04', area: 'Salón Principal', status: 'free', capacity: 6, elapsed: null, currentTotal: 0 },
    { id: 5, name: 'Mesa 05', area: 'Terraza Jardín', status: 'busy', capacity: 2, elapsed: '18 min', currentTotal: 198.00 },
    { id: 6, name: 'Mesa 06', area: 'Terraza Jardín', status: 'free', capacity: 4, elapsed: null, currentTotal: 0 },
    { id: 7, name: 'Mesa 07', area: 'Terraza Jardín', status: 'free', capacity: 4, elapsed: null, currentTotal: 0 },
    { id: 8, name: 'Barra 01', area: 'Barra VIP', status: 'busy', capacity: 1, elapsed: '12 min', currentTotal: 85.00 },
    { id: 9, name: 'Barra 02', area: 'Barra VIP', status: 'free', capacity: 1, elapsed: null, currentTotal: 0 }
];

const INITIAL_CUSTOMERS = [
    { id: 1, name: 'Consumidor Final', email: 'publico@voidpos.local', phone: '-', creditLimit: 0, balance: 0, points: 0 },
    { id: 2, name: 'Lic. Sofía Morales', email: 'sofia.morales@innovatech.mx', phone: '+52 55 1234 5678', creditLimit: 5000.00, balance: 1450.00, points: 280 },
    { id: 3, name: 'TechCorp Solutions S.A.', email: 'compras@techcorp.io', phone: '+52 55 8765 4321', creditLimit: 15000.00, balance: 4200.00, points: 890 },
    { id: 4, name: 'Dr. Carlos Mendoza', email: 'carlos.m@hospital.com', phone: '+52 55 9988 7766', creditLimit: 3000.00, balance: 0, points: 120 }
];

// Main VOID POS Application Logic
class VoidPosApp {
    constructor() {
        this.audio = new WebAudioFX();
        this.confetti = null;
        
        // State
        this.categories = INITIAL_CATEGORIES;
        this.products = [...INITIAL_PRODUCTS];
        this.tables = [...INITIAL_TABLES];
        this.customers = [...INITIAL_CUSTOMERS];
        
        this.activeCategory = 'all';
        this.searchQuery = '';
        this.currentView = 'pos'; // pos, tables, history, inventory, customers, shift
        
        this.cart = [];
        this.orderType = 'comer-aqui'; // comer-aqui, para-llevar, delivery
        this.selectedCustomer = this.customers[0];
        this.selectedTable = null;
        this.tipPercent = 10; // 0, 10, 15, 20
        this.orderDiscount = 0; // percent
        
        // Modifiers modal state
        this.currentModifyingProduct = null;
        this.tempModifierSelections = {};

        // Sales history
        this.salesHistory = [
            {
                folio: 'VOID-2026-0840',
                date: 'Hoy, 20:15',
                customer: 'Consumidor Final',
                itemsCount: 3,
                total: 245.00,
                paymentMethod: 'Tarjeta',
                status: 'Pagado'
            },
            {
                folio: 'VOID-2026-0841',
                date: 'Hoy, 20:42',
                customer: 'Lic. Sofía Morales',
                itemsCount: 2,
                total: 187.00,
                paymentMethod: 'Efectivo',
                status: 'Pagado'
            },
            {
                folio: 'VOID-2026-0842',
                date: 'Hoy, 21:10',
                customer: 'TechCorp Solutions',
                itemsCount: 5,
                total: 620.00,
                paymentMethod: 'SPEI / QR',
                status: 'Pagado'
            }
        ];

        // Shift info
        this.shift = {
            id: 104,
            cashier: 'Carlos V.',
            branch: 'Sucursal Polanco',
            openedAt: '2026-08-24 08:00 AM',
            initialCash: 1500.00,
            cashSales: 3450.00,
            cardSales: 5820.00,
            transferSales: 1940.00,
            creditSales: 620.00,
            expenses: 180.00
        };

        this.init();
    }

    init() {
        document.addEventListener('DOMContentLoaded', () => {
            this.confetti = new ConfettiFX('confetti-canvas');
            this.bindEvents();
            this.setupMascotTracking();
            this.renderAll();
            this.setupKeyboardShortcuts();
            this.showToast('✨ VOID POS listo. ¡Bienvenido!', 'success');
        });
    }

    // Mascot Eye Gaze Tracking
    setupMascotTracking() {
        const pupilLeft = document.getElementById('mascot-pupil-left');
        const pupilRight = document.getElementById('mascot-pupil-right');
        const mascotAvatar = document.getElementById('mascot-avatar-container');
        const speechBubble = document.getElementById('mascot-speech-text');

        const mascotTips = [
            "¡Caja 01 en línea y sincronizada!",
            "Tip: Usa Ctrl + K para buscar productos al instante.",
            "¡Hoy el Cold Brew Violet tiene 40% más demanda!",
            "¿Deseas registrar un cliente frecuente para sumar puntos?",
            "El sistema guarda ventas automáticamente en caso de desconexión."
        ];

        let tipIdx = 0;
        setInterval(() => {
            if (speechBubble) {
                speechBubble.style.opacity = '0';
                setTimeout(() => {
                    tipIdx = (tipIdx + 1) % mascotTips.length;
                    speechBubble.textContent = mascotTips[tipIdx];
                    speechBubble.style.opacity = '1';
                }, 300);
            }
        }, 12000);

        window.addEventListener('mousemove', (e) => {
            if (!mascotAvatar || !pupilLeft || !pupilRight) return;
            const rect = mascotAvatar.getBoundingClientRect();
            const mascotCenterX = rect.left + rect.width / 2;
            const mascotCenterY = rect.top + rect.height / 2;

            const dx = e.clientX - mascotCenterX;
            const dy = e.clientY - mascotCenterY;
            const angle = Math.atan2(dy, dx);
            const distance = Math.min(6, Math.hypot(dx, dy) / 40);

            const pupilX = Math.cos(angle) * distance;
            const pupilY = Math.sin(angle) * distance;

            pupilLeft.style.transform = `translate(${pupilX}px, ${pupilY}px)`;
            pupilRight.style.transform = `translate(${pupilX}px, ${pupilY}px)`;
        });
    }

    mascotReact(action = 'wink') {
        const mascot = document.getElementById('mascot-avatar-container');
        const speechBubble = document.getElementById('mascot-speech-text');
        if (!mascot) return;

        if (action === 'wink') {
            mascot.classList.add('scale-110');
            setTimeout(() => mascot.classList.remove('scale-110'), 250);
        } else if (action === 'celebrate') {
            mascot.classList.add('animate-bounce');
            if (speechBubble) {
                speechBubble.textContent = "🎉 ¡Venta completada con éxito!";
            }
            setTimeout(() => mascot.classList.remove('animate-bounce'), 1800);
        }
    }

    bindEvents() {
        // Search Input
        const searchInput = document.getElementById('pos-search-input');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                this.searchQuery = e.target.value.toLowerCase().trim();
                this.renderProductGrid();
            });
        }

        // View Navigation Tabs
        document.querySelectorAll('[data-view-btn]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const targetView = btn.getAttribute('data-view-btn');
                this.switchView(targetView);
                this.audio.click();
            });
        });

        // Tip Selectors
        document.querySelectorAll('[data-tip-val]').forEach(btn => {
            btn.addEventListener('click', () => {
                this.tipPercent = parseFloat(btn.getAttribute('data-tip-val'));
                document.querySelectorAll('[data-tip-val]').forEach(b => {
                    b.classList.remove('bg-purple-600', 'text-white', 'shadow-lg');
                    b.classList.add('bg-[#1a142e]', 'text-gray-300');
                });
                btn.classList.remove('bg-[#1a142e]', 'text-gray-300');
                btn.classList.add('bg-purple-600', 'text-white', 'shadow-lg');
                this.audio.click();
                this.updateTotals();
            });
        });

        // Sound Toggle
        const soundToggle = document.getElementById('toggle-sound-btn');
        if (soundToggle) {
            soundToggle.addEventListener('click', () => {
                this.audio.enabled = !this.audio.enabled;
                soundToggle.innerHTML = this.audio.enabled ? '🔊' : '🔇';
                this.showToast(this.audio.enabled ? 'Sonidos activados' : 'Sonidos silenciados', 'info');
            });
        }
    }

    setupKeyboardShortcuts() {
        window.addEventListener('keydown', (e) => {
            // Ctrl + K -> Focus Search
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                const searchInput = document.getElementById('pos-search-input');
                if (searchInput) searchInput.focus();
                this.audio.beep();
            }
            // F2 -> Search Focus
            if (e.key === 'F2') {
                e.preventDefault();
                const searchInput = document.getElementById('pos-search-input');
                if (searchInput) searchInput.focus();
            }
            // F4 -> Cobrar
            if (e.key === 'F4') {
                e.preventDefault();
                if (this.cart.length > 0) {
                    this.openCheckoutModal();
                }
            }
            // Esc -> Close active modals
            if (e.key === 'Escape') {
                this.closeModals();
            }
        });
    }

    switchView(viewName) {
        this.currentView = viewName;
        
        // Update nav bar active buttons
        document.querySelectorAll('[data-view-btn]').forEach(btn => {
            const isCurrent = btn.getAttribute('data-view-btn') === viewName;
            if (isCurrent) {
                btn.classList.add('bg-purple-600/30', 'text-purple-300', 'border-purple-500/50');
                btn.classList.remove('text-gray-400', 'border-transparent');
            } else {
                btn.classList.remove('bg-purple-600/30', 'text-purple-300', 'border-purple-500/50');
                btn.classList.add('text-gray-400', 'border-transparent');
            }
        });

        // Show corresponding container
        const viewContainers = ['pos', 'tables', 'history', 'inventory', 'customers', 'shift'];
        viewContainers.forEach(v => {
            const el = document.getElementById(`view-${v}`);
            if (el) {
                if (v === viewName) {
                    el.classList.remove('hidden');
                } else {
                    el.classList.add('hidden');
                }
            }
        });

        // Trigger view-specific re-renders
        if (viewName === 'tables') this.renderTablesView();
        if (viewName === 'history') this.renderHistoryView();
        if (viewName === 'inventory') this.renderInventoryView();
        if (viewName === 'customers') this.renderCustomersView();
        if (viewName === 'shift') this.renderShiftView();
    }

    renderAll() {
        this.renderCategoryTabs();
        this.renderProductGrid();
        this.renderCart();
        this.updateTotals();
    }

    // Category Tabs
    renderCategoryTabs() {
        const container = document.getElementById('category-tabs-container');
        if (!container) return;

        container.innerHTML = this.categories.map(cat => {
            const isActive = this.activeCategory === cat.id;
            return `
                <button 
                    onclick="voidPos.selectCategory('${cat.id}')"
                    class="px-4 py-2.5 rounded-xl font-medium text-sm whitespace-nowrap transition-all duration-200 flex items-center gap-2 border ${
                        isActive 
                            ? 'category-tab-active' 
                            : 'glass-panel text-gray-300 hover:text-white hover:border-purple-500/30'
                    }">
                    <span>${cat.icon}</span>
                    <span>${cat.name}</span>
                </button>
            `;
        }).join('');
    }

    selectCategory(catId) {
        this.activeCategory = catId;
        this.audio.click();
        this.renderCategoryTabs();
        this.renderProductGrid();
    }

    // Product Grid
    renderProductGrid() {
        const grid = document.getElementById('product-grid-container');
        const emptyState = document.getElementById('product-empty-state');
        if (!grid) return;

        const filtered = this.products.filter(p => {
            const matchesCat = this.activeCategory === 'all' || p.category === this.activeCategory;
            const matchesSearch = !this.searchQuery || 
                p.name.toLowerCase().includes(this.searchQuery) || 
                p.sku.toLowerCase().includes(this.searchQuery);
            return matchesCat && matchesSearch;
        });

        if (filtered.length === 0) {
            grid.innerHTML = '';
            if (emptyState) emptyState.classList.remove('hidden');
            return;
        }

        if (emptyState) emptyState.classList.add('hidden');

        grid.innerHTML = filtered.map(product => {
            const isLowStock = product.stock <= 15;
            return `
                <div 
                    onclick="voidPos.handleProductClick(${product.id})"
                    class="pos-product-card glass-panel rounded-2xl p-3.5 flex flex-col justify-between group overflow-hidden border border-purple-500/15">
                    
                    <!-- Product Top Image & Badges -->
                    <div class="relative w-full h-36 rounded-xl overflow-hidden mb-3 bg-[#0d0a17]">
                        <img 
                            src="${product.image}" 
                            alt="${product.name}" 
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                            loading="lazy" />
                        
                        <!-- Glow overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0d0b17] via-transparent to-transparent opacity-70"></div>
                        
                        <!-- Badge Top Left -->
                        ${product.badge ? `
                            <span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-purple-950/80 border border-purple-500/40 text-purple-200 backdrop-blur-md shadow-lg">
                                ${product.badge}
                            </span>
                        ` : ''}

                        <!-- Stock Indicator Top Right -->
                        <span class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-md text-[10px] font-bold ${
                            isLowStock 
                                ? 'bg-amber-950/80 border border-amber-500/50 text-amber-300' 
                                : 'bg-emerald-950/80 border border-emerald-500/40 text-emerald-300'
                        } backdrop-blur-md">
                            ${product.stock} disp.
                        </span>
                    </div>

                    <!-- Product Details -->
                    <div class="flex flex-col flex-grow justify-between">
                        <div>
                            <span class="text-[11px] font-mono text-purple-400/80 uppercase tracking-wider">${product.sku}</span>
                            <h3 class="text-sm font-semibold text-white group-hover:text-purple-300 transition-colors line-clamp-2 leading-snug mt-0.5">
                                ${product.name}
                            </h3>
                        </div>

                        <!-- Price & Add Button Row -->
                        <div class="flex items-center justify-between mt-3 pt-2.5 border-t border-purple-900/20">
                            <div>
                                <span class="text-[11px] text-gray-400 block -mb-0.5">Precio</span>
                                <span class="text-lg font-bold text-white font-mono tracking-tight">$${product.price.toFixed(2)}</span>
                            </div>
                            
                            <button 
                                class="w-9 h-9 rounded-xl bg-purple-600/20 group-hover:bg-purple-600 text-purple-300 group-hover:text-white flex items-center justify-center transition-all duration-200 shadow-md group-hover:shadow-purple-500/50 border border-purple-500/30">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    handleProductClick(productId) {
        const product = this.products.find(p => p.id === productId);
        if (!product) return;

        if (product.hasModifiers && product.modifierGroups && product.modifierGroups.length > 0) {
            this.openModifiersModal(product);
        } else {
            this.addToCart(product, []);
            this.audio.pop();
            this.mascotReact('wink');
        }
    }

    // Modifiers Modal
    openModifiersModal(product) {
        this.currentModifyingProduct = product;
        this.tempModifierSelections = {};
        
        // Pre-select first single options
        product.modifierGroups.forEach(group => {
            if (group.type === 'single' && group.options.length > 0) {
                this.tempModifierSelections[group.name] = group.options[0];
            } else if (group.type === 'multiple') {
                this.tempModifierSelections[group.name] = [];
            }
        });

        const modal = document.getElementById('modifiers-modal');
        const title = document.getElementById('modifiers-product-title');
        const price = document.getElementById('modifiers-base-price');
        const container = document.getElementById('modifiers-groups-container');
        
        if (title) title.textContent = product.name;
        if (price) price.textContent = `$${product.price.toFixed(2)}`;

        this.renderModifierOptions();
        if (modal) modal.classList.remove('hidden');
        this.audio.click();
    }

    renderModifierOptions() {
        const container = document.getElementById('modifiers-groups-container');
        if (!container || !this.currentModifyingProduct) return;

        container.innerHTML = this.currentModifyingProduct.modifierGroups.map(group => {
            return `
                <div class="mb-4">
                    <label class="text-xs font-semibold uppercase tracking-wider text-purple-300 block mb-2">
                        ${group.name} ${group.type === 'single' ? '<span class="text-gray-400 font-normal lowercase">(elige 1)</span>' : '<span class="text-gray-400 font-normal lowercase">(opcional)</span>'}
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        ${group.options.map(opt => {
                            let isSelected = false;
                            if (group.type === 'single') {
                                isSelected = this.tempModifierSelections[group.name]?.name === opt.name;
                            } else {
                                isSelected = (this.tempModifierSelections[group.name] || []).some(o => o.name === opt.name);
                            }

                            return `
                                <button 
                                    type="button"
                                    onclick="voidPos.toggleModifier('${group.name}', '${group.type}', '${encodeURIComponent(JSON.stringify(opt))}')"
                                    class="p-2.5 rounded-xl text-left text-sm flex items-center justify-between border transition-all ${
                                        isSelected 
                                            ? 'bg-purple-600/30 border-purple-400 text-white font-medium shadow-md' 
                                            : 'glass-panel border-purple-500/10 text-gray-300 hover:border-purple-500/30'
                                    }">
                                    <span>${opt.name}</span>
                                    <span class="font-mono text-xs ${opt.price > 0 ? 'text-purple-300 font-bold' : 'text-gray-400'}">
                                        ${opt.price > 0 ? `+$${opt.price.toFixed(2)}` : (opt.price < 0 ? `-$${Math.abs(opt.price).toFixed(2)}` : 'Incluido')}
                                    </span>
                                </button>
                            `;
                        }).join('')}
                    </div>
                </div>
            `;
        }).join('');

        this.updateModifiersTotalPrice();
    }

    toggleModifier(groupName, groupType, optJsonEncoded) {
        const opt = JSON.parse(decodeURIComponent(optJsonEncoded));
        if (groupType === 'single') {
            this.tempModifierSelections[groupName] = opt;
        } else {
            if (!this.tempModifierSelections[groupName]) {
                this.tempModifierSelections[groupName] = [];
            }
            const idx = this.tempModifierSelections[groupName].findIndex(o => o.name === opt.name);
            if (idx > -1) {
                this.tempModifierSelections[groupName].splice(idx, 1);
            } else {
                this.tempModifierSelections[groupName].push(opt);
            }
        }
        this.audio.click();
        this.renderModifierOptions();
    }

    updateModifiersTotalPrice() {
        if (!this.currentModifyingProduct) return;
        let total = this.currentModifyingProduct.price;

        Object.values(this.tempModifierSelections).forEach(val => {
            if (Array.isArray(val)) {
                val.forEach(o => total += o.price);
            } else if (val && val.price) {
                total += val.price;
            }
        });

        const totalEl = document.getElementById('modifiers-modal-total-btn');
        if (totalEl) {
            totalEl.innerHTML = `Agregar al Carrito &bull; $${total.toFixed(2)}`;
        }
    }

    confirmModifiersModal() {
        if (!this.currentModifyingProduct) return;
        
        // Flatten selected modifiers
        const selectedList = [];
        Object.entries(this.tempModifierSelections).forEach(([groupName, val]) => {
            if (Array.isArray(val)) {
                val.forEach(o => selectedList.push({ group: groupName, name: o.name, price: o.price }));
            } else if (val) {
                selectedList.push({ group: groupName, name: val.name, price: val.price });
            }
        });

        this.addToCart(this.currentModifyingProduct, selectedList);
        this.closeModals();
        this.audio.pop();
        this.mascotReact('wink');
    }

    // Cart Management
    addToCart(product, modifiers = []) {
        // Calculate item unit price with modifiers
        const modsPrice = modifiers.reduce((acc, m) => acc + m.price, 0);
        const unitPrice = product.price + modsPrice;
        
        // Unique signature for matching identical items in cart
        const modsSignature = modifiers.map(m => m.name).sort().join('|');
        const existingItem = this.cart.find(item => item.product.id === product.id && item.modsSignature === modsSignature);

        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            this.cart.push({
                uid: 'item_' + Date.now() + '_' + Math.random().toString(36).substr(2, 4),
                product: product,
                modifiers: modifiers,
                modsSignature: modsSignature,
                unitPrice: unitPrice,
                quantity: 1
            });
        }

        this.renderCart();
        this.updateTotals();
    }

    updateQuantity(uid, delta) {
        const item = this.cart.find(i => i.uid === uid);
        if (!item) return;

        item.quantity += delta;
        if (item.quantity <= 0) {
            this.removeFromCart(uid);
            return;
        }

        this.audio.click();
        this.renderCart();
        this.updateTotals();
    }

    removeFromCart(uid) {
        this.cart = this.cart.filter(i => i.uid !== uid);
        this.audio.pop();
        this.renderCart();
        this.updateTotals();
    }

    clearCart() {
        if (this.cart.length === 0) return;
        this.cart = [];
        this.orderDiscount = 0;
        this.audio.pop();
        this.renderCart();
        this.updateTotals();
        this.showToast('Carrito vaciado', 'info');
    }

    renderCart() {
        const container = document.getElementById('cart-items-container');
        const emptyState = document.getElementById('cart-empty-state');
        const badge = document.getElementById('cart-count-badge');
        
        const totalItemsCount = this.cart.reduce((acc, i) => acc + i.quantity, 0);
        if (badge) badge.textContent = totalItemsCount;

        if (this.cart.length === 0) {
            if (container) container.innerHTML = '';
            if (emptyState) emptyState.classList.remove('hidden');
            return;
        }

        if (emptyState) emptyState.classList.add('hidden');

        if (container) {
            container.innerHTML = this.cart.map(item => {
                const itemTotal = item.unitPrice * item.quantity;
                return `
                    <div class="animate-cart-item p-3 rounded-xl glass-panel border border-purple-500/15 mb-2.5 flex items-start gap-3 group hover:border-purple-500/30 transition-all">
                        <!-- Product thumbnail -->
                        <img src="${item.product.image}" class="w-12 h-12 rounded-lg object-cover flex-shrink-0 bg-[#161224]" />
                        
                        <!-- Info -->
                        <div class="flex-grow min-w-0">
                            <div class="flex justify-between items-start">
                                <h4 class="text-sm font-semibold text-white truncate pr-2">${item.product.name}</h4>
                                <span class="font-mono text-sm font-bold text-purple-300">$${itemTotal.toFixed(2)}</span>
                            </div>

                            <!-- Modifiers details -->
                            ${item.modifiers.length > 0 ? `
                                <p class="text-[11px] text-gray-400 leading-tight mt-0.5 line-clamp-2">
                                    ${item.modifiers.map(m => m.name).join(', ')}
                                </p>
                            ` : ''}

                            <!-- Quantity controls -->
                            <div class="flex items-center justify-between mt-2 pt-1.5 border-t border-purple-900/20">
                                <span class="text-xs text-gray-400 font-mono">$${item.unitPrice.toFixed(2)} c/u</span>
                                <div class="flex items-center gap-1.5 bg-[#0b0816] px-1.5 py-0.5 rounded-lg border border-purple-500/20">
                                    <button 
                                        onclick="voidPos.updateQuantity('${item.uid}', -1)"
                                        class="w-5 h-5 flex items-center justify-center text-gray-400 hover:text-white rounded hover:bg-purple-600/30 text-xs">
                                        -
                                    </button>
                                    <span class="font-mono text-xs font-bold text-white px-1.5">${item.quantity}</span>
                                    <button 
                                        onclick="voidPos.updateQuantity('${item.uid}', 1)"
                                        class="w-5 h-5 flex items-center justify-center text-gray-400 hover:text-white rounded hover:bg-purple-600/30 text-xs">
                                        +
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }
    }

    updateTotals() {
        const subtotal = this.cart.reduce((acc, i) => acc + (i.unitPrice * i.quantity), 0);
        const discountAmount = (subtotal * this.orderDiscount) / 100;
        const subtotalAfterDiscount = Math.max(0, subtotal - discountAmount);
        const tax = subtotalAfterDiscount * 0.16; // 16% IVA
        const tipAmount = (subtotalAfterDiscount * this.tipPercent) / 100;
        const total = subtotalAfterDiscount + tax + tipAmount;

        const subtotalEl = document.getElementById('cart-subtotal');
        const taxEl = document.getElementById('cart-tax');
        const tipEl = document.getElementById('cart-tip');
        const totalEl = document.getElementById('cart-total');
        const checkoutBtnText = document.getElementById('checkout-btn-text');

        if (subtotalEl) subtotalEl.textContent = `$${subtotal.toFixed(2)}`;
        if (taxEl) taxEl.textContent = `$${tax.toFixed(2)}`;
        if (tipEl) tipEl.textContent = `$${tipAmount.toFixed(2)}`;
        if (totalEl) totalEl.textContent = `$${total.toFixed(2)}`;
        if (checkoutBtnText) checkoutBtnText.textContent = `COBRAR $${total.toFixed(2)}`;

        const checkoutBtn = document.getElementById('btn-open-checkout');
        if (checkoutBtn) {
            if (this.cart.length === 0) {
                checkoutBtn.disabled = true;
                checkoutBtn.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                checkoutBtn.disabled = false;
                checkoutBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }

        return { subtotal, discountAmount, tax, tipAmount, total };
    }

    // Checkout & Payment
    openCheckoutModal() {
        if (this.cart.length === 0) return;
        const { total } = this.updateTotals();

        const modal = document.getElementById('checkout-modal');
        const checkoutTotalDisplay = document.getElementById('checkout-total-display');
        const cashGivenInput = document.getElementById('cash-given-input');

        if (checkoutTotalDisplay) checkoutTotalDisplay.textContent = `$${total.toFixed(2)}`;
        if (cashGivenInput) {
            cashGivenInput.value = Math.ceil(total);
            this.calculateChange();
        }

        if (modal) modal.classList.remove('hidden');
        this.audio.click();
    }

    selectPaymentTab(method) {
        document.querySelectorAll('[data-pay-tab]').forEach(tab => {
            const isSelected = tab.getAttribute('data-pay-tab') === method;
            if (isSelected) {
                tab.classList.add('bg-purple-600', 'text-white', 'shadow-lg');
                tab.classList.remove('glass-panel', 'text-gray-400');
            } else {
                tab.classList.remove('bg-purple-600', 'text-white', 'shadow-lg');
                tab.classList.add('glass-panel', 'text-gray-400');
            }
        });

        const payPanels = ['efectivo', 'tarjeta', 'spei', 'credito'];
        payPanels.forEach(p => {
            const el = document.getElementById(`pay-panel-${p}`);
            if (el) {
                if (p === method) el.classList.remove('hidden');
                else el.classList.add('hidden');
            }
        });

        this.audio.click();
    }

    setQuickCash(amount) {
        const input = document.getElementById('cash-given-input');
        if (input) {
            input.value = amount;
            this.calculateChange();
            this.audio.beep();
        }
    }

    calculateChange() {
        const { total } = this.updateTotals();
        const input = document.getElementById('cash-given-input');
        const changeDisplay = document.getElementById('cash-change-display');
        const changeStatus = document.getElementById('cash-change-status');
        if (!input || !changeDisplay) return;

        const given = parseFloat(input.value) || 0;
        const change = given - total;

        if (change >= 0) {
            changeDisplay.textContent = `$${change.toFixed(2)}`;
            changeDisplay.className = 'text-2xl font-mono font-bold text-emerald-400';
            if (changeStatus) changeStatus.textContent = 'Cambio para el cliente';
        } else {
            changeDisplay.textContent = `-$${Math.abs(change).toFixed(2)}`;
            changeDisplay.className = 'text-2xl font-mono font-bold text-rose-400';
            if (changeStatus) changeStatus.textContent = 'Monto faltante';
        }
    }

    processSale(paymentMethod = 'Efectivo') {
        const totals = this.updateTotals();
        const folioNumber = `VOID-2026-${Math.floor(1000 + Math.random() * 9000)}`;
        const timestamp = new Date().toLocaleString('es-MX', { dateStyle: 'short', timeStyle: 'short' });

        const saleRecord = {
            folio: folioNumber,
            date: timestamp,
            customer: this.selectedCustomer.name,
            items: [...this.cart],
            itemsCount: this.cart.reduce((acc, i) => acc + i.quantity, 0),
            totals: totals,
            paymentMethod: paymentMethod,
            status: 'Pagado'
        };

        // Deduct inventory
        this.cart.forEach(item => {
            const product = this.products.find(p => p.id === item.product.id);
            if (product) {
                product.stock = Math.max(0, product.stock - item.quantity);
            }
        });

        // Add to history
        this.salesHistory.unshift(saleRecord);

        // Update shift totals
        if (paymentMethod === 'Efectivo') this.shift.cashSales += totals.total;
        if (paymentMethod === 'Tarjeta') this.shift.cardSales += totals.total;
        if (paymentMethod === 'SPEI / QR') this.shift.transferSales += totals.total;
        if (paymentMethod === 'Crédito') this.shift.creditSales += totals.total;

        // Visual & Audio Delights
        this.closeModals();
        this.audio.cashRegister();
        this.confetti.explode(110);
        this.mascotReact('celebrate');

        // Open Receipt Modal
        this.openReceiptModal(saleRecord);

        // Clear cart for next sale
        this.cart = [];
        this.orderDiscount = 0;
        this.renderCart();
        this.renderProductGrid();
        this.updateTotals();
    }

    // Thermal Receipt Modal
    openReceiptModal(saleRecord) {
        const modal = document.getElementById('receipt-modal');
        const container = document.getElementById('printable-receipt');
        if (!container) return;

        container.innerHTML = `
            <div class="thermal-ticket p-6 rounded-xl border border-gray-300 text-gray-900 leading-tight">
                <!-- Receipt Header -->
                <div class="text-center pb-3 mb-3 border-b border-dashed border-gray-400">
                    <div class="flex items-center justify-center gap-1.5 mb-1">
                        <span class="font-extrabold text-lg tracking-widest uppercase">VOID POS</span>
                    </div>
                    <p class="text-[11px] font-bold">SOLUCIONES EMPRESARIALES SAAS S.A. DE C.V.</p>
                    <p class="text-[10px]">RFC: VOID260824-7X9 &bull; Sucursal Polanco</p>
                    <p class="text-[10px]">Av. Presidente Masaryk 420, CDMX</p>
                    <p class="text-[10px]">Tel: (55) 5280-9900</p>
                </div>

                <!-- Folio & Meta -->
                <div class="text-[11px] space-y-0.5 pb-2 mb-2 border-b border-dashed border-gray-300 font-mono">
                    <div class="flex justify-between"><span>FOLIO:</span> <span class="font-bold">${saleRecord.folio}</span></div>
                    <div class="flex justify-between"><span>FECHA:</span> <span>${saleRecord.date}</span></div>
                    <div class="flex justify-between"><span>CAJERO:</span> <span>${this.shift.cashier} (Caja 01)</span></div>
                    <div class="flex justify-between"><span>CLIENTE:</span> <span class="truncate max-w-[160px]">${saleRecord.customer}</span></div>
                    <div class="flex justify-between"><span>TIPO:</span> <span class="uppercase">${this.orderType}</span></div>
                </div>

                <!-- Items Table -->
                <div class="pb-3 mb-3 border-b border-dashed border-gray-400 font-mono text-[11px]">
                    <div class="flex justify-between font-bold border-b border-gray-300 pb-1 mb-1">
                        <span>CANT &bull; DESCRIPCIÓN</span>
                        <span>IMPORTE</span>
                    </div>
                    ${saleRecord.items.map(item => `
                        <div class="mb-1">
                            <div class="flex justify-between">
                                <span>${item.quantity}x ${item.product.name}</span>
                                <span>$${(item.unitPrice * item.quantity).toFixed(2)}</span>
                            </div>
                            ${item.modifiers.length > 0 ? `
                                <div class="text-[9px] text-gray-600 pl-3">
                                    ${item.modifiers.map(m => `+ ${m.name}`).join(', ')}
                                </div>
                            ` : ''}
                        </div>
                    `).join('')}
                </div>

                <!-- Totals Breakdown -->
                <div class="space-y-1 font-mono text-[11px] pb-3 mb-3 border-b border-dashed border-gray-400">
                    <div class="flex justify-between"><span>SUBTOTAL:</span> <span>$${saleRecord.totals.subtotal.toFixed(2)}</span></div>
                    ${saleRecord.totals.discountAmount > 0 ? `
                        <div class="flex justify-between text-rose-600"><span>DESCUENTO:</span> <span>-$${saleRecord.totals.discountAmount.toFixed(2)}</span></div>
                    ` : ''}
                    <div class="flex justify-between"><span>IVA (16%):</span> <span>$${saleRecord.totals.tax.toFixed(2)}</span></div>
                    <div class="flex justify-between"><span>PROPINA SUGERIDA:</span> <span>$${saleRecord.totals.tipAmount.toFixed(2)}</span></div>
                    <div class="flex justify-between text-base font-extrabold pt-1 border-t border-gray-400">
                        <span>TOTAL MXN:</span>
                        <span>$${saleRecord.totals.total.toFixed(2)}</span>
                    </div>
                    <div class="flex justify-between text-[10px] text-gray-600 pt-1">
                        <span>MÉTODO DE PAGO:</span>
                        <span class="font-bold">${saleRecord.paymentMethod}</span>
                    </div>
                </div>

                <!-- Footer barcode & thank you -->
                <div class="text-center pt-1 font-mono">
                    <p class="text-[10px] uppercase font-bold">¡GRACIAS POR SU PREFERENCIA!</p>
                    <p class="text-[9px] text-gray-600">Facturación electrónica: voidpos.mx/facturas</p>
                    <div class="mt-2 text-center flex flex-col items-center">
                        <div class="h-8 w-44 bg-[repeating-linear-gradient(to_right,#000_0px,#000_2px,transparent_2px,transparent_4px)]"></div>
                        <span class="text-[8px] tracking-widest mt-0.5">${saleRecord.folio}</span>
                    </div>
                </div>
            </div>
        `;

        if (modal) modal.classList.remove('hidden');
    }

    printReceipt() {
        window.print();
    }

    simulateWhatsAppShare() {
        this.showToast('📲 Ticket digital enviado por WhatsApp al cliente', 'success');
        this.audio.chime();
    }

    // Secondary Module: Tables / Salón
    renderTablesView() {
        const container = document.getElementById('tables-grid-container');
        if (!container) return;

        container.innerHTML = this.tables.map(table => {
            const isBusy = table.status === 'busy';
            const isBilling = table.status === 'billing';

            return `
                <div class="glass-panel rounded-2xl p-5 border transition-all duration-200 ${
                    isBusy ? 'table-status-busy' : (isBilling ? 'table-status-billing' : 'table-status-free')
                }">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-mono uppercase tracking-wider">${table.area}</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase ${
                            isBusy ? 'bg-purple-900/60 text-purple-200' : (isBilling ? 'bg-amber-900/60 text-amber-200' : 'bg-emerald-900/60 text-emerald-200')
                        }">
                            ${isBusy ? 'Ocupada' : (isBilling ? 'Pidiendo Cuenta' : 'Libre')}
                        </span>
                    </div>

                    <div class="my-3 text-center">
                        <h3 class="text-xl font-bold text-white">${table.name}</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Capacidad: ${table.capacity} personas</p>
                    </div>

                    <div class="pt-3 border-t border-purple-900/20 flex items-center justify-between text-xs font-mono">
                        <div>
                            <span class="text-gray-400 block text-[10px]">Consumo</span>
                            <span class="font-bold text-white">${table.currentTotal > 0 ? `$${table.currentTotal.toFixed(2)}` : '--'}</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block text-[10px]">Tiempo</span>
                            <span class="text-purple-300">${table.elapsed || '--'}</span>
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-2">
                        <button 
                            onclick="voidPos.assignTableOrder(${table.id})"
                            class="px-3 py-2 rounded-xl text-xs font-semibold bg-purple-600 hover:bg-purple-500 text-white transition-all shadow-md">
                            ${isBusy ? 'Ver Comanda' : 'Abrir Mesa'}
                        </button>
                        <button 
                            onclick="voidPos.toggleTableStatus(${table.id})"
                            class="px-3 py-2 rounded-xl text-xs font-semibold glass-panel hover:bg-purple-900/30 text-gray-300 transition-all border border-purple-500/20">
                            ${isBusy ? 'Cobrar' : 'Reservar'}
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    }

    assignTableOrder(tableId) {
        const table = this.tables.find(t => t.id === tableId);
        if (!table) return;
        this.orderType = `Mesa: ${table.name}`;
        this.showToast(`📌 Orden asignada a ${table.name}`, 'info');
        this.switchView('pos');
    }

    toggleTableStatus(tableId) {
        const table = this.tables.find(t => t.id === tableId);
        if (!table) return;
        if (table.status === 'free') {
            table.status = 'busy';
            table.elapsed = '1 min';
            table.currentTotal = 0;
        } else if (table.status === 'busy') {
            table.status = 'billing';
        } else {
            table.status = 'free';
            table.elapsed = null;
            table.currentTotal = 0;
        }
        this.audio.click();
        this.renderTablesView();
    }

    // Secondary Module: Sales History
    renderHistoryView() {
        const container = document.getElementById('history-table-body');
        if (!container) return;

        container.innerHTML = this.salesHistory.map(sale => {
            return `
                <tr class="border-b border-purple-900/15 hover:bg-purple-900/10 transition-colors">
                    <td class="py-3.5 px-4 font-mono font-bold text-purple-300 text-xs">${sale.folio}</td>
                    <td class="py-3.5 px-4 text-xs text-gray-300">${sale.date}</td>
                    <td class="py-3.5 px-4 text-xs font-medium text-white">${sale.customer}</td>
                    <td class="py-3.5 px-4 text-xs text-gray-400 font-mono">${sale.itemsCount} productos</td>
                    <td class="py-3.5 px-4 text-xs font-mono font-bold text-white">$${(sale.totals ? sale.totals.total : sale.total).toFixed(2)}</td>
                    <td class="py-3.5 px-4 text-xs">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-purple-950/80 border border-purple-500/30 text-purple-300">
                            ${sale.paymentMethod}
                        </span>
                    </td>
                    <td class="py-3.5 px-4 text-right">
                        <button 
                            onclick="voidPos.reprintHistoryTicket('${sale.folio}')"
                            class="px-2.5 py-1.5 rounded-lg text-xs font-medium bg-purple-600/20 hover:bg-purple-600 text-purple-200 hover:text-white transition-all">
                            🧾 Ticket
                        </button>
                    </td>
                </tr>
            `;
        }).join('');
    }

    reprintHistoryTicket(folio) {
        const sale = this.salesHistory.find(s => s.folio === folio);
        if (!sale) return;
        this.audio.click();
        this.openReceiptModal(sale);
    }

    // Secondary Module: Inventory View
    renderInventoryView() {
        const container = document.getElementById('inventory-table-body');
        if (!container) return;

        container.innerHTML = this.products.map(prod => {
            const isLow = prod.stock <= 15;
            return `
                <tr class="border-b border-purple-900/15 hover:bg-purple-900/10 transition-colors">
                    <td class="py-3 px-4 font-mono text-xs text-purple-400 font-semibold">${prod.sku}</td>
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-3">
                            <img src="${prod.image}" class="w-8 h-8 rounded-lg object-cover" />
                            <span class="text-sm font-semibold text-white">${prod.name}</span>
                        </div>
                    </td>
                    <td class="py-3 px-4 text-xs text-gray-300 capitalize font-medium">${prod.category}</td>
                    <td class="py-3 px-4 font-mono text-sm font-bold text-white">$${prod.price.toFixed(2)}</td>
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-2">
                            <button 
                                onclick="voidPos.adjustStock(${prod.id}, -5)"
                                class="w-6 h-6 rounded bg-purple-900/30 hover:bg-purple-600 text-white flex items-center justify-center text-xs">-5</button>
                            <span class="font-mono text-xs font-bold px-2 py-0.5 rounded ${isLow ? 'bg-amber-950/80 text-amber-300 border border-amber-500/40' : 'bg-emerald-950/80 text-emerald-300'}">
                                ${prod.stock}
                            </span>
                            <button 
                                onclick="voidPos.adjustStock(${prod.id}, 10)"
                                class="w-6 h-6 rounded bg-purple-900/30 hover:bg-purple-600 text-white flex items-center justify-center text-xs">+10</button>
                        </div>
                    </td>
                    <td class="py-3 px-4 text-right">
                        <span class="px-2.5 py-1 rounded-lg text-[11px] font-medium ${isLow ? 'bg-rose-950 text-rose-300 border border-rose-500/30' : 'bg-emerald-950 text-emerald-300 border border-emerald-500/30'}">
                            ${isLow ? '⚠️ Reabastecer' : '✅ Óptimo'}
                        </span>
                    </td>
                </tr>
            `;
        }).join('');
    }

    adjustStock(prodId, delta) {
        const prod = this.products.find(p => p.id === prodId);
        if (!prod) return;
        prod.stock = Math.max(0, prod.stock + delta);
        this.audio.beep();
        this.renderInventoryView();
        this.showToast(`Stock actualizado: ${prod.name} (${prod.stock} disp.)`, 'info');
    }

    // Secondary Module: Customers View
    renderCustomersView() {
        const container = document.getElementById('customers-grid-container');
        if (!container) return;

        container.innerHTML = this.customers.map(cust => {
            const availableCredit = Math.max(0, cust.creditLimit - cust.balance);
            return `
                <div class="glass-panel rounded-2xl p-5 border border-purple-500/15 flex flex-col justify-between hover:border-purple-500/30 transition-all">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-mono text-purple-400">ID #${cust.id}</span>
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-purple-950 text-purple-300 border border-purple-500/30">
                                💎 ${cust.points} Pts
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-white mb-1">${cust.name}</h3>
                        <p class="text-xs text-gray-400">${cust.email}</p>
                        <p class="text-xs text-gray-400">${cust.phone}</p>
                    </div>

                    <div class="my-4 pt-3 border-t border-purple-900/20 space-y-1.5 font-mono text-xs">
                        <div class="flex justify-between">
                            <span class="text-gray-400">Límite de Crédito:</span>
                            <span class="text-white font-bold">$${cust.creditLimit.toFixed(2)}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Saldo Pendiente:</span>
                            <span class="${cust.balance > 0 ? 'text-amber-400 font-bold' : 'text-emerald-400'}">$${cust.balance.toFixed(2)}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Disponible:</span>
                            <span class="text-purple-300 font-bold">$${availableCredit.toFixed(2)}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <button 
                            onclick="voidPos.selectCustomerForSale(${cust.id})"
                            class="px-3 py-2 rounded-xl text-xs font-semibold bg-purple-600 hover:bg-purple-500 text-white transition-all shadow-md">
                            Asignar a Venta
                        </button>
                        <button 
                            onclick="voidPos.registerCustomerPayment(${cust.id})"
                            class="px-3 py-2 rounded-xl text-xs font-semibold glass-panel hover:bg-emerald-950/40 text-emerald-300 transition-all border border-emerald-500/30">
                            Abonar Saldo
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    }

    selectCustomerForSale(custId) {
        const cust = this.customers.find(c => c.id === custId);
        if (!cust) return;
        this.selectedCustomer = cust;
        const selectorBtn = document.getElementById('selected-customer-name');
        if (selectorBtn) selectorBtn.textContent = cust.name;
        this.showToast(`Cliente asignado: ${cust.name}`, 'info');
        this.switchView('pos');
    }

    registerCustomerPayment(custId) {
        const cust = this.customers.find(c => c.id === custId);
        if (!cust || cust.balance <= 0) {
            this.showToast('El cliente no tiene saldo pendiente por liquidar.', 'info');
            return;
        }
        cust.balance = Math.max(0, cust.balance - 500);
        this.audio.cashRegister();
        this.renderCustomersView();
        this.showToast(`Abono registrado a ${cust.name}. Nuevo saldo: $${cust.balance.toFixed(2)}`, 'success');
    }

    // Secondary Module: Shift & Cash Management
    renderShiftView() {
        const totalSales = this.shift.cashSales + this.shift.cardSales + this.shift.transferSales + this.shift.creditSales;
        const expectedCash = this.shift.initialCash + this.shift.cashSales - this.shift.expenses;

        const setVal = (id, val) => {
            const el = document.getElementById(id);
            if (el) el.textContent = val;
        };

        setVal('shift-initial-cash', `$${this.shift.initialCash.toFixed(2)}`);
        setVal('shift-cash-sales', `$${this.shift.cashSales.toFixed(2)}`);
        setVal('shift-card-sales', `$${this.shift.cardSales.toFixed(2)}`);
        setVal('shift-transfer-sales', `$${this.shift.transferSales.toFixed(2)}`);
        setVal('shift-total-sales', `$${totalSales.toFixed(2)}`);
        setVal('shift-expected-cash', `$${expectedCash.toFixed(2)}`);
    }

    closeShiftCut() {
        this.audio.chime();
        this.showToast('🔒 Corte Z generado y turno cerrado exitosamente.', 'success');
        this.confetti.explode(80);
    }

    // Barcode Scanner Simulator
    simulateBarcodeScan() {
        const randomProduct = this.products[Math.floor(Math.random() * this.products.length)];
        this.audio.beep();
        this.addToCart(randomProduct, []);
        this.mascotReact('wink');
        this.showToast(`⚡ Escáner detectó: ${randomProduct.name} (${randomProduct.sku})`, 'success');
    }

    // Toast Notifications
    showToast(message, type = 'info') {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `p-3.5 px-4 rounded-xl glass-panel-elevated text-sm font-medium text-white flex items-center gap-3 shadow-2xl border transition-all duration-300 transform translate-y-4 opacity-0 ${
            type === 'success' 
                ? 'border-emerald-500/50 bg-emerald-950/80 text-emerald-200' 
                : (type === 'error' ? 'border-rose-500/50 bg-rose-950/80 text-rose-200' : 'border-purple-500/40 text-purple-200')
        }`;

        toast.innerHTML = `
            <span>${type === 'success' ? '✅' : (type === 'error' ? '❌' : '⚡')}</span>
            <span>${message}</span>
        `;

        container.appendChild(toast);
        requestAnimationFrame(() => {
            toast.classList.remove('translate-y-4', 'opacity-0');
        });

        setTimeout(() => {
            toast.classList.add('translate-y-4', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 3200);
    }

    closeModals() {
        document.querySelectorAll('.pos-modal').forEach(m => m.classList.add('hidden'));
    }
}

// Global instance for inline onclick bindings
window.voidPos = new VoidPosApp();
