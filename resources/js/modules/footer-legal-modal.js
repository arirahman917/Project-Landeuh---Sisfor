let overlayBound = false;

const PRIVASI_HTML = `
<div class="space-y-4 text-sm leading-relaxed text-stone-800">
    <p>Selamat datang di Landeuh Village Riverside. Kami berkomitmen untuk melindungi dan menghormati privasi data pribadi Anda saat menggunakan layanan reservasi dan situs web kami.</p>
    <div class="space-y-2">
        <h4 class="font-bold text-stone-950 text-sm sm:text-base">1. Pengumpulan Informasi Pribadi</h4>
        <p class="text-sm text-stone-800">Kami mengumpulkan informasi yang Anda berikan saat melakukan pemesanan atau mendaftarkan akun, meliputi:</p>
        <ul class="list-disc list-inside pl-2 space-y-1 text-sm text-stone-800">
            <li><strong>Data Identitas &amp; Kontak:</strong> Nama lengkap pemesan, nama tamu yang menginap, nomor telepon / WhatsApp aktif, dan alamat email.</li>
            <li><strong>Data Akun &amp; Autentikasi:</strong> Kredensial akun terdaftar (Nama, Email, No.Telfon, &amp; Password) atau data profil dasar (Nama &amp; Email) apabila Anda masuk menggunakan Akun Google (Google OAuth).</li>
            <li><strong>Rincian Reservasi:</strong> Pilihan akomodasi atau paket corporate, tanggal check-in &amp; check-out, jumlah tamu, durasi menginap, serta pilihan metode pembayaran.</li>
        </ul>
    </div>
    <div class="space-y-2">
        <h4 class="font-bold text-stone-950 text-sm sm:text-base">2. Penggunaan Informasi Anda</h4>
        <p class="text-sm text-stone-800">Informasi yang kami kumpulkan digunakan semata-mata untuk tujuan operasional berikut:</p>
        <ul class="list-disc list-inside pl-2 space-y-1 text-sm text-stone-800">
            <li>Memproses, mengonfirmasi, dan mencatat reservasi kamar atau paket corporate Anda secara realtime.</li>
            <li>Memfasilitasi transaksi pembayaran yang aman melalui gateway pembayaran resmi.</li>
            <li>Mengirimkan konfirmasi pesanan dan dokumen E-Invoice (PDF) resmi ke nomor WhatsApp dan email Anda.</li>
            <li>Keperluan layanan pelanggan, koordinasi kedatangan tamu, serta proses administrasi penjadwalan ulang (reschedule).</li>
        </ul>
    </div>
    <div class="space-y-2">
        <h4 class="font-bold text-stone-950 text-sm sm:text-base">3. Berbagi Informasi dengan Mitra Resmi</h4>
        <p class="text-sm text-stone-800">Kami menjamin tidak akan menjual, menyewakan, atau menyalahgunakan data pribadi Anda kepada pihak lain. Data Anda hanya diteruskan ke mitra penyedia layanan resmi terintegrasi demi kelancaran transaksi reservasi:</p>
        <ul class="list-disc list-inside pl-2 space-y-1 text-sm text-stone-800">
            <li><strong>Payment Gateway (Midtrans):</strong> Untuk memproses transaksi perbankan (Virtual Account, QRIS, e-Wallet) dengan standar keamanan internasional PCI-DSS.</li>
            <li><strong>Layanan Notifikasi (WhatsApp API &amp; Layanan Email):</strong> Untuk mengirimkan notifikasi status pembayaran, tautan E-Invoice, dan konfirmasi pesanan Anda.</li>
        </ul>
    </div>
    <div class="space-y-2">
        <h4 class="font-bold text-stone-950 text-sm sm:text-base">4. Perlindungan &amp; Keamanan Data</h4>
        <p class="text-sm text-stone-800">Data pribadi dan riwayat pesanan Anda disimpan dalam basis data aman yang dilindungi enkripsi serta pembatasan hak akses digital ketat. Kami mengambil langkah-langkah preventif teknis dan organisasi untuk mencegah akses tidak sah, pengubahan, pengungkapan, atau penghancuran data tanpa izin.</p>
    </div>
    <div class="space-y-2">
        <h4 class="font-bold text-stone-950 text-sm sm:text-base">5. Cookie &amp; Penyimpanan Sesi (SessionStorage)</h4>
        <p class="text-sm text-stone-800">Situs kami menggunakan cookie sesi dan penyimpanan browser (sessionStorage) yang berfungsi menjaga sesi autentikasi pengguna, token keamanan transaksi (CSRF), serta memastikan data tanggal dan pilihan kamar Anda tersimpan utuh selama proses tahapan booking berlangsung.</p>
    </div>
</div>`;

