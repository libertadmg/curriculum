document.addEventListener('DOMContentLoaded', () => {
    // Identidad visual y editorial de la versión orientada a política pública.
    const politicalStyles = document.createElement('link');
    politicalStyles.rel = 'stylesheet';
    politicalStyles.href = '/assets/css/politica.css';
    document.head.appendChild(politicalStyles);

    document.title = 'Juana Libertad Montes Gómez | Política pública y gestión institucional';
    const description = document.querySelector('meta[name="description"]');
    if (description) description.content = 'Socióloga con experiencia en gestión pública, coordinación de proyectos institucionales, política pública, género, derechos humanos y justicia digital.';

    const subtitle = document.querySelector('.hero-subtitle');
    if (subtitle) subtitle.textContent = 'Socióloga | Política pública, gestión institucional y proyectos para la justicia social';
    const lead = document.querySelector('.hero-lead');
    if (lead) lead.textContent = 'Más de dos décadas de experiencia articulando instituciones, equipos y proyectos en el sector público, la sociedad civil y la academia. Trabajo en el diseño, coordinación y seguimiento de iniciativas sociales, tecnológicas y formativas, con perspectiva de género y derechos humanos.';

    const profileParagraphs = [
        'Socióloga con trayectoria en la administración pública local y federal, organizaciones de la sociedad civil, sector privado y ámbito académico. Experiencia en coordinación institucional y gestión de proyectos vinculados con políticas sociales, empleo, capacitación y transformación digital.',
        'He participado en el diseño, implementación, seguimiento y evaluación de proyectos y procesos institucionales, así como en la articulación de equipos y actores de distintos sectores para atender problemas públicos.',
        'Mi experiencia comprende políticas de inclusión social y laboral, género y derechos humanos, formación para el trabajo, docencia e investigación. Incluye trabajo en instituciones públicas como la Fiscalía General de Justicia de la Ciudad de México, BIRMEX, Lotería Nacional, ISSSTE y el Gobierno del Distrito Federal.',
        'Actualmente integro esta trayectoria con el análisis social de las tecnologías emergentes, los usos y apropiaciones de la inteligencia artificial generativa y los desafíos de la justicia digital, desde una perspectiva crítica y orientada al interés público.'
    ];
    document.querySelectorAll('#perfil .profile-text p').forEach((p, i) => {
        if (profileParagraphs[i]) p.textContent = profileParagraphs[i];
    });

    const focusCards = [
        ['Gestión pública y política social', 'Coordinación y seguimiento de proyectos institucionales, programas sociales y procesos de implementación en el ámbito público.'],
        ['Género, derechos humanos e inclusión', 'Diseño y acompañamiento de iniciativas con perspectiva de género, derechos humanos e inclusión social y laboral.'],
        ['Justicia digital y transformación institucional', 'Experiencia en proyectos tecnológicos para instituciones de justicia y análisis crítico de las implicaciones sociales de la inteligencia artificial.'],
        ['Formación, investigación y articulación', 'Diseño de procesos formativos, docencia, investigación aplicada y colaboración interinstitucional e internacional.']
    ];
    document.querySelectorAll('#perfil .focus-card').forEach((card, i) => {
        if (!focusCards[i]) return;
        const h = card.querySelector('h3');
        const p = card.querySelector('p');
        if (h) h.textContent = focusCards[i][0];
        if (p) p.textContent = focusCards[i][1];
    });

    const profileTitle = document.querySelector('#perfil h2');
    if (profileTitle) profileTitle.textContent = 'Política pública, gestión institucional y justicia social';
    const profileKicker = document.querySelector('#perfil .section-kicker');
    if (profileKicker) profileKicker.textContent = 'Ámbitos de experiencia';
    const trajectoryTitle = document.querySelector('#trayectoria h2');
    if (trajectoryTitle) trajectoryTitle.textContent = 'Trayectoria en el sector público, academia y sociedad civil';
    const trajectoryKicker = document.querySelector('#trayectoria .section-kicker');
    if (trajectoryKicker) trajectoryKicker.textContent = 'Gestión y experiencia institucional';
    const contactIntro = document.querySelector('.contact-intro');
    if (contactIntro) contactIntro.textContent = 'Abierta a colaboraciones profesionales en gestión y evaluación de proyectos, política pública, género y derechos humanos, justicia digital, formación e investigación aplicada.';
    const contactHeading = document.querySelector('#contacto h2');
    if (contactHeading) contactHeading.textContent = 'Contacto y colaboración institucional';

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
                if (data.ok) form.reset();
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