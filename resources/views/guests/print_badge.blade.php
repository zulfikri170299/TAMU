<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak ID Card Tamu - {{ $guest->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        @media print {
            body { background: white !important; padding: 0 !important; }
            .no-print { display: none !important; }
            .print-badge { box-shadow: none !important; border: 1px solid #cbd5e1 !important; page-break-inside: avoid; }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex flex-col items-center justify-center p-6">

    <!-- Top Toolbar -->
    <div class="mb-6 flex items-center gap-3 no-print">
        <button onclick="window.print()" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow text-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            <span>Cetak Tiket / ID Card</span>
        </button>
        <button onclick="window.close()" class="px-4 py-2.5 bg-white hover:bg-slate-200 text-slate-700 font-bold rounded-xl border border-slate-300 text-sm">
            Tutup
        </button>
    </div>

    <!-- Badge Card Container -->
    <div class="print-badge w-80 bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden text-center relative">
        
        <!-- Header color banner -->
        <div class="p-4 text-white font-black tracking-wider text-xs uppercase" style="background-color: {{ $guest->classification ? $guest->classification->color_badge : '#1e293b' }};">
            {{ $guest->classification ? $guest->classification->name : 'TAMU UNDANGAN' }}
        </div>

        <div class="p-6">
            <!-- Event Name -->
            <p class="text-[10px] font-bold tracking-widest uppercase text-slate-400 mb-4">GUEST INVITATION PASS</p>

            <!-- QR Code -->
            <div class="inline-block p-3 bg-white border-2 border-dashed border-slate-300 rounded-2xl shadow-sm mb-4">
                <div id="qrcode"></div>
            </div>

            <!-- Code -->
            <p class="font-mono font-black text-blue-600 tracking-wider text-sm">{{ $guest->guest_code }}</p>

            <!-- Guest Name -->
            <h2 class="font-black text-slate-800 text-lg leading-tight mt-2">{{ $guest->name }}</h2>
            <p class="text-xs text-slate-500 font-medium mt-1">{{ $guest->institution ?? 'Undangan Terhormat' }}</p>

            <!-- Seat Box -->
            <div class="mt-6 pt-4 border-t border-slate-100 bg-slate-50 p-3 rounded-2xl border border-slate-200/80">
                <div class="text-center">
                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 block">KLASIFIKASI:</span>
                    <span class="text-sm font-black text-slate-800">{{ $guest->classification ? $guest->classification->name : '-' }}</span>
                </div>
            </div>

            <p class="text-[9px] text-slate-400 mt-5">Tunjukkan kartu ini kepada petugas saat memasuki venue acara.</p>
        </div>

        <div class="h-2 bg-slate-100"></div>
    </div>

    <script>
        new QRCode(document.getElementById("qrcode"), {
            text: "{{ $guest->guest_code }}",
            width: 130,
            height: 130,
            colorDark : "#0f172a",
            colorLight : "#ffffff",
            correctLevel : QRCode.CorrectLevel.H
        });
    </script>
</body>
</html>
