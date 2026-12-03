<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    /**
     * Perbarui data diri siswa (hanya foto profil, kelas, no. telepon, dan password opsional).
     */
    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_profile_photo' => ['nullable', 'boolean'],
            'grade_class' => ['required', 'string', 'max:50'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'required_with:current_password', 'string', 'min:6', 'confirmed'],
        ], [
            'profile_photo.image' => 'Foto profil harus berupa file gambar.',
            'profile_photo.mimes' => 'Format foto profil harus JPG, JPEG, PNG, atau WEBP.',
            'profile_photo.max' => 'Ukuran foto profil maksimal 2 MB.',
            'grade_class.required' => 'Kelas wajib diisi.',
            'grade_class.max' => 'Nama kelas maksimal 50 karakter.',
            'phone_number.max' => 'Nomor telepon maksimal 20 karakter.',
            'current_password.required_with' => 'Password saat ini wajib diisi untuk mengganti password.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required_with' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator, 'profileUpdate')
                ->withInput($request->except(['current_password', 'password', 'password_confirmation']));
        }

        $validated = $validator->validated();

        $student = $user->student ?? Student::create([
            'user_id' => $user->id,
            'nis' => 'NIS-'.str_pad((string) $user->id, 5, '0', STR_PAD_LEFT),
            'full_name' => $user->name,
            'grade_class' => $validated['grade_class'],
            'gender' => 'L',
        ]);

        $userUpdates = [];

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $userUpdates['profile_photo'] = $request->file('profile_photo')->store('profile-photos', 'public');
        } elseif ($request->boolean('remove_profile_photo')) {
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $userUpdates['profile_photo'] = null;
        }

        if (! empty($validated['password'])) {
            $userUpdates['password'] = Hash::make($validated['password']);
        }

        DB::transaction(function () use ($user, $student, $userUpdates, $validated): void {
            if (! empty($userUpdates)) {
                $user->update($userUpdates);
            }

            $phone = isset($validated['phone_number']) ? trim($validated['phone_number']) : null;

            $student->update([
                'grade_class' => trim($validated['grade_class']),
                'phone_number' => $phone !== '' ? $phone : null,
            ]);

            $student->enrollMandatoryPramuka();
        });

        $message = ! empty($validated['password'])
            ? 'Data diri dan password berhasil diperbarui!'
            : 'Data diri berhasil diperbarui!';

        return redirect()->route('student.dashboard')->with('success', $message);
    }

    /**
     * Ganti password akun siswa secara langsung.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.different' => 'Password baru harus berbeda dari password saat ini.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator, 'passwordUpdate');
        }

        $validated = $validator->validated();

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('student.dashboard')
            ->with('success', 'Password akun Anda berhasil diperbarui!');
    }
}
