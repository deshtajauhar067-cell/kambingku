<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
   public function update(ProfileUpdateRequest $request): RedirectResponse
{
    $validated = $request->validated();

    // Tambahkan WhatsApp ke data validasi
    $validated['whatsapp_number'] = $request->whatsapp_number;

    // Isi nilai user
    $request->user()->fill($validated);

    // Jika email berubah → reset verifikasi email
    if ($request->user()->isDirty('email')) {
        $request->user()->email_verified_at = null;
    }

    // Simpan perubahan
    $request->user()->save();

    return Redirect::route('profile.edit')->with('status', 'profile-updated');
}


}
