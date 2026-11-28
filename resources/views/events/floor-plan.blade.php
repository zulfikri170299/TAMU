@extends('layouts.app', ['headerTitle' => 'Denah Tempat Duduk'])

@section('content')
    <div class="mx-auto grid max-w-4xl gap-4">
        @if($events->isEmpty())
            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <p class="text-sm text-slate-700">Buat kegiatan untuk mulai mengunggah denah tempat duduk.</p>
                <a href="{{ route('events.create') }}" class="mt-3 inline-flex rounded-lg bg-blue-600 px-3 py-2 text-sm font-semibold text-white">Tambah kegiatan</a>
            </div>
        @else
            <form method="GET" action="{{ route('floor-plans.index') }}" class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
                <label for="floor-plan-event" class="mb-2 block text-sm font-semibold text-slate-900">Kegiatan</label>
                <select id="floor-plan-event" name="event_id" onchange="this.form.submit()" class="min-h-11 w-full items-center border px-3 text-sm sm:max-w-lg">
                    @if(!$selectedEvent)
                        <option value="" selected disabled>Pilih kegiatan</option>
                    @endif
                    @foreach($events as $event)
                        <option value="{{ $event->id }}" @selected($selectedEvent?->id === $event->id)>{{ $event->title }}</option>
                    @endforeach
                </select>
            </form>

            @if($selectedEvent)
                <div class="grid gap-4 rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
                    <form method="POST" enctype="multipart/form-data" action="{{ route('floor-plans.update', $selectedEvent) }}" class="grid gap-2">
                        @csrf
                        @method('PUT')
                        <label for="floor-plan-file" class="text-sm font-semibold text-slate-900">{{ $selectedEvent->floor_plan_path ? 'Ganti gambar denah' : 'Unggah gambar denah' }}</label>
                        <input id="floor-plan-file" name="floor_plan" type="file" accept="image/jpeg,image/png,image/webp" required aria-describedby="floor-plan-help"
                               class="w-full rounded-lg border border-slate-300 text-sm text-slate-700 file:mr-3 file:border-0 file:bg-blue-50 file:px-3 file:py-2.5 file:font-semibold file:text-blue-700 hover:file:bg-blue-100">
                        <p id="floor-plan-help" class="text-xs text-slate-600">JPG, PNG, atau WebP. Maksimal 5 MB.</p>
                        @if($selectedEvent->floor_plan_path)
                            <p class="text-xs text-slate-600">Jika gambar diganti, tetapkan ulang pin tamu pada denah baru.</p>
                        @endif
                        <button type="submit" class="min-h-10 justify-self-start rounded-lg bg-blue-600 px-4 text-sm font-semibold text-white hover:bg-blue-700">Simpan denah</button>
                    </form>

                    @if($version = $selectedEvent->floorPlanVersion())
                        <form method="POST" action="{{ route('floor-plans.rotate', $selectedEvent) }}"
                              x-data="floorPlanCanvas(@js($selectedEvent->floor_plan_rotation))" class="grid gap-3">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="plan_version" value="{{ $version }}">
                            <input type="hidden" name="rotation" :value="rotation">
                            <div x-cloak class="flex flex-wrap items-center gap-2" role="group" aria-label="Orientasi denah">
                                <button type="button" @click="turn(-90)" class="inline-flex min-h-10 items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-3 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i> Putar kiri
                                </button>
                                <button type="button" @click="turn(90)" class="inline-flex min-h-10 items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-3 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                    <i class="bi bi-arrow-clockwise" aria-hidden="true"></i> Putar kanan
                                </button>
                                <button type="submit" :disabled="rotation === savedRotation" class="min-h-10 rounded-lg bg-blue-600 px-3 text-xs font-semibold text-white hover:bg-blue-700 disabled:cursor-default disabled:bg-slate-100 disabled:text-slate-500">Simpan orientasi</button>
                            </div>
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-2">
                                <div class="relative w-full" :style="canvasStyle(rotation)">
                                    @include('events.floor-plan-image', [
                                        'imageUrl' => route('floor-plans.image', ['event' => $selectedEvent, 'version' => $version]),
                                        'imageAlt' => 'Denah '.$selectedEvent->title,
                                    ])
                                </div>
                            </div>
                        </form>
                        <a href="{{ route('guests.index', ['event_id' => $selectedEvent->id]) }}" class="justify-self-start text-sm font-semibold text-blue-700 hover:underline">Buka daftar tamu</a>
                    @endif
                </div>
            @endif
        @endif
    </div>
@endsection
