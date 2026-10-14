<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="NOVA STORE - Descubre productos que combinan diseño vanguardista, calidad e innovación para tu día a día.">
    <meta name="theme-color" content="#0f172a">

    <title>@yield('title', 'NOVA STORE — Diseño, Calidad e Innovación')</title>

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        nova: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                            950: '#020617',
                        },
                        accent: {
                            DEFAULT: '#2563eb',
                            hover: '#1d4ed8',
                            light: '#eff6ff',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                        display: ['"Space Grotesk"', '"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/nova.css') }}">

    @stack('styles')
</head>
<body class="bg-[#f8fafc] text-nova-900 font-sans min-h-screen flex flex-col antialiased selection:bg-blue-600 selection:text-white">

    <!-- Header Partial -->
    @include('partials.header')

    <!-- Main Content Yield -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer Partial -->
    @include('partials.footer')

    <!-- Slide-Over Shopping Cart Drawer -->
    <div id="cartOverlay" 
         onclick="Cart.closeDrawer()" 
         class="fixed inset-0 bg-nova-950/60 backdrop-blur-sm z-50 opacity-0 pointer-events-none transition-opacity duration-300"></div>

    <aside id="cartDrawer" 
           class="fixed top-0 right-0 h-full w-full max-w-md bg-white z-50 shadow-2xl transform translate-x-full flex flex-col transition-transform duration-300 ease-in-out border-l border-nova-100" 
           aria-label="Cesta de la compra">
        
        <!-- Cart Header -->
        <div class="px-6 py-5 border-b border-nova-100 flex items-center justify-between bg-nova-50/50">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-nova-900 text-lg">Tu Cesta</h3>
                    <p class="text-xs text-nova-500">Productos seleccionados</p>
                </div>
            </div>
            <button onclick="Cart.closeDrawer()" 
                    class="w-9 h-9 rounded-xl text-nova-400 hover:text-nova-900 hover:bg-nova-100 flex items-center justify-center transition-colors"
                    aria-label="Cerrar cesta">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Free shipping bar -->
        <div class="px-6 py-3 bg-blue-50/60 border-b border-blue-100/50">
            <p id="freeShippingText" class="text-xs text-nova-700 text-center mb-1.5 font-medium">
                Te faltan 50,00 € para envío gratis
            </p>
            <div class="w-full bg-blue-200/50 h-1.5 rounded-full overflow-hidden">
                <div id="freeShippingBar" class="h-full bg-blue-600 rounded-full transition-all duration-500" style="width: 0%"></div>
            </div>
        </div>

        <!-- Cart Items List (Dynamic via JS) -->
        <div id="cartDrawerItems" class="flex-1 overflow-y-auto px-6 divide-y divide-nova-100">
            <!-- Items injected by Cart.updateUI() -->
        </div>

        <!-- Empty State -->
        <div id="cartEmptyState" class="flex-1 flex flex-col items-center justify-center px-6 text-center py-12">
            <div class="w-20 h-20 rounded-2xl bg-nova-100 text-nova-400 flex items-center justify-center mb-4">
                <svg class="w-10 h-10 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
            <h4 class="text-base font-bold text-nova-900 mb-1">Tu cesta está vacía</h4>
            <p class="text-sm text-nova-500 max-w-xs mb-6">Explora nuestro catálogo exclusivo y añade tus artículos favoritos.</p>
            <button onclick="Cart.closeDrawer()" class="px-5 py-2.5 rounded-xl bg-nova-900 text-white font-medium text-sm hover:bg-nova-800 transition-colors shadow-sm">
                Comenzar a comprar
            </button>
        </div>

        <!-- Cart Footer -->
        <div id="cartDrawerFooter" class="px-6 py-5 border-t border-nova-100 bg-white">
            <div class="flex items-center justify-between mb-4">
                <span class="text-sm text-nova-500 font-medium">Subtotal estimado</span>
                <span id="cartSubtotalAmount" class="text-xl font-bold text-nova-900">0,00 €</span>
            </div>
            <p class="text-xs text-nova-400 mb-4">Impuestos incluidos. El envío se calcula en la pantalla de pago.</p>
            
            <div class="flex flex-col gap-2.5">
                <button onclick="simulateCheckout()" 
                        class="w-full py-3.5 px-4 bg-nova-900 hover:bg-nova-800 text-white font-semibold rounded-xl transition-all duration-200 shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                    <span>Tramitar Pedido</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
                <button onclick="Cart.clear()" class="text-xs text-nova-400 hover:text-red-500 transition-colors text-center py-1">
                    Vaciar cesta
                </button>
            </div>
        </div>
    </aside>

    <!-- Quick View Modal -->
    <div id="quickViewModal" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 hidden opacity-0 pointer-events-none transition-all duration-300"
         role="dialog" 
         aria-modal="true">
        
        <div class="fixed inset-0 bg-nova-950/60 backdrop-blur-sm" onclick="QuickView.close()"></div>

        <div id="quickViewContent" 
             class="relative bg-white rounded-2xl max-w-2xl w-full shadow-2xl overflow-hidden z-10 transform scale-95 opacity-0 transition-all duration-300 border border-nova-100">
            
            <button onclick="QuickView.close()" 
                    class="absolute top-4 right-4 z-20 w-9 h-9 rounded-full bg-white/90 text-nova-500 hover:text-nova-900 flex items-center justify-center shadow-md hover:bg-white transition-all"
                    aria-label="Cerrar modal">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="relative bg-nova-100 aspect-square md:aspect-auto">
                    <img id="qvImage" src="" alt="" 
                         onerror="this.src='https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80'"
                         class="w-full h-full object-cover">
                    <span id="qvFeaturedBadge" class="absolute top-4 left-4 text-[11px] font-bold uppercase tracking-wider text-white px-2.5 py-1 rounded-full badge-featured shadow-sm">
                        Destacado
                    </span>
                </div>

                <div class="p-6 md:p-8 flex flex-col justify-between">
                    <div>
                        <span id="qvCategory" class="text-xs font-bold text-blue-600 tracking-wider uppercase mb-1 block"></span>
                        <h3 id="qvName" class="text-xl md:text-2xl font-bold text-nova-900 mb-2"></h3>
                        <div class="flex items-baseline gap-3 mb-4">
                            <span id="qvPrice" class="text-2xl font-extrabold text-nova-900"></span>
                            <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-100 flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> En stock
                            </span>
                        </div>
                        <p id="qvDescription" class="text-sm text-nova-600 leading-relaxed mb-6"></p>

                        <div class="flex items-center gap-3 text-xs text-nova-500 mb-6 bg-nova-50 p-3 rounded-xl">
                            <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                            </svg>
                            <span id="qvStock"></span>
                        </div>
                    </div>

                    <div class="space-y-4 pt-4 border-t border-nova-100">
                        <div class="flex items-center gap-3">
                            <label for="qvQuantity" class="text-xs font-semibold text-nova-700">Cantidad:</label>
                            <input type="number" id="qvQuantity" min="1" max="99" value="1" 
                                   class="w-16 px-2.5 py-1.5 border border-nova-200 rounded-lg text-center font-bold text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <button id="qvAddToCartBtn" 
                                class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all shadow-md hover:shadow-blue-500/25 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <span>Añadir a la cesta</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Simulated Checkout Confirmation Modal -->
    <div id="checkoutModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden">
        <div class="fixed inset-0 bg-nova-950/60 backdrop-blur-sm" onclick="closeCheckoutModal()"></div>
        <div class="relative bg-white rounded-2xl max-w-md w-full p-6 text-center shadow-2xl z-10 border border-nova-100">
            <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-xl font-bold text-nova-900 mb-2">Simulación de Checkout</h3>
            <p class="text-sm text-nova-600 mb-6">
                Esta es una tienda de demostración técnica (NOVA STORE). No se requerirán pagos reales ni tarjetas bancarias.
            </p>
            <div class="bg-nova-50 rounded-xl p-4 text-left text-xs text-nova-600 mb-6 space-y-1.5 border border-nova-100">
                <div class="flex justify-between">
                    <span>Método de envío:</span>
                    <strong class="text-nova-900">Express 24h (Gratis)</strong>
                </div>
                <div class="flex justify-between">
                    <span>Pasarela:</span>
                    <strong class="text-nova-900">Modo Demo Seguro</strong>
                </div>
            </div>
            <div class="flex gap-3">
                <button onclick="closeCheckoutModal()" class="flex-1 py-2.5 px-4 rounded-xl border border-nova-200 text-nova-700 font-semibold text-sm hover:bg-nova-50 transition-colors">
                    Cancelar
                </button>
                <button onclick="confirmSimulatedOrder()" class="flex-1 py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm transition-colors shadow-sm">
                    Confirmar Pedido
                </button>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/nova.js') }}"></script>
    @stack('scripts')
</body>
</html>
