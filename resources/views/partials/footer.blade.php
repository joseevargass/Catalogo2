<footer class="bg-nova-950 text-white pt-16 pb-12 border-t border-nova-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Top Footer Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-nova-850">
            
            <!-- Col 1: Brand & Bio (2 cols on lg) -->
            <div class="lg:col-span-2 space-y-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-white text-nova-950 flex items-center justify-center font-black text-lg">
                        <span>◇</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-display font-extrabold text-xl tracking-tight text-white leading-none">NOVA<span class="text-blue-500">.</span></span>
                        <span class="text-[9px] font-bold tracking-[0.25em] text-nova-400 uppercase leading-tight mt-0.5">STORE</span>
                    </div>
                </a>
                <p class="text-sm text-nova-400 leading-relaxed max-w-sm">
                    Tienda online de referencia en tecnología, accesorios de autor y objetos cotidianos diseñados con propósito, estética minimalista y máxima durabilidad.
                </p>
                <div class="pt-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-nova-300 block mb-2">Síguenos en redes</span>
                    <div class="flex items-center gap-3">
                        <!-- Instagram -->
                        <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" 
                           class="w-9 h-9 rounded-xl bg-nova-900 hover:bg-blue-600 text-nova-300 hover:text-white flex items-center justify-center transition-colors"
                           aria-label="Instagram de Nova Store">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <!-- X / Twitter -->
                        <a href="https://x.com" target="_blank" rel="noopener noreferrer" 
                           class="w-9 h-9 rounded-xl bg-nova-900 hover:bg-blue-600 text-nova-300 hover:text-white flex items-center justify-center transition-colors"
                           aria-label="X de Nova Store">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                        <!-- LinkedIn -->
                        <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" 
                           class="w-9 h-9 rounded-xl bg-nova-900 hover:bg-blue-600 text-nova-300 hover:text-white flex items-center justify-center transition-colors"
                           aria-label="LinkedIn de Nova Store">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Col 2: Navigation Links -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-white">Navegación</h4>
                <ul class="space-y-2 text-sm text-nova-400">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Inicio</a></li>
                    <li><a href="{{ route('products') }}#catalogo" class="hover:text-white transition-colors">Catálogo de Productos</a></li>
                    <li><a href="{{ route('offers') }}" class="hover:text-white transition-colors">Ofertas y Destacados</a></li>
                    <li><a href="#ventajas" class="hover:text-white transition-colors">Garantías y Envíos</a></li>
                </ul>
            </div>

            <!-- Col 3: Customer Care -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-white">Atención al Cliente</h4>
                <ul class="space-y-2 text-sm text-nova-400">
                    <li><a href="javascript:void(0)" onclick="showToast('Soporte disponible 24/7 vía email', 'info')" class="hover:text-white transition-colors">Centro de Ayuda</a></li>
                    <li><a href="javascript:void(0)" onclick="showToast('Devoluciones gratuitas durante 30 días', 'info')" class="hover:text-white transition-colors">Política de Devoluciones</a></li>
                    <li><a href="javascript:void(0)" onclick="showToast('Tiempos de entrega estándar: 24/48h', 'info')" class="hover:text-white transition-colors">Seguimiento de Envíos</a></li>
                    <li><a href="javascript:void(0)" onclick="showToast('Garantía oficial directa con NOVA STORE', 'info')" class="hover:text-white transition-colors">Garantía 3 Años</a></li>
                </ul>
            </div>

            <!-- Col 4: Contact & Newsletter -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-white">Contacto</h4>
                <div class="space-y-2 text-sm text-nova-400">
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>hola@novastore.es</span>
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>+34 910 000 000</span>
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        <span>Castellana 216, Madrid</span>
                    </p>
                </div>

                <div class="pt-2">
                    <form onsubmit="event.preventDefault(); showToast('¡Gracias por suscribirte a NOVA Club!', 'success'); this.reset();" class="space-y-2">
                        <label for="newsletterEmail" class="text-xs font-semibold text-nova-300 block">Newsletter con 10% dto.</label>
                        <div class="flex gap-1.5">
                            <input type="email" id="newsletterEmail" required placeholder="tu@email.com" 
                                   class="px-3 py-2 text-xs bg-nova-900 border border-nova-800 rounded-lg text-white placeholder-nova-500 focus:outline-none focus:border-blue-500 w-full">
                            <button type="submit" class="px-3 py-2 text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                                Unirse
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>

        <!-- Bottom Copyright -->
        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-nova-500">
            <p>© {{ date('Y') }} NOVA STORE. Todos los derechos reservados. Proyecto demostrativo desarrollado con Laravel & Blade.</p>
            <div class="flex items-center gap-6">
                <a href="javascript:void(0)" onclick="showToast('Aviso Legal Ficticio', 'info')" class="hover:text-nova-300 transition-colors">Aviso Legal</a>
                <a href="javascript:void(0)" onclick="showToast('Política de Privacidad Ficticia', 'info')" class="hover:text-nova-300 transition-colors">Privacidad</a>
                <a href="javascript:void(0)" onclick="showToast('Cookies Técnicas', 'info')" class="hover:text-nova-300 transition-colors">Cookies</a>
            </div>
        </div>

    </div>
</footer>
