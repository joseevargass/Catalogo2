@extends('layouts.app')

@section('title', 'NOVA STORE — Tienda Online Exclusiva | Diseño, Calidad e Innovación')

@section('content')

<!-- =========================================================================
     1. HERO PRINCIPAL
     ========================================================================= -->
<section class="relative overflow-hidden bg-gradient-to-b from-white via-nova-50/50 to-nova-50 py-16 sm:py-24 border-b border-nova-100">
    <!-- Subtle Background Glows -->
    <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-blue-100/40 rounded-full blur-3xl pointer-events-none -z-0"></div>
    <div class="absolute -top-10 right-10 w-72 h-72 bg-slate-200/40 rounded-full blur-2xl pointer-events-none -z-0"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            
            <!-- Left Hero Text -->
            <div class="lg:col-span-7 space-y-8 text-center lg:text-left">
                
                <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-blue-50 border border-blue-200/60 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                    <span class="text-xs font-bold text-blue-700 uppercase tracking-widest">Nueva Colección 2026</span>
                </div>

                <div class="space-y-4">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-display font-extrabold text-nova-950 tracking-tight leading-[1.1]">
                        Diseñado para tu <br class="hidden sm:inline">
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 via-blue-700 to-nova-900">
                            día a día.
                        </span>
                    </h1>
                    <p class="text-lg sm:text-xl text-nova-600 font-normal leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        Descubre productos que combinan diseño minimalista, calidad artesanal e innovación vanguardista para transformar tu rutina cotidiana.
                    </p>
                </div>

                <!-- Call to Actions -->
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
                    <a href="#catalogo" 
                       class="w-full sm:w-auto px-8 py-4 rounded-xl bg-nova-950 hover:bg-nova-800 text-white font-bold text-sm tracking-wide transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5 flex items-center justify-center gap-3 group">
                        <span>Explorar Productos</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                    
                    <a href="{{ route('offers') }}" 
                       class="w-full sm:w-auto px-8 py-4 rounded-xl bg-white hover:bg-nova-100 text-nova-900 font-bold text-sm tracking-wide border border-nova-200 transition-all duration-200 flex items-center justify-center gap-2">
                        <span>Ver Ofertas Especiales</span>
                        <span class="w-2 h-2 rounded-full bg-red-500"></span>
                    </a>
                </div>

                <!-- Trust Badges & Metrics -->
                <div class="pt-6 border-t border-nova-200/80 grid grid-cols-3 gap-4 max-w-md mx-auto lg:mx-0">
                    <div>
                        <span class="block text-2xl font-extrabold text-nova-950 font-display">+15.000</span>
                        <span class="text-xs text-nova-500 font-medium">Clientes satisfechos</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-1">
                            <span class="text-2xl font-extrabold text-nova-950 font-display">4.9</span>
                            <span class="text-amber-400 text-sm">★</span>
                        </div>
                        <span class="text-xs text-nova-500 font-medium">Valoración media</span>
                    </div>
                    <div>
                        <span class="block text-2xl font-extrabold text-nova-950 font-display">24/48h</span>
                        <span class="text-xs text-nova-500 font-medium">Entrega express</span>
                    </div>
                </div>

            </div>

            <!-- Right Hero Composition -->
            <div class="lg:col-span-5 relative">
                <div class="relative mx-auto max-w-md lg:max-w-none">
                    
                    <!-- Main Featured Hero Image Card -->
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl bg-white border border-nova-200/60 p-3">
                        <div class="aspect-[4/5] rounded-2xl overflow-hidden bg-nova-100 relative group">
                            <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1000&q=80" 
                                 alt="NOVA ANC Elite Headphone"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            
                            <div class="absolute inset-0 bg-gradient-to-t from-nova-950/80 via-transparent to-transparent flex flex-col justify-end p-6 text-white">
                                <span class="text-xs uppercase font-extrabold tracking-widest text-blue-400 mb-1">Producto Estrella</span>
                                <h3 class="text-xl font-bold font-display">Auriculares Nova ANC Elite</h3>
                                <p class="text-xs text-nova-300 mt-1 line-clamp-1">Cancelación activa híbrida y audio espacial 360°</p>
                                <div class="mt-3 flex items-center justify-between">
                                    <span class="text-lg font-black font-display">189,99 €</span>
                                    <button onclick="Cart.addItem({
                                        id: 1,
                                        name: 'Auriculares Inalámbricos Nova ANC Elite',
                                        price: 189.99,
                                        formattedPrice: '189,99 €',
                                        image: 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80',
                                        category: 'Tecnología',
                                        stock: 24,
                                        quantity: 1
                                    })" 
                                    class="px-4 py-2 rounded-xl bg-white text-nova-950 font-bold text-xs hover:bg-blue-600 hover:text-white transition-colors shadow">
                                        Comprar Ahora
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Badge Card 1 -->
                    <div class="absolute -bottom-6 -left-6 bg-white/95 backdrop-blur-md rounded-2xl p-4 shadow-xl border border-nova-100 flex items-center gap-3.5 max-w-xs animate-bounce-subtle hidden sm:flex">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div>
                            <span class="block text-xs font-bold text-nova-900">Garantía Oficial 3 Años</span>
                            <span class="text-[11px] text-nova-500">Soporte directo y reemplazo rápido</span>
                        </div>
                    </div>

                    <!-- Floating Badge Card 2 -->
                    <div class="absolute -top-4 -right-4 bg-white/95 backdrop-blur-md rounded-2xl px-4 py-2.5 shadow-xl border border-nova-100 flex items-center gap-2 hidden sm:flex">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <span class="text-xs font-bold text-nova-900">Envío 24h Disponible</span>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- =========================================================================
     2. SECCIÓN DE CATEGORÍAS
     ========================================================================= -->
