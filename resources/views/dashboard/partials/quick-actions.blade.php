@php
    $toneStyles = [
        'blue' => 'border-blue-600 bg-blue-600 text-white hover:bg-blue-700 hover:border-blue-700',
        'amber' => 'border-amber-500 bg-amber-500 text-white hover:bg-amber-600 hover:border-amber-600',
        'rose' => 'border-rose-600 bg-rose-600 text-white hover:bg-rose-700 hover:border-rose-700',
        'slate' => 'border-slate-700 bg-slate-700 text-white hover:bg-slate-800 hover:border-slate-800',
    ];
@endphp

@if (!empty($quickActions))
  <div class="w-1/2 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
    <div class="mb-3 flex items-center gap-2">
        <i class="ri-flashlight-line text-[20px] text-blue-600"></i>
        <h2 class="text-[16px] font-bold text-slate-900">Aksi Cepat</h2>
    </div>

    <div class="flex flex-wrap gap-2">
        <div class="flex w-full flex-col gap-2">
            @foreach ($quickActions as $action)
                <a href="{{ $action['url'] }}"
                    class="flex w-full items-center gap-2 rounded-lg border px-3.5 py-2 text-[13px] font-semibold transition-colors {{ $toneStyles[$action['tone']] ?? $toneStyles['slate'] }}">
                    <i class="{{ $action['icon'] }} text-[17px]"></i>
                    <span>{{ $action['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endif
