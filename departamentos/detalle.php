<?php
require_once '../data/propiedades.php';

$slug = $_GET['slug'] ?? '';
$prop = findProperty($slug);
$current_prop = $prop;

if (!$prop || $prop['categoria'] !== 'departamentos') {
    header('Location: /departamentos');
    exit;
}

$related = relatedProperties('departamentos', $slug);

$is_isolated_preventa = !empty($prop['aislar_preventa']);
$is_campaign_landing  = $is_isolated_preventa && (($_GET['campana'] ?? '') === '1' || ($_GET['modo'] ?? '') === 'landing');
if ($is_isolated_preventa) {
    $silo_preventa_actual  = $prop['slug'];
    $campaign_project_name = $prop['nombre'];
}

$page              = $prop['nombre'] . ' — Departamento en ' . $prop['ubicacion'];
$description       = $prop['descripcion'];
$canonical         = 'https://oportunidadesinmobiliariasperu.com/departamentos/' . $prop['slug'];
$og_image          = 'https://oportunidadesinmobiliariasperu.com/' . $prop['imagen_og'];
$preload_lcp_image = '/' . ltrim($prop['panorama_thumb'] ?? $prop['imagenes'][0], '/');
$base = '../';
include_once '../header.php';
?>

<?php if (!$is_campaign_landing): ?>
<div class="detail-breadcrumb">
    <div class="l-container">
        <nav class="breadcrumb" aria-label="Ruta de navegación">
            <a href="/">Inicio</a> <i class="ri-arrow-right-s-line" aria-hidden="true"></i>
            <?php if ($is_isolated_preventa && !empty($prop['distrito_filtro'])): ?>
            <a href="/departamentos?distrito=<?= urlencode($prop['distrito_filtro']) ?>&amp;tab=preventa">Departamentos en <?= htmlspecialchars($prop['distrito_breadcrumb'] ?? $prop['distrito_corto'] ?? 'Arequipa') ?></a> <i class="ri-arrow-right-s-line" aria-hidden="true"></i>
            <?php else: ?>
            <a href="/departamentos">Departamentos</a> <i class="ri-arrow-right-s-line" aria-hidden="true"></i>
            <?php endif; ?>
            <span><?= htmlspecialchars($prop['nombre']) ?></span>
        </nav>
    </div>
</div>
<?php endif; ?>

<?php 
$has_360      = !empty($prop['has_panorama']) && $prop['has_panorama']; 
$hide_tour_ui = !empty($prop['ocultar_tour_360']);
$has_tour_raw = !empty($prop['tour_virtual']['activo']) && !empty($prop['tour_virtual']['escenas']);
$has_tour     = $has_tour_raw && !$hide_tour_ui;
$pano_poster  = $current_prop['panorama_thumb'] ?? $current_prop['imagenes'][0];
?>

