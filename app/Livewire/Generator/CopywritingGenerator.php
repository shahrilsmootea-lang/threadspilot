<?php

namespace App\Livewire\Generator;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class CopywritingGenerator extends Component
{
    public string $genLength = 'Sederhana';

    public string $genTone = 'Santai';

    public string $genLang = 'Rojak';

    public string $productLink = 'https://shopee.com.my/serum-glow-x2';

    public int $captionIndex = 0;

    // TODO(Phase 7): ganti dengan panggilan sebenar ke CopywritingServiceInterface (OpenAI / fake mode).
    protected function sampleCaptions(): array
    {
        return [
            'Dah try banyak produk tapi kulit still kering & kusam? 😩 Serum ni beza. Formula ringan, cepat resap, glow terus dalam 3 hari pakai. Testimoni dah 200+ real customer, bukan paid promote random. Stock minggu ni terhad je — order sekarang sebelum sold out balik macam batch sebelum ni. 🛒✨',
            'Ramai dm tanya "produk ni betul-betul jalan ke?" — jawapan ringkas: YA. Customer repeat order sebab hasil nampak dalam masa singkat, bukan tunggu bulan. Harga masih promo minggu ni je, lepas ni naik balik. Jangan tunggu sampai orang lain habiskan stock dulu 👀',
            'PSA untuk yang tengah cari side income: affiliate program kami dah bayar 300+ orang bulan lepas. Tak perlu modal, tak perlu stock sendiri. Just share link, kami handle order & delivery. Slot terhad untuk cohort bulan ni.',
        ];
    }

    protected function hooks(): array
    {
        return [
            'Korang confirm pernah rasa masalah ni kan? 👀',
            'Jangan scroll lagi kalau nak glow macam artis 😍',
            'Real cerita: customer ni repeat order 5 kali sebulan.',
            'PSA untuk yang tengah cari side income part time...',
        ];
    }

    protected function hashtags(): array
    {
        return ['#jualanonline', '#peniagamalaysia', '#shopeemalaysia', '#tiktokshopmy', '#affiliatemarketing', '#bisnesonline'];
    }

    public function setLength(string $value): void
    {
        $this->genLength = $value;
    }

    public function setTone(string $value): void
    {
        $this->genTone = $value;
    }

    public function setLang(string $value): void
    {
        $this->genLang = $value;
    }

    public function generate(): void
    {
        $this->captionIndex++;
    }

    public function render()
    {
        $captions = $this->sampleCaptions();
        $caption = $captions[$this->captionIndex % count($captions)];

        return view('livewire.generator.copywriting-generator', [
            'captionText' => $caption,
            'captionLength' => mb_strlen($caption),
            'hooks' => $this->hooks(),
            'hashtags' => $this->hashtags(),
        ]);
    }
}
