<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selesaikan Pembayaran - Unggul</title>
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23427AB5'><path d='M19 7h-3V6a4 4 0 0 0-8 0v1H5a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2zm-9-1a2 2 0 0 1 4 0v1h-4V6zm9 14H5V9h14v11z'/></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="Mid-client-XXXXX">
    </script>
</head>

<body class="bg-[#FBFBFE]">
    @include('layouts.navbar')

    <main class="py-8 container mx-auto px-4">
        <div class="max-w-md mx-auto">
            <div
                class="bg-white rounded-[2.5rem] border border-slate-50 shadow-[0_20px_50px_rgba(0,0,0,0.05)] overflow-hidden transition-all duration-300 hover:shadow-[0_20px_60px_rgba(66,122,181,0.12)]">

                <!-- Header -->
                <div class="bg-[#427AB5] p-7 text-white text-center">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fa-solid fa-file-invoice-dollar text-xl"></i>
                    </div>
                    <h1 class="text-xl font-black tracking-tight">Ringkasan Bayar</h1>
                    <p class="text-blue-100 text-xs opacity-75 mt-1">{{ $order->number }}</p>
                </div>

                <!-- Konten -->
                <div class="p-8">
                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                            <span class="text-slate-400 text-sm font-medium">Metode</span>
                            <span class="text-slate-800 text-sm font-bold">Midtrans</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-900 font-bold">Total Tagihan</span>
                            <span class="text-[#427AB5] text-xl font-black">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <!-- Tombol -->
                    <button id="pay-button"
                        class="w-full bg-[#427AB5] text-white py-4 rounded-2xl font-bold text-base shadow-lg shadow-blue-200/50 hover:bg-[#356291] hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-lock text-xs"></i>
                        Bayar Sekarang
                    </button>

                    <div class="flex items-center justify-center gap-2 mt-6 opacity-40">
                        <i class="fa-solid fa-shield-halved text-[10px]"></i>
                        <span class="text-[9px] uppercase tracking-[0.2em] font-bold">Secure Payment</span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script type="text/javascript">
        var payButton = document.getElementById('pay-button');
        payButton.addEventListener('click', function() {
            // snapToken didapat dari Controller
            window.snap.pay('{{ $snapToken }}', {
                onSuccess: function(result) {
                    /* Ke halaman sukses buatanmu sendiri */
                    window.location.href = "{{ route('payment.success') }}";
                },
                onPending: function(result) {
                    /* Ke halaman menunggu pembayaran jika perlu */
                    alert("Menunggu pembayaran Anda!");
                },
                onError: function(result) {
                    /* Ke halaman error atau alert */
                    alert("Pembayaran gagal!");
                },
                onClose: function() {
                    /* User menutup popup tanpa bayar */
                    alert('Anda menutup popup tanpa menyelesaikan pembayaran');
                }
            });
        });
    </script>
</body>

</html>
