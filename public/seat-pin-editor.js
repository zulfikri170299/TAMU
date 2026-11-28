document.addEventListener('alpine:init', () => {
    Alpine.data('seatPinEditor', (floorPlans, initialPin) => ({
        form: null,
        assignment: { event: '', classification: '', seat: '' },
        pin: null,
        pinSeat: null,
        dialogOpen: false,
        zoom: 1,
        onInput: null,

        init() {
            this.form = this.$el.closest('form');
            this.assignment = this.readAssignment();

            if (initialPin && this.plan?.version === initialPin.version
                && initialPin.x !== null && initialPin.y !== null
                && initialPin.x !== '' && initialPin.y !== ''
                && Number(initialPin.x) >= 0 && Number(initialPin.x) <= 100
                && Number(initialPin.y) >= 0 && Number(initialPin.y) <= 100) {
                this.setPin(Number(initialPin.x), Number(initialPin.y));
            }

            this.onInput = (event) => {
                const next = this.readAssignment();
                const current = this.assignment;

                if (next.event !== current.event || next.classification !== current.classification
                    || (this.pinSeat !== null && next.seat !== this.pinSeat)) {
                    this.clearPin();
                }

                this.assignment = next;

                if (event.type === 'change' && event.target.name === 'seat_number' && this.pin && next.seat) {
                    this.pinSeat = next.seat;
                }
            };

            this.form.addEventListener('input', this.onInput);
            this.form.addEventListener('change', this.onInput);
        },

        destroy() {
            this.form.removeEventListener('input', this.onInput);
            this.form.removeEventListener('change', this.onInput);
        },

        readAssignment() {
            return {
                event: this.form.elements.event_id.value,
                classification: this.form.elements.seating_classification_id.value,
                seat: this.form.elements.seat_number.value.trim(),
            };
        },

        get plan() {
            return floorPlans[this.assignment.event];
        },

        openDialog() {
            this.zoom = 1;
            this.$refs.pinDialog.showModal();
            this.dialogOpen = true;
        },

        changeZoom(step) {
            const viewport = this.$refs.planViewport;
            const previousZoom = this.zoom;
            const centerX = viewport.scrollLeft + viewport.clientWidth / 2;
            const centerY = viewport.scrollTop + viewport.clientHeight / 2;

            this.zoom = Math.min(3, Math.max(1, previousZoom + step));
            const scale = this.zoom / previousZoom;

            this.$nextTick(() => {
                viewport.scrollLeft = centerX * scale - viewport.clientWidth / 2;
                viewport.scrollTop = centerY * scale - viewport.clientHeight / 2;
            });
        },

        place(event) {
            const bounds = event.currentTarget.getBoundingClientRect();

            this.setDisplayedPin({
                x: (event.clientX - bounds.left) / bounds.width * 100,
                y: (event.clientY - bounds.top) / bounds.height * 100,
            });
        },

        move(x, y) {
            const displayed = this.$store.floorPlanGeometry.rotatePoint(this.pin ?? { x: 50, y: 50 }, this.plan.rotation);

            this.setDisplayedPin({ x: displayed.x + x, y: displayed.y + y });
        },

        setDisplayedPin(point) {
            const { x, y } = this.$store.floorPlanGeometry.rotatePoint(point, -this.plan.rotation);

            this.setPin(x, y);
        },

        setPin(x, y) {
            this.pinSeat = this.assignment.seat || null;
            this.pin = {
                x: Math.min(100, Math.max(0, x)),
                y: Math.min(100, Math.max(0, y)),
            };
        },

        clearPin() {
            this.pin = null;
            this.pinSeat = null;
        },
    }));
});
