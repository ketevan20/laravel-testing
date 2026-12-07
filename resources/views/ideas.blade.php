<x-layout>
    <form action="/ideas" method="POST">
        @csrf
        <div class="col-span-full">
            <label for="idea" class="block text-sm/6 font-medium text-white">New Idea</label>
            <div class="mt-2">
                <textarea name="idea" id="idea" rows="3" class="block w-full rounded-md bg-white/5 px-3"></textarea>
            </div>
            <p class="mt-3 text-sm/6 text-gray-400">Have an idea you want to save for later?</p>
        </div>
        <div class="mt-4">
            <button type="submit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white">Save</button>
        </div>
    </form>

    @if ($ideas->count())    
        <h3>Your ideas</h3>
        <div class="mt-6 text-white">
            @foreach ($ideas as $idea)
                <li class="text-gray-300">{{$idea->description}}</li>
            @endforeach
        </div>
    @endif
</x-layout>