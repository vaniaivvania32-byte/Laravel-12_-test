<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Tiket – SUBA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-100 text-stone-800 antialiased">
    <header class="bg-red-950 text-white border-b-4 border-amber-400">
        <div class="max-w-4xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-lg font-bold">SUBA – Lacak Laporan &amp; Solusi</h1>
            <div class="flex gap-2 text-sm">
                <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20">Aduan</a>
                <a href="{{ route('aduan.lacak') }}" class="px-3.5 py-2 rounded-lg bg-amber-400 text-red-950 font-semibold">Lacak Tiket</a>
                <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20">Dashboard OPD</a>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-8 space-y-6">
        @if(session('success'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-900 font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="rounded-2xl bg-white border border-stone-200 p-6 shadow-sm">
            <h2 class="text-lg font-bold mb-3">Cari Kode Tiket</h2>
            <form action="{{ route('aduan.lacak') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="kode" value="{{ $kode ?? request('kode', '') }}" required placeholder="SUBA-2026-XXXX"
                       class="flex-1 rounded-xl border border-stone-300 px-4 py-2.5 text-sm font-mono uppercase">
                <button class="rounded-xl bg-red-900 hover:bg-red-800 text-white font-semibold px-6 py-2.5 text-sm">Cari</button>
            </form>

            @if(isset($terbaru) && $terbaru->isNotEmpty())
                <div class="mt-4 flex flex-wrap items-center gap-2 text-xs">
                    <span class="text-stone-500">Tiket masuk:</span>
                    @foreach($terbaru as $t)
                        <a href="{{ route('aduan.lacak', ['kode' => $t->kode_tiket]) }}"
                           class="px-2.5 py-1 rounded-lg bg-stone-100 hover:bg-amber-100 border border-stone-200 font-mono text-stone-800">
                            {{ $t->kode_tiket }}
                        </a>
                    @endforeach
                </div>
            @endif

            @if(($kode ?? request('kode', '')) !== '' && !$aduan)
                <div class="mt-4 rounded-xl bg-amber-50 border border-amber-200 p-3 text-sm text-amber-900">
                    Kode <strong class="font-mono">{{ $kode ?? request('kode') }}</strong> tidak ditemukan di database.
                </div>
            @endif
        </div>

        @if($aduan)
            @php
                $steps = ['Diterima', 'Diverifikasi', 'Diproses', 'Selesai'];
                $currentIdx = array_search($aduan->status, $steps);
                $currentIdx = $currentIdx === false ? 0 : $currentIdx;
            @endphp

            <div class="rounded-2xl bg-white border border-stone-200 p-6 shadow-sm space-y-5">
                <div class="flex flex-wrap justify-between gap-3 border-b pb-4">
                    <div>
                        <p class="text-xs text-stone-500">Kode Tiket</p>
                        <h3 class="text-xl font-bold font-mono text-red-900">{{ $aduan->kode_tiket }}</h3>
                        <p class="text-sm text-stone-600">{{ $aduan->kecamatan }} — {{ $aduan->desa }} • {{ $aduan->opd_tujuan }}</p>
                    </div>
                    <span class="self-start px-3 py-1 rounded-full text-xs font-semibold {{ $aduan->status === 'Selesai' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $aduan->status }}
                    </span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    @foreach($steps as $i => $step)
                        <div class="rounded-xl border p-3 {{ $i <= $currentIdx ? 'border-emerald-300 bg-emerald-50/70' : 'border-stone-200 bg-stone-50' }}">
                            <p class="text-[11px] font-semibold {{ $i <= $currentIdx ? 'text-emerald-700' : 'text-stone-400' }}">Langkah {{ $i + 1 }}</p>
                            <p class="text-sm font-bold text-stone-900">{{ $step }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="grid sm:grid-cols-2 gap-4 text-sm">
                    <div class="rounded-xl bg-stone-50 p-3.5"><span class="text-xs text-stone-500 block">Pelapor</span><strong>{{ $aduan->nama_warga }}</strong></div>
                    <div class="rounded-xl bg-stone-50 p-3.5"><span class="text-xs text-stone-500 block">Kategori</span><strong>{{ $aduan->kategori }}</strong></div>
                    <div class="sm:col-span-2 rounded-xl bg-stone-50 p-3.5"><span class="text-xs text-stone-500 block mb-1">Uraian</span>{{ $aduan->uraian }}</div>
                </div>

                @if($aduan->foto_bukti)
                    <div>
                        <p class="text-xs font-semibold text-stone-500 mb-2">Foto Laporan Warga</p>
                        <img src="{{ asset('storage/' . $aduan->foto_bukti) }}" class="rounded-xl max-h-72 border">
                    </div>
                @endif

                @if($aduan->status === 'Selesai' && $aduan->bukti_selesai)
                    <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 space-y-2">
                        <p class="text-xs font-bold uppercase text-emerald-800">Hasil &amp; Bukti Penyelesaian OPD</p>
                        <p class="text-sm text-stone-800">{{ $aduan->catatan_opd }}</p>
                        <img src="{{ asset('storage/' . $aduan->bukti_selesai) }}" class="rounded-xl max-h-72 border border-emerald-200">
                    </div>
                @endif
            </div>
        @endif
    </main>
</body>
</html>