<section class="py-16 bg-white border-b border-nova-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10">
            <div>
                <span class="text-xs font-bold text-blue-600 uppercase tracking-widest block mb-1">Colecciones Curadas</span>
                <h2 class="text-2xl sm:text-3xl font-display font-extrabold text-nova-950 tracking-tight">
                    Explora por Categoría
                </h2>
            </div>
            <p class="text-sm text-nova-500 max-w-md mt-2 md:mt-0">
                Selecciona una categoría para filtrar de forma instantánea todos los productos de nuestro catálogo.
            </p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            
            <!-- Category: Tecnología -->
            <a href="javascript:void(0)" 
               onclick="document.querySelector('.filter-category-btn[data-category=\'Tecnología\']')?.click(); document.getElementById('catalogo').scrollIntoView({behavior: 'smooth'})"
               class="category-card group rounded-2xl bg-nova-50 p-5 sm:p-6 border border-nova-200/70 hover:border-blue-400 relative overflow-hidden flex flex-col justify-between h-48 sm:h-56">
                <div class="w-12 h-12 rounded-xl bg-white text-blue-600 shadow-sm flex items-center justify-center category-icon transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <h3 class="font-display font-bold text-base sm:text-lg text-nova-950 group-hover:text-blue-600 transition-colors">Tecnología</h3>
                    <p class="text-xs text-nova-500 mt-1">Audio, smart devices y periféricos</p>
                </div>
            </a>

            <!-- Category: Accesorios -->
            <a href="javascript:void(0)" 
               onclick="document.querySelector('.filter-category-btn[data-category=\'Accesorios\']')?.click(); document.getElementById('catalogo').scrollIntoView({behavior: 'smooth'})"
               class="category-card group rounded-2xl bg-nova-50 p-5 sm:p-6 border border-nova-200/70 hover:border-blue-400 relative overflow-hidden flex flex-col justify-between h-48 sm:h-56">
                <div class="w-12 h-12 rounded-xl bg-white text-blue-600 shadow-sm flex items-center justify-center category-icon transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <div>
                    <h3 class="font-display font-bold text-base sm:text-lg text-nova-950 group-hover:text-blue-600 transition-colors">Accesorios</h3>
                    <p class="text-xs text-nova-500 mt-1">Mochilas, gafas y marroquinería</p>
                </div>
            </a>

            <!-- Category: Hogar -->
            <a href="javascript:void(0)" 
               onclick="document.querySelector('.filter-category-btn[data-category=\'Hogar\']')?.click(); document.getElementById('catalogo').scrollIntoView({behavior: 'smooth'})"
               class="category-card group rounded-2xl bg-nova-50 p-5 sm:p-6 border border-nova-200/70 hover:border-blue-400 relative overflow-hidden flex flex-col justify-between h-48 sm:h-56">
                <div class="w-12 h-12 rounded-xl bg-white text-blue-600 shadow-sm flex items-center justify-center category-icon transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                </div>
                <div>
                    <h3 class="font-display font-bold text-base sm:text-lg text-nova-950 group-hover:text-blue-600 transition-colors">Hogar</h3>
                    <p class="text-xs text-nova-500 mt-1">Iluminación de autor y café</p>
                </div>
            </a>

            <!-- Category: Estilo de vida -->
            <a href="javascript:void(0)" 
               onclick="document.querySelector('.filter-category-btn[data-category=\'Estilo de vida\']')?.click(); document.getElementById('catalogo').scrollIntoView({behavior: 'smooth'})"
               class="category-card group rounded-2xl bg-nova-50 p-5 sm:p-6 border border-nova-200/70 hover:border-blue-400 relative overflow-hidden flex flex-col justify-between h-48 sm:h-56">
                <div class="w-12 h-12 rounded-xl bg-white text-blue-600 shadow-sm flex items-center justify-center category-icon transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                </div>
                <div>
                    <h3 class="font-display font-bold text-base sm:text-lg text-nova-950 group-hover:text-blue-600 transition-colors">Estilo de vida</h3>
                    <p class="text-xs text-nova-500 mt-1">Bienestar, botellas y papelería</p>
                </div>
            </a>

        </div>

    </div>
