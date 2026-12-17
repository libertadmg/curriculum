document.addEventListener('DOMContentLoaded', () => {
    // Menú móvil
    const navToggle = document.querySelector('.nav-toggle');
    const navLinks = document.querySelector('.nav-links');

    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
            const isOpen = navLinks.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', String(isOpen));
        });

        navLinks.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('is-open');
                navToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // Filtro de trayectoria por sector
    const filterButtons = document.querySelectorAll('.filter-btn');
    const timelineItems = document.querySelectorAll('.timeline-item');

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const filter = btn.dataset.filter || 'all';

            filterButtons.forEach((b) => {
                const active = b === btn;
                b.classList.toggle('is-active', active);
                b.setAttribute('aria-selected', String(active));
            });

            timelineItems.forEach((item) => {
                const match = filter === 'all' || item.dataset.sector === filter;
                item.classList.toggle('is-hidden', !match);
            });
        });
    });

    // Envío asíncrono del formulario de contacto
    const form = document.getElementById('contact-form');
    const statusEl = document.getElementById('form-status');
    const submitBtn = document.getElementById('submit-btn');

    if (form && statusEl && submitBtn) {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            statusEl.textContent = '';
            statusEl.className = 'form-status';

            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Enviando...';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });

                const data = await response.json();
                statusEl.textContent = data.message || 'Respuesta recibida.';
                statusEl.classList.add(data.ok ? 'is-success' : 'is-error');

                if (data.ok) {
                    form.reset();
                }
            } catch (err) {
                statusEl.textContent = 'Ocurrió un problema de conexión. Intenta nuevamente.';
                statusEl.classList.add('is-error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        });
    }
});
