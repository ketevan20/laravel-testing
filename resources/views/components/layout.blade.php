@props([
    'title' => 'Laracast'
])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
</head>

<body class="bg-gray-700 p-6 max-w-xl m-auto">
    <nav>
        <x-nav-link href='home'>Home</x-nav-link>
        <x-nav-link href='about'>About</x-nav-link>
        <x-nav-link href='contact'>Contact</x-nav-link>
    </nav>

    <main class="text-white">
        {{ $slot }}
    </main>
</body>

</html>