<!-- Galería hero con Visor 360° y Tour Virtual 3D integrados -->
<section class="detail-gallery">
    <div class="gallery-main <?= $has_360 ? 'is-360-mode' : ($has_tour ? 'is-tour-mode' : 'is-photo-mode') ?>" id="galleryMainWrap">
        <?php if ($has_360): ?>
        <!-- Visor Panorámico 360° interactivo (Pannellum) -->
        <div class="panorama-viewer" id="panoramaViewer360" style="background: #060b14 url('/<?= htmlspecialchars($pano_poster, ENT_QUOTES) ?>') center/cover no-repeat;"></div>
        <?php endif; ?>

        <?php if ($has_tour_raw): ?>
        <!-- Visor Tour Virtual 3D punto a punto estilo Kuula (Pannellum) -->
        <div class="panorama-viewer panorama-viewer--tour" id="tourViewer3D" <?= $hide_tour_ui ? 'hidden aria-hidden="true"' : '' ?> style="background: #060b14 url('/<?= htmlspecialchars($current_prop['imagenes'][0], ENT_QUOTES) ?>') center/cover no-repeat; <?= ($has_360 || $hide_tour_ui) ? 'display: none;' : '' ?>"></div>
        <!-- Barra de escenas del tour -->
        <div class="tour-scene-bar" id="tourSceneBar" <?= $hide_tour_ui ? 'hidden aria-hidden="true"' : '' ?> style="<?= ($has_360 || $hide_tour_ui) ? 'display: none;' : '' ?>">
            <!-- Versión Desktop: Chips horizontales -->
            <div class="tour-scenes-desktop">
                <?php foreach ($prop['tour_virtual']['escenas'] as $idx => $escena): ?>
                <button type="button" 
                        class="tour-scene-chip <?= $idx === 0 ? 'active' : '' ?>" 
                        data-scene="<?= htmlspecialchars($escena['id']) ?>"
                        onclick="event.stopPropagation(); tourGoToScene('<?= htmlspecialchars($escena['id']) ?>')">
                    <span class="tour-chip-num"><?= $idx + 1 ?></span>
                    <span class="tour-chip-title"><?= htmlspecialchars($escena['titulo']) ?></span>
                </button>
                <?php endforeach; ?>
            </div>

            <!-- Versión Móvil/Tablet: Barra desplegable de Ambientes -->
            <div class="tour-scenes-dropdown" id="tourScenesDropdown">
                <button type="button" 
                        class="tour-dropdown-trigger" 
                        id="tourDropdownTrigger"
                        aria-expanded="false"
                        onclick="event.stopPropagation(); toggleTourDropdown()">
                    <span class="tour-dropdown-label">Ambientes</span>
                    <span class="tour-dropdown-current" id="tourDropdownCurrent">
                        <span class="tour-chip-num">1</span>
                        <span class="tour-chip-title"><?= htmlspecialchars($prop['tour_virtual']['escenas'][0]['titulo']) ?></span>
                    </span>
                    <i class="ri-arrow-down-s-line tour-dropdown-arrow" id="tourDropdownArrow"></i>
                </button>
                <div class="tour-dropdown-menu" id="tourDropdownMenu">
                    <?php foreach ($prop['tour_virtual']['escenas'] as $idx => $escena): ?>
                    <button type="button" 
                            class="tour-dropdown-item <?= $idx === 0 ? 'active' : '' ?>" 
                            data-scene="<?= htmlspecialchars($escena['id']) ?>"
                            data-num="<?= $idx + 1 ?>"
                            data-title="<?= htmlspecialchars($escena['titulo']) ?>"
                            onclick="event.stopPropagation(); selectTourScene('<?= htmlspecialchars($escena['id']) ?>')">
                        <span class="tour-chip-num"><?= $idx + 1 ?></span>
                        <span class="tour-item-title"><?= htmlspecialchars($escena['titulo']) ?></span>
                        <i class="ri-check-line tour-item-check"></i>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <img src="/<?= $prop['imagenes'][0] ?>" 
             alt="<?= htmlspecialchars($prop['nombre']) ?>" 
             id="galleryMain" 
             width="1200" height="675"
             loading="eager" fetchpriority="high" decoding="sync"
             onclick="openLightbox(galleryState.currentPhoto)"
             style="<?= ($has_360 || $has_tour) ? 'display: none;' : '' ?>">

        <span class="gallery-counter" id="galleryCounter">
            <?php if ($has_360): ?>
                <i class="ri-compass-3-line"></i> Vista 360°
            <?php elseif ($has_tour): ?>
                <i class="ri-walk-line"></i> Tour 360: <?= htmlspecialchars($prop['tour_virtual']['escenas'][0]['titulo']) ?>
            <?php else: ?>
                1 / <?= count($prop['imagenes']) ?>
            <?php endif; ?>
        </span>

        <button type="button" id="galleryExpand" class="gallery-expand" onclick="event.stopPropagation(); openLightbox(galleryState.currentPhoto)" style="<?= ($has_360 || $has_tour) ? 'display:none;' : '' ?>">
            <i class="ri-fullscreen-line"></i> Ver galería completa
        </button>

        <button type="button" class="gallery-arrow gallery-arrow--prev" onclick="event.stopPropagation(); galleryNav(-1)" aria-label="Anterior">
            <i class="ri-arrow-left-s-line"></i>
        </button>
        <button type="button" class="gallery-arrow gallery-arrow--next" onclick="event.stopPropagation(); galleryNav(1)" aria-label="Siguiente">
            <i class="ri-arrow-right-s-line"></i>
        </button>
    </div>

    <div class="gallery-thumbs" id="galleryThumbs">
        <?php if ($has_360): ?>
        <div class="gallery-thumb gallery-thumb--360 active" 
             data-type="360"
             onclick="galleryGoTo(0)">
            <img src="/<?= htmlspecialchars($pano_poster) ?>" alt="Vista 360° de <?= htmlspecialchars($prop['nombre']) ?>" width="120" height="80" loading="lazy" decoding="async">
            <span class="thumb-360-badge">
                <i class="ri-compass-3-line"></i>
                <span>360°</span>
            </span>
        </div>
        <?php endif; ?>

        <?php if ($has_tour_raw): ?>
        <div class="gallery-thumb gallery-thumb--tour <?= (!$has_360 && !$hide_tour_ui ? 'active' : '') ?>" 
             data-type="tour"
             <?= $hide_tour_ui ? 'hidden aria-hidden="true" style="display:none;"' : 'onclick="galleryGoTo(' . ($has_360 ? 1 : 0) . ')"' ?>>
            <img src="/<?= $prop['imagenes'][0] ?>" alt="Tour 360" width="120" height="80" loading="lazy" decoding="async">
            <span class="thumb-360-badge thumb-tour-badge">
                <i class="ri-walk-line"></i>
                <span>Tour 360</span>
            </span>
        </div>
        <?php endif; ?>

        <?php 
        $thumbOffset = ($has_360 ? 1 : 0) + ($has_tour ? 1 : 0);
        foreach ($prop['imagenes'] as $i => $img): 
        ?>
        <div class="gallery-thumb <?= ($thumbOffset === 0 && $i === 0) ? 'active' : '' ?>" 
             data-src="/<?= htmlspecialchars($img) ?>"
             onclick="galleryGoTo(<?= $i + $thumbOffset ?>)">
            <img src="/<?= $img ?>" alt="Foto <?= $i+1 ?> de <?= htmlspecialchars($prop['nombre']) ?>" width="120" height="80" loading="lazy" decoding="async">
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Lightbox -->
<div class="lightbox-overlay" id="lightboxOverlay" role="dialog" aria-modal="true" aria-label="Galería de imágenes">
    <button class="lightbox-close" id="lightboxClose" aria-label="Cerrar"><i class="ri-close-line"></i></button>
    <button class="lightbox-arrow lightbox-arrow--prev" id="lbPrev" aria-label="Anterior"><i class="ri-arrow-left-s-line"></i></button>
    <div class="lightbox-img-wrap">
        <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="" class="lightbox-img" id="lightboxImg">
    </div>
    <button class="lightbox-arrow lightbox-arrow--next" id="lbNext" aria-label="Siguiente"><i class="ri-arrow-right-s-line"></i></button>
    <div class="lightbox-footer">
        <div class="lightbox-counter" id="lightboxCounter">1 / <?= count($prop['imagenes']) ?></div>
        <div class="lightbox-thumbs" id="lightboxThumbs">
            <?php foreach ($prop['imagenes'] as $i => $img): ?>
            <div class="lightbox-thumb <?= $i === 0 ? 'active' : '' ?>" onclick="lbGoTo(<?= $i ?>)">
                <img src="/<?= $img ?>" alt="Foto <?= $i+1 ?>" width="80" height="60" loading="lazy" decoding="async">
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="detail-header l-container">
    <div class="detail-header__left">
        <h1 class="detail-nombre"><?= htmlspecialchars($prop['nombre']) ?></h1>
        <p class="detail-ubicacion"><i class="flaticon-location-pin"></i> <?= htmlspecialchars($prop['ubicacion']) ?></p>
    </div>
    <div class="detail-header__right">
        <?php if ($prop['estado'] !== 'entregado'): ?>
        <span class="badge-estado badge--<?= $prop['estado'] ?>">
            <?php
            echo match($prop['estado']) {
                'en-construccion' => '🔧 En construcción',
                'preventa'        => '📐 En preventa (Planos)',
                default           => 'En venta',
            };
            ?>
        </span>
        <?php endif; ?>
        <?php if (!empty($prop['entrega'])): ?>
        <p class="entrega-label"><i class="ri-calendar-check-line"></i> Entrega estimada: <strong><?= htmlspecialchars($prop['entrega']) ?></strong></p>
        <?php endif; ?>
    </div>
