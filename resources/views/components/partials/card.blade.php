@props(['title', 'text', 'description', 'href' => null, 'bottom' => null])

@if (is_null($href))
    <div class="{{ config('blind.ui.card') }}">
        <div class="flex items-stretch gap-4 h-full">
            <div class="flex-1 min-w-0">
                <p class="text-sm {{ config('blind.ui.dark_text_secondary_color') }}">{{ $title }}</p>
                <h2 class="text-2xl font-semibold mt-2">
                    {{ $text }}
                </h2>
                <p class="text-xs {{ config('blind.ui.dark_text_secondary_color') }} mt-1">
                    {{ $description }}
                </p>


                @if (!is_null($bottom))
                    <div class="flex items-center gap-2 mt-5 text-sm text-zinc-400 group-hover:text-white transition">
                        <span>{{ $bottom }}</span>
                        <span aria-hidden="true">→</span>
                    </div>
                @endif
            </div>

            <div class="w-2/5 shrink-0 flex items-center justify-center border-l border-zinc-700 text-zinc-300">
                <div class="w-20 h-20">{{ $slot }}</div>
            </div>

        </div>
    </div>
@else
    <a class="{{ config('blind.ui.card') }}" href="{{ $href }}">

        <div class="flex items-stretch gap-4 h-full">
            <div class="flex-1 min-w-0">
                <p class="text-sm {{ config('blind.ui.dark_text_secondary_color') }}">{{ $title }}</p>
                <h2 class="text-2xl font-semibold mt-2">
                    {{ $text }}
                </h2>
                <p class="text-xs {{ config('blind.ui.dark_text_secondary_color') }} mt-1">
                    {{ $description }}
                </p>

                @if (!is_null($bottom))
                    <div class="flex items-center gap-2 mt-5 text-sm text-zinc-400 group-hover:text-white transition">
                        <span>{{ $bottom }}</span>
                        <span aria-hidden="true">→</span>
                    </div>
                @endif
            </div>

            <div class="w-2/5 shrink-0 flex items-center justify-center border-l border-zinc-700 text-zinc-300">
                <div class="w-20 h-20">{{ $slot }}</div>
            </div>
        </div>
    </a>
@endif
