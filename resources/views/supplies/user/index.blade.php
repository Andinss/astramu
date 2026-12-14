@extends('layouts.layout')

@section('content')
    <x-page-header title="Persediaan Barang" description="Daftar barang persediaan yang dapat Anda minta."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Persediaan'],
        ]">
        <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
            href="{{ route('my-supply-request.index') }}">
            <span class="material-symbols-outlined text-[19px] text-[#facc15] font-bold">
                <i class="ri-history-line"></i>
            </span>
            <span>Riwayat Saya</span>
        </a>
    </x-page-header>

    @php
        $totalBarang = $supplies->count();
        $totalStok = $supplies->sum(fn($s) => $s->availableStock());
        $totalTersedia = $supplies->filter(fn($s) => $s->availableStock() > 0)->count();
        $totalHabis = $supplies->filter(fn($s) => $s->availableStock() <= 0)->count();
    @endphp

    <!-- Stat Cards -->
    @include('components.supplies.user.card-summry')

    <!-- Toolbar & Grid Item Cards -->
    @include('components.supplies.user.grid')

    <!-- Modal Minta -->
    @include('components.supplies.user.modal')

    <!-- Script JS -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // === Search filter client-side ===
            const searchInput = document.getElementById('searchSupply');
            const cards = document.querySelectorAll('.supply-card');
            const emptySearch = document.getElementById('emptySearch');

            if (searchInput) {
                searchInput.addEventListener('input', (e) => {
                    const q = e.target.value.toLowerCase().trim();
                    let visible = 0;
                    cards.forEach(card => {
                        const match = card.dataset.search.includes(q);
                        card.style.display = match ? '' : 'none';
                        if (match) visible++;
                    });
                    if (visible === 0 && cards.length > 0) {
                        emptySearch.classList.remove('hidden');
                        emptySearch.classList.add('flex');
                    } else {
                        emptySearch.classList.add('hidden');
                        emptySearch.classList.remove('flex');
                    }
                });
            }

            // === Modal Minta ===
            const modal = document.getElementById('mintaModal');
            const form = document.getElementById('mintaForm');
            const overlay = document.getElementById('mintaOverlay');
            const closeBtn = document.getElementById('mintaClose');
            const cancelBtn = document.getElementById('mintaCancel');
            const qtyInput = document.getElementById('modalQuantity');
            const unitHint = document.getElementById('modalUnitHint');

            const openModal = (btn) => {
                const { name, code, unit, stock, action } = btn.dataset;
                document.getElementById('modalName').textContent = name;
                document.getElementById('modalCode').textContent = code;
                document.getElementById('modalStock').textContent = stock + ' ' + unit;
                unitHint.textContent = 'Satuan: ' + unit + ' (maks. ' + stock + ')';
                qtyInput.max = stock;
                qtyInput.value = '';
                form.action = action;

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                setTimeout(() => qtyInput.focus(), 100);
            };

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            document.querySelectorAll('.btn-minta').forEach(btn => {
                btn.addEventListener('click', () => openModal(btn));
            });

            closeBtn?.addEventListener('click', closeModal);
            cancelBtn?.addEventListener('click', closeModal);
            overlay?.addEventListener('click', closeModal);

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
            });
        });
    </script>
@endsection