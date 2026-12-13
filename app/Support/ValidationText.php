<?php

namespace App\Support;

class ValidationText
{
    public const MESSAGES = [
        'required'  => ':attribute wajib diisi.',
        'email'     => 'Format :attribute tidak valid.',
        'unique'    => ':attribute sudah terdaftar.',
        'confirmed' => 'Konfirmasi :attribute tidak cocok.',
        'regex'     => 'Format :attribute tidak valid (contoh: 081234567890).',
        'max'       => ':attribute terlalu panjang.',
        'min'       => ':attribute minimal :min karakter.',
        'digits'    => ':attribute harus 6 digit angka.',
    ];

    public const ATTRIBUTES = [
        'name'          => 'Nama lengkap',
        'email'         => 'Email',
        'password'      => 'Password',
        'phone'         => 'Nomor telepon',
        'store_name'    => 'Nama toko',
        'store_address' => 'Alamat toko',
        'identifier'    => 'Email / nomor telepon',
        'code'          => 'Kode verifikasi',
    ];
}
