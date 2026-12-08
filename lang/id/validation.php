<?php

/*
 * Pesan validasi berbahasa Indonesia.
 * Dipakai otomatis karena APP_LOCALE=id. Nama kolom (:attribute) diambil dari
 * nama yang sudah ditulis di controller, misalnya "tanggal check-out".
 */

return [
    'accepted'             => ':Attribute wajib disetujui.',
    'after'                => ':Attribute harus setelah :date.',
    'after_or_equal'       => ':Attribute harus sama dengan atau setelah :date.',
    'alpha_dash'           => ':Attribute hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
    'array'                => ':Attribute harus berupa daftar.',
    'before'               => ':Attribute harus sebelum :date.',
    'before_or_equal'      => ':Attribute harus sama dengan atau sebelum :date.',
    'between'              => [
        'numeric' => ':Attribute harus antara :min dan :max.',
        'string'  => ':Attribute harus antara :min dan :max karakter.',
        'file'    => ':Attribute harus antara :min dan :max kilobyte.',
        'array'   => ':Attribute harus berisi :min sampai :max item.',
    ],
    'boolean'              => ':Attribute harus bernilai ya atau tidak.',
    'confirmed'            => 'Konfirmasi :attribute tidak cocok.',
    'current_password'     => 'Password lama salah.',
    'date'                 => ':Attribute bukan tanggal yang valid.',
    'different'            => ':Attribute dan :other harus berbeda.',
    'digits'               => ':Attribute harus :digits digit.',
    'digits_between'       => ':Attribute harus antara :min dan :max digit.',
    'email'                => ':Attribute harus berupa alamat email yang valid.',
    'exists'               => ':Attribute yang dipilih tidak ditemukan.',
    'file'                 => ':Attribute harus berupa file.',
    'filled'               => ':Attribute wajib diisi.',
    'image'                => ':Attribute harus berupa gambar.',
    'in'                   => ':Attribute yang dipilih tidak valid.',
    'integer'              => ':Attribute harus berupa bilangan bulat.',
    'lowercase'            => ':Attribute harus huruf kecil.',
    'max'                  => [
        'numeric' => ':Attribute maksimal :max.',
        'string'  => ':Attribute maksimal :max karakter.',
        'file'    => ':Attribute maksimal :max kilobyte.',
        'array'   => ':Attribute maksimal berisi :max item.',
    ],
    'mimes'                => ':Attribute harus berformat: :values.',
    'mimetypes'            => ':Attribute harus berformat: :values.',
    'min'                  => [
        'numeric' => ':Attribute minimal :min.',
        'string'  => ':Attribute minimal :min karakter.',
        'file'    => ':Attribute minimal :min kilobyte.',
        'array'   => ':Attribute minimal berisi :min item.',
    ],
    'not_in'               => ':Attribute yang dipilih tidak valid.',
    'numeric'              => ':Attribute harus berupa angka.',
    'password'             => [
        'letters'       => ':Attribute harus mengandung huruf.',
        'mixed'         => ':Attribute harus mengandung huruf besar dan huruf kecil.',
        'numbers'       => ':Attribute harus mengandung angka.',
        'symbols'       => ':Attribute harus mengandung simbol.',
        'uncompromised' => ':Attribute ini pernah bocor di internet. Gunakan password lain.',
    ],
    'regex'                => 'Format :attribute tidak valid.',
    'required'             => ':Attribute wajib diisi.',
    'required_if'          => ':Attribute wajib diisi jika :other adalah :value.',
    'required_with'        => ':Attribute wajib diisi jika :values diisi.',
    'required_without'     => ':Attribute wajib diisi jika :values kosong.',
    'same'                 => ':Attribute dan :other harus sama.',
    'size'                 => [
        'numeric' => ':Attribute harus :size.',
        'string'  => ':Attribute harus :size karakter.',
        'file'    => ':Attribute harus :size kilobyte.',
        'array'   => ':Attribute harus berisi :size item.',
    ],
    'string'               => ':Attribute harus berupa teks.',
    'unique'               => ':Attribute sudah digunakan.',
    'uploaded'             => ':Attribute gagal diunggah.',
    'url'                  => 'Format :attribute tidak valid.',

    'custom'     => [],
    'attributes' => [],
];
