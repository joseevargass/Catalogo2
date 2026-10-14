<div class="product-grid-item product-card bg-white rounded-2xl border border-nova-200/80 overflow-hidden flex flex-col justify-between group shadow-sm hover:border-nova-300"
     data-id="{{ $product->id }}"
     data-name="{{ $product->name }}"
     data-category="{{ $product->category }}"
     data-price="{{ $product->price }}"
     data-description="{{ $product->description }}">

    <!-- Card Top: Media & Floating Badges -->
    <div class="relative aspect-square overflow-hidden bg-nova-100">
        <!-- Product Image -->
        <img src="{{ $product->image }}" 
             alt="{{ $product->name }}" 
             loading="lazy"
             onerror="this.src='https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80'"
             class="product-img w-full h-full object-cover">

        <!-- Top Badges -->
        <div class="absolute top-3 left-3 flex flex-col gap-1.5 z-10 pointer-events-none">
            @if($product->is_featured)
                <span class="badge-featured text-white text-[10px] font-bold tracking-wider uppercase px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1">
                    <svg class="w-3 h-3 text-amber-400 fill-amber-400" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    Destacado
                </span>
                <span class="badge-sale text-white text-[10px] font-bold tracking-wider uppercase px-2 py-0.5 rounded-full shadow-sm">
                    -20%
                </span>
            @endif
        </div>

        <!-- Quick View Overlay Action Button (Appears on Hover) -->
        <div class="absolute inset-0 bg-nova-950/20 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center p-4">
            <button type="button"
                    onclick="QuickView.open({
                        id: {{ $product->id }},
                        name: '{{ addslashes($product->name) }}',
                        price: {{ $product->price }},
                        formattedPrice: '{{ $product->formatted_price }}',
                        image: '{{ $product->image }}',
                        category: '{{ addslashes($product->category) }}',
                        description: '{{ addslashes($product->description) }}',
                        stock: {{ $product->stock }},
                        isFeatured: {{ $product->is_featured ? 'true' : 'false' }}
                    })"
                    class="px-4 py-2.5 rounded-xl bg-white/95 hover:bg-white text-nova-950 font-bold text-xs shadow-lg transform translate-y-3 group-hover:translate-y-0 transition-all flex items-center gap-1.5">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <span>Vista Rápida</span>
            </button>
        </div>

        <!-- Stock Indicator pill -->
        <div class="absolute bottom-2.5 right-2.5 z-10 pointer-events-none">
            @if($product->stock > 0)
                <span class="text-[10px] font-semibold text-nova-700 bg-white/90 backdrop-blur-md px-2 py-0.5 rounded-md shadow-xs">
                    {{ $product->stock }} uds.
                </span>
            @else
                <span class="text-[10px] font-semibold text-red-600 bg-red-50/90 backdrop-blur-md px-2 py-0.5 rounded-md border border-red-200">
                    Agotado
                </span>
            @endif
        </div>
    </div>

    <!-- Card Content -->
    <div class="p-5 flex flex-col flex-1 justify-between">
        <div>
            <!-- Category Tag -->
            <div class="flex items-center justify-between mb-1.5">
                <span class="text-[11px] font-bold uppercase tracking-wider text-blue-600">
                    {{ $product->category }}
                </span>
                <span class="text-[11px] text-nova-400 font-medium">Ref #{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}</span>
            </div>

            <!-- Product Title -->
            <h3 class="font-bold text-base text-nova-900 group-hover:text-blue-600 transition-colors line-clamp-1 mb-2" 
                title="{{ $product->name }}">
                {{ $product->name }}
            </h3>

            <!-- Short Description -->
            <p class="text-xs text-nova-500 line-clamp-2 leading-relaxed mb-4">
                {{ $product->description }}
            </p>
        </div>

        <!-- Pricing & Add to Cart -->
        <div class="pt-3 border-t border-nova-100 flex items-center justify-between gap-2">
            <div>
                <span class="text-xs text-nova-400 font-medium block">Precio</span>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-lg font-extrabold text-nova-950 font-display">
                        {{ $product->formatted_price }}
                    </span>
                    @if($product->original_price)
                        <span class="text-xs text-nova-400 line-through">
                            {{ $product->original_price }}
                        </span>
                    @endif
                </div>
            </div>

            <!-- Action Button -->
            <button type="button"
                    onclick="Cart.addItem({
                        id: {{ $product->id }},
                        name: '{{ addslashes($product->name) }}',
                        price: {{ $product->price }},
                        formattedPrice: '{{ $product->formatted_price }}',
                        image: '{{ $product->image }}',
                        category: '{{ addslashes($product->category) }}',
                        stock: {{ $product->stock }},
                        quantity: 1
                    })"
                    class="p-2.5 rounded-xl bg-nova-900 text-white hover:bg-blue-600 transition-all duration-200 shadow-sm hover:shadow-md hover:scale-105 active:scale-95 flex items-center justify-center shrink-0"
                    title="Añadir «{{ $product->name }}» a la cesta"
                    aria-label="Añadir a la cesta">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
            </button>
        </div>
    </div>
</div>
