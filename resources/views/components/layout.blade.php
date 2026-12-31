<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 flex flex-col">

    {{-- Site Header --}}
    <header class="bg-white border-b border-slate-200">
        <nav class="navbar mx-auto max-w-6xl px-6 py-3" aria-label="Main navigation">

            {{-- Brand --}}
            <div class="flex-1">
                <a href="/" class="text-2xl font-bold tracking-tight text-indigo-600">
                    Todo<span class="text-slate-900">Flow.</span>
                </a>
            </div>

            {{-- Navigation Links --}}
            <div class="flex-none">
                <ul class="menu menu-horizontal items-center gap-2 px-0">

                    {{-- <li>
                        <x-nav-link active="{{ request()->is('/') }}" href="/">Home</x-nav-link>
                      
                    </li> --}}

                    <li>
                        <x-nav-link active="{{ request()->is('jobs') }}" href="/jobs">Jobs</x-nav-link>
                    </li>
                    <li>
                        <x-nav-link active="{{ request()->is('jobs') }}" href="/jobs/create">Create</x-nav-link>
                    </li>

                </ul>
            </div>

        </nav>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 mx-auto w-full max-w-6xl px-6 py-12">
        {{ $slot }}
    </main>

</body>
</html>
