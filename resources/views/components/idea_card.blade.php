@props([
    'href' => '#'
])

<a {{ $attributes->merge(['class' => 'card bg-neutral text-neutral-content w-96']) }} href="{{ $href }}">
    <div class="card-body">
        <h2 class="card-title">{{ $slot }}</h2>
    </div>
</a>
