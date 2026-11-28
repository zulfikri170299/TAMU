<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class FloorPlanController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::orderByDesc('event_date')->get();
        $selectedEvent = $request->filled('event_id')
            ? $events->firstWhere('id', $request->query('event_id'))
            : ($events->firstWhere('is_active', true) ?? $events->first());

        return view('events.floor-plan', compact('events', 'selectedEvent'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $request->validate([
            'floor_plan' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120|dimensions:min_width=1,min_height=1',
        ]);

        $previousPath = $event->floor_plan_path;
        $path = $request->file('floor_plan')->store('floor-plans', 'local');

        if ($path === false) {
            throw ValidationException::withMessages(['floor_plan' => 'Gambar denah gagal disimpan. Coba unggah kembali.']);
        }

        try {
            $updated = Event::whereKey($event->id)
                ->where('floor_plan_path', $previousPath)
                ->update(['floor_plan_path' => $path, 'floor_plan_rotation' => 0]);

            if ($updated === 0) {
                throw ValidationException::withMessages(['floor_plan' => 'Denah sudah berubah. Muat ulang halaman sebelum mengunggah lagi.']);
            }
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($path);

            throw $exception;
        }

        if ($previousPath) {
            Storage::disk('local')->delete($previousPath);
        }

        return redirect()->route('floor-plans.index', ['event_id' => $event->id])->with('success', 'Denah kegiatan berhasil disimpan.');
    }

    public function rotate(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'rotation' => 'required|integer|in:0,90,180,270',
            'plan_version' => 'required|string|size:64',
        ]);

        if ($event->floorPlanVersion() !== $validated['plan_version']) {
            throw ValidationException::withMessages(['rotation' => 'Gambar denah sudah berubah. Muat ulang halaman sebelum memutar denah.']);
        }

        Event::whereKey($event->id)
            ->where('floor_plan_path', $event->floor_plan_path)
            ->update(['floor_plan_rotation' => (int) $validated['rotation']]);

        if ($event->fresh()?->floorPlanVersion() !== $validated['plan_version']) {
            throw ValidationException::withMessages(['rotation' => 'Gambar denah sudah berubah. Muat ulang halaman sebelum memutar denah.']);
        }

        return redirect()->route('floor-plans.index', ['event_id' => $event->id])->with('success', 'Orientasi denah berhasil disimpan.');
    }

    public function image(Event $event, string $version): StreamedResponse
    {
        $disk = Storage::disk('local');
        abort_unless($event->floorPlanVersion() === $version && $disk->exists($event->floor_plan_path), 404);

        return $disk->response($event->floor_plan_path, headers: [
            'Cache-Control' => 'private, no-cache',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function seat(Guest $guest): View
    {
        $guest->load(['event', 'classification']);
        $version = $guest->event?->floorPlanVersion();
        $pin = $version !== null && ($guest->seat_pin['version'] ?? null) === $version && filled($guest->seat_number)
            ? $guest->seat_pin
            : null;

        return view('guests.seat', compact('guest', 'version', 'pin'));
    }
}
