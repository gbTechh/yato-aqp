<!-- =========================================
     YATO 111-C8 — PRECISION MOTION
     VERSIÓN ORDENADA — CONTROLES Y VISIBILIDAD
========================================= -->

<section class="yato111-section">
    <div class="yato111-container">

        <!-- VIDEO Y CONTENIDO -->

        <div class="yato111-layout">

            <div class="yato111-media">

                <div class="yato111-video-box">

                    <video
                        class="yato111-video"
                        muted
                        playsinline
                        loop
                        preload="metadata"
                        aria-label="Niveladora láser YATO en funcionamiento"
                    >
                        <source
                            src="https://gwkw08ggko848wokk4sc084g.46.225.80.24.sslip.io/wp-content/uploads/2025/08/video.mp4"
                            type="video/mp4"
                        >
                    </video>

                    <div class="yato111-controls">
                        <button type="button" class="yato111-play" aria-label="Reproducir video"></button>
                        <div class="yato111-volume-pill">
                            <button type="button" class="yato111-volume" aria-label="Activar sonido"></button>
                            <div class="yato111-volume-details">
                            <input type="range" class="yato111-volume-slider"
                                   min="0" max="100" step="1" value="0" aria-label="Regular volumen">
                            <span class="yato111-volume-percent" aria-hidden="true">0%</span>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="yato111-caption">

                    <span class="yato111-caption-text">
                        NIVELADORA LÁSER · YATO
                    </span>

                    <span class="yato111-time">
                        00:00 / 01:00
                    </span>

                </div>

            </div>

            <!-- CONTENIDO DERECHO -->

            <div class="yato111-copy">

                <div class="yato111-number">01</div>

                <div class="yato111-label">
                    EL ORIGEN
                </div>

                <h2 class="yato111-title">
                    La evolución comienza
                    <span class="yato111-green">en el campo.</span>
                </h2>

                <p class="yato111-description">
                    Desarrollamos soluciones que responden
                    a las verdaderas necesidades de la agricultura.
                </p>

                <div class="yato111-accent"></div>

            </div>

        </div>

        <!-- CAPÍTULOS INFERIORES -->

        <div class="yato111-chapters">

            <button
                type="button"
                class="yato111-chapter is-active"
                data-chapter="0"
                aria-current="true"
            >

                <span class="yato111-track">
                    <span class="yato111-progress"></span>
                </span>

                <span class="yato111-chapter-body">

                    <span class="yato111-index">01</span>

                    <span class="yato111-chapter-copy">
                        <span class="yato111-name">El terreno</span>
                        <span class="yato111-sub">El desafío</span>
                    </span>

                </span>

            </button>

            <button
                type="button"
                class="yato111-chapter"
                data-chapter="1"
            >

                <span class="yato111-track">
                    <span class="yato111-progress"></span>
                </span>

                <span class="yato111-chapter-body">

                    <span class="yato111-index">02</span>

                    <span class="yato111-chapter-copy">
                        <span class="yato111-name">La precisión</span>
                        <span class="yato111-sub">La solución</span>
                    </span>

                </span>

            </button>

            <button
                type="button"
                class="yato111-chapter"
                data-chapter="2"
            >

                <span class="yato111-track">
                    <span class="yato111-progress"></span>
                </span>

                <span class="yato111-chapter-body">

                    <span class="yato111-index">03</span>

                    <span class="yato111-chapter-copy">
                        <span class="yato111-name">El rendimiento</span>
                        <span class="yato111-sub">En acción</span>
                    </span>

                </span>

            </button>

        </div>

    </div>
</section>

<style>

/* =========================================
   01. CONFIGURACIÓN GENERAL
========================================= */

.yato111-section {
    --yato-green: #16803d;
    --yato-dark: #20372a;
    --yato-background: #f3f6f2;
    --yato-muted: #586c5e;

    --yato-duration: 1.2s;
    --yato-ease: cubic-bezier(.16, 1, .3, 1);

    --yato-title-size: 38px;
    --yato-number-size: 64px;
    --yato-description-size: 16px;
    --yato-label-size: 13px;

    --yato-chapter-number: 30px;
    --yato-chapter-title: 15px;
    --yato-chapter-subtitle: 13px;

    width: 100%;
    padding: 45px 20px;
    background: var(--yato-background);
    /* Fondo a todo el ancho sin ampliar el contenido. */
    box-shadow: 0 0 0 100vmax var(--yato-background);
    clip-path: inset(0 -100vmax);

    font-family: Arial, sans-serif !important;
    box-sizing: border-box;
    isolation: isolate;
}