</div>

<section class="detail-layout l-container">
    <div class="detail-main">
        <div class="detail-stats">
            <div class="stat-box">
                <i class="ri-hotel-bed-line"></i>
                <strong><?= htmlspecialchars((string)($prop['dormitorios_rango'] ?? $prop['dormitorios'])) ?></strong>
                <span>Dormitorios</span>
            </div>
            <div class="stat-box">
                <i class="flaticon-bathtub"></i>
                <strong><?= htmlspecialchars((string)($prop['banos_rango'] ?? $prop['banos'])) ?></strong>
                <span>Baños</span>
            </div>
            <div class="stat-box">
                <i class="ri-layout-2-line"></i>
                <strong><?= $prop['area_min'] ?><?= (!empty($prop['area_max']) && $prop['area_max'] != $prop['area_min']) ? '–' . $prop['area_max'] : '' ?> m²</strong>
                <span>Área</span>
            </div>
            <div class="stat-box">
                <i class="flaticon-save-money"></i>
                <strong><?= htmlspecialchars($prop['moneda'] ?? 'S/') ?> <?= number_format($prop['precio'], 0, '.', ',') ?></strong>
                <span>Precio desde</span>
            </div>
        </div>

        <div class="detail-section">
            <h2>Descripción del proyecto</h2>
            <p><?= nl2br(htmlspecialchars($prop['descripcion_larga'])) ?></p>
        </div>

        <?php if (!empty($prop['tipologias'])): ?>
        <div class="detail-section detail-anchor-target" id="seccion-tipologias">
            <h2>Tipologías y precios referenciales</h2>
            <?php if (!empty($prop['precio_m2_ref'])): ?>
            <p class="detail-tipologias-note">Valor referencial aproximado: <strong><?= htmlspecialchars($prop['precio_m2_ref']) ?></strong></p>
            <?php endif; ?>
            <div class="detail-tipologias-grid">
                <?php foreach ($prop['tipologias'] as $tip): ?>
                <div class="detail-tipologia-card">
                    <span class="detail-tipologia-card__dorms"><?= htmlspecialchars($tip['dorms']) ?></span>
                    <strong class="detail-tipologia-card__area"><?= htmlspecialchars($tip['area']) ?></strong>
                    <span class="detail-tipologia-card__price"><?= htmlspecialchars($tip['precio']) ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="detail-section">
            <h2>Amenidades y características</h2>
            <div class="features-grid">
                <?php foreach ($prop['caracteristicas'] as $feat): ?>
                <div class="feature-item">
                    <i class="ri-check-line"></i>
                    <span><?= htmlspecialchars($feat) ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (!empty($prop['modalidad_pago']) || !empty($prop['parametros_urbanos'])): ?>
        <div class="detail-section detail-anchor-target" id="seccion-pagos">
            <h2>Modalidad de pago y parámetros del proyecto</h2>
            <div class="detail-info-cards">
                <?php if (!empty($prop['modalidad_pago'])): ?>
                <div class="detail-info-card">
                    <h3><i class="ri-bank-card-line"></i> Esquema de desembolsos</h3>
                    <ul>
                        <?php foreach ($prop['modalidad_pago'] as $itemPago): ?>
                        <li><?= htmlspecialchars($itemPago) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
                <?php if (!empty($prop['parametros_urbanos'])): ?>
                <div class="detail-info-card">
                    <h3><i class="ri-building-2-line"></i> Parámetros de construcción</h3>
                    <p><?= htmlspecialchars($prop['parametros_urbanos']) ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($prop['lugares_cercanos'])): ?>
        <div class="detail-section">
            <h2>Puntos de interés cercanos</h2>
            <div class="detail-nearby-grid">
                <?php foreach ($prop['lugares_cercanos'] as $lugar): ?>
                <div class="detail-nearby-item">
                    <i class="ri-map-pin-time-line"></i>
                    <div>
                        <strong><?= htmlspecialchars($lugar['nombre']) ?></strong>
                        <span><?= htmlspecialchars($lugar['tiempo']) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="detail-section detail-anchor-target" id="seccion-ubicacion">
            <div class="detail-map-head">
                <h2>Ubicación</h2>
                <?php if (!empty($prop['maps_url'])): ?>
                <a href="<?= htmlspecialchars($prop['maps_url']) ?>" target="_blank" rel="noopener" class="detail-map-ext">
                    Abrir en Google Maps <i class="ri-external-link-line"></i>
                </a>
                <?php endif; ?>
            </div>
            <p class="detail-map-address">
                <i class="ri-map-pin-2-fill"></i>
                <span><?= htmlspecialchars($prop['direccion_exacta'] ?? $prop['ubicacion']) ?></span>
            </p>
            <div class="map-embed">
                <iframe title="Mapa de ubicación de <?= htmlspecialchars($prop['nombre']) ?>"
                        src="about:blank"
                        data-map-src="https://maps.google.com/maps?q=<?= $prop['lat'] ?>,<?= $prop['lng'] ?>&amp;z=16&amp;output=embed"
                        width="100%" height="320" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>

    <aside class="detail-sidebar">
        <div class="detail-contact-card detail-anchor-target" id="seccion-cotizar">
            <div class="advisor-info">
                <img src="/img/team_ana.webp" alt="Ana Quispe - Asesora OIP" class="advisor-img" width="56" height="56" loading="lazy" decoding="async">
                <div>
                    <strong>Tu asesora</strong>
                    <p>Ana Quispe &mdash; OIP</p>
                    <a href="tel:+51999653412">999 653 412</a>
                </div>
            </div>
            <?php if (!empty($prop['cuota'])): ?>
            <div class="cuota-highlight">
                <p>Cuota desde</p>
                <strong><?= htmlspecialchars($prop['moneda'] ?? 'S/') ?> <?= number_format($prop['cuota'], 0) ?>/mes</strong>
                <?php if (!empty($prop['separacion'])): ?>
                <small>Separación: <?= htmlspecialchars($prop['moneda'] ?? 'S/') ?> <?= number_format($prop['separacion'], 0) ?></small>
                <?php endif; ?>
            </div>
            <?php elseif (!empty($prop['reserva_destacada'])): ?>
            <div class="cuota-highlight">
                <p><?= htmlspecialchars($prop['reserva_destacada']['etiqueta'] ?? 'Separa en preventa con') ?></p>
                <strong><?= htmlspecialchars($prop['reserva_destacada']['monto']) ?></strong>
                <?php if (!empty($prop['reserva_destacada']['detalle'])): ?>
                <small><?= htmlspecialchars($prop['reserva_destacada']['detalle']) ?></small>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <?php
            $form_titulo   = 'Reservar / Solicitar info';
            $form_proyecto = $prop['nombre'];
            include '../includes/form-contacto.php';
            ?>
        </div>
    </aside>
