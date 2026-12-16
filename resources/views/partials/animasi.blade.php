{{--
    Animasi halaman publik (CSS + JavaScript murni, tanpa PHP).
    Dipakai oleh welcome.blade.php dan layouts/app.blade.php lewat @include('partials.animasi').
    Untuk mematikan seluruh animasi: hapus kedua baris @include tersebut.
    Otomatis nonaktif bagi pengguna yang mengaktifkan "kurangi gerakan" di perangkatnya.
--}}
<style>
    @media (prefers-reduced-motion: no-preference) {
        html { scroll-behavior: smooth; }

        /* Muncul perlahan saat di-scroll */
        .dh-anim .dh-reveal {
            opacity: 0;
            transform: translateY(26px);
            transition: opacity .75s cubic-bezier(.22, 1, .36, 1), transform .75s cubic-bezier(.22, 1, .36, 1);
            transition-delay: var(--dh-delay, 0ms);
            will-change: opacity, transform;
        }
        .dh-anim .dh-reveal.dh-in { opacity: 1; transform: none; }

        /* Kartu terangkat saat disorot (hanya perangkat dengan mouse) */
        @media (hover: hover) {
            .dh-lift {
                transition: transform .35s cubic-bezier(.22, 1, .36, 1), box-shadow .35s ease,
                            border-color .3s ease, background-color .3s ease;
            }
            .dh-lift:hover {
                transform: translateY(-6px);
                box-shadow: 0 18px 40px -20px rgba(16, 185, 129, .45);
            }
        }

        /* Garis kemajuan scroll di bagian atas halaman */
        #dh-progress {
            position: fixed; top: 0; left: 0; height: 3px; width: 0;
            z-index: 9999; pointer-events: none;
            background: linear-gradient(90deg, #10b981, #38bdf8);
            transition: width .1s linear;
        }
    }
</style>
<script>
    (function () {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        if (!('IntersectionObserver' in window)) return;

        var skip = 'header, nav, form, table, dialog, [role="dialog"], .fixed, [id*="modal"]';
        var marked = [];

        function eligible(el) {
            if (el.closest(skip)) return false;
            if (el.closest('.dh-reveal')) return false;           // induknya sudah beranimasi
            if (el.querySelector('.dh-reveal')) return false;     // anaknya sudah beranimasi
            return true;
        }
        function mark(el, delay) {
            el.classList.add('dh-reveal');
            if (delay) el.style.setProperty('--dh-delay', delay + 'ms');
            marked.push(el);
        }

        // 1) Item dalam grid: muncul berurutan dan terangkat saat disorot
        document.querySelectorAll('.grid').forEach(function (grid) {
            if (grid.closest(skip)) return;
            Array.prototype.forEach.call(grid.children, function (child, i) {
                if (!eligible(child)) return;
                mark(child, Math.min(i, 5) * 90);
                if (child.matches('a, article, div')) child.classList.add('dh-lift');
            });
        });

        // 2) Blok konten lainnya
        document.querySelectorAll('section > div > *, main > div > *, main > section > *').forEach(function (el) {
            if (eligible(el)) mark(el, 0);
        });

        if (!marked.length) return;
        document.documentElement.classList.add('dh-anim');

        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                var el = entry.target;
                io.unobserve(el);
                el.classList.add('dh-in');
                // Setelah selesai, lepas kelas animasi agar efek hover bawaan elemen tetap normal
                var delay = parseInt(el.style.getPropertyValue('--dh-delay')) || 0;
                setTimeout(function () {
                    el.classList.remove('dh-reveal', 'dh-in');
                    el.style.removeProperty('--dh-delay');
                }, 900 + delay);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        marked.forEach(function (el) { io.observe(el); });

        // Garis kemajuan scroll
        var bar = document.createElement('div');
        bar.id = 'dh-progress';
        document.body.appendChild(bar);
        var ticking = false;
        function update() {
            var h = document.documentElement.scrollHeight - window.innerHeight;
            bar.style.width = (h > 0 ? (window.scrollY / h) * 100 : 0) + '%';
            ticking = false;
        }
        window.addEventListener('scroll', function () {
            if (!ticking) { ticking = true; requestAnimationFrame(update); }
        }, { passive: true });
        update();
    })();
</script>
