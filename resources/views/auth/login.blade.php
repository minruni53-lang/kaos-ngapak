<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Kaos Ngapak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .font-serif-brand { font-family: Georgia, Cambria, "Times New Roman", Times, serif; }
    </style>
</head>
<body class="min-h-screen bg-[#FAFAFA] text-neutral-900 flex flex-col">

    <header class="w-full bg-white border-b border-neutral-100">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                <div class="w-10 h-10 bg-[#C81E1E] text-white font-bold text-[11px] leading-tight flex flex-col items-center justify-center tracking-wider">
                    <span>NGA</span>
                    <span>PAK</span>
                </div>
            </a>
            <a href="{{ route('catalog.index') }}" class="text-sm text-neutral-700 hover:text-[#C81E1E] transition">
                Lihat katalog
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md bg-white rounded-2xl border border-neutral-200/80 shadow-sm p-8">
            <div class="mb-6">
                <h1 class="font-serif-brand text-3xl font-bold text-neutral-900">Masuk</h1>
                <p class="text-sm text-neutral-500 mt-1">Masuk untuk mulai belanja konveksi &amp; oleh-oleh khas Ngapak.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-[#C81E1E]">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-neutral-700 mb-1.5">Email</label>
                    <input id="email" type="email" name="email" value