const SYARAT_HTML = `
<div class="space-y-4 text-sm leading-relaxed text-stone-800">
    <p>Syarat &amp; ketentuan berikut mengatur penggunaan sistem pemesanan online dan aturan menginap di Landeuh Village Riverside. Dengan melakukan reservasi, Anda dianggap telah menyetujui seluruh ketentuan ini.</p>
    <div class="border-l-[3.5px] border-[#165b40] pl-4 my-4">
        <h4 class="font-bold text-stone-950 text-sm sm:text-base mb-2">Kebijakan reschedule dan pembatalan</h4>
        <ul class="list-disc pl-5 space-y-2 text-sm text-stone-800 leading-relaxed">
            <li>Seluruh pesanan yang telah dikonfirmasi dan dibayar bersifat <strong class="text-stone-950 font-bold">tidak dapat dibatalkan atau di-refund</strong> dengan alasan apa pun.</li>
            <li>Pelanggan <strong class="text-stone-950 font-bold">dapat mengajukan reschedule</strong> tanggal menginap.</li>
            <li>Pengajuan reschedule wajib diajukan oleh pelanggan <strong class="text-stone-950 font-bold">minimal H-3</strong> sebelum tanggal check-in.</li>
            <li>Persetujuan reschedule didasarkan pada <strong class="text-stone-950 font-bold">ketersediaan kamar</strong> di tanggal baru serta persetujuan resmi dari pihak Admin.</li>
            <li>Reschedule hanya berlaku dengan <strong class="text-stone-950 font-bold">durasi menginap (jumlah malam) yang sama</strong> dengan pemesanan awal.</li>
        </ul>
    </div>
    <div class="space-y-2">
        <h4 class="font-bold text-stone-950 text-sm sm:text-base">1. Ketentuan Check-In &amp; Check-Out</h4>
        <ul class="list-disc list-inside pl-2 space-y-1 text-sm text-stone-800">
            <li>Waktu Check-In resmi: pukul 14.00 – 21.00 WIB.</li>
            <li>Waktu Check-Out maksimal: pukul 12.00 WIB.</li>
            <li>Check-in di luar jam operasional standar wajib diinformasikan terlebih dahulu ke pihak pengelola.</li>
        </ul>
    </div>
    <div class="space-y-2">
        <h4 class="font-bold text-stone-950 text-sm sm:text-base">2. Aturan Umum Penginapan</h4>
        <ul class="list-disc list-inside pl-2 space-y-1 text-sm text-stone-800">
            <li>Dilarang keras membawa senjata tajam, senjata api, narkoba, bahan kimia berbahaya, dan hewan peliharaan ke dalam area Landeuh Village.</li>
            <li>Tamu berkewajiban menjaga kebersihan, ketertiban, dan ketenangan demi kenyamanan bersama serta tidak merusak keasrian alam sekitar sungai.</li>
            <li>Kerusakan fasilitas atau barang milik Landeuh Village akibat kelalaian tamu akan dikenakan denda sesuai dengan nilai kerusakan.</li>
        </ul>
    </div>
    <div class="space-y-2">
        <h4 class="font-bold text-stone-950 text-sm sm:text-base">3. Pembayaran &amp; Konfirmasi</h4>
        <p class="text-sm text-stone-800">Reservasi Anda hanya dianggap sah setelah pembayaran diverifikasi oleh sistem kami. Segala bentuk keterlambatan pembayaran di luar batas waktu sistem dapat menyebabkan reservasi dibatalkan otomatis.</p>
    </div>
</div>`;

export function closeFooterModal() {
    const overlay = document.getElementById('footer-modal-overlay');
    const container = document.getElementById('footer-modal-container');
    if (!overlay || !container) return;

    overlay.classList.add('pointer-events-none', 'opacity-0');
    overlay.classList.remove('opacity-100');
    container.classList.add('scale-95', 'opacity-0');
    container.classList.remove('scale-100', 'opacity-100');
}

export function openFooterModal(type) {
    const overlay = document.getElementById('footer-modal-overlay');
    const container = document.getElementById('footer-modal-container');
    const title = document.getElementById('footer-modal-title');
    const content = document.getElementById('footer-modal-content');
    if (!overlay || !container || !title || !content) return;

    if (!overlayBound) {
        overlayBound = true;
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) closeFooterModal();
        });
    }

    if (type === 'privasi') {
        title.innerText = 'Kebijakan Privasi Landeuh Village';
        content.innerHTML = PRIVASI_HTML;
    } else if (type === 'syarat') {
        title.innerText = 'Syarat & Ketentuan Layanan';
        content.innerHTML = SYARAT_HTML;
    }

    overlay.classList.remove('pointer-events-none', 'opacity-0');
    overlay.classList.add('opacity-100');
    container.classList.remove('scale-95', 'opacity-0');
    container.classList.add('scale-100', 'opacity-100');
}
