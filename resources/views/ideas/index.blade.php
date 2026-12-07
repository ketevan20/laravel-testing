<x-layout>
    @if ($ideas->count())   
        <div class="mt-6 text-white"> 
            <h3>Your ideas</h3>
            @foreach ($ideas as $idea)
                <li><a href="/ideas/{{ $idea->id }}" class="text-gray-300">{{$idea->description}}</a></li>
            @endforeach
        </div>
    @else
        <p>No ideas yet.</p>
    @endif

    <a href="/ideas/create" class="underline">Create a new one</a>
</x-layout>