</section>

<?php if ($is_isolated_preventa && !empty($prop['tipologias'])): ?>
<section class="related-section bg-accent">
    <div class="pd2"></div>
    <div class="l-container">
        <span class="section-eyebrow">Opciones dentro del edificio</span>
        <h2 class="main_title main-color">Elige tu metraje ideal en <?= htmlspecialchars($prop['nombre']) ?></h2>
        <p class="silo-tipologias-lead">Compara las tipologías disponibles en planos y recibe la cotización exacta del departamento que mejor se adapta a ti.</p>
    </div>
    <div class="pd1"></div>
    <div class="silo-tipologias-grid l-container">
        <?php foreach ($prop['tipologias'] as $idxTip => $tip): ?>
        <article class="silo-tipologia-box">
            <div class="silo-tipologia-box__top">
                <span class="silo-tipologia-box__badge">Opción 0<?= $idxTip + 1 ?></span>
                <span class="silo-tipologia-box__stage">En planos</span>
            </div>
            <h3 class="silo-tipologia-box__title"><?= htmlspecialchars($tip['dorms']) ?></h3>
            <p class="silo-tipologia-box__area"><?= htmlspecialchars($tip['area']) ?></p>
            <p class="silo-tipologia-box__price"><?= htmlspecialchars($tip['precio']) ?></p>
            <button type="button"
                    class="silo-tipologia-box__btn"
                    onclick="selectProjectUnit(<?= htmlspecialchars(json_encode($tip['dorms']), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($tip['area']), ENT_QUOTES) ?>)">
                Cotizar este metraje <i class="ri-arrow-right-line" aria-hidden="true"></i>
            </button>
        </article>
        <?php endforeach; ?>
    </div>
    <div class="pd2"></div>
