<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SeminarController extends Controller
{
    // Menampilkan seminar yang tersedia
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:100',
            'kategori' => ['nullable', 'string', Rule::in(Seminar::KATEGORI)],
            'availability' => 'nullable|in:available,full',
            'sort' => 'nullable|in:upcoming,newest,price_low,price_high',
        ]);

        $search = $validated['search'] ?? null;
        $kategori = $validated['kategori'] ?? null;
        $availability = $validated['availability'] ?? null;
        $sort = $validated['sort'] ?? 'upcoming';

        $seminars = Seminar::withCount([
            'registrations as approved_count' => fn ($query) =>
                $query->where('status', 'approved'),

        ])->where('status', 'open')
          ->where('registration_deadline', '>=', now())
          ->where('event_date', '>', now())
          ->when($search, function ($query) use ($search) {
              $keyword = '%' . $search . '%';

              $query->where(function ($query) use ($keyword) {
                  $query->where('title', 'like', $keyword)
                      ->orWhere('description', 'like', $keyword)
                      ->orWhere('speaker', 'like', $keyword)
                      ->orWhere('location', 'like', $keyword);
              });
          })
          ->when($kategori, fn ($query) => $query->where('kategori', $kategori))
          ->when($availability === 'available', function ($query) {
              $query->whereRaw(
                  '(select count(*) from registrations '
                  . 'where registrations.seminar_id = seminars.id '
                  . "and registrations.status = 'approved') < seminars.quota"
              );
          })
          ->when($availability === 'full', function ($query) {
              $query->whereRaw(
                  '(select count(*) from registrations '
                  . 'where registrations.seminar_id = seminars.id '
                  . "and registrations.status = 'approved') >= seminars.quota"
              );
          })
          ->when($sort === 'newest', fn ($query) =>
              $query->orderByDesc('created_at')
          )
          ->when($sort === 'price_low', fn ($query) =>
              $query->orderBy('price')
          )
          ->when($sort === 'price_high', fn ($query) =>
              $query->orderByDesc('price')
          )
          ->when($sort === 'upcoming', fn ($query) =>
              $query->orderBy('event_date')
          )
          ->orderBy('id')
          ->paginate(10)
          ->withQueryString()
          ->withPath(route('peserta.seminars.index'));

        if ($request->expectsJson()) {
            return response()->json($seminars);
        }

        return view('peserta.seminars.index', compact(
            'seminars',
            'search',
            'availability',
            'kategori',
            'sort'
        ));
    }


    // Menampilkan detail seminar
    public function show(Request $request, Seminar $seminar)
    {
        $seminar->loadCount([
            'registrations as approved_count' => fn ($query) =>
                $query->where('status', 'approved'),
        ]);

        $registration = $request->user()
            ->registrations()
            ->with('payment')
            ->where('seminar_id', $seminar->id)
            ->first();

        if ($request->expectsJson()) {
            return response()->json($seminar);
        }

        return view(
            'peserta.seminars.show',
            compact('seminar', 'registration')
        );
    }
}
