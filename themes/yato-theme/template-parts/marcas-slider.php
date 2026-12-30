
<?php $marcas = get_field('marcas'); ?>

<?php if (!empty($marcas)): ?>

<style>
.scroll-container-marcas {
    width: 100%;
    overflow: hidden;
    position: relative;
    cursor: grab;
    touch-action: pan-y;
    user-select: none;
}

.scroll-container-marcas.is-dragging {
    cursor: grabbing;
}

.flex-container-marcas {
    display: flex;
    flex-wrap: nowrap;
    width: max-content;
    gap: 16px;
    will-change: transform;
}

.flex-item-marcas {
    flex: 0 0 200px;
    aspect-ratio: 16/9;
    display: flex;
    justify-content: center;
    align-items: center;
}

.flex-item-marcas img {
    pointer-events: none;
    user-select: none;
    -webkit-user-drag: none;
}

@media (min-width: 985px) {
    .flex-item-marcas {
        flex: 0 0 250px;
    }
}
</style>

<div class="scroll-container-marcas">

    <div class="flex-container-marcas">

        <?php for ($i = 0; $i < 2; $i++): ?>

            <?php foreach ($marcas as $marca): ?>

                <div class="flex-item-marcas p-5 w-full">

                    <div class="relative p-2 rounded-lg flex items-center justify-center flex-col gap-1 w-full h-full">

                        <?php if (!empty($marca['url'])): ?>

                            <img
                                src="<?= esc_url($marca['url']) ?>"
                                alt="<?= esc_attr($marca['alt'] ?? 'Marca') ?>"
                                class="w-full h-full object-contain opacity-95"
                                draggable="false"
                            >

                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endfor; ?>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.scroll-container-marcas')
        .forEach(function (container) {

        const track = container.querySelector(
            '.flex-container-marcas'
        );

        if (!track) return;

        let position = 0;
        let dragging = false;
        let startX = 0;
        let startPosition = 0;
        let pointerId = null;
        let lastTime = 0;
        let frame = 0;
        let width = (track.scrollWidth + 16) / 2;
        let inView = !('IntersectionObserver' in window);
        const motion = window.matchMedia('(prefers-reduced-motion: reduce)');

        function loopWidth() {
            return width;
        }

        function render() {

            const width = loopWidth();

            if (width <= 0) return;

            position = ((position % width) + width) % width;

            track.style.transform =
                'translate3d(' + (-position) + 'px,0,0)';
        }

        function animate(time) {

            frame = 0;
            const delta = lastTime ? Math.min(time - lastTime, 50) : 0;
            lastTime = time;

            if (!dragging && !document.hidden &&
                !motion.matches) {

                position += loopWidth() * delta / 70000;

                render();
            }

            if (inView && !document.hidden && !motion.matches) frame = requestAnimationFrame(animate);
        }

        container.addEventListener('pointerdown', function (e) {

            if (!e.isPrimary || dragging) return;

            if (e.pointerType === 'mouse' && e.button !== 0) return;

            dragging = true;
            pointerId = e.pointerId;
            startX = e.clientX;
            startPosition = position;

            container.classList.add('is-dragging');
            container.setPointerCapture(e.pointerId);
        });

        container.addEventListener('pointermove', function (e) {

            if (!dragging || e.pointerId !== pointerId) return;

            position = startPosition - (e.clientX - startX);

            render();
        });

        function stopDrag(e) {

            if (e.pointerId !== pointerId) return;

            dragging = false;
            pointerId = null;

            container.classList.remove('is-dragging');
        }

        container.addEventListener('pointerup', stopDrag);
        container.addEventListener('pointercancel', stopDrag);
        container.addEventListener('lostpointercapture', stopDrag);

        function sync() {
            if (frame) cancelAnimationFrame(frame);
            frame = 0;
            lastTime = 0;
            if (inView && !document.hidden && !motion.matches) frame = requestAnimationFrame(animate);
        }
        function resize() {
            const previous = width;
            width = (track.scrollWidth + 16) / 2;
            if (previous > 0) position *= width / previous;
            render();
        }
        window.addEventListener('resize', resize);
        if ('ResizeObserver' in window) new ResizeObserver(resize).observe(track);
        if ('IntersectionObserver' in window) {
            new IntersectionObserver(entries => {
                inView = entries[0].isIntersecting;
                sync();
            }).observe(container);
        }
        document.addEventListener('visibilitychange', sync);
        if (motion.addEventListener) motion.addEventListener('change', sync);
        sync();

    });

});
</script>

<?php endif; ?>
