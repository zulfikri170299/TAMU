<img @if(isset($imageUrl)) src="{{ $imageUrl }}" @else :src="plan.url" @endif
     alt="{{ $imageAlt }}" draggable="false" x-init="readImage($el)" @load="readImage($event.target)"
     :style="imageStyle({{ $drawingRotation ?? 'rotation' }})" class="block w-full rounded-lg {{ $imageClass ?? '' }}">

@pushOnce('scripts', 'floor-plan-canvas')
    <script src="{{ asset('floor-plan-canvas.js') }}"></script>
@endPushOnce