.yato111-section *,
.yato111-section *::before,
.yato111-section *::after {
    box-sizing: border-box;
    font-family: Arial, sans-serif !important;
}

.yato111-section .yato111-container {
    width: 100%;
    max-width: 1280px;
    margin: 0 auto;
}

/* =========================================
   02. DISTRIBUCIÓN VIDEO Y TEXTO
========================================= */

.yato111-section .yato111-layout {
    display: grid;
    grid-template-columns:
        minmax(0, 62fr)
        minmax(0, 38fr);

    align-items: center;
    gap: 35px;
}

.yato111-section .yato111-media {
    min-width: 0;
    width: 100%;
}

/* =========================================
   03. VIDEO
========================================= */

.yato111-section .yato111-video-box {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 9;
    overflow: hidden;

    border-radius: 18px;
    background: #243b2b;

    isolation: isolate;
}

.yato111-section .yato111-video {
    display: block;
    position: relative;

    width: 100% !important;
    height: 100% !important;

    object-fit: contain;
    margin: 0 !important;

    z-index: 0;
}

.yato111-section .yato111-video-box::after {
    content: "";
    position: absolute;
    inset: 0;

    background: linear-gradient(
        to top,
        rgba(16, 43, 30, .45),
        transparent 40%
    );

    pointer-events: none;
    z-index: 1;
}

/* =========================================
   04. INFORMACIÓN DEBAJO DEL VIDEO
========================================= */

.yato111-section .yato111-caption {
    display: flex;
    justify-content: space-between;
    align-items: center;

    gap: 10px;
    margin-top: 6px;

    font-size: 11px !important;
    font-weight: 400 !important;
    line-height: 1.4 !important;
    letter-spacing: .5px !important;

    color: #64786a !important;
}

.yato111-section .yato111-caption-text,
.yato111-section .yato111-time {
    font-size: inherit !important;
    font-weight: inherit !important;
    line-height: inherit !important;
    letter-spacing: inherit !important;
    color: inherit !important;
}

.yato111-section .yato111-time {
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}

/* =========================================
   05. CONTENIDO DERECHO
========================================= */

.yato111-section .yato111-copy {
    min-width: 0;
    padding: 0 0 12px;
}

/* Número grande delineado */

.yato111-section .yato111-number {
    display: block;

    margin: 0 !important;
    padding: 0 !important;

    font-size: var(--yato-number-size) !important;
    font-weight: 800 !important;
    line-height: 1 !important;
    letter-spacing: -2px !important;

    color: transparent !important;

    -webkit-text-fill-color: transparent !important;
    -webkit-text-stroke: 1px var(--yato-green) !important;
}

/* Etiqueta del capítulo */

.yato111-section .yato111-label {
    display: block;

    margin: 6px 0 8px !important;
    padding: 0 !important;

    color: var(--yato-green) !important;

    font-size: var(--yato-label-size) !important;
    font-weight: 400 !important;
    letter-spacing: 2px !important;
    line-height: 1.4 !important;
}

/* Título principal */

.yato111-section .yato111-title {
    display: block;

    margin: 0 !important;
    padding: 0 !important;

    font-family: Arial, sans-serif !important;

    font-size: var(--yato-title-size) !important;
    font-weight: 800 !important;
    line-height: 1.12 !important;
    letter-spacing: -1px !important;

    color: var(--yato-dark) !important;

    text-transform: none !important;
}

/* Descripción */

.yato111-section .yato111-description {
    display: block;

    margin: 10px 0 0 !important;
    padding: 0 !important;

    font-size: var(--yato-description-size) !important;
    line-height: 1.55 !important;
    font-weight: 400 !important;
    letter-spacing: normal !important;

    color: var(--yato-muted) !important;
}

/* Línea verde decorativa */