</section>
<script>
function selectProjectUnit(dorms, area) {
    var msgField = document.getElementById('lead-mensaje');
    var nameField = document.getElementById('lead-nombre');
    var formBox = document.getElementById('seccion-cotizar');
    var projName = <?= json_encode($prop['nombre']) ?>;
    var text = 'Hola, deseo recibir planos y precios de la tipología de ' + dorms + ' (' + area + ') en ' + projName + '.';
    if (msgField) {
        msgField.value = text;
    }
    var waBtn = document.querySelector('#seccion-cotizar .btn-whatsapp-form');
    if (waBtn) {
        waBtn.href = 'https://api.whatsapp.com/send?phone=51999653412&text=' + encodeURIComponent(text);
    }
    if (formBox && formBox.scrollIntoView) {
        formBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    if (nameField) {
        setTimeout(function() { nameField.focus({ preventScroll: true }); }, 450);
    }
}
</script>
<?php elseif (!empty($related)): ?>
<section class="related-section bg-accent">
    <div class="pd2"></div>
    <div class="l-container">
        <h2 class="main_title main-color">También te puede interesar</h2>
    </div>
    <div class="pd1"></div>
    <div class="props-grid l-container">
        <?php foreach ($related as $rel_prop): ?>
        <?php $prop = $rel_prop; include '../includes/card-propiedad.php'; ?>
        <?php endforeach; ?>
        <?php $prop = $current_prop; ?>
    </div>
    <div class="pd2"></div>
</section>
<?php endif; ?>

<?php include_once '../footer.php'; ?>

<?php if ($has_360 || $has_tour): ?>
<!-- Pannellum JS (diferido para no bloquear render de la página) -->
<script src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js" defer></script>
<?php endif; ?>

<script>
// Carga diferida del iframe de Google Maps al acercarse al bloque de ubicación (evita ~450 KB JS en carga inicial)
(function() {
    var mapIframe = document.querySelector('iframe[data-map-src]');
    if (!mapIframe) return;
    function loadMap() {
        var realSrc = mapIframe.getAttribute('data-map-src');
        if (realSrc) {
            mapIframe.src = realSrc;
            mapIframe.removeAttribute('data-map-src');
        }
    }
    if ('IntersectionObserver' in window) {
        var mObs = new IntersectionObserver(function(entries, obs) {
            if (entries.some(function(e) { return e.isIntersecting; })) {
                loadMap();
                obs.disconnect();
            }
        }, { rootMargin: '350px 0px' });
        mObs.observe(mapIframe);
    } else {
        window.addEventListener('load', loadMap, { once: true });
    }
})();

var pnlmViewerInstance = null;
var tourViewerInstance = null;
var tourScenesData     = null;

// Pausar auto-rotación cuando el visor sale del viewport (ahorra CPU y batería)
function setupPanoVisibilityObserver() {
    if (!('IntersectionObserver' in window)) return;
    var obs = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            try {
                if (pnlmViewerInstance && typeof pnlmViewerInstance.isLoaded === 'function' && pnlmViewerInstance.isLoaded()) {
                    if (!entry.isIntersecting) {
                        pnlmViewerInstance.stopAutoRotate();
                    } else {
                        pnlmViewerInstance.startAutoRotate(-2);
                    }
                }
                if (tourViewerInstance && typeof tourViewerInstance.isLoaded === 'function' && tourViewerInstance.isLoaded()) {
                    if (!entry.isIntersecting) {
                        tourViewerInstance.stopAutoRotate();
                    } else {
                        tourViewerInstance.startAutoRotate(-1.5);
                    }
                }
            } catch(e) {}
        });
    }, { threshold: 0.15 });

    var wrap = document.getElementById('galleryMainWrap');
    if (wrap) obs.observe(wrap);
}

<?php if ($has_360): ?>
// Inicializar Visor 360° individual (carga diferida inteligente para PageSpeed)
function initPanorama360() {
    if (pnlmViewerInstance || !document.getElementById('panoramaViewer360')) return;
    if (typeof pannellum === 'undefined') {
        setTimeout(initPanorama360, 60);
        return;
    }
    var imageSrc = '<?= htmlspecialchars($current_prop['panorama_360'], ENT_QUOTES) ?>';

    try {
        pnlmViewerInstance = pannellum.viewer('panoramaViewer360', {
            type:          'equirectangular',
            panorama:      imageSrc,
            autoLoad:      true,
            autoRotate:    -2,
            autoRotateInactivityDelay: 3000,
            showControls:  true,
            showFullscreenCtrl: true,
            showZoomCtrl:  true,
            hfov:          100,
            minHfov:       50,
            maxHfov:       120,
            pitch:         0,
            yaw:           0,
            hotSpotDebug:  false,
            strings: {
                loadButtonLabel:   'Cargar panorama 360°',
                loadingLabel:      'Cargando...',
                bylineLabel:       '',
                noPanoramaError:   'No se encontró la imagen panorámica.',
                fileAccessError:   'No se pudo acceder al archivo: %s',
                malformedURLError: 'URL de imagen incorrecta.',
                iOS8WebGLError:    'Panorama no compatible con este dispositivo.',
                genericWebGLError: 'WebGL no disponible en este navegador.',
                textureSizeError:  'Imagen demasiado grande para este dispositivo (%spx).',
                unknownError:      'Error al iniciar el visor 360°.'
            }
        });
        setupPanoVisibilityObserver();
    } catch(e) {
        console.error('Error al iniciar Visor 360°:', e);
    }
}

// Carga en segundo plano estrictamente tras completar LCP/window.load
function schedulePanoramaBoot() {
    if ('requestIdleCallback' in window) {
        requestIdleCallback(function() { initPanorama360(); }, { timeout: 1500 });
    } else {
        setTimeout(initPanorama360, 120);
    }
}
if (document.readyState === 'complete') {
    schedulePanoramaBoot();
} else {
    window.addEventListener('load', schedulePanoramaBoot, { once: true });
}
<?php endif; ?>

