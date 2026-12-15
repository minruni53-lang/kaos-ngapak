@php
    $url = \Illuminate\Support\Facades\Storage::url($customDesign->design_path);
    $isPdf = \Illuminate\Support\Str::endsWith(strtolower($customDesign->design_path), '.pdf');
@endphp

@if (session('success'))
    <p class="text-green-700 mb-3">{{ session('success') }}</p>
@endif

<p>Status: {{ $customDesign->status }}</p>
<p>Catatan: {{ $customDesign->notes ?? '-' }}</p>

@if ($isPdf)
    <a href="{{ $url }}" target="_blank" class="underline">Buka / Unduh PDF</a>
@else
    <img src="{{ $url }}" alt="Preview Desain" class="max-w-md rounded-xl border mt-3">
@endif