import Alpine from 'alpinejs';

window.Alpine = Alpine;

// ─── Scroll Animation Observer ───
Alpine.directive('animate', (el, { expression }) => {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                el.classList.add(expression || 'animate-fade-up');
                observer.unobserve(el);
            }
        });
    }, { threshold: 0.15 });
    observer.observe(el);
});

// ─── Counter Animation ───
Alpine.data('counter', () => ({
    current: 0,
    target: 0,
    init() {
        this.target = parseInt(this.$el.dataset.target) || 0;
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.animateCount();
                    observer.unobserve(this.$el);
                }
            });
        }, { threshold: 0.5 });
        observer.observe(this.$el);
    },
    animateCount() {
        const duration = 1500;
        const step = this.target / (duration / 16);
        const tick = () => {
            this.current = Math.min(Math.ceil(this.current + step), this.target);
            if (this.current < this.target) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    }
}));

Alpine.start();