.yato111-section .yato111-accent {
    display: block;

    width: 40px;
    height: 2px;

    margin-top: 12px;

    background: var(--yato-green);

    transform-origin: left;
}

/* =========================================
   06. CAPÍTULOS INFERIORES
========================================= */

.yato111-section .yato111-chapters {
    display: grid;
    grid-template-columns:
        repeat(3, minmax(0, 1fr));

    gap: 24px;

    margin-top: 5px;
}

.yato111-section .yato111-chapter {
    display: block !important;

    width: 100%;
    min-width: 0;

    margin: 0 !important;
    padding: 0 !important;

    border: 0 !important;
    border-radius: 0 !important;

    background: transparent !important;
    box-shadow: none !important;

    text-align: left !important;
    text-transform: none !important;

    cursor: pointer;
    appearance: none;
}

.yato111-section .yato111-track {
    display: block;

    width: 100%;
    height: 3px;

    overflow: hidden;

    background: #cfddd2;
}

.yato111-section .yato111-progress {
    display: block;

    width: 0;
    height: 100%;

    background: var(--yato-green);

    transition: width .12s linear;
}

.yato111-section .yato111-chapter-body {
    display: flex !important;
    align-items: center;

    gap: 12px;
    padding-top: 8px;
}

.yato111-section .yato111-chapter-copy {
    display: block;
    min-width: 0;
}

.yato111-section .yato111-index {
    display: block;

    flex-shrink: 0;

    font-size: var(--yato-chapter-number) !important;
    font-weight: 800 !important;
    line-height: 1.15 !important;

    color: #a3b6a7 !important;

    transition: color .6s ease;
}

.yato111-section .yato111-name {
    display: block;

    font-size: var(--yato-chapter-title) !important;
    font-weight: 600 !important;
    line-height: 1.3 !important;

    color: #74877a !important;

    transition: color .6s ease;
}

.yato111-section .yato111-sub {
    display: block;

    margin-top: 3px;

    font-size: var(--yato-chapter-subtitle) !important;
    font-weight: 400 !important;
    line-height: 1.3 !important;

    color: #85988a !important;
}

/* Capítulo activo */

.yato111-section
.yato111-chapter.is-active
.yato111-index,

.yato111-section
.yato111-chapter.is-active
.yato111-name,

.yato111-section
.yato111-chapter:hover
.yato111-name {
    color: var(--yato-green) !important;
}

/* =========================================
   07. CONTROLES — CÁPSULA ÚNICA
========================================= */
.yato111-section .yato111-controls {
    --control-size: 38px;
    --control-icon: 18px;
    --volume-extra: 140px;
    position: absolute;
    bottom: 12px;
    right: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
    z-index: 10;
}

.yato111-section .yato111-controls button {
    display: flex !important;
    align-items: center;
    justify-content: center;
    flex: 0 0 var(--control-size);
    width: var(--control-size) !important;
    height: var(--control-size) !important;
    min-width: 0 !important;
    min-height: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 1px solid rgba(255,255,255,.35) !important;
    border-radius: 50% !important;
    background: rgba(0,0,0,.35) !important;
    color: #fff !important;
    box-shadow: none !important;
    transform: none !important;
    cursor: pointer;
}

.yato111-section .yato111-controls .yato111-play,
.yato111-section .yato111-volume-pill {
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}

.yato111-section .yato111-volume-pill {
    display: flex;
    align-items: center;
    flex: 0 0 auto;
    width: var(--control-size);
    height: var(--control-size);
    overflow: hidden;
    border-radius: 999px;
    background: rgba(0,0,0,.35);
    box-shadow: inset 0 0 0 1px rgba(255,255,255,.35);
    transition: width .3s ease;
}

.yato111-section .yato111-volume-pill .yato111-volume {
    border: 0 !important;
    background: transparent !important;
    border-radius: 0 !important;
}

.yato111-section .yato111-volume-details {
    display: flex;
    align-items: center;
    gap: 8px;
    flex: 0 0 var(--volume-extra);
    padding: 0 10px 0 0;
    opacity: 0;
    visibility: hidden;
    transition: opacity .2s ease, visibility .2s ease;
}

