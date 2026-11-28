document.addEventListener('alpine:init', () => {
    Alpine.store('floorPlanGeometry', {
        rotatePoint({ x, y }, degrees) {
            switch ((degrees + 360) % 360) {
                case 90: return { x: 100 - y, y: x };
                case 180: return { x: 100 - x, y: 100 - y };
                case 270: return { x: y, y: 100 - x };
                default: return { x, y };
            }
        },
    });

    Alpine.data('floorPlanCanvas', (savedRotation = 0) => ({
        rotation: savedRotation,
        savedRotation,
        imageRatio: null,

        readImage(image) {
            if (image.naturalWidth && image.naturalHeight) {
                this.imageRatio = image.naturalWidth / image.naturalHeight;
            }
        },

        turn(degrees) {
            this.rotation = (this.rotation + degrees + 360) % 360;
        },

        canvasStyle(degrees, maxHeight) {
            if (!this.imageRatio) return {};

            const aspectRatio = degrees % 180 ? 1 / this.imageRatio : this.imageRatio;

            return {
                aspectRatio,
                ...(maxHeight ? { maxWidth: `calc(${aspectRatio} * ${maxHeight})` } : {}),
            };
        },

        imageStyle(degrees) {
            if (!this.imageRatio) return {};

            return {
                position: 'absolute',
                top: '50%',
                left: '50%',
                maxWidth: 'none',
                width: `${degrees % 180 ? this.imageRatio * 100 : 100}%`,
                transform: `translate(-50%, -50%) rotate(${degrees}deg)`,
            };
        },

        markerStyle(point, degrees) {
            if (!point) return {};

            const { x, y } = this.$store.floorPlanGeometry.rotatePoint(point, degrees);

            return { left: `${x}%`, top: `${y}%` };
        },
    }));
});
