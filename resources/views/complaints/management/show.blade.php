@extends('layouts.layout')

@section('content')
    <x-page-header title="Detail Pengaduan" description="Periksa laporan dan berikan tindak lanjut."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Pengaduan', 'url' => route('data-complaint')], ['label' => 'Review']]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Column (8 cols) -->
        @include('components.complaints.management.detail.card-a')

        <!-- Right Column (4 cols) -->
        @include('components.complaints.management.detail.card-b')
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const statusSelect = document.getElementById('statusSelect');
            const uploadContainer = document.getElementById('uploadResponseContainer');
            const fileInput = document.getElementById('imageResponse');

            function toggleUpload() {
                if (statusSelect.value === 'Completed') {
                    uploadContainer.classList.remove('hidden');
                    fileInput.removeAttribute('disabled'); 
                } else {
                    uploadContainer.classList.add('hidden');
                    fileInput.value = ''; 
                }
            }

            toggleUpload();

            statusSelect.addEventListener('change', toggleUpload);
        });
    </script>
@endsection