<header id="mainHeader" class="sticky top-0 z-40 header-glass">
    <!-- Top Announcement Bar -->
    <div class="bg-nova-950 text-white text-[11px] font-medium py-2 px-4 text-center tracking-wide flex items-center justify-center gap-2">
        <span class="inline-block w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
        <span>Colección 2026 disponible — Envíos gratis en pedidos superiores a 50 € con el cupón <strong class="underline decoration-blue-400">NOVA2026</strong></span>
    </div>

    <!-- Main Navigation Bar -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            
            <!-- Left: Mobile menu button & Brand Logo -->
            <div class="flex items-center gap-4">
                <button id="mobileMenuToggle" 
                        class="md:hidden p-2 rounded-xl text-nova-600 hover:text-nova-950 hover:bg-nova-100 transition-colors"
                        aria-label="Abrir menú de navegación">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <div class="w-10 h-10 rounded-xl bg-nova-950 text-white flex items-center justify-center font-black tracking-tighter text-lg shadow-md group-hover:scale-105 transition-transform">
                        <span>◇</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-display font-extrabold text-xl tracking-tight text-nova-950 leading-none">NOVA<span class="text-blue-600">.</span></span>
                        <span class="text-[9px] font-bold tracking-[0.25em] text-nova-400 uppercase leading-tight mt-0.5">STORE</span>
                    </div>
                </a>
            </div>

            <!-- Center: Desktop Navigation Links -->
            <nav class="hidden md:flex items-center gap-1 lg:gap-2">
                <a href="{{ route('home') }}" 
                   class="px-4 py-2 text-sm font-semibold rounded-xl transition-colors {{ request()->routeIs('home') && !request()->filled('featured') ? 'text-blue-600 bg-blue-50/70 font-bold' : 'text-nova-700 hover:text-nova-950 hover:bg-nova-100/70' }}">
                    Inicio
                </a>
                <a href="{{ route('products') }}#catalogo" 
                   class="px-4 py-2 text-sm font-semibold rounded-xl text-nova-700 hover:text-nova-950 hover:bg-nova-100/70 transition-colors">
                    Productos
                </a>
                <a href="{{ route('offers') }}" 
                   class="px-4 py-2 text-sm font-semibold rounded-xl transition-colors flex items-center gap-1.5 {{ request()->filled('featured') ? 'text-blue-600 bg-blue-50/70 font-bold' : 'text-nova-700 hover:text-nova-950 hover:bg-nova-100/70' }}">
                    <span>Ofertas</span>
                    <span class="bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.2 rounded-full uppercase tracking-wider">Hot</span>
                </a>
                <a href="#ventajas" 
                   class="px-4 py-2 text-sm font-semibold rounded-xl text-nova-700 hover:text-nova-950 hover:bg-nova-100/70 transition-colors">
                    Ventajas
                </a>
            </nav>

            <!-- Right: Search Bar & Utility Icons -->
            <div class="flex items-center gap-2 sm:gap-3">

                <!-- Search Input Desktop -->
                <div class="hidden lg:block relative w-56 xl:w-64">
                    <form action="{{ route('home') }}#catalogo" method="GET">
                        <input type="text" 
                               name="search" 
                               id="liveSearchInput"
                               placeholder="Buscar en el catálogo..." 
                               value="{{ request('search') }}"
                               class="w-full pl-9 pr-4 py-2 text-xs font-medium bg-nova-100/80 hover:bg-nova-100 focus:bg-white border border-transparent focus:border-blue-500 rounded-xl transition-all outline-none text-nova-800 placeholder-nova-400">
                        <button type="submit" class="absolute left-3 top-1/2 -translate-y-1/2 text-nova-400 hover:text-nova-700" aria-label="Buscar">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- Search Icon Mobile/Tablet -->
                <a href="#catalogo" 
                   onclick="document.getElementById('liveSearchInput')?.focus()"
                   class="lg:hidden p-2.5 rounded-xl text-nova-600 hover:text-nova-950 hover:bg-nova-100 transition-colors"
                   aria-label="Buscar producto">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </a>

                <!-- User Account Icon -->
                <button type="button" 
                        onclick="showToast('Área de cliente demo activa. Sesión como invitado.', 'info')"
                        class="p-2.5 rounded-xl text-nova-600 hover:text-nova-950 hover:bg-nova-100 transition-colors"
                        aria-label="Perfil de usuario">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </button>

                <!-- Shopping Cart Trigger Button -->
                <button type="button" 
                        onclick="Cart.openDrawer()"
                        class="relative p-2.5 rounded-xl bg-nova-950 text-white hover:bg-nova-800 transition-all shadow-sm hover:shadow flex items-center justify-center gap-2 group"
                        aria-label="Ver cesta">
                    <svg class="w-5 h-5 group-hover:scale-105 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span class="hidden sm:inline text-xs font-semibold">Cesta</span>
                    <span class="cart-badge-count absolute -top-1.5 -right-1.5 bg-blue-600 text-white text-[10px] font-extrabold w-5 h-5 rounded-full items-center justify-center shadow-md hidden border-2 border-white">
                        0
                    </span>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer Menu -->
    <div id="mobileMenuDrawer" class="hidden md:hidden border-t border-nova-100 bg-white/95 backdrop-blur-md px-4 pt-3 pb-5 space-y-2">
        <form action="{{ route('home') }}#catalogo" method="GET" class="mb-3">
            <div class="relative">
                <input type="text" 
                       name="search" 
                       placeholder="Buscar productos..." 
                       value="{{ request('search') }}"
                       class="w-full pl-9 pr-4 py-2.5 text-sm bg-nova-50 border border-nova-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-nova-900">
                <button type="submit" class="absolute left-3 top-1/2 -translate-y-1/2 text-nova-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>
            </div>
        </form>
        <a href="{{ route('home') }}" class="block px-3 py-2 rounded-xl text-base font-semibold text-nova-800 hover:bg-nova-50">Inicio</a>
        <a href="{{ route('products') }}#catalogo" class="block px-3 py-2 rounded-xl text-base font-semibold text-nova-800 hover:bg-nova-50">Productos</a>
        <a href="{{ route('offers') }}" class="block px-3 py-2 rounded-xl text-base font-semibold text-blue-600 hover:bg-blue-50">Ofertas Especiales</a>
        <a href="#ventajas" class="block px-3 py-2 rounded-xl text-base font-semibold text-nova-800 hover:bg-nova-50">Ventajas de Compra</a>
    </div>
</header>
