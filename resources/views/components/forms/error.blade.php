@props([
    'name' => ''
])

@error($name)
    <p class="mt-2 text-error text-sm font-semibold">{{ $message }}</p>
@enderror
