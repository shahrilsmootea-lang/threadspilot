<?php

namespace App\Services\AI;

use App\Contracts\CopywritingServiceInterface;

/**
 * Guna semasa AI_FAKE_MODE=true — bagi hasil contoh konsisten tanpa panggil OpenAI sebenar,
 * supaya UI Generator boleh diuji sepenuhnya tanpa API key.
 */
class FakeCopywritingService implements CopywritingServiceInterface
{
    protected function captionsByTone(): array
    {
        return [
            'santai' => 'Dah try banyak produk tapi still tak jumpa yang sesuai? 😩 Yang ni beza. Ringan, senang guna, hasil nampak dalam masa singkat. Testimoni dah ratusan real customer. Stock minggu ni terhad je — order sekarang sebelum sold out balik macam batch sebelum ni. 🛒✨',
            'hardsell' => 'PSA: harga promo ni tamat malam ni. Ramai dah repeat order sebab hasil betul-betul nampak, bukan tunggu bulan. Jangan tunggu sampai orang lain habiskan stock dulu — order sekarang, sesal kemudian tak guna. 👀',
            'lucu' => 'Korang confirm pernah rasa masalah ni kan? 😆 Serius, aku pun dulu skeptical. Lepas try sekali, terus jadi peminat tegar. Jom join geng yang dah tukar haluan!',
            'formal' => 'Diperkenalkan: produk yang direka khas untuk keperluan harian anda. Dibangunkan berdasarkan penyelidikan dan maklum balas pelanggan sedia ada, ia menawarkan hasil yang konsisten dan boleh dipercayai.',
        ];
    }

    protected function hooks(): array
    {
        return [
            'Korang confirm pernah rasa masalah ni kan? 👀',
            'Jangan scroll lagi kalau nak hasil terbaik 😍',
            'Real cerita: customer ni repeat order berkali-kali.',
            'PSA untuk yang tengah cari solution terbaik...',
            'Rugi kalau tak baca ni sampai habis, serious.',
        ];
    }

    protected function hashtagsByNiche(): array
    {
        return [
            'fesyen' => ['#fesyenmalaysia', '#ootdmalaysia', '#peniagaonline'],
            'kecantikan' => ['#kecantikanmalaysia', '#skincaremy', '#glowup'],
            'makanan' => ['#makananmalaysia', '#foodiemy', '#jualanmakanan'],
            'gadget' => ['#gadgetmalaysia', '#teknologimy', '#jualangadget'],
            'kesihatan' => ['#kesihatanmalaysia', '#sihatselalu', '#produkkesihatan'],
            'parenting' => ['#parentingmalaysia', '#ibubapa', '#anakmalaysia'],
            'bisnes' => ['#bisnesonline', '#peniagamalaysia', '#usahawan'],
            'travel' => ['#travelmalaysia', '#percutianmy', '#wisatawan'],
        ];
    }

    public function generate(array $params): array
    {
        $tone = $params['tone'] ?? 'santai';
        $niche = $params['niche'] ?? 'bisnes';

        $caption = $this->captionsByTone()[$tone] ?? $this->captionsByTone()['santai'];
        $hashtags = $this->hashtagsByNiche()[$niche] ?? ['#jualanonline', '#peniagamalaysia', '#bisnesonline'];

        return [
            'caption' => $caption,
            'hooks' => $this->hooks(),
            'hashtags' => array_merge($hashtags, ['#shopeemalaysia', '#tiktokshopmy', '#affiliatemarketing']),
        ];
    }
}
