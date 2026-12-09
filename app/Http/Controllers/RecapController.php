<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RecapController extends Controller
{
    /**
     * Display the recap overview for all events.
     */
    public function index(): View
    {
        $events = Event::query()
            ->withCount([
                'guests',
                'guests as mahasiswa_count' => fn (Builder $query) => $query->where('category', 'Mahasiswa'),
                'guests as dosen_count' => fn (Builder $query) => $query->where('category', 'Dosen'),
                'guests as vip_count' => fn (Builder $query) => $query->where('category', 'Tamu VIP'),
                'guests as umum_count' => fn (Builder $query) => $query->where('category', 'Umum'),
            ])
            ->orderByDesc('date')
            ->get();

        $totalEvents = $events->count();
        $totalGuests = $events->sum('guests_count');
        $activeEvents = $events->where('status', 'aktif')->count();

        return view('rekap.index', compact('events', 'totalEvents', 'totalGuests', 'activeEvents'));
    }

    /**
     * Display the recap and statistics for a single event.
     */
    public function show(Request $request, Event $event): View
    {
        $search = $this->resolveSearch($request);
        $category = $this->resolveCategory($request);

        $guests = $this->filteredQuery($event, $search, $category)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = $event->guests()
            ->selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $totalGuests = $counts->sum();

        return view('rekap.show', compact('event', 'guests', 'counts', 'totalGuests', 'search', 'category'));
    }

    /**
     * Export the filtered guest recap as a CSV file.
     */
    public function export(Request $request, Event $event): StreamedResponse
    {
        $search = $this->resolveSearch($request);
        $category = $this->resolveCategory($request);

        $guests = $this->filteredQuery($event, $search, $category)
            ->orderBy('created_at')
            ->get();

        $filename = 'rekap-tamu-'.Str::slug($event->name).'-'.$event->date->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($guests) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['No', 'Nama', 'NIM/NIP/ID', 'Instansi/Asal', 'Kategori', 'No HP', 'Pesan/Kesan', 'Waktu Isi']);

            foreach ($guests as $index => $guest) {
                fputcsv($handle, [
                    $index + 1,
                    $guest->name,
                    $guest->identity_number,
                    $guest->institution,
                    $guest->category,
                    $guest->phone,
                    $guest->message,
                    $guest->created_at->format('d/m/Y H:i'),
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Build the filtered guest query for an event.
     */
    private function filteredQuery(Event $event, string $search, ?string $category): HasMany
    {
        return $event->guests()
            ->when($category, fn (Builder $query) => $query->where('category', $category))
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $query) use ($search) {
                    $term = '%'.$search.'%';

                    $query->where('name', 'like', $term)
                        ->orWhere('identity_number', 'like', $term)
                        ->orWhere('institution', 'like', $term);
                });
            });
    }

    /**
     * Resolve the search keyword from the request.
     */
    private function resolveSearch(Request $request): string
    {
        $search = $request->query('search');

        return is_string($search) ? trim($search) : '';
    }

    /**
     * Resolve and validate the category filter from the request.
     */
    private function resolveCategory(Request $request): ?string
    {
        $category = $request->query('category');

        return is_string($category) && in_array($category, Guest::CATEGORIES, true)
            ? $category
            : null;
    }
}
