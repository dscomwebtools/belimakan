<x-client-layout>
    @push('styles')
        @vite(['resources/css/client/home.css'])
    @endpush

    @if (session('status') == 'email-is-verified')
        <div x-data="{ show: false }" x-show="show" x-init="setTimeout(() => show = true, 100)
        setTimeout(() => show = false, 5000)" @click="show = false"
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="translate-x-full opacity-0" x-transition:enter-end="translate-x-0 opacity-100"
            x-transition:leave="transition ease-in duration-300 transform"
            x-transition:leave-start="translate-x-0 opacity-100" x-transition:leave-end="translate-x-full opacity-0"
            role="alert" class="alert alert-warning w-fit fixed right-10 z-50">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                class="stroke-current shrink-0 w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>Email Anda sudah terverifikasi</span>
        </div>
    @endif

    @if (session('status') == 'verify-email-success')
        <div x-data="{ show: false }" x-show="show" x-init="setTimeout(() => show = true, 100)
        setTimeout(() => show = false, 5000)" @click="show = false"
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="translate-x-full opacity-0" x-transition:enter-end="translate-x-0 opacity-100"
            x-transition:leave="transition ease-in duration-300 transform"
            x-transition:leave-start="translate-x-0 opacity-100" x-transition:leave-end="translate-x-full opacity-0"
            role="alert" class="alert alert-warning w-fit fixed right-10 z-50">
            <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Email Anda berhasil diverifikasi</span>
        </div>
    @endif

    {{-- NOTICE --}}
    {{-- <div class="notice mb-6" x-data="{
        noticeMessage: '{{ $notice->message }}',
        noticeKey: 'noticeDismissed_{{ $notice->updated_at }}',
        previousNoticeKey: localStorage.getItem('currentNoticeKey'),
        showNotice: true,
        initialize() {
            this.cleanOldNotice();
            this.showNotice = !localStorage.getItem(this.noticeKey);
            localStorage.setItem('currentNoticeKey', this.noticeKey);
        },
        dismissNotice() {
            localStorage.setItem(this.noticeKey, 'true');
            this.showNotice = false;
        },
        cleanOldNotice() {
            if (this.previousNoticeKey && this.previousNoticeKey !== this.noticeKey) {
                localStorage.removeItem(this.previousNoticeKey);
            }
        }
    }" x-init="initialize()" x-show="showNotice">
        <div role="alert" class="alert bg-primary text-primary-content py-2">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                class="stroke-green-300 dark:stroke-black animate-pulse shrink-0 w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span x-text="noticeMessage"></span>
            <div class="flex gap-1">
                <a href="{{ $notice->link }}"
                    class="btn btn-sm bg-green-600 dark:bg-secondary text-green-200 dark:text-primary border-green-600 dark:border-primary-content hover:text-green-700"
                    x-show="'{{ $notice->link }}' !== ''">Lihat</a>
                <button
                    class="btn btn-sm btn-circle bg-transparent outline-none border-0 hover:text-primary text-primary-content"
                    @click="dismissNotice"><i class="fa fa-xmark"></i></button>
            </div>
        </div>
    </div> --}}

    {{-- HERO --}}
    @if (!empty($hero['data']) && $hero['data']->is_show)
        <div class="hero bg-base-200 mb-14">
            <div class="hero-content flex-col sm:flex-row-reverse lg:mx-10">
                <div class="swiper heroSwiper !h-60 !w-60 overflow-hidden rounded-2xl sm:!h-80 sm:!w-80">
                    <div class="swiper-wrapper">
                        <!-- Slides -->
                        @foreach ($hero['product_pictures'] as $product)
                            @if ($product->product_pictures->isNotEmpty())
                                <div class="swiper-slide !h-full">
                                    <img src="{{ Storage::url($product->product_pictures->first()->path) }}"
                                        class="h-full w-full object-cover" alt="{{ $product->name }}" />
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                <div class="text-center sm:text-left w-fit">
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold">{{ $hero['data']->title }}</h1>
                    <p class="py-6 text-sm md:text-base">
                        {{ $hero['data']->description }}
                    </p>
                    <div class="relative">
                        @include('components_custom.button-hero')
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- PROMO --}}
    @if (!empty($promo['data']) && $promo['data']->is_show)
        <section class="promo mb-16 overflow-hidden rounded-[2rem] bg-gradient-to-br from-rose-50 via-white to-amber-50 px-4 py-10 shadow-sm sm:px-8">
            <div class="mb-6 flex flex-col items-center justify-between gap-4 text-center sm:flex-row sm:text-left">
                <div>
                    <h2 class="text-xl font-bold uppercase tracking-wider text-rose-900 sm:text-2xl lg:text-3xl">
                        {{ $promo['data']->title }} <i class="fa fa-tags text-rose-500"></i>
                    </h2>
                    <p class="mt-2 max-w-2xl text-sm text-rose-950/70 md:text-base">
                        {{ $promo['data']->description }}
                    </p>
                </div>
                <a href="{{ route('client.promo') }}" class="btn btn-primary btn-sm shrink-0 tracking-wider">
                    Lihat Semua Promo
                </a>
            </div>

            <div class="swiper promoSwiper w-full py-4">
                <div class="swiper-wrapper">
                    @foreach ($promo['items'] as $promo_item)
                        @php
                            $variant = $promo_item->product->product_variant->first();
                            $discountedPrice = round($variant->price * (100 - $promo_item->discount) / 100);
                        @endphp
                        <div class="swiper-slide">
                            <article class="relative h-full overflow-hidden rounded-3xl shadow-lg">
                                <x-client.logo-promo />
                                <a href="{{ route('client.product', $promo_item->product->slug) }}"
                                    class="group block h-full">
                                    <img
                                        src="{{ $promo_item->product->product_pictures->isNotEmpty()
                                            ? Storage::url($promo_item->product->product_pictures->first()->path)
                                            : asset('assets/images/image-not-found.webp') }}"
                                        alt="{{ $promo_item->product->name }}"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/85 via-black/55 to-transparent p-5 pt-20 text-white">
                                        <h3 class="line-clamp-2 text-lg font-bold drop-shadow">
                                            {{ $promo_item->product->name }}
                                        </h3>
                                        <div class="mt-2 flex flex-wrap items-baseline gap-2">
                                            <span class="text-xl font-extrabold text-amber-300">
                                                <x-client.format-rp :value="$discountedPrice" />
                                            </span>
                                            <span class="text-sm text-white/70 line-through">
                                                <x-client.format-rp :value="$variant->price" />
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            </article>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </section>
    @endif

    {{-- LELANG --}}
    @if (!empty($auction['data']) && $auction['data']->is_show)
        <section class="lelang mb-16 overflow-hidden rounded-[2rem] bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-800 px-5 py-10 text-white shadow-lg sm:px-10">
            <div class="flex flex-col items-center gap-8 lg:flex-row">
                <div class="swiper lelangSwiper !h-72 !w-72 shrink-0 sm:!h-80 sm:!w-80">
                    <div class="swiper-wrapper">
                        @foreach ($auction['items'] as $auction_item)
                            <div class="swiper-slide !h-full !w-full">
                                <article class="relative h-full w-full overflow-hidden rounded-3xl shadow-2xl">
                                    <x-client.countdown :endtime="$auction_item->endtime" />
                                    <a href="{{ route('client.product', $auction_item->product->slug) }}"
                                        class="block h-full w-full">
                                        <img
                                            src="{{ $auction_item->product->product_pictures->isNotEmpty()
                                                ? Storage::url($auction_item->product->product_pictures->first()->path)
                                                : asset('assets/images/image-not-found.webp') }}"
                                            alt="{{ $auction_item->product->name }}"
                                            class="h-full w-full object-cover" />
                                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/90 via-black/55 to-transparent p-5 pt-20">
                                            <h3 class="text-lg font-bold drop-shadow">
                                                {{ $auction_item->product->name }}
                                            </h3>
                                            <p class="mt-1 text-sm text-emerald-100">Penawaran mulai</p>
                                            <span class="text-xl font-extrabold text-amber-300">
                                                <x-client.format-rp :value="$auction_item->bid_start" />
                                            </span>
                                        </div>
                                    </a>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex-1 text-center lg:text-left">
                    <p class="mb-3 text-sm font-bold uppercase tracking-[0.25em] text-emerald-200">Panen pilihan</p>
                    <h2 class="text-xl font-bold uppercase tracking-wider sm:text-2xl lg:text-3xl">
                        {{ $auction['data']->title }}
                        <i class="fa fa-hammer fa-flip-horizontal ml-1 text-amber-300"></i>
                    </h2>
                    <p class="mx-auto max-w-2xl py-4 text-sm text-emerald-50/90 md:text-base lg:mx-0">
                        {{ $auction['data']->description }}
                    </p>
                    <a href="{{ route('client.lelang') }}" class="btn border-0 bg-amber-300 text-emerald-950 hover:bg-amber-200">
                        Lihat Semua Lelang
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- PRODUCTS --}}
    @if (!empty($products['data']) && $products['data']->is_show)
        <div class="products">
            <h2 class="text-center text-xl sm:text-2xl lg:text-3xl uppercase font-bold tracking-wider">
                {{ $products['data']->title }}</h2>
            <p class="text-center mb-8 mt-2 text-sm md:text-base">{{ $products['data']->description }}</p>
            <div class="grid grid-cols-2 sm:flex sm:flex-wrap gap-2 justify-around">
                @foreach ($products['items'] as $product)
                    <x-client.product-item :product="$product" />
                @endforeach
            </div>

            <div class="w-full text-center my-2">
                <a href="{{ route('client.products') }}" class="btn btn-primary tracking-wider">
                    Lihat Semua Produk
                </a>
            </div>
        </div>
    @endif

    <x-client.features />

    {{-- TESTIMONIAL --}}
    @if (!empty($testimonial['data']) && $testimonial['data']->is_show)
        <section class="testimonial mb-16 rounded-[2rem] bg-base-200 px-4 py-10 sm:px-8">
            <div class="mb-5 text-center">
                <h2 class="text-xl font-bold uppercase tracking-wider sm:text-2xl lg:text-3xl">
                    {{ $testimonial['data']->title }}
                </h2>
                <p class="mt-2 text-sm text-base-content/70 md:text-base">{{ $testimonial['data']->description }}</p>
            </div>
            <div class="swiper testimonialSwiper !w-full !py-6 sm:!w-11/12">
                <div class="swiper-wrapper !items-stretch">
                    @foreach ($testimonial['items'] as $testi)
                        <div class="swiper-slide !h-auto !bg-transparent">
                            <article class="h-full rounded-3xl border border-base-300 bg-base-100 p-6 shadow-sm">
                                <div class="flex items-center gap-4">
                                    <x-client.user-avatar :name="$testi->name" :image="$testi->img"
                                        size="h-14 w-14" class="ring-4 ring-emerald-100" />
                                    <div>
                                        <h3 class="font-bold text-base-content">{{ $testi->name }}</h3>
                                        <p class="text-xs text-base-content/60">Testimoni contoh</p>
                                    </div>
                                    <div class="ml-auto flex gap-0.5 text-amber-400" aria-label="Rating 5 dari 5">
                                        @for ($star = 0; $star < 5; $star++)
                                            <i class="fa fa-star text-xs"></i>
                                        @endfor
                                    </div>
                                </div>
                                <p class="mt-5 text-sm leading-7 text-base-content/80">
                                    <i class="fa fa-quote-left mr-2 text-emerald-600"></i>{{ $testi->message }}
                                </p>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- FAQ --}}
    @if (!empty($faq['data']) && $faq['data']->is_show)
        <div class="faq mb-10">
            <h2 class="text-center text-xl sm:text-2xl lg:text-3xl uppercase font-bold tracking-wider">
                {{ $faq['data']->title }}</h2>
            <p class="text-center mt-2 mb-8 text-sm md:text-base">{{ $faq['data']->description }}</p>
            @foreach ($faq['items'] as $faq_item)
                <div class="collapse collapse-arrow bg-base-200 w-fit mx-9 mb-1">
                    <input type="radio" name="faq" />
                    <div class="collapse-title text-base md:text-xl font-medium bg-base-300">
                        {{ $faq_item->question }}
                    </div>
                    <div class="collapse-content pt-2 text-sm md:text-base">
                        <p>{{ $faq_item->answer }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- BRANDS --}}
    @if (!empty($brand['data']) && $brand['data']->is_show)
        <section class="brands my-16">
            <div class="mb-8 text-center">
                <h2 class="text-xl font-bold uppercase tracking-wider sm:text-2xl lg:text-3xl">
                    {{ $brand['data']->title }}
                </h2>
                <p class="mt-2 text-sm text-base-content/70 md:text-base">{{ $brand['data']->description }}</p>
            </div>
            <div class="swiper brandsSwiper px-1 pb-10">
                <div class="swiper-wrapper">
                    @foreach ($brand['items'] as $brand_item)
                        <div class="swiper-slide !h-auto">
                            <article class="flex h-full w-full flex-col items-center justify-center gap-3 rounded-2xl border border-base-300 bg-base-100 px-4 py-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                                <img src="{{ Storage::url($brand_item->logo) }}" alt="Logo {{ $brand_item->name }}"
                                    class="h-16 w-16 object-contain" />
                                <h3 class="text-center text-sm font-semibold text-base-content">{{ $brand_item->name }}</h3>
                            </article>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </section>
    @endif
</x-client-layout>
