@php
    $canPlacePin = auth()->user()->hasRole(['superadmin', 'koordinator']);

    if ($canPlacePin) {
        $floorPlans = $events->filter(fn ($event) => $event->floor_plan_path)->mapWithKeys(function ($event) {
            $version = $event->floorPlanVersion();

            return [$event->id => ['version' => $version, 'rotation' => $event->floor_plan_rotation, 'url' => route('floor-plans.image', ['event' => $event, 'version' => $version])]];
        });
        $initialPin = session()->hasOldInput('seat_plan_version')
            ? ['version' => old('seat_plan_version'), 'x' => old('seat_pin_x'), 'y' => old('seat_pin_y')]
            : ($guest->seat_pin ?? null);
    }
@endphp

<div class="min-w-0" @if($canPlacePin) x-data="seatPinEditor(@js($floorPlans), @js($initialPin))" @endif>
    <label for="seat-number" class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-slate-600">Posisi Tempat Duduk</label>
    <div class="flex items-center gap-2">
        <input id="seat-number" type="text" name="seat_number" value="{{ old('seat_number', $guest->seat_number ?? null) }}"
               class="h-10 w-full min-w-0 flex-1 rounded-lg border border-slate-300 bg-slate-50 px-3 text-xs font-bold text-slate-800 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 sm:text-sm"
               placeholder="Contoh: 2">
        @if($canPlacePin)
            <button type="button" x-cloak @click="openDialog()" aria-haspopup="dialog" aria-controls="seat-pin-dialog"
                    class="inline-flex h-10 shrink-0 items-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50 px-2.5 text-xs font-semibold text-blue-700 hover:bg-blue-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600">
                <i class="bi bi-geo-alt" aria-hidden="true"></i> Pasang PIN
                <span x-show="pin" class="sr-only">(pin terpasang)</span>
            </button>
        @endif
    </div>

    @if($canPlacePin)
        <input type="hidden" name="seat_plan_version" :value="plan?.version ?? ''" :disabled="!plan">
        <input type="hidden" name="seat_pin_x" :value="pin?.x ?? ''" :disabled="!plan">
        <input type="hidden" name="seat_pin_y" :value="pin?.y ?? ''" :disabled="!plan">

        <dialog id="seat-pin-dialog" x-ref="pinDialog" @close="dialogOpen = false" aria-labelledby="seat-pin-title"
                class="fixed inset-0 !m-auto max-h-[calc(100%-1rem)] w-[calc(100%-1rem)] max-w-5xl overflow-y-auto rounded-xl border border-slate-200 bg-white p-0 text-slate-900 shadow-xl backdrop:bg-slate-900/60 sm:max-h-[calc(100%-2rem)] sm:w-[calc(100%-2rem)]">
            <div class="sticky top-0 z-20 flex items-center justify-between gap-2 border-b border-slate-200 bg-white px-3 py-1.5 sm:px-5 sm:py-2">
                <h4 id="seat-pin-title" class="text-sm font-semibold text-slate-900 sm:text-base">Tandai posisi pada denah</h4>
                <button type="button" autofocus @click="$refs.pinDialog.close()" aria-label="Tutup denah"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-600 hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>
            <div class="px-2.5 py-2.5 sm:px-4 sm:py-3">
                <template x-if="dialogOpen && plan">
                    <div class="grid gap-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p id="seat-pin-help" class="text-xs text-slate-600">
                                Geser denah untuk melihat area lain. Ketuk kursi untuk memasang pin.
                                <span class="sr-only">Gunakan tombol panah untuk menggeser pin saat denah mendapat fokus.</span>
                            </p>
                            <div role="group" aria-label="Pembesaran denah" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-slate-50 p-0.5">
                                <button type="button" @click="changeZoom(-0.5)" :disabled="zoom <= 1" aria-label="Perkecil denah"
                                        class="h-9 w-9 rounded-md text-slate-700 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600 disabled:text-slate-400">
                                    <i class="bi bi-dash-lg" aria-hidden="true"></i>
                                </button>
                                <span aria-live="polite" class="min-w-10 text-center text-xs font-semibold tabular-nums text-slate-700" x-text="zoom * 100 + '%'"></span>
                                <button type="button" @click="changeZoom(0.5)" :disabled="zoom >= 3" aria-label="Perbesar denah"
                                        class="h-9 w-9 rounded-md text-blue-700 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600 disabled:text-slate-400">
                                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                        <div x-ref="planViewport" role="region" aria-label="Area denah yang dapat digeser" tabindex="0"
                             class="max-h-[min(62dvh,48rem)] min-w-0 overflow-auto overscroll-contain rounded-lg border border-slate-200 bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600">
                            <div :style="{ width: zoom * 100 + '%' }" class="px-1.5 pb-1.5 pt-4 sm:px-2">
                                <template x-for="imagePlan in [plan]" :key="imagePlan.url">
                                    <div x-data="floorPlanCanvas()" :style="canvasStyle(imagePlan.rotation)"
                                         class="relative w-full focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
                                         role="button" tabindex="0" aria-label="Tandai kursi pada denah" aria-describedby="seat-pin-help"
                                         @click="imageRatio && place($event)" @keydown.enter.prevent="imageRatio && move(0, 0)" @keydown.space.prevent="imageRatio && move(0, 0)"
                                         @keydown.left.prevent="imageRatio && move(-1, 0)" @keydown.right.prevent="imageRatio && move(1, 0)"
                                         @keydown.up.prevent="imageRatio && move(0, -1)" @keydown.down.prevent="imageRatio && move(0, 1)">
                                        @include('events.floor-plan-image', [
                                            'imageAlt' => 'Denah tempat duduk kegiatan',
                                            'imageClass' => 'cursor-crosshair',
                                            'drawingRotation' => 'imagePlan.rotation',
                                        ])
                                        <span x-show="pin" :style="markerStyle(pin, imagePlan.rotation)" aria-hidden="true" class="pointer-events-none absolute z-10">
                                            @include('guests.seat-map-marker')
                                        </span>
                                    </div>
                                </template>
                            </div>
                        </div>
                        <p aria-live="polite" class="text-xs text-slate-600"
                           x-text="!pin ? 'Belum ada pin.' : assignment.seat ? 'Pin dipasang untuk kursi ' + assignment.seat + '.' : 'Pin terpasang. Isi Posisi Tempat Duduk sebelum menyimpan.'"></p>
                    </div>
                </template>
                <p x-show="!plan" class="text-xs text-slate-600">
                    Denah kegiatan ini belum tersedia.
                    <a :href="@js(route('floor-plans.index')) + '?event_id=' + encodeURIComponent(assignment.event)" class="font-semibold text-blue-700 hover:underline">Unggah denah</a>
                </p>
            </div>
            <div class="sticky bottom-0 z-20 flex items-center justify-end gap-2 border-t border-slate-200 bg-white px-3 py-2 sm:px-5">
                <button type="button" x-show="pin" @click="clearPin()" class="min-h-10 rounded-lg px-3 text-xs font-semibold text-rose-700 hover:bg-rose-50">Hapus pin</button>
                <button type="button" @click="$refs.pinDialog.close()" class="min-h-10 rounded-lg bg-blue-600 px-4 text-sm font-semibold text-white hover:bg-blue-700">Selesai</button>
            </div>
        </dialog>
    @endif
</div>

@if($canPlacePin)
@pushOnce('scripts')
    <script src="{{ asset('seat-pin-editor.js') }}"></script>
@endPushOnce
@endif
