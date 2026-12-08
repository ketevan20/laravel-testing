@props([
    'title' => 'Laracast'
])

<!DOCTYPE html>
<html lang="en" data-theme="coffee">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />    
</head>

<body>
    <x-nav /> 

    {{-- <nav>
        <x-nav-link href='home'>Home</x-nav-link>
        <x-nav-link href='about'>About</x-nav-link>
        <x-nav-link href='contact'>Contact</x-nav-link>
    </nav> --}}

    <main class="max-w-3xl mx-auto">
        {{ $slot }}
    </main>
</body>

</html>