.yato111-section .yato111-volume-pill.is-open,
.yato111-section .yato111-volume-pill:focus-within {
    width: calc(var(--control-size) + var(--volume-extra));
}
.yato111-section .yato111-volume-pill.is-open .yato111-volume-details,
.yato111-section .yato111-volume-pill:focus-within .yato111-volume-details {
    opacity: 1;
    visibility: visible;
}
@media (hover: hover) and (pointer: fine) {
    .yato111-section .yato111-volume-pill:hover {
        width: calc(var(--control-size) + var(--volume-extra));
    }
    .yato111-section .yato111-volume-pill:hover .yato111-volume-details {
        opacity: 1;
        visibility: visible;
    }
}

.yato111-section .yato111-volume-slider {
    appearance: none !important;
    -webkit-appearance: none !important;
    display: block !important;
    flex: 1 1 0;
    min-width: 0 !important;
    width: 100% !important;
    height: 12px !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
    border-radius: 999px !important;
    background: linear-gradient(to right, rgba(255,255,255,.45) var(--volume-fill, 0%), rgba(255,255,255,.12) var(--volume-fill, 0%)) !important;
    box-shadow: none !important;
    cursor: pointer;
}
.yato111-section .yato111-volume-slider::-webkit-slider-runnable-track {
    height: 12px;
    background: transparent;
    border: 0;
}
.yato111-section .yato111-volume-slider::-webkit-slider-thumb {
    appearance: none;
    -webkit-appearance: none;
    width: 14px;
    height: 14px;
    margin-top: -1px;
    border: 0;
    border-radius: 50%;
    background: #fff;
}
.yato111-section .yato111-volume-slider::-moz-range-track {
    height: 12px;
    background: transparent;
    border: 0;
}
.yato111-section .yato111-volume-slider::-moz-range-thumb {
    width: 14px;
    height: 14px;
    border: 0;
    border-radius: 50%;
    background: #fff;
}
.yato111-section .yato111-volume-percent {
    display: block !important;
    flex: 0 0 34px;
    margin: 0 !important;
    padding: 0 !important;
    background: transparent !important;
    color: #fff !important;
    font-size: 11px !important;
    font-weight: 400 !important;
    line-height: 1 !important;
    text-align: right;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}
.yato111-section .yato111-controls svg {
    display: block;
    width: var(--control-icon) !important;
    height: var(--control-icon) !important;
    pointer-events: none;
}
.yato111-section .yato111-chapter:focus-visible,
.yato111-section .yato111-controls button:focus-visible,
.yato111-section .yato111-volume-slider:focus-visible {
    outline: 2px solid #35b762;
    outline-offset: -2px;
}
@media (max-width: 767px) {
    .yato111-section .yato111-controls {
        --control-size: 30px;
        --control-icon: 15px;
        --volume-extra: 112px;
        bottom: 8px;
        right: 8px;
        gap: 6px;
    }
    .yato111-section .yato111-volume-percent {
        font-size: 10px !important;
        flex-basis: 30px;
    }
}

/* =========================================
   08. ANIMACIÓN FLUIDA POR PALABRAS

   Protección frente a estilos globales
   de WordPress y Tailwind.
========================================= */

.yato111-section .yato111-word,
.yato111-section .yato111-word-inner {
    font-family: inherit !important;
    font-size: inherit !important;
    font-weight: inherit !important;
    font-style: inherit !important;

    line-height: inherit !important;
    letter-spacing: inherit !important;

    color: inherit !important;

    -webkit-text-fill-color: inherit !important;
    -webkit-text-stroke: inherit !important;

    text-transform: inherit !important;
    text-decoration: none !important;

    margin: 0 !important;
}

.yato111-section .yato111-word {
    display: inline-block !important;

    overflow: hidden;

    vertical-align: bottom !important;

    padding: 0 0 1px !important;

    white-space: nowrap;
}

.yato111-section .yato111-word-inner {
    display: inline-block !important;

    padding: 0 !important;

    vertical-align: baseline !important;
}

/* Evitar que se recorte el número delineado */

.yato111-section
.yato111-number
.yato111-word {
    padding: 2px 2px 3px !important;
}

/* Evitar que se recorten las letras del título */

.yato111-section
.yato111-title
.yato111-word {
    padding-bottom: 2px !important;
}

