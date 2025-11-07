<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile.index');
    }

    /**
     * Menampilkan form untuk mengedit profil.
     */
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Memperbarui data profil pengguna.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_hp' => 'required|string|max:15',
            'Pekerjaan' => 'nullable|string|max:255',
            'rekening' => 'nullable|string|max:100',
            'nama_bank' => 'nullable|string|max:100',
        ]);

        $user->update($validated);

        // Logika untuk ganti password jika diisi
        if ($request->filled('current_password')) {
            $request->validate([
                'current_password' => ['required', 'current_password'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);
            $user->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updateFoto(Request $request)
    {
        $request->validate(['foto' => 'image|max:2048']);
        $user = auth()->user();
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('foto-profil', 'public');
            $user->foto_url = '/storage/' . $path;
            $user->save();
        }
        return back()->with('success', 'Foto profil berhasil diubah');
    }

    public function destroy($id)
    {
        $notif = Notifikasi::where('user_id', auth()->id())->findOrFail($id);
        $notif->delete();
        return back()->with('success', 'Notifikasi dihapus');
    }

    /**
     * Mengirim balasan notifikasi ke admin.
     */
    public function replyToNotification(Request $request, $id)
    {
        $originalNotif = Notifikasi::findOrFail($id);
        $request->validate(['pesan_balasan' => 'required|string|max:1000']);

        // Kirim notifikasi balasan ke semua admin
        $admins = User::where('is_admin', true)->get();
        foreach ($admins as $admin) {
            Notifikasi::create([
                'user_id' => $admin->id,
                'sender_id' => auth()->id(), // Pengirim adalah user yang membalas
                'pesan' => "Balasan dari {$originalNotif->user->nama} (Notif #{$originalNotif->id}): " . $request->pesan_balasan,
            ]);
        }
        return back()->with('success', 'Balasan Anda telah terkirim ke admin.');
    }
}