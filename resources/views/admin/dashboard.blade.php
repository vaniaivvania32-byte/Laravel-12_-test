<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard OPD – SUBA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-100 text-stone-800 antialiased">
    <header class="bg-red-950 text-white border-b-4 border-amber-400">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-lg font-bold">SUBA – Dashboard Admin &amp; OPD</h1>
            <div class="flex gap-2 text-sm">
                <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20">Aduan</a>
                <a href="{{ route('aduan.lacak') }}" class="px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20">Lacak Tiket</a>
                <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-lg bg-amber-400 text-red-950 font-semibold">Dashboard OPD</a>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8 space-y-6">
        @if(session('success'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-900 font-medium">{{ session('success') }}</div>
        @endif

        <div class="grid grid-cols-3 gap-4">
            <div class="rounded-2xl bg-white border p-4"><p class="text-xs text-stone-500">Total Tiket</p><p class="text-2xl font-bold">{{ $aduans->count() }}</p></div>
            <div class="rounded-2xl bg-white border p-4"><p class="text-xs text-stone-500">Diproses</p><p class="text-2xl font-bold text-amber-700">{{ $aduans->where('status','!=','Selesai')->count() }}</p></div>
            <div class="rounded-2xl bg-white border p-4"><p class="text-xs text-stone-500">Selesai</p><p class="text-2xl font-bold text-emerald-700">{{ $aduans->where('status','Selesai')->count() }}</p></div>
        </div>

        <div class="rounded-2xl bg-white border shadow-sm overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-stone-50 text-xs uppercase text-stone-500 border-b">
                    <tr>
                        <th class="px-4 py-3">Tiket</th>
                        <th class="px-4 py-3">Wilayah &amp; OPD</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Tutup Tiket + Bukti</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($aduans as $item)
                        <tr class="align-top">
                            <td class="px-4 py-4 font-mono font-bold text-red-900 whitespace-nowrap">
                                {{ $item->kode_tiket }}
                                <div class="font-sans text-xs font-normal text-stone-500">{{ $item->nama_warga }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-medium">{{ $item->kecamatan }} — {{ $item->desa }}</div>
                                <div class="text-xs text-stone-500">{{ $item->opd_tujuan }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $item->status === 'Selesai' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="px-4 py-4 min-w-[270px]">
                                @if($item->status === 'Selesai')
                                    <span class="text-xs text-emerald-800 font-medium">Selesai: {{ $item->catatan_opd }}</span>
                                @else
                                    <form action="{{ route('admin.selesai', $item->id) }}" method="POST" enctype="multipart/form-data" class="space-y-2">
                                        @csrf
                                        <input type="text" name="catatan_opd" required placeholder="Catatan solusi OPD..." class="w-full rounded-lg border px-2.5 py-1.5 text-xs">
                                        <div class="flex gap-2">
                                            <input type="file" name="bukti_selesai" accept="image/*" required class="text-xs w-full">
                                            <button class="rounded-lg bg-emerald-700 text-white px-3 py-1.5 text-xs font-semibold">Selesai</button>
                                        </div>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>