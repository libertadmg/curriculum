<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/ViewHelper.php';

use App\ViewHelper;

$cv = require dirname(__DIR__) . '/data/cv.php';
$csrfToken = ViewHelper::csrfToken();

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$baseUrl = $scheme . '://' . $host;

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= ViewHelper::e($cv['nombre']) ?> | Perfil Profesional</title>
    <meta name="description" content="<?= ViewHelper::e($cv['resumen_corto']) ?>">
    <meta property="og:title" content="<?= ViewHelper::e($cv['nombre']) ?> — Perfil Profesional">
    <meta property="og:description" content="<?= ViewHelper::e($cv['resumen_corto']) ?>">
    <meta property="og:type" content="profile">
    <meta property="og:image" content="<?= ViewHelper::e($baseUrl . '/assets/img/perfil.jpg') ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/styles.css">

    <script type="application/ld+json">
<?= ViewHelper::jsonLdPerson($cv, $baseUrl) ?>
    </script>
</head>
<body>
    <header class="site-header" id="inicio">
        <nav class="navbar container" aria-label="Navegación principal">
            <a class="brand" href="#inicio">
                <span class="brand-monogram">JL</span>
                <span class="brand-name">Juana Libertad Montes</span>
            </a>

            <button class="nav-toggle" type="button" aria-label="Abrir menú" aria-expanded="false" aria-controls="nav-menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <ul class="nav-links" id="nav-menu">
                <li><a href="#perfil">Perfil</a></li>
                <li><a href="#trayectoria">Trayectoria</a></li>
                <li><a href="#formacion">Formación</a></li>
                <li><a href="#internacional">Internacional</a></li>
                <li><a href="#competencias">Competencias</a></li>
                <li><a href="#contacto" class="nav-cta">Contacto</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <!-- HERO -->
        <section class="hero">
            <div class="container hero-grid">
                <div class="hero-content">
                    <p class="eyebrow"><?= ViewHelper::e($cv['ubicacion']) ?></p>
                    <h1><?= ViewHelper::e($cv['nombre']) ?></h1>
                    <p class="hero-subtitle"><?= ViewHelper::e($cv['titular']) ?></p>
                    <p class="hero-lead"><?= ViewHelper::e($cv['resumen_corto']) ?></p>

                    <div class="hero-actions">
                        <a href="#contacto" class="btn btn-primary">Contactar</a>
                        <a href="/downloads/CV-Juana-Libertad-Montes-Gomez.pdf" class="btn btn-outline" download>
                            Descargar CV (PDF)
                        </a>
                    </div>

                    <div class="hero-meta">
                        <span>
                            <strong>+20 años</strong> de trayectoria multisectorial
                        </span>
                        <span>
                            <strong>UNAM</strong> Sociología y Estudios de Género
                        </span>
                        <span>
                            <strong>DELF B2</strong> Francés Avanzado
                        </span>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="portrait-frame">
                        <img
                            src="/assets/img/perfil.jpg"
                            alt="Retrato profesional de <?= ViewHelper::e($cv['nombre']) ?>"
                            width="326"
                            height="435"
                            loading="eager"
                        >
                    </div>
                </div>
            </div>
        </section>

        <!-- PERFIL Y ÁREAS DE ENFOQUE -->
        <section class="section section-alt" id="perfil">
            <div class="container">
                <div class="section-header">
                    <p class="section-kicker">Semblanza</p>
                    <h2>Perfil Profesional</h2>
                </div>

                <div class="profile-layout">
                    <div class="profile-text">
                        <?php foreach ($cv['perfil'] as $parrafo): ?>
                            <p><?= ViewHelper::e($parrafo) ?></p>
                        <?php endforeach; ?>
                    </div>

                    <div class="focus-grid">
                        <?php foreach ($cv['areas_enfoque'] as $area): ?>
                            <article class="focus-card">
                                <h3><?= ViewHelper::e($area['titulo']) ?></h3>
                                <p><?= ViewHelper::e($area['descripcion']) ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- TRAYECTORIA PROFESIONAL -->
        <section class="section" id="trayectoria">
            <div class="container">
                <div class="section-header section-header-row">
                    <div>
                        <p class="section-kicker">Experiencia</p>
                        <h2>Trayectoria Profesional</h2>
                    </div>
                    <div class="filter-group" role="tablist" aria-label="Filtrar experiencia por sector">
                        <button type="button" class="filter-btn is-active" data-filter="all" role="tab" aria-selected="true">Todos</button>
                        <button type="button" class="filter-btn" data-filter="publico" role="tab" aria-selected="false">Sector Público</button>
                        <button type="button" class="filter-btn" data-filter="academia" role="tab" aria-selected="false">Academia</button>
                        <button type="button" class="filter-btn" data-filter="osc" role="tab" aria-selected="false">Sociedad Civil</button>
                        <button type="button" class="filter-btn" data-filter="privado" role="tab" aria-selected="false">Sector Privado</button>
                    </div>
                </div>

                <div class="timeline" id="timeline-list">
                    <?php foreach ($cv['trayectoria'] as $item): ?>
                        <article class="timeline-item" data-sector="<?= ViewHelper::e($item['sector']) ?>">
                            <div class="timeline-marker" aria-hidden="true"></div>
                            <div class="timeline-card">
                                <div class="timeline-top">
                                    <span class="badge badge-<?= ViewHelper::e($item['sector']) ?>">
                                        <?= ViewHelper::e($item['sector_label']) ?>
                                    </span>
                                    <span class="timeline-period"><?= ViewHelper::e($item['periodo']) ?></span>
                                </div>
                                <h3><?= ViewHelper::e($item['cargo']) ?></h3>
                                <p class="timeline-org"><?= ViewHelper::e($item['institucion']) ?></p>
                                <ul class="timeline-list">
                                    <?php foreach ($item['logros'] as $logro): ?>
                                        <li><?= ViewHelper::e($logro) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- FORMACIÓN, CURSOS Y CERTIFICACIONES -->
        <section class="section section-alt" id="formacion">
            <div class="container">
                <div class="section-header">
                    <p class="section-kicker">Preparación Académica</p>
                    <h2>Formación, Diplomados y Certificaciones</h2>
                </div>

                <div class="edu-grid">
                    <div class="edu-column">
                        <h3 class="column-title">Formación Académica y Congresos</h3>
                        <div class="stack">
                            <?php foreach ($cv['formacion'] as $edu): ?>
                                <article class="info-card">
                                    <span class="info-year"><?= ViewHelper::e($edu['anio']) ?></span>
                                    <h4><?= ViewHelper::e($edu['grado']) ?></h4>
                                    <p><?= ViewHelper::e($edu['institucion']) ?></p>
                                </article>
                            <?php endforeach; ?>
                        </div>

                        <h3 class="column-title mt-lg">Certificaciones</h3>
                        <div class="stack">
                            <?php foreach ($cv['certificaciones'] as $cert): ?>
                                <article class="info-card info-card-accent">
                                    <h4><?= ViewHelper::e($cert['titulo']) ?></h4>
                                    <p><?= ViewHelper::e($cert['detalle']) ?></p>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="edu-column">
                        <h3 class="column-title">Cursos y Diplomados</h3>
                        <div class="stack">
                            <?php foreach ($cv['cursos_diplomados'] as $curso): ?>
                                <article class="info-card">
                                    <div class="info-top">
                                        <span class="tag"><?= ViewHelper::e($curso['tipo']) ?></span>
                                        <span class="info-year"><?= ViewHelper::e($curso['anio']) ?></span>
                                    </div>
                                    <h4><?= ViewHelper::e($curso['titulo']) ?></h4>
                                    <p><?= ViewHelper::e($curso['institucion']) ?></p>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- EXPERIENCIA INTERNACIONAL -->
        <section class="section" id="internacional">
            <div class="container">
                <div class="section-header">
                    <p class="section-kicker">Vinculación Global</p>
                    <h2>Experiencia Internacional</h2>
                </div>

                <div class="intl-grid">
                    <?php foreach ($cv['internacional'] as $intl): ?>
                        <article class="intl-card">
                            <div class="intl-meta">
                                <span class="intl-place"><?= ViewHelper::e($intl['lugar']) ?></span>
                                <span class="intl-year"><?= ViewHelper::e($intl['anio']) ?></span>
                            </div>
                            <h3><?= ViewHelper::e($intl['titulo']) ?></h3>
                            <p class="intl-inst"><?= ViewHelper::e($intl['institucion']) ?></p>
                            <p><?= ViewHelper::e($intl['descripcion']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- COMPETENCIAS, TECNOLOGÍA E IDIOMAS -->
        <section class="section section-alt" id="competencias">
            <div class="container">
                <div class="section-header">
                    <p class="section-kicker">Capacidades</p>
                    <h2>Competencias, Tecnología e Idiomas</h2>
                </div>

                <div class="skills-grid">
                    <article class="skill-panel">
                        <h3>Competencias Clave</h3>
                        <ul class="check-list">
                            <?php foreach ($cv['competencias'] as $comp): ?>
                                <li><?= ViewHelper::e($comp) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>

                    <div class="skill-side">
                        <article class="skill-panel">
                            <h3>Tecnología</h3>
                            <div class="pill-group">
                                <?php foreach ($cv['tecnologia'] as $tec): ?>
                                    <span class="pill"><?= ViewHelper::e($tec) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </article>

                        <article class="skill-panel">
                            <h3>Habilidades Transversales</h3>
                            <div class="pill-group">
                                <?php foreach ($cv['transversales'] as $trans): ?>
                                    <span class="pill pill-soft"><?= ViewHelper::e($trans) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </article>

                        <article class="skill-panel">
                            <h3>Idiomas</h3>
                            <div class="lang-list">
                                <?php foreach ($cv['idiomas'] as $lang): ?>
                                    <div class="lang-item">
                                        <div class="lang-head">
                                            <strong><?= ViewHelper::e($lang['idioma']) ?></strong>
                                            <span><?= ViewHelper::e($lang['nivel']) ?></span>
                                        </div>
                                        <div class="lang-bar" role="progressbar" aria-valuenow="<?= (int) $lang['porcentaje'] ?>" aria-valuemin="0" aria-valuemax="100">
                                            <span style="width: <?= (int) $lang['porcentaje'] ?>%"></span>
                                        </div>
                                        <small><?= ViewHelper::e($lang['detalle']) ?></small>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- CONTACTO -->
        <section class="section" id="contacto">
            <div class="container">
                <div class="contact-grid">
                    <div class="contact-info">
                        <p class="section-kicker">Hablemos</p>
                        <h2>Contacto Directo</h2>
                        <p class="contact-intro">
                            Disponible para colaboración en proyectos de política pública, consultoría en género y derechos humanos, diseño de planes formativos, docencia e investigación aplicada.
                        </p>

                        <ul class="contact-list">
                            <li>
                                <span class="contact-label">Ubicación</span>
                                <span><?= ViewHelper::e($cv['ubicacion']) ?></span>
                            </li>
                            <li>
                                <span class="contact-label">Correo electrónico</span>
                                <a href="mailto:<?= ViewHelper::e($cv['contacto']['email']) ?>">
                                    <?= ViewHelper::e($cv['contacto']['email']) ?>
                                </a>
                            </li>
                            <li>
                                <span class="contact-label">Teléfono</span>
                                <a href="tel:<?= ViewHelper::e($cv['contacto']['telefono_e164']) ?>">
                                    <?= ViewHelper::e($cv['contacto']['telefono_mostrar']) ?>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <form class="contact-form" id="contact-form" action="/contact.php" method="POST" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= ViewHelper::e($csrfToken) ?>">
                        <div class="hp-field" aria-hidden="true">
                            <label for="website">No llenar este campo</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="form-group">
                            <label for="nombre">Nombre completo</label>
                            <input type="text" id="nombre" name="nombre" required maxlength="120" placeholder="Tu nombre">
                        </div>

                        <div class="form-group">
                            <label for="email">Correo electrónico</label>
                            <input type="email" id="email" name="email" required maxlength="150" placeholder="nombre@ejemplo.com">
                        </div>

                        <div class="form-group">
                            <label for="asunto">Asunto</label>
                            <input type="text" id="asunto" name="asunto" required maxlength="160" placeholder="Motivo de contacto">
                        </div>

                        <div class="form-group">
                            <label for="mensaje">Mensaje</label>
                            <textarea id="mensaje" name="mensaje" rows="5" required maxlength="2500" placeholder="Escribe tu mensaje aquí..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block" id="submit-btn">
                            Enviar mensaje
                        </button>

                        <p class="form-status" id="form-status" role="status" aria-live="polite"></p>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p>&copy; <?= date('Y') ?> <?= ViewHelper::e($cv['nombre']) ?>. Todos los derechos reservados.</p>
            <div class="footer-links">
                <a href="/downloads/CV-Juana-Libertad-Montes-Gomez.pdf" download>Descargar CV</a>
                <a href="#inicio">Volver arriba</a>
            </div>
        </div>
    </footer>

    <script src="/assets/js/main.js" defer></script>
</body>
</html>
