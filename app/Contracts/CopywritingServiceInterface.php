<?php

namespace App\Contracts;

interface CopywritingServiceInterface
{
    /**
     * Jana caption + hooks + hashtags berdasarkan tetapan pengguna.
     *
     * $params: niche, length (pendek|sederhana|panjang), tone (santai|hardsell|lucu|formal),
     * language (bm|en|rojak), product_link (nullable).
     *
     * @return array{caption: string, hooks: array<int, string>, hashtags: array<int, string>}
     */
    public function generate(array $params): array;
}
