<!DOCTYPE html>
<html class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
    <title>@yield('title') - Rifka Salsabila</title>
</head>
<body class="h-full">
<div class="min-h-screen flex flex-col">

    {{-- NAVBAR --}}
    <nav class="bg-amber-900/80">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">

                <div class="flex items-center">
                    <div class="hidden md:block">
                        <div class="flex items-baseline space-x-2">
                            <a href="{{ url('/') }}" class="rounded-md bg-amber-950/50 px-3 py-2 text-sm font-medium text-white">Home</a>
                            <a href="{{ url('/about') }}" class="rounded-md px-3 py-2 text-sm font-medium text-amber-100 hover:bg-white/10 hover:text-white">About</a>
                            <a href="{{ url('/kesukaan') }}" class="rounded-md px-3 py-2 text-sm font-medium text-amber-100 hover:bg-white/10 hover:text-white">Kesukaan</a>
                            <a href="{{ url('/kontak') }}" class="rounded-md px-3 py-2 text-sm font-medium text-amber-100 hover:bg-white/10 hover:text-white">Kontak</a>
                        </div>
                    </div>
                </div>

                <div class="hidden md:flex items-center gap-3">
                    <span class="text-amber-100 text-sm">Rifka Salsabila</span>
                    <img src="{{ asset('img/aku.jpeg') }}" alt="" 
                    class="size-10 rounded-full object-cover shrink-0 outline outline-1 outline-white/20">
                </div>

                <div class="-mr-2 flex md:hidden">
                    <button type="button" command="--toggle" commandfor="mobile-menu"
                        class="inline-flex items-center justify-center rounded-md p-2 text-amber-100 hover:bg-white/10 hover:text-white">
                        <span class="sr-only">Buka menu</span>
                        <svg class="size-6 in-aria-expanded:hidden" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                        </svg>
                        <svg class="size-6 not-in-aria-expanded:hidden" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <el-disclosure id="mobile-menu" hidden class="block md:hidden">
            <div class="space-y-1 px-2 pt-2 pb-3 sm:px-3">
                <a href="{{ url('/') }}" class="block rounded-md bg-amber-950/50 px-3 py-2 text-base font-medium text-white">Home</a>
                <a href="{{ url('/about') }}" class="block rounded-md px-3 py-2 text-base font-medium text-amber-100 hover:bg-white/10 hover:text-white">About</a>
                <a href="{{ url('/kesukaan') }}" class="block rounded-md px-3 py-2 text-base font-medium text-amber-100 hover:bg-white/10 hover:text-white">Kesukaan</a>
                <a href="{{ url('/kontak') }}" class="block rounded-md px-3 py-2 text-base font-medium text-amber-100 hover:bg-white/10 hover:text-white">Kontak</a>
            </div>
            <div class="border-t border-white/10 pt-4 pb-3">
                <div class="flex items-center px-5">
                    <img src="{{ asset('img/aku.jpeg') }}" alt="" 
                    class="size-10 rounded-full object-cover shrink-0 outline outline-1 outline-white/20">
                    <div class="ml-3">
                        <div class="text-base font-medium text-white">Rifka Salsabila</div>
                        <div class="text-sm text-amber-200">salsabilarifka922@gmail.com</div>
                    </div>
                </div>
            </div>
        </el-disclosure>
    </nav>

    {{-- HEADER JUDUL --}}
    <header class="relative bg-amber-950/80 after:pointer-events-none after:absolute after:inset-x-0 after:inset-y-0 after:border-y after:border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold tracking-tight text-white">@yield('title')</h1>
        </div>
    </header>

    {{-- KONTEN --}}
    <main class="flex-1">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-amber-900 text-white text-center py-4 text-sm w-full">
        Biodata Diri Rifka Salsabila
    </footer>

</div>
</body>
</html>