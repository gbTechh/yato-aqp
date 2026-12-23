<?php
/**
 * Modal para ver en grande las fotos de las cards de repuestos, con zoom.
 * Se incluye una sola vez por página. La lógica está en assets/js/repuestos-cards.js
 */
$btn = 'w-10 h-10 flex items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20 transition-colors';
?>
<dialog id="repuesto-lightbox" class="repuesto-lightbox" aria-label="Imagen ampliada" tabindex="-1">
    <div class="rl-stage">
        <img class="rl-img" src="" alt="" draggable="false">
    </div>

    <!-- Barra superior -->
    <div class="rl-top">
        <div class="min-w-0">
            <p class="rl-title text-white font-semibold text-sm sm:text-base truncate"></p>
            <p class="rl-counter text-white/60 text-xs font-mono"></p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="button" class="rl-zoom-out <?php echo $btn; ?>" aria-label="Alejar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M5 12h14" /></svg>
            </button>
            <span class="rl-zoom-level text-white/80 text-xs font-mono w-12 text-center">100%</span>
            <button type="button" class="rl-zoom-in <?php echo $btn; ?>" aria-label="Acercar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M12 5v14M5 12h14" /></svg>
            </button>
            <button type="button" class="rl-close <?php echo $btn; ?> ml-2" aria-label="Cerrar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M6 6l12 12M18 6L6 18" /></svg>
            </button>
        </div>
    </div>

    <!-- Navegación entre fotos -->
    <button type="button" class="rl-prev rl-nav <?php echo $btn; ?>" aria-label="Foto anterior">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" /></svg>
    </button>
    <button type="button" class="rl-next rl-nav <?php echo $btn; ?>" aria-label="Foto siguiente">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" /></svg>
    </button>

    <p class="rl-hint">Rueda del mouse o pellizca para hacer zoom · Doble clic para acercar · Arrastra para moverte</p>
</dialog>

<style>
    .repuesto-lightbox {
        position: fixed;
        inset: 0;
        width: 100vw;
        height: 100dvh;
        max-width: none;
        max-height: none;
        margin: 0;
        padding: 0;
        border: 0;
        background: rgba(10, 14, 12, 0.97);
        outline: none;
        overflow: hidden;
        color: #fff;
    }

    .repuesto-lightbox::backdrop {
        background: transparent;
    }

    .repuesto-lightbox[open] {
        animation: rl-fade .2s ease-out;
    }

    @keyframes rl-fade {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .rl-stage {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        touch-action: none;
        cursor: zoom-in;
    }

    .rl-stage.is-zoomed {
        cursor: grab;
    }

    .rl-stage.is-panning {
        cursor: grabbing;
    }

    .rl-img {
        max-width: 92vw;
        max-height: 82dvh;
        object-fit: contain;
        user-select: none;
        transform-origin: 0 0;
        will-change: transform;
        transition: transform .2s ease-out;
        background: #fff;
        border-radius: 12px;
    }

    .rl-stage.is-panning .rl-img,
    .rl-stage.no-anim .rl-img {
        transition: none;
    }

    .rl-top {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 14px 18px;
        background: linear-gradient(to bottom, rgba(0, 0, 0, .55), transparent);
        z-index: 2;
    }

    .rl-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 2;
    }

    .rl-prev { left: 16px; }
    .rl-next { right: 16px; }

    .rl-hint {
        position: absolute;
        left: 50%;
        bottom: 16px;
        transform: translateX(-50%);
        font-size: 12px;
        color: rgba(255, 255, 255, .55);
        white-space: nowrap;
        pointer-events: none;
        z-index: 2;
    }

    @media (max-width: 640px) {
        .rl-hint { display: none; }
        .rl-nav { top: auto; bottom: 18px; transform: none; }
    }
</style>
