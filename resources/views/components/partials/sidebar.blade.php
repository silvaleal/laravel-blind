@props([
    'title',
    'routes',
])

<aside :class="open ? 'translate-x-0' : '-translate-x-full'"
    class="fixed top-0 left-0 z-30 flex h-screen w-64 flex-col {{ config('blind.ui.dark_sidebar_color') }} text-white transition-transform duration-300 lg:translate-x-0">
    <div class="flex items-center justify-between px-5 py-4">

        <h1 class="text-3xl font-bold">{{ $title[0] }}</h1> {{-- Apenas a primeira letra --}}
        {{-- <h1 class="text-3xl font-bold">{{ $title }}</h1> --}} {{-- Palavra completa --}}

        <button @click="open = false" class="lg:hidden text-gray-400 hover:text-white">
            ✕
        </button>
    </div>

    <nav class="mt-5 px-3 space-y-2 flex-1">

        @foreach ($routes as $route)
            <a href="{{ $route['href'] }}" class="flex items-center gap-3 rounded-lg px-4 py-3 {{ config('blind.ui.dark_hover_color') }} transition">
                <span>{{ $route['title'] }}</span>
            </a>
        @endforeach

    </nav>

    <div class="px-3 py-4 border-t border-gray-700">
        <form action="{{ route('user.logout') }}" method="post">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-4 py-3 text-gray-400 hover:bg-gray-800 hover:text-white transition">
                <span>{{ __("Log Out") }}</span>
            </button>
        </form>
    </div>
</aside>
