<?php

namespace Modules\Lamaran\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Modules\Lamaran\Http\Requests\LamaranRequest;
use Modules\Lamaran\Models\Lamaran;
use Modules\Lowongan\Models\Lowongan;
use RuntimeException;

class LamaranController extends Controller
{
    public function index(): View
    {
        return view('lamaran::index', [
            'lowongans' => Lowongan::orderBy('posisi')->get(),
            'isAdmin' => auth()->user()->role === 'admin',
        ]);
    }

    public function data(): JsonResponse
    {
        $lamarans = $this->visibleLamarans()
            ->with(['user:id,name,email', 'lowongan:id,posisi,perusahaan,lokasi_kerja'])
            ->latest()
            ->get()
            ->map(function (Lamaran $lamaran): array {
                return [
                    'id' => $lamaran->id,
                    'user_id' => $lamaran->user_id,
                    'user_name' => $lamaran->user->name,
                    'lowongan_id' => $lamaran->lowongan_id,
                    'posisi' => $lamaran->lowongan->posisi,
                    'perusahaan' => $lamaran->lowongan->perusahaan,
                    'deskripsi_lamaran' => $lamaran->deskripsi_lamaran,
                    'nama_cv' => $lamaran->nama_cv,
                    'cv_url' => $lamaran->cv_file ? Storage::disk('public')->url($lamaran->cv_file) : null,
                    'created_at' => $lamaran->created_at->format('d-m-Y H:i'),
                    'can_edit' => auth()->user()->role === 'pelamar' && $lamaran->user_id === auth()->id(),
                    'can_delete' => auth()->user()->role === 'admin' || $lamaran->user_id === auth()->id(),
                ];
            });

        return response()->json(['data' => $lamarans]);
    }

    public function store(LamaranRequest $request): JsonResponse
    {
        abort_unless($request->user()->role === 'pelamar', 403);

        $lamaran = new Lamaran($request->safe()->except('cv_file'));
        $lamaran->user_id = $request->user()->id;
        $this->storeCv($request, $lamaran);
        $lamaran->save();

        return response()->json([
            'message' => 'Lamaran berhasil dikirim.',
            'data' => ['id' => $lamaran->id],
        ], 201);
    }

    public function update(LamaranRequest $request, int $id): JsonResponse
    {
        abort_unless($request->user()->role === 'pelamar', 403);

        $lamaran = $this->visibleLamarans()->findOrFail($id);
        $oldCv = $lamaran->cv_file;
        $lamaran->fill($request->safe()->except('cv_file'));
        $this->storeCv($request, $lamaran);
        $lamaran->save();

        if ($oldCv && $oldCv !== $lamaran->cv_file) {
            $this->deleteCv($oldCv);
        }

        return response()->json(['message' => 'Lamaran berhasil diperbarui.']);
    }

    public function destroy(int $id): JsonResponse
    {
        $lamaran = $this->visibleLamarans()->findOrFail($id);
        $cvFile = $lamaran->cv_file;
        $lamaran->delete();

        if ($cvFile) {
            $this->deleteCv($cvFile);
        }

        return response()->json(['message' => 'Lamaran berhasil dihapus.']);
    }

    private function visibleLamarans(): Builder
    {
        $query = Lamaran::query();

        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }

        return $query;
    }

    private function storeCv(LamaranRequest $request, Lamaran $lamaran): void
    {
        if (! $request->hasFile('cv_file')) {
            return;
        }

        $path = $request->file('cv_file')->store('cv', 'public');

        if (! $path) {
            throw new RuntimeException('CV gagal disimpan. Silakan coba kembali.');
        }

        $lamaran->cv_file = $path;
        $lamaran->nama_cv = $request->file('cv_file')->getClientOriginalName();
    }

    private function deleteCv(string $path): void
    {
        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException('File CV gagal dihapus.');
        }
    }
}