<?php if ($has_tour): ?>
// Configuración multi-escena del Tour Virtual 3D (estilo Kuula)
tourScenesData = {
    default: {
        firstScene:        '<?= $prop['tour_virtual']['escenas'][0]['id'] ?>',
        sceneFadeDuration: 900,
        autoLoad:          true,
        autoRotate:        -1.5,
        autoRotateInactivityDelay: 3500,
        showControls:      true,
        showFullscreenCtrl: true,
        showZoomCtrl:      true,
        hfov:              100,
        minHfov:           50,
        maxHfov:           120,
        strings: {
            loadButtonLabel:   'Iniciar Tour Virtual 3D',
            loadingLabel:      'Cargando escena 3D...',
            bylineLabel:       '',
            noPanoramaError:   'No se encontró la escena.',
            fileAccessError:   'No se pudo acceder al archivo: %s',
            malformedURLError: 'URL de escena incorrecta.',
            iOS8WebGLError:    'Tour 3D no compatible con este dispositivo.',
            genericWebGLError: 'WebGL no disponible en este navegador.',
            textureSizeError:  'Imagen demasiado grande (%spx).',
            unknownError:      'Error al iniciar el Tour Virtual.'
        }
    },
    scenes: {
        <?php foreach ($prop['tour_virtual']['escenas'] as $escena): ?>
        '<?= $escena['id'] ?>': {
            type:     'equirectangular',
            title:    '<?= htmlspecialchars($escena['titulo'], ENT_QUOTES) ?>',
            panorama: '<?= htmlspecialchars($escena['imagen'], ENT_QUOTES) ?>',
            pitch:    <?= (float)($escena['pitch'] ?? 0) ?>,
            yaw:      <?= (float)($escena['yaw'] ?? 0) ?>,
            hfov:     <?= (int)($escena['hfov'] ?? 100) ?>,
            hotSpots: <?= json_encode(array_map(function($hs) {
                return [
                    'pitch'       => (float)($hs['pitch'] ?? 0),
                    'yaw'         => (float)($hs['yaw'] ?? 0),
                    'type'        => $hs['type'] ?? 'scene',
                    'sceneId'     => $hs['sceneId'] ?? '',
                    'text'        => $hs['text'] ?? '',
                    'targetYaw'   => (float)($hs['targetYaw'] ?? 0),
                    'targetPitch' => (float)($hs['targetPitch'] ?? 0),
                ];
            }, $escena['hotspots'] ?? [])) ?>
        },
        <?php endforeach; ?>
    }
};

function initTourViewer() {
    if (tourViewerInstance || !document.getElementById('tourViewer3D')) return;
    if (typeof pannellum === 'undefined') {
        setTimeout(initTourViewer, 60);
        return;
    }
    try {
        tourViewerInstance = pannellum.viewer('tourViewer3D', tourScenesData);
        setupPanoVisibilityObserver();

        tourViewerInstance.on('scenechange', function(sceneId) {
            // Sincronizar barra flotante de chips desktop
            document.querySelectorAll('#tourSceneBar .tour-scene-chip').forEach(function(chip) {
                chip.classList.toggle('active', chip.getAttribute('data-scene') === sceneId);
            });
            // Sincronizar elementos del dropdown móvil y etiqueta activa
            document.querySelectorAll('#tourDropdownMenu .tour-dropdown-item').forEach(function(item) {
                var isActive = item.getAttribute('data-scene') === sceneId;
                item.classList.toggle('active', isActive);
                if (isActive) {
                    var currentContainer = document.getElementById('tourDropdownCurrent');
                    if (currentContainer) {
                        currentContainer.innerHTML = '<span class="tour-chip-num">' + item.getAttribute('data-num') + '</span>' +
                                                     '<span class="tour-chip-title">' + item.getAttribute('data-title') + '</span>';
                    }
                }
            });
            // Sincronizar etiqueta del contador
            var sceneInfo = tourScenesData.scenes[sceneId];
            var title = sceneInfo ? sceneInfo.title : 'Tour 360';
            var counter = document.getElementById('galleryCounter');
            if (counter && galleryItems[galleryState.currentIndex] && galleryItems[galleryState.currentIndex].type === 'tour') {
                counter.innerHTML = '<i class="ri-walk-line"></i> Tour 360: ' + title;
            }
        });
    } catch (e) {
        console.error('Error al iniciar Tour Virtual 3D:', e);
    }
}

window.tourGoToScene = function(sceneId) {
    if (tourViewerInstance && typeof tourViewerInstance.loadScene === 'function') {
        tourViewerInstance.loadScene(sceneId);
    }
};

window.toggleTourDropdown = function() {
    var menu = document.getElementById('tourDropdownMenu');
    var trigger = document.getElementById('tourDropdownTrigger');
    if (menu && trigger) {
        var isOpen = menu.classList.toggle('is-open');
        trigger.classList.toggle('is-open', isOpen);
        trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }
};

window.closeTourDropdown = function() {
    var menu = document.getElementById('tourDropdownMenu');
    var trigger = document.getElementById('tourDropdownTrigger');
    if (menu && trigger) {
        menu.classList.remove('is-open');
        trigger.classList.remove('is-open');
        trigger.setAttribute('aria-expanded', 'false');
    }
};

window.selectTourScene = function(sceneId) {
    window.tourGoToScene(sceneId);
    window.closeTourDropdown();
};