/* Mantener el verde del título animado */

.yato111-section
.yato111-title
.yato111-green {
    color: var(--yato-green) !important;

    -webkit-text-fill-color:
        var(--yato-green) !important;
}

/* Animación aprobada: opción A */

.yato111-section
.yato111-word-inner.is-animating {
    animation:
        yato111-word-reveal
        var(--yato-duration)
        var(--yato-ease)
        both;

    animation-delay: var(--word-delay, 0ms);
}

.yato111-section
.yato111-accent.is-animating {
    animation:
        yato111-line-reveal
        1.32s
        var(--yato-ease)
        800ms
        both;
}

@keyframes yato111-word-reveal {
    from {
        transform: translateY(108%);
        opacity: .1;
    }

    to {
        transform: translateY(0);
        opacity: 1;
    }
}

@keyframes yato111-line-reveal {
    from {
        transform: scaleX(0);
    }

    to {
        transform: scaleX(1);
    }
}

/* =========================================
   09. TABLET
========================================= */

@media (max-width: 1023px) {
    .yato111-section {
        --yato-title-size: 32px;
        --yato-number-size: 56px;
        --yato-description-size: 14px;

        --yato-chapter-number: 26px;
        --yato-chapter-title: 13px;
        --yato-chapter-subtitle: 11px;
    }

    .yato111-section .yato111-layout {
        gap: 22px;
    }

    .yato111-section .yato111-chapters {
        gap: 16px;
    }
}

/* =========================================
   10. CELULAR
========================================= */

@media (max-width: 767px) {
    .yato111-section {
        --yato-title-size: 30px;
        --yato-number-size: 48px;
        --yato-description-size: 14px;
        --yato-label-size: 11px;

        --yato-chapter-number: 20px;
        --yato-chapter-title: 11px;
        --yato-chapter-subtitle: 10px;

        padding: 28px 15px;
    }

    .yato111-section .yato111-layout {
        grid-template-columns: 1fr;

        gap: 16px;
    }

    .yato111-section .yato111-copy {
        padding: 0 0 8px;
    }

    .yato111-section .yato111-chapters {
        gap: 10px;
        margin-top: 5px;
    }

    .yato111-section .yato111-chapter-body {
        gap: 5px;

        align-items: flex-start;
    }

    .yato111-section .yato111-caption {
        font-size: 9px !important;
    }
}

/* =========================================
   11. ACCESIBILIDAD
========================================= */

@media (prefers-reduced-motion: reduce) {
    .yato111-section *,
    .yato111-section *::before,
    .yato111-section *::after {
        animation: none !important;
        transition: none !important;
    }
}

</style>

