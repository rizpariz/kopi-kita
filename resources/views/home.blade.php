@extends('layouts.app')

@section('title', 'Beranda')

@php
    $customer = auth()->user()?->hasRole(\App\Enums\Role::Pelanggan);
    $kkFeatured = \App\Models\Product::with('category')->where('tersedia', true)->orderBy('id')->limit(6)->get();
    // Papan menu: semua produk yang tersedia, dikelompokkan per kategori sesuai urutan.
    $kkBoard = \App\Models\Category::with(['products' => fn ($q) => $q->where('tersedia', true)->orderBy('id')])
        ->orderBy('urutan')->get()->filter(fn ($c) => $c->products->isNotEmpty());
    $kkTicker = \App\Models\Product::where('tersedia', true)->orderBy('id')->limit(8)->pluck('nama');
    // Harga ringkas ala papan kedai: 25000 -> 25K.
    $kkShort = fn ($v) => fmod((float) $v, 1000) == 0 ? ((int) $v / 1000).'K' : 'Rp'.number_format((float) $v, 0, ',', '.');
@endphp

@section('content')
    {{-- ===== Sampul (hero) ===== --}}
    <section class="kk-hero">
        {{-- Baris kepala majalah --}}
        <div class="kk-hero-meta">
            <span class="kk-mono">Edisi No. 01 &mdash; Kopi untuk dibawa pulang</span>
            @if ($kkStore)
                <p class="kk-open-state {{ $kkOpen ? 'is-open' : 'is-closed' }}">
                    {{ $kkOpen ? 'Buka sekarang' : 'Sedang tutup' }}, pesanan diterima {{ substr($kkStore->jam_buka, 0, 5) }} sampai {{ substr($kkStore->jam_tutup, 0, 5) }}
                </p>
            @endif
        </div>

        {{-- Judul raksasa yang menabrak gambar sampul --}}
        <div class="kk-hero-stage">
            {{-- Matahari poster versi besar, terbit dari garis horizon di bawah judul (hanya layar lebar) --}}
            <span class="kk-hero-sun" aria-hidden="true"></span>
            {{-- Cangkir mengisi celah indentasi baris kedua judul --}}
            <img class="kk-hero-cup" src="{{ asset('images/ornaments/cup.svg') }}" alt="" width="120" height="120" aria-hidden="true">
            <h1 class="kk-hero-title">
                <span>Ngopi</span>
                <span class="kk-indent">tanpa</span>
                <span>antre.</span>
            </h1>

            <figure class="kk-cover mb-0" aria-hidden="true">
                <span class="kk-cover-beans">
                    <span class="kk-bean"></span><span class="kk-bean"></span><span class="kk-bean"></span>
                </span>
                <span class="kk-drinks">
                    <img class="kk-drinks-matcha" src="{{ asset('images/drinks/matcha.png') }}" alt="" width="191" height="259" decoding="async">
                    <img class="kk-drinks-coklat" src="{{ asset('images/drinks/coklat.png') }}" alt="" width="221" height="408" decoding="async">
                    <img class="kk-drinks-taro" src="{{ asset('images/drinks/taro.png') }}" alt="" width="153" height="279" decoding="async">
                    <img class="kk-drinks-kopi" src="{{ asset('images/drinks/kopi.png') }}" alt="" width="184" height="272" decoding="async">
                    <img class="kk-drinks-americano" src="{{ asset('images/drinks/americano.png') }}" alt="" width="228" height="201" decoding="async">
                </span>
                <span class="kk-badge-spin">
                    <svg viewBox="0 0 120 120">
                        <defs>
                            <path id="kk-circle-path" d="M60,60 m-46,0 a46,46 0 1,1 92,0 a46,46 0 1,1 -92,0"/>
                        </defs>
                        <text><textPath href="#kk-circle-path" textLength="286">PESAN DULU &#183; AMBIL TANPA ANTRE &#183; </textPath></text>
                    </svg>
                    <span class="kk-badge-spin-center">k&amp;k</span>
                </span>
            </figure>
        </div>

        {{-- Baris bawah: aksen "literally." + teks + tombol --}}
        <div class="kk-hero-foot">
            <p class="kk-hero-accent" aria-hidden="true">literally</p>
            <div>
                <p class="kk-lead">
                    Pilih kopi favoritmu dan atur ukuran, es, serta gulanya. Bayar online atau di kasir, lalu ambil di kedai dengan kode pesanan.
                </p>
                <div class="kk-hero-actions">
                    <a href="{{ route('menu.index') }}" class="btn btn-primary btn-lg">Lihat menu &rarr;</a>
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">Masuk</a>
                        <a href="{{ route('register') }}" class="kk-link-arrow">Daftar akun baru</a>
                    @endguest
                    @if ($customer)
                        <a href="{{ route('orders.index') }}" class="btn btn-outline-primary btn-lg">Pesanan saya</a>
                    @endif
                </div>
            </div>
        </div>

        <ol class="kk-index" aria-label="Langkah singkat">
            <li><b>(01)</b> Pilih</li>
            <li><b>(02)</b> Bayar</li>
            <li><b>(03)</b> Ambil</li>
        </ol>
    </section>

    {{-- ===== Pita nama menu dari database (hiasan), dipisah ikon biji kopi ===== --}}
    @if ($kkTicker->isNotEmpty())
        <div class="kk-ticker" aria-hidden="true">
            <div class="kk-ticker-track">
                @for ($i = 0; $i < 2; $i++)
                    @foreach ($kkTicker as $name)
                        <span>{{ $name }}</span>
                        @if ($loop->even)
                            <img class="kk-ticker-cup" src="{{ asset('images/ornaments/cup.svg') }}" alt="" width="120" height="120">
                        @else
                            <span class="kk-bean"></span>
                        @endif
                    @endforeach
                @endfor
            </div>
        </div>
    @endif

    {{-- ===== (02) Etalase menu dari database (data: $kkFeatured di blok @php atas) ===== --}}
    @if ($kkFeatured->isNotEmpty())
        <section class="kk-section-block" aria-labelledby="menu-pilihan">
            <header class="kk-sec-head">
                <span class="kk-sec-num">(02)</span>
                <h2 class="kk-display" id="menu-pilihan">Lagi pengen <span class="kk-italic">yang mana?</span></h2>
                <a href="{{ route('menu.index') }}" class="kk-link-arrow">Lihat semua menu &rarr;</a>
            </header>
            <ul class="kk-featured">
                @foreach ($kkFeatured as $product)
                    <li>
                        <a href="{{ route('menu.index') }}" class="kk-dish">
                            <span class="kk-dish-img">
                                <img src="{{ $product->gambar_url }}" alt="" width="400" height="500" loading="lazy" decoding="async">
                                <span class="kk-dish-no" aria-hidden="true">No. {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="kk-dish-plus" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 5v14M5 12h14"/></svg>
                                </span>
                            </span>
                            <span class="kk-dish-body">
                                <span class="kk-dish-name">{{ $product->nama }}</span>
                                <span class="kk-dish-price">@rp($product->harga_dasar)</span>
                            </span>
                            <span class="kk-dish-meta">
                                <span>{{ $product->category?->nama }}</span>
                                <span>Pesan &rarr;</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- ===== (03) Papan menu ala dinding kedai ===== --}}
    @if ($kkBoard->isNotEmpty())
        <section class="kk-section-block kk-has-stain" aria-labelledby="papan-menu">
            <header class="kk-sec-head">
                <span class="kk-sec-num">(03)</span>
                <h2 class="kk-display" id="papan-menu">Papan menu <span class="kk-italic">hari ini.</span></h2>
                <a href="{{ route('menu.index') }}" class="kk-link-arrow">Pesan dari menu &rarr;</a>
            </header>
            <div class="kk-board">
                <div class="kk-board-top" aria-hidden="true">
                    <span>Kopi &amp; Kita</span>
                    <img class="kk-board-cup" src="{{ asset('images/ornaments/cup-light.svg') }}" alt="" width="120" height="120">
                    <span>Harga dasar, K = ribu rupiah</span>
                </div>
                <div class="kk-board-cols">
                    @foreach ($kkBoard as $category)
                        <div class="kk-board-group">
                            <h3><span class="kk-bean" aria-hidden="true"></span>{{ $category->nama }}</h3>
                            <ul>
                                @foreach ($category->products as $product)
                                    <li>
                                        <span class="kk-board-name">{{ $product->nama }}</span>
                                        <span class="kk-board-dots" aria-hidden="true"></span>
                                        <span class="kk-board-price">{{ $kkShort($product->harga_dasar) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ===== (04) Cara pesan: tiga langkah yang sama dengan indeks (01)-(03) di hero, plus jam buka ===== --}}
    <section class="kk-section-block kk-has-stain kk-stain-left" aria-labelledby="cara-pesan">
        <header class="kk-sec-head">
            <span class="kk-sec-num">(04)</span>
            <h2 class="kk-display" id="cara-pesan">Ngopi yang <span class="kk-italic">nggak ribet.</span></h2>
        </header>
        <div class="kk-why">
            <blockquote class="kk-quote">
                &ldquo;Kopi enak <mark>nggak harus</mark> nunggu lama.&rdquo;
                <span class="kk-quote-by">&mdash; Kopi &amp; Kita</span>
                <img class="kk-quote-cup" src="{{ asset('images/ornaments/cup.svg') }}" alt="" width="120" height="120" aria-hidden="true">
            </blockquote>
            <ul class="kk-features">
                <li>
                    <span class="kk-mono">(01)</span>
                    <h3>Pilih dan racik</h3>
                    <p>Atur ukuran, suhu, es, gula, dan tambahan. Harga langsung terlihat sebelum masuk keranjang.</p>
                    <span class="kk-tags" aria-hidden="true">
                        <span>Regular / Large</span><span>Panas / Dingin</span><span>Level es</span><span>Level gula</span><span>Extra shot</span>
                    </span>
                </li>
                <li>
                    <span class="kk-mono">(02)</span>
                    <h3>Bayar</h3>
                    <p>QRIS atau e-wallet secara online, atau bayar di kasir dengan QRIS kedai.</p>
                </li>
                <li>
                    <span class="kk-mono">(03)</span>
                    <h3>Ambil dengan kode</h3>
                    <p>Halaman pesanan memberi tahu saat minumanmu siap. Tunjukkan kode pesanan ke kasir.</p>
                </li>
                <li>
                    <span class="kk-mono">Jam</span>
                    <h3>
                        @if ($kkStore)
                            Buka {{ substr($kkStore->jam_buka, 0, 5) }}&ndash;{{ substr($kkStore->jam_tutup, 0, 5) }}
                        @else
                            Buka setiap hari
                        @endif
                    </h3>
                    <p>Pesan dari mana saja, ambil di kedai.</p>
                </li>
            </ul>
        </div>
    </section>

    {{-- ===== Ajakan penutup: blok oranye selebar layar dengan struk kasir ===== --}}
    @php($kkReceiptItem = $kkFeatured->firstWhere('nama', 'Kopi Susu Gula Aren') ?? $kkFeatured->first())
    <section class="kk-cta">
        <div class="container kk-cta-inner">
            <div>
                <h2 class="kk-display">Butuh kafein? <span class="kk-italic">Same.</span></h2>
                <p>Racik minumanmu sekarang, ambil saat sudah siap. Nggak pakai antre.</p>
            </div>
            <div class="kk-receipt-wrap">
                <div class="kk-receipt">
                    <div class="kk-receipt-head" aria-hidden="true">
                        <strong>Kopi &amp; Kita</strong>
                        <span>Struk pesanan</span>
                    </div>
                    <ul class="kk-receipt-lines" aria-hidden="true">
                        @if ($kkReceiptItem)
                            <li><span>1x {{ $kkReceiptItem->nama }}</span><span>{{ $kkShort($kkReceiptItem->harga_dasar) }}</span></li>
                        @endif
                        <li><span>Waktu antre</span><span>0 mnt</span></li>
                    </ul>
                    <p class="kk-receipt-code" aria-hidden="true">Kode <strong>K7QF3M</strong></p>
                    <a href="{{ route('menu.index') }}" class="btn btn-primary btn-lg w-100">Mulai pesan &rarr;</a>
                    <p class="kk-receipt-thanks" aria-hidden="true">Terima kasih, sampai ketemu di kedai.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
