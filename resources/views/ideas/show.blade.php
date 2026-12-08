<x-layout>
    <div class="card mt-6 bg-neutral p-6">
        <h2>Your Idea</h2>
        <h1 class="text-white">{{ $idea->description }}</h1>

        <div class="mt-5">
            <a href='/ideas/{{ $idea->id }}/edit' type="submit" class="btn">Edit</a>
        </div>
    </div>
</x-layout>