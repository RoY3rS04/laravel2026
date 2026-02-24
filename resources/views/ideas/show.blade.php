<x-layout>
    <div class="card bg-neutral p-6 space-y-4">
        <div class="text-white">
            {{ $idea->description }}
        </div>

        <div>
            <a href="/ideas/{{ $idea->id }}/edit" class="btn btn-soft">Edit</a>
        </div>
    </div>
</x-layout>
