<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seminar;
use App\Support\Uploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class SeminarController extends Controller
{
    // Menampilkan daftar seminar
    public function index(Request $request)
    {
        $data = $request->validate([
            'status' => 'nullable|in:open,closed',
        ]);

        $seminars = Seminar::withCount([
            'registrations',

            'registrations as approved_count' => fn ($query) =>
                $query->where('status', 'approved'),

        ])->when(
            $data['status'] ?? null,
            fn ($query, $status) =>
                $query->where('status', $status)

        )->latest()
         ->paginate(10)
         ->withQueryString();

        return response()->json($seminars);
    }


    // Menampilkan halaman tambah seminar
    public function create()
    {
        return response()->json([
            'message' => 'Form tambah seminar'
        ]);
    }


    // Menyimpan seminar baru
    public function store(Request $request)
    {
        $data = $this->validated($request);

        $request->validate([
            'event_date' => 'after:now',
            'registration_deadline' => 'after:now',
        ]);

        unset($data['poster']);

        $path = $request->hasFile('poster')
            ? Uploads::store(
                $request->file('poster'),
                'seminars',
                'public'
            )
            : null;

        try {
            $seminar = Seminar::create(
                $data + ['poster' => $path]
            );

        } catch (Throwable $e) {
            Uploads::remove($path, 'public');

            throw $e;
        }

        return response()->json([
            'message' => 'Seminar berhasil dibuat.',
            'data' => $seminar,
        ], 201);
    }


    // Menampilkan detail seminar
    public function show(Seminar $seminar)
    {
        $seminar->loadCount([
            'registrations',

            'registrations as approved_count' => fn ($query) =>
                $query->where('status', 'approved'),
        ]);

        return response()->json($seminar);
    }


    // Menampilkan halaman edit seminar
    public function edit(Seminar $seminar)
    {
        return response()->json($seminar);
    }


    // Memperbarui seminar
    public function update(Request $request, Seminar $seminar)
    {
        $data = $this->validated($request);

        unset($data['poster']);

        $path = $request->hasFile('poster')
            ? Uploads::store(
                $request->file('poster'),
                'seminars',
                'public'
            )
            : null;

        try {
            [$updated, $old] = DB::transaction(
                function () use ($seminar, $data, $path) {

                    $locked = Seminar::whereKey($seminar->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $approved = $locked->registrations()
                        ->where('status', 'approved')
                        ->count();

                    abort_if(
                        $data['quota'] < $approved,
                        409,
                        'Kuota tidak boleh di bawah jumlah peserta yang diterima.'
                    );

                    $old = $locked->poster;

                    $locked->fill($data);

                    if ($path !== null) {
                        $locked->poster = $path;
                    }

                    $locked->save();

                    return [$locked, $old];
                }
            );

        } catch (Throwable $e) {
            Uploads::remove($path, 'public');

            throw $e;
        }

        if ($path !== null) {
            Uploads::remove($old, 'public');
        }

        return response()->json([
            'message' => 'Seminar berhasil diperbarui.',
            'data' => $updated,
        ]);
    }


    // Menghapus seminar
    public function destroy(Seminar $seminar)
    {
        $old = DB::transaction(function () use ($seminar) {

            $locked = Seminar::whereKey($seminar->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if(
                $locked->registrations()->exists(),
                409,
                'Seminar sudah memiliki pendaftar.'
            );

            $old = $locked->poster;

            $locked->delete();

            return $old;
        });

        Uploads::remove($old, 'public');

        return response()->json([
            'message' => 'Seminar berhasil dihapus.'
        ]);
    }


    // Validasi input seminar
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:200',

            'description' => 'required|string',

            'speaker' => 'required|string|max:150',

            'event_date' => 'required|date',

            'registration_deadline' =>
                'required|date|before_or_equal:event_date',

            'location' => 'required|string|max:255',

            'price' =>
                'required|numeric|decimal:0,2|min:1|max:9999999999.99',

            'quota' =>
                'required|integer|min:1|max:4294967295',

            'poster' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'video_url' =>
                'nullable|url:http,https|max:500',

            'status' => 'required|in:open,closed',
        ]);
    }
}