<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $titlePage ?? 'Judul Halaman' }}</title>
    {{-- CSS, Meta, dll --}}
</head>
<body>
    {{-- Navbar, Sidebar, dll --}}
    
    <main class="py-4">
        {{ $slot }}
    </main>

    {{-- Footer --}}
</body>
</html>
