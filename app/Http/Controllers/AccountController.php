<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    /**
     * Menampilkan halaman pengaturan akun.
     */
    public function edit()
    {
        $user = auth()->user();

        return view('account.edit', compact('user'));
    }

    /**
     * Memperbarui informasi akun dan foto profil.
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'phone' => [
                'nullable',
                'string',
                'regex:/^[0-9]{1,12}$/',
            ],

            'identity_number' => [
                'nullable',
                'string',
                'max:30',
            ],

            'address' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka dan maksimal 12 digit.',
            'identity_number.max' => 'Nomor identitas maksimal 30 karakter.',
            'address.max' => 'Alamat maksimal 1000 karakter.',
            'avatar.image' => 'File harus berupa gambar.',
            'avatar.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'avatar.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Simpan foto baru jika pengguna mengunggah foto.
        if ($request->hasFile('avatar')) {

            $oldAvatar = $user->avatar_path;

            $newAvatar = $request->file('avatar')
                ->store('avatars', 'public');

            $validated['avatar_path'] = $newAvatar;

            unset($validated['avatar']);

            $user->update($validated);

            // Hapus foto lama setelah foto baru berhasil disimpan.
            if ($oldAvatar) {
                Storage::disk('public')->delete($oldAvatar);
            }
        } else {

            unset($validated['avatar']);

            $user->update($validated);
        }

        return redirect()
            ->route('account.edit')
            ->with('success', 'Informasi akun berhasil diperbarui.');
    }
}