</section>

<!-- =========================================================================
     3. CATÁLOGO DE PRODUCTOS (SECCIÓN PRINCIPAL)
     ========================================================================= -->
<section id="catalogo" class="py-16 sm:py-20 bg-nova-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header with Controls -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10 pb-6 border-b border-nova-200">
            <div>
                <span class="text-xs font-bold text-blue-600 uppercase tracking-widest block mb-1">Catálogo Oficial</span>
                <h2 class="text-3xl sm:text-4xl font-display font-extrabold text-nova-950 tracking-tight">
                    Nuestros Productos
                </h2>
                <p class="text-sm text-nova-500 mt-1">
                    Mostrando <strong class="text-nova-900 font-bold">{{ $products->count() }}</strong> productos procedentes directamente de la base de datos
                </p>
            </div>

            <!-- Filter Controls -->
            <div class="flex flex-wrap items-center gap-2">
                <!-- All category button -->
                <button type="button"
                        data-category="all"
                        class="filter-category-btn active px-4 py-2 rounded-xl text-xs font-bold tracking-wide transition-all bg-nova-900 text-white shadow-xs">
                    Todos
                </button>

                <!-- Dynamic Category Buttons from Database -->
                @foreach($categories as $cat)
                    <button type="button"
                            data-category="{{ $cat }}"
                            class="filter-category-btn px-4 py-2 rounded-xl text-xs font-bold tracking-wide transition-all bg-white text-nova-700 hover:bg-nova-100 border border-nova-200/80">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Products Grid: 4 cols desktop, 2-3 cols tablet, 1-2 cols mobile -->
        <div id="productsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            
            {{-- Loop over the dynamic Eloquent products collection and render each item using the partial --}}
            @forelse($products as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <div class="col-span-full py-16 text-center bg-white rounded-3xl border border-nova-200 p-8">
                    <div class="w-16 h-16 rounded-2xl bg-nova-100 text-nova-400 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-nova-900 mb-1">No se encontraron productos</h3>
                    <p class="text-sm text-nova-500 mb-6">No hay artículos disponibles con los criterios de búsqueda actuales.</p>
                    <a href="{{ route('home') }}" class="inline-flex px-5 py-2.5 rounded-xl bg-nova-900 text-white text-xs font-bold">
                        Restablecer filtros
                    </a>
                </div>
            @endforelse

        </div>

        <!-- Client-side No Results State (for live search / filters) -->
        <div id="noResultsState" class="hidden py-16 text-center bg-white rounded-3xl border border-nova-200 p-8 mt-6">
            <div class="w-16 h-16 rounded-2xl bg-nova-100 text-nova-400 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <h3 class="text-lg font-bold text-nova-900 mb-1">Sin coincidencias</h3>
            <p class="text-sm text-nova-500 mb-4">Prueba a buscar con otra palabra clave o selecciona otra categoría.</p>
            <button onclick="document.getElementById('liveSearchInput').value = ''; filterProducts();" class="px-5 py-2.5 rounded-xl bg-nova-900 text-white text-xs font-bold">
                Limpiar búsqueda
            </button>
        </div>

    </div>
</section>

<!-- =========================================================================
     4. SECCIÓN PROMOCIONAL (OFERTA DESTACADA)
     ========================================================================= -->
<section class="py-16 bg-white border-b border-nova-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="promo-gradient rounded-3xl p-8 sm:p-12 lg:p-16 text-white relative overflow-hidden shadow-2xl">
            <!-- Decorative Light Circles -->
            <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-blue-600/30 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -left-20 -top-20 w-80 h-80 bg-slate-700/40 rounded-full blur-3xl pointer-events-none"></div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
                
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 border border-blue-400/30 text-xs font-bold tracking-widest uppercase">
                        <span>Oferta Limitada</span>
                    </div>

                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-display font-black tracking-tight leading-tight">
                        Disfruta de un <span class="text-blue-400">20% de descuento</span> en tu primera compra.
                    </h2>

                    <p class="text-sm sm:text-base text-nova-300 leading-relaxed max-w-xl">
                        Aplica el código promocional en cualquier pedido superior a 50 € y recíbelo sin costes de transporte con nuestra garantía de satisfacción total.
                    </p>

                    <!-- Coupon Code Card -->
                    <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <div class="flex items-center justify-between px-5 py-3.5 bg-white/10 backdrop-blur-md rounded-xl border border-white/20 gap-4">
                            <span class="text-xs uppercase tracking-wider text-nova-300">Código:</span>
                            <span class="font-mono text-lg font-extrabold tracking-widest text-blue-300">NOVA2026</span>
                        </div>
                        <button type="button" 
                                onclick="copyCoupon('NOVA2026')"
                                class="px-6 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs tracking-wider uppercase transition-all shadow-lg hover:shadow-blue-500/30 flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            <span>Copiar Cupón</span>
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-5 flex justify-center">
                    <div class="relative w-full max-w-xs aspect-square rounded-2xl overflow-hidden shadow-2xl border border-white/10 group">
                        <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=80" 
                             alt="Smartwatch Nova Apex Pro"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-nova-950/80 via-transparent to-transparent flex flex-col justify-end p-5">
                            <span class="text-[11px] font-bold text-blue-400 uppercase">Top Ventas</span>
                            <h4 class="font-bold text-white text-base">Smartwatch Nova Apex Pro</h4>
                            <span class="text-sm font-extrabold text-white mt-1">249,50 €</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

<!-- =========================================================================
     5. VENTAJAS DE LA TIENDA
     ========================================================================= -->
<section id="ventajas" class="py-16 sm:py-20 bg-nova-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-xs font-bold text-blue-600 uppercase tracking-widest block mb-1">Por Qué Elegirnos</span>
            <h2 class="text-3xl font-display font-extrabold text-nova-950 tracking-tight">
                La Experiencia NOVA STORE
            </h2>
            <p class="text-sm text-nova-500 mt-2">
                Comprometidos con la excelencia en cada etapa de tu compra.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Benefit 1 -->
            <div class="bg-white rounded-2xl p-6 border border-nova-200/80 shadow-xs hover:shadow-md transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h3 class="font-display font-bold text-base text-nova-950 mb-1.5">Envíos Rápidos 24/48h</h3>
                <p class="text-xs text-nova-500 leading-relaxed">
                    Logística express con seguimiento continuo en tiempo real hasta la puerta de tu hogar.
                </p>
            </div>

            <!-- Benefit 2 -->
            <div class="bg-white rounded-2xl p-6 border border-nova-200/80 shadow-xs hover:shadow-md transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h3 class="font-display font-bold text-base text-nova-950 mb-1.5">Pago 100% Seguro</h3>
                <p class="text-xs text-nova-500 leading-relaxed">
                    Encriptación SSL avanzada de 256 bits compatible con los estándares de seguridad bancaria.
                </p>
            </div>

            <!-- Benefit 3 -->
            <div class="bg-white rounded-2xl p-6 border border-nova-200/80 shadow-xs hover:shadow-md transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                    </svg>
                </div>
                <h3 class="font-display font-bold text-base text-nova-950 mb-1.5">Productos Seleccionados</h3>
                <p class="text-xs text-nova-500 leading-relaxed">
                    Curaduría rigurosa de materiales de primera calidad con garantía oficial ampliada a 3 años.
                </p>
            </div>

            <!-- Benefit 4 -->
            <div class="bg-white rounded-2xl p-6 border border-nova-200/80 shadow-xs hover:shadow-md transition-shadow">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <h3 class="font-display font-bold text-base text-nova-950 mb-1.5">Atención al Cliente 24/7</h3>
                <p class="text-xs text-nova-500 leading-relaxed">
                    Equipo especializado de soporte en español siempre disponible para resolver cualquier duda.
                </p>
            </div>

        </div>

    </div>
</section>

@endsection
