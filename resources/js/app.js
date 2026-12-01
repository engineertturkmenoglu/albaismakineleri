import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

Alpine.plugin(collapse);

document.addEventListener('alpine:init', () => {
    // Canlı arama önerileri
    Alpine.data('searchBox', (initial = '') => ({
        q: initial,
        results: [],
        open: false,
        loading: false,
        searched: false,
        timer: null,

        onInput() {
            clearTimeout(this.timer);
            const term = this.q.trim();
            if (term.length < 2) {
                this.results = [];
                this.open = false;
                this.searched = false;
                return;
            }
            this.loading = true;
            this.open = true;
            this.timer = setTimeout(() => this.fetch(term), 250);
        },

        async fetch(term) {
            try {
                const res = await fetch('/arama/oneri?q=' + encodeURIComponent(term), {
                    headers: { Accept: 'application/json' },
                });
                const data = await res.json();
                this.results = data.results || [];
            } catch (e) {
                this.results = [];
            }
            this.loading = false;
            this.searched = true;
        },

        close() {
            this.open = false;
        },
    }));

    Alpine.store('cart', {
        count: 0,
        subtotal: '0,00 ₺',
        subtotalValue: 0,
        taxRate: 0.20,
        items: {},
        drawerOpen: false,
        toasts: [],
        loading: {},
        _toastId: 0,

        init() {
            this.apply(window.__CART__);
        },

        apply(cart) {
            if (!cart) return;
            this.count = cart.count;
            this.subtotal = cart.subtotal_formatted;
            this.subtotalValue = cart.subtotal || 0;
            this.items = cart.items || {};
        },

        money(v) {
            return new Intl.NumberFormat('tr-TR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(v) + ' ₺';
        },
        get tax() {
            return this.money(Math.round(this.subtotalValue * this.taxRate * 100) / 100);
        },
        get total() {
            return this.money(this.subtotalValue + Math.round(this.subtotalValue * this.taxRate * 100) / 100);
        },

        qty(id) {
            return this.items[id]?.qty || 0;
        },
        inCart(id) {
            return this.qty(id) > 0;
        },
        isLoading(id) {
            return !!this.loading[id];
        },
        list() {
            return Object.values(this.items);
        },
        isEmpty() {
            return this.count === 0;
        },

        async request(url, method = 'POST', body = null) {
            try {
                const res = await fetch(url, {
                    method,
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content,
                    },
                    body: body ? JSON.stringify(body) : null,
                });
                const data = await res.json().catch(() => ({}));
                if (data.cart) this.apply(data.cart);
                return { ok: res.ok && data.ok !== false, data };
            } catch (e) {
                return { ok: false, data: { message: 'Bağlantı hatası.' } };
            }
        },

        async add(id, qty = 1) {
            this.loading = { ...this.loading, [id]: true };
            const { ok, data } = await this.request(`/sepet/ekle/${id}`, 'POST', { qty });
            this.loading = { ...this.loading, [id]: false };
            if (ok) {
                this.toast(data.message || 'Sepete eklendi', 'success');
                this.pulseBadge();
                this.open();
            } else {
                this.toast(data.message || 'Bir hata oluştu', 'error');
            }
            return ok;
        },

        // Tıklama noktasında konfeti/balon patlaması efekti
        burst(e) {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            const x = e?.clientX;
            const y = e?.clientY;
            if (x == null || y == null) return;

            // Şok dalgası halkası
            const ring = document.createElement('div');
            ring.style.cssText = `position:fixed;left:${x}px;top:${y}px;width:20px;height:20px;margin:-10px 0 0 -10px;border-radius:9999px;border:3px solid #f97316;pointer-events:none;z-index:9998;`;
            document.body.appendChild(ring);
            ring.animate(
                [
                    { transform: 'scale(0.3)', opacity: 0.9 },
                    { transform: 'scale(3.2)', opacity: 0 },
                ],
                { duration: 500, easing: 'cubic-bezier(.2,.7,.3,1)' },
            ).onfinish = () => ring.remove();

            // Konfeti parçacıkları
            const colors = ['#f97316', '#fb923c', '#fdba74', '#22c55e', '#3b82f6', '#eab308', '#ef4444'];
            const n = 16;
            for (let i = 0; i < n; i++) {
                const p = document.createElement('div');
                const size = 6 + Math.random() * 7;
                const round = Math.random() > 0.5;
                p.style.cssText = `position:fixed;left:${x}px;top:${y}px;width:${size}px;height:${size}px;background:${colors[i % colors.length]};border-radius:${round ? '9999px' : '2px'};pointer-events:none;z-index:9999;will-change:transform,opacity;`;
                document.body.appendChild(p);

                const angle = (Math.PI * 2 * i) / n + (Math.random() - 0.5) * 0.6;
                const dist = 45 + Math.random() * 70;
                const dx = Math.cos(angle) * dist;
                const dy = Math.sin(angle) * dist - 25; // hafif yukarı savrulma
                const rot = Math.random() * 720 - 360;

                p.animate(
                    [
                        { transform: 'translate(-50%,-50%) rotate(0deg) scale(1)', opacity: 1 },
                        { transform: `translate(calc(-50% + ${dx}px), calc(-50% + ${dy}px)) rotate(${rot}deg) scale(0.2)`, opacity: 0 },
                    ],
                    { duration: 650 + Math.random() * 350, easing: 'cubic-bezier(.15,.75,.3,1)' },
                ).onfinish = () => p.remove();
            }
        },

        pulseBadge() {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            requestAnimationFrame(() => {
                document.querySelectorAll('[data-cart-badge]').forEach((el) => {
                    el.animate(
                        [
                            { transform: 'scale(1)' },
                            { transform: 'scale(1.6)' },
                            { transform: 'scale(1)' },
                        ],
                        { duration: 450, easing: 'cubic-bezier(.3,1.5,.5,1)' },
                    );
                });
            });
        },

        async setQty(id, qty) {
            if (qty <= 0) return this.remove(id);
            this.loading = { ...this.loading, [id]: true };
            const { ok } = await this.request(`/sepet/${id}`, 'PATCH', { qty });
            this.loading = { ...this.loading, [id]: false };
            return ok;
        },
        inc(id) {
            return this.setQty(id, this.qty(id) + 1);
        },
        dec(id) {
            return this.setQty(id, this.qty(id) - 1);
        },

        async remove(id) {
            this.loading = { ...this.loading, [id]: true };
            const { ok, data } = await this.request(`/sepet/${id}`, 'DELETE');
            this.loading = { ...this.loading, [id]: false };
            if (ok) this.toast(data.message || 'Ürün çıkarıldı', 'info');
            return ok;
        },

        async clear() {
            const { ok, data } = await this.request('/sepet', 'DELETE');
            if (ok) this.toast(data.message || 'Sepet boşaltıldı', 'info');
            return ok;
        },

        open() {
            this.drawerOpen = true;
        },
        close() {
            this.drawerOpen = false;
        },
        toggle() {
            this.drawerOpen = !this.drawerOpen;
        },

        toast(message, type = 'success') {
            const id = ++this._toastId;
            this.toasts.push({ id, message, type });
            setTimeout(() => this.dismiss(id), 3500);
        },
        dismiss(id) {
            this.toasts = this.toasts.filter((t) => t.id !== id);
        },
    });
});

window.Alpine = Alpine;

Alpine.start();
