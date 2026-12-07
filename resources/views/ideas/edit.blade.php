<x-layout>
    <form action="/ideas/{{ $idea->id }}" method="POST">
        @csrf
        @method('PATCH')
        <div class="col-span-full">
            <label for="description" class="block text-sm/6 font-medium text-white">Edit Your Idea</label>
            <div class="mt-2">
                <textarea name="description" id="description" rows="3" class="block w-full rounded-md bg-white/5 px-3 text-white">{{ old('description') ?? $idea->description }}</textarea>
                <x-forms.error name='description'/>
            </div>
            <p class="mt-3 text-sm/6 text-gray-400">Have an idea you want to save for later?</p>
        </div>
        <div class="mt-4">
            <button type="submit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white">Update</button>
            <button type="submit" form="delete-idea-form" class="rounded-md bg-red-500 px-3 py-2 text-sm font-semibold text-white">Delete</button>
        </div>
    </form>

    <form id="delete-idea-form" action="/ideas/{{ $idea->id }}" method="POST">
        @csrf
        @method('DELETE')
    </form>
</x-layout>