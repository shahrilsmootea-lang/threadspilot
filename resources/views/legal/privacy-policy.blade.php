<x-legal-layout title="Notis Privasi">
    <div class="text-2xl font-extrabold text-teks-gelap mb-1">Notis Privasi ThreadPilot</div>
    <div class="text-xs text-teks-muted mb-6">Kemas kini terakhir: {{ now()->translatedFormat('d F Y') }} · Versi 1.0</div>

    <div class="bg-biru-tint text-biru-utama text-[12px] font-semibold px-4 py-3 rounded-btn mb-6">
        Notis ini disediakan dalam Bahasa Melayu dan English selaras dengan keperluan Akta Perlindungan Data Peribadi 2010 (Akta 709).
        This notice is provided in Bahasa Melayu and English per the Personal Data Protection Act 2010 (Act 709).
    </div>

    <h2>🇲🇾 Bahasa Melayu</h2>

    <h3>1. Data Yang Kami Kumpul</h3>
    <p>Kami mengumpul: nama, alamat e-mel, kata laluan (disulitkan), nombor telefon (jika diberikan), maklumat pembayaran diproses oleh CHIP Collect (kami tidak menyimpan nombor kad), token akses akaun Threads anda (disulitkan), gambar produk yang dimuat naik, dan data penggunaan (log klik pautan pendek — alamat IP disimpan sebagai hash bergaram, bukan mentah).</p>

    <h3>2. Tujuan Pemprosesan</h3>
    <ul>
        <li>Menyediakan perkhidmatan penjanaan caption AI dan penjadualan auto-post ke Threads.</li>
        <li>Memproses langganan dan pembayaran bulanan.</li>
        <li>Menghantar kod pengesahan (OTP) dan notifikasi berkaitan akaun.</li>
        <li>Menambah baik perkhidmatan melalui analitik penggunaan agregat.</li>
    </ul>

    <h3>3. Perkongsian Data</h3>
    <p>Kami berkongsi data dengan pihak ketiga berikut semata-mata untuk menyediakan perkhidmatan: CHIP Collect (pemprosesan pembayaran), Meta/Threads (penerbitan post bagi pihak anda melalui kebenaran OAuth anda), OpenAI (penjanaan teks caption — hanya kandungan yang anda masukkan, bukan data akaun peribadi), dan penyedia hosting/emel kami. Kami tidak menjual data peribadi anda kepada mana-mana pihak.</p>

    <h3>4. Penyimpanan Data</h3>
    <p>Data akaun disimpan selagi akaun anda aktif. Jika anda memadam akaun, data akan disimpan dalam tempoh gred (soft-delete) sebelum dipadam kekal, kecuali rekod yang wajib disimpan untuk pematuhan cukai/undang-undang.</p>

    <h3>5. Hak Anda</h3>
    <p>Di bawah Akta 709, anda berhak untuk mengakses, membetulkan, dan (dalam keadaan tertentu) memohon pemadaman data peribadi anda. Hubungi kami di privasi@threadpilot.my untuk sebarang permintaan.</p>

    <h3>6. Keselamatan</h3>
    <p>Token akaun Threads dan token pembayaran berulang disulitkan semasa disimpan. Kami menguatkuasakan had kadar (rate-limiting) untuk log masuk dan OTP bagi mengelakkan capaian tanpa kebenaran.</p>

    <hr class="my-8 border-border">

    <h2>🇬🇧 English</h2>

    <h3>1. Data We Collect</h3>
    <p>We collect: name, email address, password (hashed), phone number (if provided), payment information processed by CHIP Collect (we never store card numbers), your Threads account access token (encrypted), uploaded product images, and usage data (short-link click logs — IP addresses stored as a salted hash, never raw).</p>

    <h3>2. Purpose of Processing</h3>
    <ul>
        <li>Providing AI caption generation and Threads auto-posting scheduling services.</li>
        <li>Processing monthly subscriptions and payments.</li>
        <li>Sending verification codes (OTP) and account-related notifications.</li>
        <li>Improving the service through aggregate usage analytics.</li>
    </ul>

    <h3>3. Data Sharing</h3>
    <p>We share data with the following third parties solely to provide the service: CHIP Collect (payment processing), Meta/Threads (publishing posts on your behalf via your OAuth authorization), OpenAI (caption text generation — only the content you input, not personal account data), and our hosting/email providers. We do not sell your personal data to any party.</p>

    <h3>4. Data Retention</h3>
    <p>Account data is retained while your account is active. If you delete your account, data is retained during a grace period (soft-delete) before permanent deletion, except records required for tax/legal compliance.</p>

    <h3>5. Your Rights</h3>
    <p>Under Act 709, you have the right to access, correct, and (in certain circumstances) request deletion of your personal data. Contact us at privasi@threadpilot.my for any such request.</p>

    <h3>6. Security</h3>
    <p>Threads account tokens and recurring payment tokens are encrypted at rest. We enforce rate-limiting on login and OTP to prevent unauthorized access.</p>
</x-legal-layout>
