<?php

namespace Modules\Lowongan\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Lowongan\Http\Requests\LowonganRequest;
use Modules\Lowongan\Models\Lowongan;

class LowonganController extends Controller
{
    public function index(Request $request): View
    {
        $lowongans = Lowongan::query()
            ->when($request->filled('q'), function ($query) use ($request): void {
                $search = $request->string('q')->toString();
                $query->where(function ($query) use ($search): void {
                    $query->where('posisi', 'like', "%{$search}%")
                        ->orWhere('perusahaan', 'like', "%{$search}%")
                        ->orWhere('lokasi_kerja', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('lowongan::index', compact('lowongans'));
    }

    public function create(): View
    {
        return view('lowongan::create');
    }

    public function store(LowonganRequest $request): RedirectResponse
    {
        Lowongan::create($request->validated());

        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil ditambahkan.');
    }

    public function edit(Lowongan $lowongan): View
    {
        return view('lowongan::edit', compact('lowongan'));
    }

    public function update(LowonganRequest $request, Lowongan $lowongan): RedirectResponse
    {
        $lowongan->update($request->validated());

        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function destroy(Lowongan $lowongan): RedirectResponse
    {
        $lowongan->delete();

        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil dihapus.');
    }
}
