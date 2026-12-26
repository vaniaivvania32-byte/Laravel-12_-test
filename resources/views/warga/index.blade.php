<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SUBA – Suara Badung</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-100 text-stone-800 antialiased">
    {{-- Header & Navigasi --}}
    <header class="bg-[#4a0e0e] text-white sticky top-0 z-30 shadow">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-amber-400 text-[#4a0e0e] font-black flex items-center justify-center text-sm">
                    SB
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-lg leading-none">SUBA</span>
                        <span class="text-[10px] font-bold uppercase bg-amber-400 text-[#4a0e0e] px-2 py-0.5 rounded-full">Suara Badung</span>
                    </div>
                    <p class="text-[11px] text-amber-100/80 mt-0.5">Pemerintah Kabupaten Badung • Laravel</p>
                </div>
            </div>

            <nav class="flex flex-wrap gap-2 text-xs sm:text-sm">
                <a href="{{ route('home') }}" class="px-4 py-2 rounded-xl bg-amber-400 text-[#4a0e0e] font-bold">
                    Warga (Chat &amp; Beranda)
                </a>
                <a href="{{ route('aduan.lacak') }}" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20">
                    Lacak Tiket
                </a>
                <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20">
                    Dashboard Admin &amp; OPD
                </a>
            </nav>
        </div>
    </header>

    {{-- Hero Section (Mirip Prototipe) --}}
    <section class="bg-gradient-to-br from-[#7c1d18] via-[#6b1713] to-[#4a0e0e] text-white py-12 px-4">
        <div class="max-w-4xl mx-auto text-center space-y-5">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 text-xs text-amber-200 border border-white/15">
                <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                Layanan Pengaduan Cepat &amp; Transparan Kabupaten Badung
            </div>

            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight">
                SUBA – <span class="text-amber-300">Suara Badung</span>
            </h1>
            <p class="text-sm sm:text-base text-red-100/90 max-w-2xl mx-auto leading-relaxed">
                Sampaikan aduan infrastruktur, banjir, kebersihan, kesehatan, maupun layanan publik lewat obrolan singkat—lalu pantau solusi dan bukti kerja OPD.
            </p>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3 max-w-2xl mx-auto pt-2">
                <button type="button" onclick="mulaiChat()"
                        class="px-6 py-3.5 rounded-2xl bg-amber-400 hover:bg-amber-300 text-[#4a0e0e] font-bold text-sm shadow">
                    Mulai Chat
                </button>

                <form action="{{ route('aduan.lacak') }}" method="GET" class="flex-1 flex items-center bg-white rounded-2xl p-1.5 shadow">
                    <input type="text" name="kode" required placeholder="Lacak Kode (SUBA-2026-...)"
                           class="flex-1 px-3.5 py-2 text-sm text-stone-900 font-mono uppercase focus:outline-none">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-stone-900 text-white text-xs font-semibold hover:bg-stone-800">
                        Cek
                    </button>
                </form>
            </div>

            <div class="grid grid-cols-3 gap-4 max-w-xl mx-auto pt-6 border-t border-white/15 text-center">
                <div><div class="text-xl font-extrabold">6 Kecamatan</div><div class="text-[11px] text-red-100/75">Terintegrasi OPD</div></div>
                <div><div class="text-xl font-extrabold">Real-time</div><div class="text-[11px] text-red-100/75">Pelacakan Tiket</div></div>
                <div><div class="text-xl font-extrabold">Proof-of-Work</div><div class="text-[11px] text-red-100/75">Wajib Bukti Foto</div></div>
            </div>
        </div>
    </section>

    {{-- 4 Kartu Alur --}}
    <section class="max-w-6xl mx-auto px-4 -mt-6 relative z-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl p-5 shadow border border-stone-200/80">
                <div class="text-xs font-bold text-[#7c1d18] mb-1">1. Lapor via Chat</div>
                <p class="text-xs text-stone-600">Dipandu langkah singkat tanpa formulir birokrasi panjang.</p>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow border border-stone-200/80">
                <div class="text-xs font-bold text-[#7c1d18] mb-1">2. Auto-Routing OPD</div>
                <p class="text-xs text-stone-600">Otomatis ke PUPR, DLHK, Dinkes, Dinsos, atau Disdukcapil.</p>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow border border-stone-200/80">
                <div class="text-xs font-bold text-[#7c1d18] mb-1">3. Pantau SLA Timer</div>
                <p class="text-xs text-stone-600">Setiap tiket tercatat dengan batas waktu penanganan.</p>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow border border-stone-200/80">
                <div class="text-xs font-bold text-[#7c1d18] mb-1">4. Proof-of-Work</div>
                <p class="text-xs text-stone-600">Wajib unggah foto hasil lapangan sebelum ditutup.</p>
            </div>
        </div>
    </section>

    {{-- Ruang Chat SUBA (Terhubung ke Laravel POST /aduan) --}}
    <section id="chatSection" class="max-w-4xl mx-auto px-4 py-10">
        <div class="bg-white rounded-3xl shadow-lg border border-stone-200 overflow-hidden">
            <div class="bg-[#5c1410] text-white px-6 py-4 flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-base">Asisten SUBA – Kabupaten Badung</h2>
                    <p class="text-xs text-amber-200/90">Jawab 4 langkah di bawah, lalu kirim untuk terbitkan kode tiket</p>
                </div>
                <button type="button" onclick="location.reload()" class="text-xs px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20">
                    Reset Chat
                </button>
            </div>

            @if($errors->any())
                <div class="m-4 rounded-2xl bg-red-50 border border-red-200 p-4 text-xs text-red-800 space-y-1">
                    <div class="font-bold">Gagal mengirim laporan:</div>
                    @foreach($errors->all() as $err)
                        <div>• {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <div id="messages" class="p-6 space-y-4 max-h-[380px] overflow-y-auto bg-stone-50">
                <div class="flex gap-3 max-w-[85%]">
                    <div class="h-9 w-9 rounded-full bg-[#7c1d18] text-amber-300 font-bold text-xs flex items-center justify-center shrink-0">SB</div>
                    <div class="bg-white border border-stone-200 rounded-2xl rounded-tl-sm px-4 py-3 text-sm shadow-xs">
                        Untuk memulai laporan, ketik <strong>Nama Lengkap</strong> kamu di kolom bawah lalu klik Kirim.
                    </div>
                </div>
            </div>

            <form id="subaForm" action="{{ route('aduan.store') }}" method="POST" enctype="multipart/form-data" class="p-4 bg-white border-t border-stone-200 space-y-3">
                @csrf
                <input type="hidden" name="nama_warga" id="nama_warga">
                <input type="hidden" name="no_hp" id="no_hp">
                <input type="hidden" name="kecamatan" id="kecamatan">
                <input type="hidden" name="desa" id="desa">
                <input type="hidden" name="kategori" id="kategori">
                <input type="hidden" name="uraian" id="uraian">

                <div id="quickChips" class="hidden flex flex-wrap gap-2"></div>

                <div id="uploadRow" class="hidden items-center justify-between gap-3 rounded-2xl bg-amber-50 border border-amber-200 px-4 py-2.5">
                    <div class="text-xs text-amber-950 font-medium">
                        Langkah terakhir: lampirkan foto bukti (opsional) lalu klik <strong>Terbitkan Tiket</strong>.
                    </div>
                    <input type="file" name="foto_bukti" accept="image/*" class="text-xs">
                </div>

                <div class="flex gap-2">
                    <input type="text" id="chatInput" placeholder="Ketik jawaban kamu di sini..."
                           class="flex-1 rounded-2xl border border-stone-300 px-4 py-3 text-sm focus:border-[#7c1d18] focus:outline-none">
                    <button type="button" id="btnChatAction" onclick="handleChatStep()"
                            class="px-6 py-3 rounded-2xl bg-[#7c1d18] hover:bg-[#5c1410] text-white font-bold text-sm">
                        Kirim
                    </button>
                </div>
            </form>
        </div>
    </section>

    <script>
        let step = 0; // 0: nama, 1: hp, 2: kecamatan, 3: desa, 4: kategori, 5: uraian, 6: siap submit
        const messages = document.getElementById('messages');
        const input = document.getElementById('chatInput');
        const chips = document.getElementById('quickChips');
        const uploadRow = document.getElementById('uploadRow');
        const btnAction = document.getElementById('btnChatAction');

        function mulaiChat() {
            document.getElementById('chatSection').scrollIntoView({ behavior: 'smooth' });
            input.focus();
        }

        function botSay(html) {
            const el = document.createElement('div');
            el.className = 'flex gap-3 max-w-[85%]';
            el.innerHTML = `<div class="h-9 w-9 rounded-full bg-[#7c1d18] text-amber-300 font-bold text-xs flex items-center justify-center shrink-0">SB</div>
                            <div class="bg-white border border-stone-200 rounded-2xl rounded-tl-sm px-4 py-3 text-sm shadow-xs">${html}</div>`;
            messages.appendChild(el);
            messages.scrollTop = messages.scrollHeight;
        }

        function userSay(text) {
            const el = document.createElement('div');
            el.className = 'flex justify-end';
            el.innerHTML = `<div class="bg-[#5c1410] text-white rounded-2xl rounded-tr-sm px-4 py-2.5 text-sm max-w-[80%]">${text}</div>`;
            messages.appendChild(el);
            messages.scrollTop = messages.scrollHeight;
        }

        function setChips(items, targetId, nextMsg, nextStep) {
            chips.innerHTML = '';
            chips.classList.remove('hidden');
            items.forEach(val => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'px-3 py-1.5 rounded-full text-xs font-semibold bg-stone-100 hover:bg-amber-100 border border-stone-300';
                b.textContent = val;
                b.onclick = () => {
                    document.getElementById(targetId).value = val;
                    userSay(val);
                    chips.classList.add('hidden');
                    botSay(nextMsg);
                    step = nextStep;
                };
                chips.appendChild(b);
            });
        }

        function handleChatStep() {
            if (step === 6) {
                btnAction.disabled = true;
                btnAction.textContent = 'Mengirim...';
                document.getElementById('subaForm').submit();
                return;
            }

            const val = input.value.trim();
            if (!val) return input.focus();
            userSay(val);
            input.value = '';

            if (step === 0) {
                document.getElementById('nama_warga').value = val;
                botSay('Sip! Sekarang masukkan <strong>Nomor WhatsApp</strong> kamu.');
                step = 1;
            } else if (step === 1) {
                document.getElementById('no_hp').value = val;
                botSay('Di <strong>Kecamatan</strong> mana kejadian ini berada?');
                setChips(['Kuta','Kuta Selatan','Kuta Utara','Mengwi','Abiansemal','Petang'], 'kecamatan', 'Ketik nama <strong>Desa / Kelurahan</strong>.', 3);
                step = 2;
            } else if (step === 2) {
                document.getElementById('kecamatan').value = val;
                botSay('Ketik nama <strong>Desa / Kelurahan</strong>.');
                step = 3;
            } else if (step === 3) {
                document.getElementById('desa').value = val;
                botSay('Pilih <strong>Kategori</strong> aduan.');
                setChips(['Infrastruktur','Kebersihan','Kesehatan','Bansos','Dukcapil'], 'kategori', 'Ceritakan <strong>uraian singkat masalah</strong> di lapangan.', 5);
                step = 4;
            } else if (step === 4) {
                document.getElementById('kategori').value = val;
                botSay('Ceritakan <strong>uraian singkat masalah</strong> di lapangan.');
                step = 5;
            } else if (step === 5) {
                document.getElementById('uraian').value = val;
                botSay('Mantap! Kalau ada foto bukti, unggah di atas lalu klik <strong>Terbitkan Tiket</strong>.');
                uploadRow.classList.remove('hidden');
                uploadRow.classList.add('flex');
                btnAction.textContent = 'Terbitkan Tiket';
                btnAction.classList.replace('bg-[#7c1d18]', 'bg-emerald-700');
                step = 6;
            }
        }

        input.addEventListener('keydown', e => {
            if (e.key === 'Enter') {
                e.preventDefault();
                handleChatStep();
            }
        });
    </script>
</body>
</html>