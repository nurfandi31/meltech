<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Asta Seal — Identitas Pengembang
    |--------------------------------------------------------------------------
    |
    | "Asta Seal" adalah label khas aplikasi: segel bintang delapan penjuru
    | (asta = delapan) sebagai tanda karya PT. ASTA BRATA TEKNOLOGI.
    | Semua nilai dapat diubah melalui .env tanpa menyentuh kode.
    |
    */

    'creator' => [
        'name' => env('ASTA_CREATOR_NAME', 'PT. ASTA BRATA TEKNOLOGI'),
        'short' => env('ASTA_CREATOR_SHORT', 'ASTA BRATA'),
        'monogram' => env('ASTA_CREATOR_MONOGRAM', 'AB'),
        'label' => env('ASTA_CREATOR_LABEL', 'Dibuat oleh'),
        'url' => env('ASTA_CREATOR_URL', ''),
        'seal' => 'Asta Seal',
        'motto' => 'Delapan penjuru, satu karya.',
    ],

];