<script>
(function () {
    'use strict';

    function initializePrecisionMotion() {
        document.querySelectorAll(
            '.yato111-section'
        ).forEach(root => {
            if (root.dataset.initialized === 'true') {
                return;
            }

            root.dataset.initialized = 'true';

            /* =================================
               01. ELEMENTOS
            ================================= */

            const video =
                root.querySelector('.yato111-video');

            const number =
                root.querySelector('.yato111-number');

            const label =
                root.querySelector('.yato111-label');

            const title =
                root.querySelector('.yato111-title');

            const description =
                root.querySelector('.yato111-description');

            const accent =
                root.querySelector('.yato111-accent');

            const time =
                root.querySelector('.yato111-time');

            const caption =
                root.querySelector('.yato111-caption-text');

            const playButton =
                root.querySelector('.yato111-play');

            const volumeButton =
                root.querySelector('.yato111-volume');

            const volumeSlider = root.querySelector('.yato111-volume-slider');
            const volumePercent = root.querySelector('.yato111-volume-percent');
            let lastVolume = 0.4;

            const chapters = Array.from(
                root.querySelectorAll('.yato111-chapter')
            );

            if (!video || !playButton || !volumeButton || !volumeSlider || !volumePercent || chapters.length !== 3) {
                return;
            }

            function updatePlayIcon() {
                playButton.innerHTML = video.paused

                    ? `<svg viewBox="0 0 24 24" fill="currentColor">
                           <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"/><path d="M10 8v8l6-4z"/>
                       </svg>`

                    : `<svg viewBox="0 0 24 24" fill="currentColor">
                           <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"/><rect x="9" y="8" width="2" height="8" rx="1"/>
                           <rect x="13" y="8" width="2" height="8" rx="1"/>
                       </svg>`;

                playButton.setAttribute(
                    'aria-label',
                    video.paused ? 'Reproducir video' : 'Pausar video'
                );
            }

            function updateVolumeIcon() {
                const muted = video.muted || video.volume === 0;

                volumeButton.innerHTML = `

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M11 5L6 9H3v6h3l5 4z"/>

                        ${muted

                            ? '<path d="M16 9l6 6M22 9l-6 6"/>'

                            : '<path d="M15 9a4 4 0 010 6M18 5a9 9 0 010 14"/>'
                        }

                    </svg>`;

                volumeButton.setAttribute(
                    'aria-label',
                    muted ? 'Activar sonido' : 'Silenciar video'
                );
            }

            function syncVolumeSlider() {
                const level = video.muted ? 0 : Math.round(video.volume * 100);
                volumeSlider.value = level;
                volumePercent.textContent = `${level}%`;
                volumeSlider.style.setProperty('--volume-fill', `${level}%`);
                if (level > 0) lastVolume = video.volume;
                updateVolumeIcon();
            }

            const volumePill = root.querySelector('.yato111-volume-pill');

            volumeButton.addEventListener('click', () => {
                const isTouch = window.matchMedia('(hover: none), (pointer: coarse)').matches;
                if (isTouch && !volumePill.classList.contains('is-open')) {
                    volumePill.classList.add('is-open');
                    return;
                }
                if (video.muted || video.volume === 0) {
                    video.volume = lastVolume;
                    video.muted = false;
                } else {
                    lastVolume = video.volume;
                    video.muted = true;
                }
                syncVolumeSlider();
            });

            document.addEventListener('pointerdown', event => {
                if (!volumePill.contains(event.target)) {
                    volumePill.classList.remove('is-open');
                    if (volumePill.contains(document.activeElement)) {
                        document.activeElement.blur();
                    }
                }
            });

            volumePill.addEventListener('pointerleave', event => {
                if (event.pointerType === 'mouse') {
                    volumePill.classList.remove('is-open');
                    if (volumePill.contains(document.activeElement)) {
                        document.activeElement.blur();
                    }
                }
            });

            volumePill.addEventListener('keydown', event => {
                if (event.key === 'Escape') {
                    volumePill.classList.remove('is-open');
                    if (volumePill.contains(document.activeElement)) {
                        document.activeElement.blur();
                    }
                }
            });

            volumeSlider.addEventListener('input', () => {
                const level = Number(volumeSlider.value) / 100;
                if (level > 0) lastVolume = level;
                video.volume = level;
                video.muted = level === 0;
                syncVolumeSlider();
            });

            video.addEventListener('volumechange', syncVolumeSlider);
            updatePlayIcon();
            syncVolumeSlider();

            const reducedMotion = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches;

            let currentChapter = -1;
            let initialized = false;
            let inView = false;
            let manuallyPaused = reducedMotion;
            let frameId = null;

            /* =================================
               02. CAPÍTULOS DEL VIDEO
            ================================= */

            const scenes = [

                {
                    start: 0,
                    number: '01',
                    label: 'EL ORIGEN',

                    title: 'La evolución comienza',

                    highlight: 'en el campo.',

                    description:
                        'Desarrollamos soluciones que responden a las verdaderas necesidades de la agricultura.'
                },

                {
                    start: 20,
                    number: '02',
                    label: 'LA TECNOLOGÍA',

                    title: 'Precisión que transforma',

                    highlight: 'el terreno.',

                    description:
                        'Aplicamos tecnología para lograr una nivelación más uniforme del terreno.'
                },

                {
                    start: 40,
                    number: '03',
                    label: 'EL RESULTADO',

                    title: 'Ingeniería que impulsa',

                    highlight: 'el campo.',

                    description:
                        'Nuestra maquinaria demuestra su capacidad trabajando en condiciones reales.'
                }

            ];

            /* =================================
               03. ANIMACIÓN POR PALABRAS
            ================================= */

            function animateWords(
                element,
                parts,
                start = 0,
                spacing = 90
            ) {
                if (!element) return;

                const fragment =
                    document.createDocumentFragment();

                let index = 0;

                parts.forEach(part => {
                    const words =
                        part.text.trim().split(/\s+/);

                    words.forEach(word => {
                        const wrapper =
                            document.createElement('span');

                        const inner =
                            document.createElement('span');

                        wrapper.className =
                            'yato111-word';

                        inner.className =
                            'yato111-word-inner';

                        if (part.green) {
                            inner.classList.add(
                                'yato111-green'
                            );
                        }

                        inner.textContent = word;

                        inner.style.setProperty(

                            '--word-delay',

                            `${start + index * spacing}ms`

                        );

                        if (!reducedMotion) {
                            inner.classList.add(
                                'is-animating'
                            );
                        }

                        if (index > 0) {
                            fragment.appendChild(
                                document.createTextNode(' ')
                            );
                        }

                        wrapper.appendChild(inner);
                        fragment.appendChild(wrapper);

                        index++;
                    });
                });

                element.replaceChildren(fragment);
            }

            /* =================================
               04. CAMBIAR CAPÍTULO
            ================================= */

            function renderChapter(
                index,
                first = false
            ) {
                if (
                    currentChapter === index &&
                    !first
                ) {
                    return;
                }

                currentChapter = index;

                const scene = scenes[index];

                /* Número delineado */

                animateWords(number, [

                    { text: scene.number }

                ], 0);

                /* Etiqueta */

                animateWords(label, [

                    { text: scene.label }

                ], 120);

                /* Título */

                animateWords(title, [

                    {
                        text: scene.title
                    },

                    {
                        text: scene.highlight,
                        green: true
                    }

                ], 240);

                /* Descripción */

                animateWords(description, [

                    { text: scene.description }

                ], 550, 58.5);

                /* Texto debajo del video */

                animateWords(caption, [

                    { text: 'NIVELADORA LÁSER · YATO' }

                ], 300);

                /* Línea decorativa */

                accent.classList.remove(
                    'is-animating'
                );

                void accent.offsetWidth;

                if (!reducedMotion) {
                    accent.classList.add(
                        'is-animating'
                    );
                }

                /* Capítulos inferiores */

                chapters.forEach((chapter, i) => {
                    chapter.classList.toggle(

                        'is-active',
                        i === index

                    );

                    if (i === index) {
                        chapter.setAttribute(
                            'aria-current',
                            'true'
                        );
                    } else {
                        chapter.removeAttribute(
                            'aria-current'
                        );
                    }

                });
            }

            /* =================================
               05. FORMATO DEL TIEMPO
            ================================= */

            function formatTime(seconds) {
                if (!Number.isFinite(seconds)) {
                    return '00:00';
                }

                const minutes =
                    Math.floor(seconds / 60);

                const remaining =
                    Math.floor(seconds % 60);

                return (

                    String(minutes).padStart(2, '0') +

                    ':' +

                    String(remaining).padStart(2, '0')

                );
            }

            /* =================================
               06. SINCRONIZACIÓN REAL
            ================================= */

            function getChapter(position) {
                let index = 0;

                scenes.forEach((scene, i) => {
                    if (position >= scene.start) {
                        index = i;
                    }
                });

                return index;
            }

            function synchronize() {
                const duration = video.duration;
                const position = video.currentTime;

                if (
                    !Number.isFinite(duration) ||
                    duration <= 0
                ) {
                    return;
                }

                const index = getChapter(position);

                if (
                    initialized &&
                    index !== currentChapter
                ) {
                    renderChapter(index);
                }

                chapters.forEach((chapter, i) => {
                    const start = scenes[i].start;

                    const end =
                        i < scenes.length - 1

                        ? Math.min(
                            scenes[i + 1].start,
                            duration
                        )

                        : duration;

                    const length =
                        Math.max(.001, end - start);

                    const progress = Math.max(

                        0,

                        Math.min(
                            1,
                            (position - start) / length
                        )

                    );

                    const progressBar =
                        chapter.querySelector(
                            '.yato111-progress'
                        );

                    progressBar.style.width =
                        `${progress * 100}%`;
                });

                const formattedTime =

                    formatTime(position) +

                    ' / ' +

                    formatTime(duration);

                if (time.textContent !== formattedTime) {
                    time.textContent = formattedTime;
                }
            }

            /* =================================
               07. ACTUALIZACIÓN DEL PROGRESO
            ================================= */

            function updateFrame() {
                synchronize();

                if (!video.paused && !video.ended) {
                    frameId =
                        requestAnimationFrame(updateFrame);
                } else {
                    frameId = null;
                }
            }

            function startUpdates() {
                if (frameId === null) {
                    frameId =
                        requestAnimationFrame(updateFrame);
                }
            }

            function stopUpdates() {
                if (frameId !== null) {
                    cancelAnimationFrame(frameId);

                    frameId = null;
                }
            }

            /* =================================
               08. REPRODUCCIÓN Y PAUSA
            ================================= */

            function playVideo() {
                if (
                    !inView ||
                    manuallyPaused ||
                    document.hidden
                ) {
                    return;
                }

                const promise = video.play();

                if (promise) {
                    promise.catch(() => {
                        updatePlayIcon();
                    });
                }
            }

            video.addEventListener('play', () => {
                updatePlayIcon();

                startUpdates();
            });

            video.addEventListener('pause', () => {
                updatePlayIcon();

                stopUpdates();

                synchronize();
            });

            video.addEventListener(
                'loadedmetadata',
                synchronize
            );

            video.addEventListener(
                'seeked',
                synchronize
            );

            video.addEventListener(
                'timeupdate',
                synchronize
            );

            video.addEventListener('error', () => {
                stopUpdates();

                playButton.disabled = true;
                playButton.setAttribute('aria-label', 'Video no disponible');
                playButton.title = 'Video no disponible';
            });

            playButton.addEventListener('click', () => {
                if (video.paused) {
                    manuallyPaused = false;

                    if (!initialized) {
                        initialized = true;

                        renderChapter(
                            getChapter(video.currentTime),
                            true
                        );
                    }

                    const promise = video.play();

                    if (promise) {
                        promise.catch(() => {
                            updatePlayIcon();
                        });
                    }
                } else {
                    manuallyPaused = true;

                    video.pause();
                }
            });

            /* =================================
               09. NAVEGACIÓN POR CAPÍTULOS
            ================================= */

            chapters.forEach((chapter, index) => {
                chapter.addEventListener('click', () => {
                    if (
                        !Number.isFinite(video.duration) ||
                        video.duration <= 0
                    ) {
                        return;
                    }

                    video.currentTime = Math.min(

                        scenes[index].start,

                        Math.max(
                            0,
                            video.duration - .1
                        )

                    );

                    const first = !initialized;

                    initialized = true;

                    renderChapter(

                        getChapter(video.currentTime),

                        first

                    );

                    synchronize();
                });
            });

            /* =================================
               10. REPRODUCIR AL SER VISIBLE
            ================================= */

            if ('IntersectionObserver' in window) {
                const observer =
                    new IntersectionObserver(entries => {
                        entries.forEach(entry => {
                            inView =
                                entry.isIntersecting &&
                                entry.intersectionRatio >= .5;

                            if (inView) {
                                if (!initialized) {
                                    initialized = true;

                                    renderChapter(

                                        getChapter(
                                            video.currentTime
                                        ),

                                        true

                                    );
                                }

                                playVideo();
                            } else {
                                video.pause();
                            }
                        });
                    }, {
                        threshold: [0, .5]
                    });

                observer.observe(video);
            } else {
                // En navegadores sin IntersectionObserver, usar reproducción manual.
                inView = false;
            }

            /* =================================
               11. PAUSAR AL CAMBIAR DE PESTAÑA
            ================================= */

            document.addEventListener(
                'visibilitychange',
                () => {
                    if (document.hidden) {
                        video.pause();
                    } else {
                        playVideo();
                    }
                }
            );

            synchronize();
        });
    }

    /* INICIALIZACIÓN */

    if (document.readyState === 'loading') {
        document.addEventListener(

            'DOMContentLoaded',

            initializePrecisionMotion

        );
    } else {
        initializePrecisionMotion();
    }
})();
</script>