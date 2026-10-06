<div>
   <div>
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
    <div class="flex flex-col">

        {{-- Breadcrumb --}}
        @if (!empty($breadcrumbs))
            <div class="flex items-center gap-1.5 text-slate-500 text-xs mb-1 font-medium">
                @foreach ($breadcrumbs as $index => $breadcrumb)

                    @if ($index > 0)
                        <i class="ri-arrow-right-s-line text-[13px] text-slate-400"></i>
                    @endif

                    @if (!empty($breadcrumb['url']) && $index !== count($breadcrumbs) - 1)
                        <a
                            href="{{ $breadcrumb['url'] }}"
                            class="hover:text-blue-600 transition-colors"
                        >
                            {{ $breadcrumb['label'] }}
                        </a>
                    @else
                        <span
                            class="{{ $index === count($breadcrumbs) - 1
                                ? 'text-blue-600 font-semibold'
                                : '' }}"
                        >
                            {{ $breadcrumb['label'] }}
                        </span>
                    @endif

                @endforeach
            </div>
        @endif

        {{-- Title --}}
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
            {{ $title }}
        </h1>

        {{-- Description --}}
        @if ($description)
            <p class="text-sm text-slate-500 mt-0.5">
                {{ $description }}
            </p>
        @endif

    </div>

    {{-- Optional Action --}}
    @if ($slot->isNotEmpty())
        <div>
            {{ $slot }}
        </div>
    @endif
</div>
</div>
</div>