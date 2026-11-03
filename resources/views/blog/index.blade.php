<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Consejos y cuidados para que tu perro esté feliz y saludable.">
    <title>Blog · AliCan</title>
    <link rel="icon" type="image/png" href="{{ asset('images/AliCan.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#fbfaf7] font-sans text-[#20312b] antialiased">
    <header class="border-b border-white/70 bg-[#fbfaf7]/95">
        <nav aria-label="Navegación principal"
            class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 sm:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="AliCan, inicio">
                <img src="{{ asset('images/AliCan.png') }}" alt="" class="h-12 w-12 rounded-full object-cover">
                <span class="text-xl font-extrabold tracking-tight">AliCan</span>
            </a>
            <a href="{{ route('home') }}#blog" class="font-bold text-[#b95f4a] transition hover:text-[#873d2e]">
                Volver al inicio
            </a>
        </nav>
    </header>

    <main class="px-5 py-16 sm:px-8 lg:py-24">
        <section aria-labelledby="blog-title" class="mx-auto max-w-7xl">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-sm font-extrabold uppercase tracking-[0.2em] text-[#d77760]">Nuestro blog</p>
                <h1 id="blog-title" class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">
                    Consejos y cuidados
                </h1>
                <p class="mt-4 leading-7 text-[#62736b]">
                    Ideas y recomendaciones para cuidar de tu compañero cada día.
                </p>
            </div>

            <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    @include('blog.partials.post-card', ['post' => $post])
                @endforeach
            </div>
        </section>
    </main>

    <footer class="border-t border-[#e9e8df] px-5 py-7 text-center text-sm text-[#62736b]">
        <p>© {{ date('Y') }} AliCan · Dos Hermanas</p>
    </footer>
</body>

</html>
