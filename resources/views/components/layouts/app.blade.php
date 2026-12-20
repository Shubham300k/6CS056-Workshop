@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | Training Institute</title>

    {{-- Workshop 6: Tailwind CSS + JS loaded through Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
{{-- Mobile first: full width with small padding, wider spacing on bigger screens --}}
<body class="flex min-h-screen flex-col bg-gray-50 font-sans text-gray-900 antialiased">
    <x-navbar />

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-10">
        <x-alert />
        <x-alert type="error" />
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
