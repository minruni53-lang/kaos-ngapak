@foreach ($designs as $design)
    <div class="border rounded-xl p-4 mb-3">
        <p><strong>#{{ $design->id }}</strong> — {{ $design->user->name ?? $design->user_id }} ({{ $design->status }})</p>
        <p>Produk: {{ $design->product->name ?? '-' }}</p>
        <a href="{{ route('designs.show', $design) }}" class="underline">Lihat detail</a>
    </div>
@endforeach