<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    public function index(): View
    {
        $send_request = Http::get('http://localhost:8000/api/v1/users');
        $response = $send_request->json();

        $data = collect($response['data'] ?? [])->map(function ($item) {
            return (object) $item;
        });

        return view('users.index', compact('data'));
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function show($id): View
    {
        return $this->edit($id);
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'name'          => 'required',
                'email'         => 'required|email',
                'password'      => 'required',
                'address'       => 'required',
                'house_number'  => 'required',
                'phone_number'  => 'required',
                'city'          => 'required',
                'roles'         => 'required',
            ]);

            $send_request = Http::asForm()->post('http://localhost:8000/api/v1/users', $validated);
            $response = $send_request->json() ?? [];

            if (($response['success'] ?? false) === true) {
                return redirect()->route('users.index')->with('success', 'Data berhasil disimpan ke server');
            }

            return redirect()->route('users.index')->with('error', 'Data gagal disimpan. Response: ' . json_encode($response));
        } catch (\Exception $e) {
            return redirect()->route('users.index')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id): View
    {
        $send_request = Http::get("http://localhost:8000/api/v1/users/{$id}");
        $response = $send_request->json();
        $data = $response['data'] ?? [];

        // ✅ Pastikan nama key sesuai dengan yang di Blade
        $data = [
            'id'            => $data['id'] ?? null,
            'name'          => $data['name'] ?? '',
            'email'         => $data['email'] ?? '',
            'password'      => '',
            'address'       => $data['address'] ?? '',
            'house_number'  => $data['house_number'] ?? '',
            'phone_number'  => $data['phone_number'] ?? '',
            'city'          => $data['city'] ?? '',
            'roles'         => $data['roles'] ?? '',
        ];

        return view('users.edit', compact('data'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $validated = $request->validate([
            'name'          => 'required',
            'email'         => 'required|email',
            'address'       => 'required',
            'house_number'  => 'required',
            'phone_number'  => 'required',
            'city'          => 'required',
            'roles'         => 'required',
        ]);

        $data = $validated;
        $data['password'] = $request->filled('password') ? $request->password : '12345678';

        $send_request = Http::asForm()->patch("http://localhost:8000/api/v1/users/{$id}", $data);
        $response = $send_request->json() ?? [];

        if (($response['success'] ?? false) === true) {
            return redirect()->route('users.index')->with('success', 'Data Berhasil Diperbarui');
        }

        return redirect()->route('users.index')->with('error', 'Data gagal diperbarui. Response: ' . json_encode($response));
    }

    public function destroy($id): RedirectResponse
    {
        $send_request = Http::delete("http://localhost:8000/api/v1/users/{$id}");
        $response = $send_request->json() ?? [];

        // ✅ FIX: Cek sukses lewat status atau field success
        if ($send_request->successful() || ($response['success'] ?? false) === true) {
            return redirect()->route('users.index')->with('success', 'Data berhasil dihapus');
        }

        return redirect()->route('users.index')->with('error', 'Data gagal dihapus. Response: ' . json_encode($response));
    }
}
