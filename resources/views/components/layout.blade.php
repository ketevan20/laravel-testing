@props([
    'title' => 'Laracast'
])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        .max-w-200 {
            max-width: 200px;
            margin: 0 auto;
        }
        .card {
            border: 1px solid #ccc; 
            padding: 1rem; 
            border-radius: 0.5rem;
        }
        
    </style>
</head>

<body>
    <nav>
        <x-nav-link href='home'>Home</x-nav-link>
        <x-nav-link href='about'>About</x-nav-link>
        <x-nav-link href='contact'>Contact</x-nav-link>
    </nav>

    <main>
        {{ $slot }}
    </main>
</body>

</html>