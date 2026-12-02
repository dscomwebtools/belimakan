<div class="card sm:w-72 bg-base-200 shadow-xl mb-8 h-fit" x-data="{
    selectedVariant: [],
    selectedVariantIndex: 0,
    variants: {{ $product->product_variant->toJson() }},
    promo: {{ isset($product->promo) && $product->promo->active ? $product->promo->discount : 0 }},
    pictures: {{ $product->product_pictures->map(
        fn($p) => [
            'url' => Storage::url($p->path),
            'variant_id' => $p->variant_id,
        ],
    ) }},
    filteredPicture() {
        if (this.selectedVariantIndex === 0) {
            return this.pictures.find(p => !p.variant_id)?.url ?? '/assets/images/image-not-found.webp';
        }

        const variantPic = this.pictures.find(p => p.variant_id && p.variant_id == this.selectedVariant);
        return variantPic ? variantPic.url : (this.pictures.find(p => !p.variant_id)?.url ?? '/assets/images/image-not-found.webp');
    }
}" x-init="selectedVariant = variants.length > 0 ? variants[0].id : null">

    <figure class="sm:px-5 sm:pt-5 relative">
        <a href="{{ route('client.product', $product['slug']) }}">
            @if ($product->product_pictures->isNotEmpty())
                <img src="{{ Storage::url($product->product_pictures->first()->path) }}" alt="{{ $product->name }}"
                    class="w-full aspect-square object-cover rounded-xl" />
            @else
                <img src="/assets/images/image-not-found.webp" alt="{{ $product->name }}"
                    class="w-full aspect-square object-cover rounded-xl" />
            @endif

            {{-- Label Bulk Price --}}
            @if (
                $product->product_variant->first() &&
                    $product->product_variant->first()->bulk_prices->count() > 0)
                <span
                    class="absolute top-[0px] right-[0px] bg-gradient-to-r from-orange-500 to-red-500 text-white text-sm font-semibold px-3 py-1 rounded-full shadow-md">
                    Grosir
                </span>
            @endif

            {{-- Label tipe produk --}}
            @if ($product->call_to_buy)
                <span
                    class="absolute top-[0px] right-[0px] bg-gradient-to-r from-emerald-500 to-green-600 text-white text-sm font-semibold px-3 py-1 rounded-full shadow-md">
                    Call To Buy
                </span>
            @elseif ($product->pre_order)
                <span
                    class="absolute top-[0px] right-[0px] bg-gradient-to-r from-blue-500 to-indigo-600 text-white text-sm font-semibold px-3 py-1 rounded-full shadow-md">
                    Pre-Order
                </span>
            @endif
        </a>

        {{-- Logo promo/lelang --}}
        @if (isset($product->auction) && $product->auction->active)
            <x-client.logo-lelang :endtime="$product->auction->endtime" />
        @elseif (isset($product->promo) && $product->promo->active)
            <x-client.logo-promo />
        @endif
    </figure>

    <div class="p-4 md:p-8 flex flex-col gap-2 items-center text-center">
        <a href="{{ route('client.product', $product['slug']) }}">
            <h2 class="card-title text-left text-sm md:text-lg">{{ $product->name }}</h2>
        </a>

        @if (isset($product->auction) && $product->auction->active)
            <div class="w-full flex flex-col items-center gap-2">
                <a href="{{ route('client.product', $product['slug']) }}" class="btn btn-primary w-full text-center">
                    Ikuti Lelang
                </a>
            </div>
        @else
            @can('is-member')
                @if ($product->product_variant->count() > 0)
                    <div class="w-full flex flex-col items-center gap-2">

                        {{-- Select variant --}}
                        @if ($product->product_variant->count() > 1)
                            <select name="variant" class="my-input w-full text-sm md:text-base mb-2"
                                @change="selectedVariantIndex = $event.target.selectedIndex;" x-model="selectedVariant">
                                <template x-for="variant in variants" :key="variant.id">
                                    <option :value="variant.id"
                                        x-text="variant.product_detail.map(d => d.variant_value.value).join(', ')">
                                    </option>
                                </template>
                            </select>
                        @endif

                        {{-- Harga / Promo / Grosir --}}
                        <div>
                            <template x-for="variant in variants" :key="variant.id">
                                <div x-show="selectedVariant == variant.id">

                                    {{-- Harga normal + promo --}}
                                    <template x-if="promo > 0">
                                        <div>
                                            <span class="line-through text-sm md:text-base"
                                                x-text="'Rp. ' + new Intl.NumberFormat('id-ID').format(variant.price)">
                                            </span>
                                            <span class="text-xs align-top ml-2" x-text="'-' + promo + '%'"></span>
                                            <br>

                                            <span class="text-sm md:text-base font-bold"
                                                x-text="'Rp. ' + new Intl.NumberFormat('id-ID').format(variant.price - (variant.price * promo / 100))">
                                            </span>
                                        </div>
                                    </template>

                                    {{-- Harga normal tanpa promo --}}
                                    <template x-if="promo == 0">
                                        <span class="text-sm md:text-base font-bold"
                                            x-text="'Rp. ' + new Intl.NumberFormat('id-ID').format(variant.price)">
                                        </span>
                                    </template>

                                    {{-- Harga Grosir --}}
                                    <template x-if="variant.bulk_prices && variant.bulk_prices.length > 0">
                                        <div class="mt-2 text-xs text-left bg-base-300 p-2 rounded shadow-inner w-full">
                                            <div class="font-semibold mb-1">Harga Grosir:</div>

                                            <template x-for="bp in variant.bulk_prices" :key="bp.id">
                                                <div class="flex justify-between">
                                                    <span x-text="'≥ ' + bp.min_qty + ' pcs'"></span>
                                                    <span x-text="'Rp. ' + new Intl.NumberFormat('id-ID').format(bp.price)"></span>
                                                </div>
                                            </template>
                                        </div>
                                    </template>

                                </div>
                            </template>
                        </div>

                        @if (auth()->user()->hasVerifiedEmail() && !$product->call_to_buy)
                            <div class="card-actions mt-2">
                                <div class="flex gap-2">
                                    <input type="number" x-ref="quantity" class="my-input px-1 w-16" min="1" value="1">
                                    <div class="tooltip tooltip-bottom" data-tip="Tambah ke keranjang">
                                        <button class="btn btn-circle btn-primary"
                                            @click="$store.cart.addToCart('{{ $product->id }}', selectedVariant, $refs.quantity.value)">
                                            <i class="fa fa-cart-shopping"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif

                    </div>
                @endif
            @endcan
        @endif
    </div>
</div>
