<?php

$role = \App\Models\Role::where('name', 'Guru')->firstOrFail();

$user = \App\Models\User::updateOrCreate(
    ['email' => 'guru@gmail.com'],
    [
        'name' => 'Guru Informatika',
        'password' => \Illuminate\Support\Facades\Hash::make('Guru12345'),
        'role_id' => $role->id,
    ]
);

echo "Akun Guru berhasil disimpan: " . $user->email;
