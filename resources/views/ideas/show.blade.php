<x-layout>
    <h2>Your Idea</h2>
    <h1 class="text-white">{{ $idea->description }}</h1>

    <div class="mt-5">
        <a href='/ideas/{{ $idea->id }}/edit' type="submit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white">Edit</a>
    </div>
</x-layout>