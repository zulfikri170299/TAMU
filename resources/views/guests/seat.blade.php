@extends('layouts.app', ['headerTitle' => 'Posisi Tempat Duduk'])

@section('content')
    <div class="mx-auto max-w-4xl space-y-2.5 sm:space-y-3">
        <a href="{{ route('guests.index', ['event_id' => $guest->event_id]) }}"
           class="inline-flex min-h-11 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-700 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:text-sm">
            <i class="bi bi-arrow-left text-sm text-blue-600" aria-hidden="true"></i>
            <span>Kembali ke Data Tamu</span>
        </a>
        <section class="grid gap-2 rounded-xl border border-slate-200 bg-white p-1 sm:gap-3 sm:p-5">
            <div class="px-2 pt-1.5 sm:p-0">
                <h3 class="break-words text-sm font-semibold leading-snug text-slate-900 sm:text-base">{{ $guest->name }}</h3>
                <p class="mt-0.5 text-xs text-slate-600 sm:mt-1 sm:text-sm">
                    @if($guest->classification){{ $guest->classification->name }} · @endif
                    Kursi {{ filled($guest->seat_number) ? $guest->seat_number : 'belum ditentukan' }}
                </p>
            </div>
            @if($version)
                @if(!$pin)
                    <p class="rounded-lg bg-slate-50 px-3 py-2 text-sm text-slate-700">Posisi kursi tamu ini belum ditandai pada denah.</p>
                @endif
                <div class="rounded-lg bg-slate-50 sm:rounded-xl sm:border sm:border-slate-200 sm:bg-white sm:p-2.5">
                    <div x-data="floorPlanCanvas(@js($guest->event->floor_plan_rotation))" class="relative" :style="canvasStyle(rotation)">
                        @include('events.floor-plan-image', [
                            'imageUrl' => route('floor-plans.image', ['event' => $guest->event, 'version' => $version]),
                            'imageAlt' => 'Denah '.$guest->event->title,
                        ])
                        @if($pin)
                            <span role="img" aria-label="Pin kursi {{ $guest->seat_number }}" class="pointer-events-none absolute z-10"
                                  style="left: {{ $pin['x'] }}%; top: {{ $pin['y'] }}%" :style="markerStyle(@js($pin), rotation)">
                                @include('guests.seat-map-marker')
                            </span>
                        @endif
                    </div>
                </div>
            @else
                <p class="rounded-lg bg-slate-50 px-3 py-2 text-sm text-slate-700">Denah kegiatan ini belum diunggah.</p>
            @endif
        </section>
    </div>
@endsection
