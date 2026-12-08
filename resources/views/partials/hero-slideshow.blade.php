{{--
    Latar hero beranda: beberapa foto yang berganti sendiri (crossfade).
    Foto ada di public/images/hero (ikut ke GitHub). Tambah/kurangi foto di daftar $slides.
    Kalau pengunjung memilih "kurangi animasi" di perangkatnya, foto tidak berganti otomatis.
--}}
@php
    $slides = [
        ['file' => 'hero-safari-tent.jpg',     'position' => '70% 50%'],
        ['file' => 'hero-kabin-hutan.jpg',     'position' => '65% 50%'],
        ['file' => 'hero-stargazing-dome.jpg', 'position' => '75% 50%'],
    ];
@endphp

<div class="absolute inset-0 -z-10" data-hero-slideshow data-interval="6000" aria-hidden="true">
    @foreach ($slides as $i => $slide)
        <img src="{{ asset('images/hero/' . $slide['file']) }}" alt=""
             class="absolute inset-0 h-full w-full object-cover"
             style="object-position: {{ $slide['position'] }}; opacity: {{ $i === 0 ? 1 : 0 }}; transition: opacity 1.6s ease-in-out;"
             @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif
             data-slide>
    @endforeach
</div>

<script>
    (() => {
        const root = document.currentScript.previousElementSibling;
        const slides = root.querySelectorAll('[data-slide]');
        if (slides.length < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        let current = 0;
        setInterval(() => {
            if (document.hidden) return;
            slides[current].style.opacity = 0;
            current = (current + 1) % slides.length;
            slides[current].style.opacity = 1;
        }, Number(root.dataset.interval) || 6000);
    })();
</script>