document.addEventListener('click', function(e) {
    var dd = document.getElementById('tourScenesDropdown');
    if (dd && !dd.contains(e.target)) {
        window.closeTourDropdown();
    }
});

<?php if (!$has_360 && $has_tour): ?>
if ('requestIdleCallback' in window) {
    requestIdleCallback(function() { initTourViewer(); }, { timeout: 1000 });
} else {
    window.addEventListener('load', function() {
        setTimeout(initTourViewer, 80);
    });
}
<?php endif; ?>
<?php endif; ?>

// ===== Galería de detalle y navegación unificada =====
const has360        = <?= $has_360 ? 'true' : 'false' ?>;
const hasTour       = <?= $has_tour ? 'true' : 'false' ?>;
const galleryImages = <?= json_encode(array_map(fn($img) => '/' . $img, $current_prop['imagenes'])) ?>;
const photoTotal    = galleryImages.length;

// Armar lista de elementos
const galleryItems = [];
if (has360)  galleryItems.push({ type: '360' });
if (hasTour) galleryItems.push({ type: 'tour' });
galleryImages.forEach(function(img, i) {
    galleryItems.push({ type: 'image', src: img, photoIndex: i });
});
const galleryTotal = galleryItems.length;

const galleryState = {
    currentIndex: 0,
    currentPhoto: 0
};

function galleryGoTo(idx) {
    const wrap       = document.getElementById('galleryMainWrap');
    const mainImg    = document.getElementById('galleryMain');
    const viewer360  = document.getElementById('panoramaViewer360');
    const viewerTour = document.getElementById('tourViewer3D');
    const tourBar    = document.getElementById('tourSceneBar');
    const counter    = document.getElementById('galleryCounter');
    const thumbs     = document.querySelectorAll('#galleryThumbs .gallery-thumb:not([hidden])');

    galleryState.currentIndex = (idx + galleryTotal) % galleryTotal;
    const current = galleryState.currentIndex;
    const item    = galleryItems[current];

    thumbs.forEach((t, i) => t.classList.toggle('active', i === current));
    const activeThumb = thumbs[current];
    if (activeThumb && activeThumb.scrollIntoView) {
        activeThumb.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'nearest' });
    }

    const expandBtn = document.getElementById('galleryExpand');

    if (item.type === '360') {
        // Modo Vista 360° individual
        if (wrap) {
            wrap.classList.add('is-360-mode');
            wrap.classList.remove('is-tour-mode', 'is-photo-mode');
        }
        if (mainImg) mainImg.style.display = 'none';
        if (viewerTour) viewerTour.style.display = 'none';
        if (tourBar) tourBar.style.display = 'none';
        if (expandBtn) expandBtn.style.display = 'none';
        if (typeof window.closeTourDropdown === 'function') window.closeTourDropdown();

        if (viewer360) {
            viewer360.style.display = 'block';
            if (typeof initPanorama360 === 'function' && !pnlmViewerInstance) {
                initPanorama360();
            } else if (pnlmViewerInstance && typeof pnlmViewerInstance.resize === 'function') {
                pnlmViewerInstance.resize();
            }
        }
        if (counter) counter.innerHTML = '<i class="ri-compass-3-line"></i> Vista 360°';

    } else if (item.type === 'tour') {
        // Modo Tour Virtual 3D (estilo Kuula)
        if (wrap) {
            wrap.classList.add('is-tour-mode');
            wrap.classList.remove('is-360-mode', 'is-photo-mode');
        }
        if (mainImg) mainImg.style.display = 'none';
        if (viewer360) viewer360.style.display = 'none';
        if (expandBtn) expandBtn.style.display = 'none';

        if (viewerTour) {
            viewerTour.style.display = 'block';
            if (typeof initTourViewer === 'function' && !tourViewerInstance) {
                initTourViewer();
            }
            if (tourViewerInstance && typeof tourViewerInstance.resize === 'function') {
                setTimeout(function() {
                    tourViewerInstance.resize();
                }, 50);
            }
        }
        if (tourBar) tourBar.style.display = 'flex';

        var activeSceneId = tourViewerInstance ? tourViewerInstance.getScene() : (tourScenesData ? tourScenesData.default.firstScene : '');
        var sceneTitle = (tourScenesData && tourScenesData.scenes[activeSceneId]) ? tourScenesData.scenes[activeSceneId].title : 'Acceso Principal';
        if (counter) counter.innerHTML = '<i class="ri-walk-line"></i> Tour 360: ' + sceneTitle;

    } else if (item.type === 'image') {
        // Modo Fotografía tradicional
        const photoIdx = item.photoIndex;
        galleryState.currentPhoto = photoIdx;
        const targetSrc = galleryImages[photoIdx];

        if (wrap) {
            wrap.classList.add('is-photo-mode');
            wrap.classList.remove('is-360-mode', 'is-tour-mode');
        }
        if (viewer360) viewer360.style.display = 'none';
        if (viewerTour) viewerTour.style.display = 'none';
        if (tourBar) tourBar.style.display = 'none';
        if (expandBtn) expandBtn.style.display = 'flex';
        if (typeof window.closeTourDropdown === 'function') window.closeTourDropdown();

        if (counter) counter.textContent = (photoIdx + 1) + ' / ' + photoTotal;

        if (mainImg) {
            mainImg.style.display = 'block';
            mainImg.classList.add('gallery-fade');
            const preloader = new Image();
            preloader.src = targetSrc;

            setTimeout(() => {
                if (galleryImages[galleryState.currentPhoto] === targetSrc) {
                    mainImg.src = targetSrc;
                    const fadeIn = () => {
                        requestAnimationFrame(() => {
                            setTimeout(() => {
                                mainImg.classList.remove('gallery-fade');
                            }, 20);
                        });
                    };
                    if (preloader.complete) {
                        fadeIn();
                    } else {
                        preloader.onload = fadeIn;
                        preloader.onerror = fadeIn;
                    }
                }
            }, 180);
        }
    }
}

