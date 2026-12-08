<x-layout>
    @auth
        <h1 class='text-primary'>{{ auth()->user()->name }}</h1>
    @endauth
    @if ($ideas->count())   
        <div class="mt-6 text-white"> 
            <h3>Your ideas</h3>
            <ul class="mt-6 grid grid-cols-2 gap-x-6 gap-y-4">
                @foreach ($ideas as $idea)
                    <x-idea-card href='/ideas/{{ $idea->id }}'>{{$idea->description}}</x-idea-card>
                @endforeach
            </ul>
        </div>
    @else
        <p>No ideas yet.</p>
        <a href="/ideas/create" class="underline">Create a new one</a>
    @endif
</x-layout>