function galleryNav(dir) {
    galleryGoTo(galleryState.currentIndex + dir);
}

// ===== Lightbox =====
function openLightbox(idx) {
    idx = (idx !== undefined && idx !== null) ? idx : galleryState.currentPhoto;
    const overlay = document.getElementById('lightboxOverlay');
    overlay.classList.add('is-open');
    document.body.style.overflow = 'hidden';
    lbGoTo(idx);
}

function closeLightbox() {
    document.getElementById('lightboxOverlay').classList.remove('is-open');
    document.body.style.overflow = '';
}

function lbGoTo(idx) {
    const lbImg    = document.getElementById('lightboxImg');
    const lbCtr    = document.getElementById('lightboxCounter');
    const lbThumbs = document.querySelectorAll('#lightboxThumbs .lightbox-thumb');
    if (!lbImg) return;

    galleryState.currentPhoto = (idx + photoTotal) % photoTotal;
    const targetSrc = galleryImages[galleryState.currentPhoto];

    if (lbCtr) lbCtr.textContent = (galleryState.currentPhoto + 1) + ' / ' + photoTotal;
    lbThumbs.forEach((t, i) => t.classList.toggle('active', i === galleryState.currentPhoto));

    const activeLbThumb = lbThumbs[galleryState.currentPhoto];
    if (activeLbThumb && activeLbThumb.scrollIntoView) {
        activeLbThumb.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'nearest' });
    }

    lbImg.classList.add('lb-fade');
    const preloader = new Image();
    preloader.src = targetSrc;

    setTimeout(() => {
        if (galleryImages[galleryState.currentPhoto] === targetSrc) {
            lbImg.src = targetSrc;
            lbImg.alt = 'Imagen ' + (galleryState.currentPhoto + 1);
            const fadeIn = () => {
                requestAnimationFrame(() => {
                    setTimeout(() => {
                        lbImg.classList.remove('lb-fade');
                    }, 20);
                });
            };
            if (preloader.complete) {
                fadeIn();
            } else {
                preloader.onload = fadeIn;
                preloader.onerror = fadeIn;
            }
        }
    }, 180);
}

// Eventos lightbox
document.getElementById('lightboxClose').addEventListener('click', closeLightbox);
document.getElementById('lbPrev').addEventListener('click', () => lbGoTo(galleryState.currentPhoto - 1));
document.getElementById('lbNext').addEventListener('click', () => lbGoTo(galleryState.currentPhoto + 1));

// Click en overlay para cerrar
document.getElementById('lightboxOverlay').addEventListener('click', function(e) {
    if (e.target === this) closeLightbox();
});

// Teclado
document.addEventListener('keydown', function(e) {
    const overlay = document.getElementById('lightboxOverlay');
    if (!overlay.classList.contains('is-open')) return;
    if (e.key === 'Escape')     closeLightbox();
    if (e.key === 'ArrowLeft')  lbGoTo(galleryState.currentPhoto - 1);
    if (e.key === 'ArrowRight') lbGoTo(galleryState.currentPhoto + 1);
});

// Touch / swipe en lightbox
(function() {
    let startX = 0;
    const overlay = document.getElementById('lightboxOverlay');
    overlay.addEventListener('touchstart', e => { startX = e.touches[0].clientX; }, { passive: true });
    overlay.addEventListener('touchend', e => {
        const dx = e.changedTouches[0].clientX - startX;
        if (Math.abs(dx) > 50) lbGoTo(galleryState.currentPhoto + (dx < 0 ? 1 : -1));
    });
})();

// Touch / swipe en galería principal (no interceptar cuando se arrastra la vista 360° o Tour 3D)
(function() {
    let startX = 0;
    const main = document.querySelector('.gallery-main');
    if (!main) return;
    main.addEventListener('touchstart', e => {
        if (e.target.closest('#panoramaViewer360') || 
            e.target.closest('#tourViewer3D') || 
            (galleryItems[galleryState.currentIndex] && (galleryItems[galleryState.currentIndex].type === '360' || galleryItems[galleryState.currentIndex].type === 'tour'))) {
            return;
        }
        startX = e.touches[0].clientX;
    }, { passive: true });
    main.addEventListener('touchend', e => {
        if (e.target.closest('#panoramaViewer360') || 
            e.target.closest('#tourViewer3D') || 
            (galleryItems[galleryState.currentIndex] && (galleryItems[galleryState.currentIndex].type === '360' || galleryItems[galleryState.currentIndex].type === 'tour'))) {
            return;
        }
        const dx = e.changedTouches[0].clientX - startX;
        if (Math.abs(dx) > 50) galleryNav(dx < 0 ? 1 : -1);
    });
})();

// Reveal cards
document.querySelectorAll('.reveal-card').forEach(el => {
    new IntersectionObserver(([e]) => {
        if (e.isIntersecting) el.classList.add('is-visible');
    }, { threshold: 0.1 }).observe(el);
});
</script>
</body>
</html>
