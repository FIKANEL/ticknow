<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Cinema;
use App\Models\City;
use App\Models\Studio;
use App\Models\Showtime;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Admin Dashboard with stats.
     */
    public function dashboard()
    {
        $totalMovies = Movie::count();
        $totalCinemas = Cinema::count();
        $totalBookings = Booking::count();
        $totalRevenue = Booking::where('status', 'confirmed')->sum('total_price');
        $totalCustomers = User::where('role', 'customer')->count();

        // Revenue this month
        $monthlyRevenue = Booking::where('status', 'confirmed')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('total_price');

        // Recent bookings
        $recentBookings = Booking::with(['user', 'showtime.movie', 'showtime.studio.cinema'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Bookings per day (last 7 days) for chart
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $count = Booking::whereDate('created_at', $date)->count();
            $revenue = Booking::where('status', 'confirmed')
                ->whereDate('created_at', $date)->sum('total_price');
            $chartData[] = [
                'date' => $date->format('d M'),
                'count' => $count,
                'revenue' => $revenue,
            ];
        }

        // Movie popularity (by bookings)
        $popularMovies = Movie::withCount(['showtimes as booking_count' => function ($q) {
            $q->join('bookings', 'showtimes.id', '=', 'bookings.showtime_id')
              ->where('bookings.status', 'confirmed');
        }])->orderByDesc('booking_count')->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalMovies', 'totalCinemas', 'totalBookings', 'totalRevenue',
            'totalCustomers', 'monthlyRevenue', 'recentBookings', 'chartData',
            'popularMovies'
        ));
    }

    // =========================================================================
    // MOVIE MANAGEMENT
    // =========================================================================

    public function movies()
    {
        $movies = Movie::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.movies.index', compact('movies'));
    }

    public function createMovie()
    {
        return view('admin.movies.create');
    }

    public function storeMovie(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'rating' => 'required|in:SU,R13,D17,D21',
            'synopsis' => 'nullable|string',
            'poster' => 'nullable|image|max:2048',
            'trailer_url' => 'nullable|url',
            'release_date' => 'nullable|date',
            'status' => 'required|in:now_showing,coming_soon,ended',
            'format' => 'required|in:2D,3D,IMAX',
        ]);

        $data = $request->except('poster');

        if ($request->hasFile('poster')) {
            $path = $request->file('poster')->store('posters', 'public');
            $data['poster'] = 'storage/' . $path;
        }

        Movie::create($data);
        return redirect()->route('admin.movies')->with('success', 'Film berhasil ditambahkan!');
    }

    public function editMovie($id)
    {
        $movie = Movie::findOrFail($id);
        return view('admin.movies.edit', compact('movie'));
    }

    public function updateMovie(Request $request, $id)
    {
        $movie = Movie::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'rating' => 'required|in:SU,R13,D17,D21',
            'synopsis' => 'nullable|string',
            'poster' => 'nullable|image|max:2048',
            'trailer_url' => 'nullable|url',
            'release_date' => 'nullable|date',
            'status' => 'required|in:now_showing,coming_soon,ended',
            'format' => 'required|in:2D,3D,IMAX',
        ]);

        $data = $request->except('poster');

        if ($request->hasFile('poster')) {
            $path = $request->file('poster')->store('posters', 'public');
            $data['poster'] = 'storage/' . $path;
        }

        $movie->update($data);
        return redirect()->route('admin.movies')->with('success', 'Film berhasil diperbarui!');
    }

    public function deleteMovie($id)
    {
        Movie::findOrFail($id)->delete();
        return redirect()->route('admin.movies')->with('success', 'Film berhasil dihapus!');
    }

    // =========================================================================
    // SHOWTIME MANAGEMENT
    // =========================================================================

    public function showtimes(Request $request)
    {
        $showtimes = Showtime::with(['movie', 'studio.cinema'])
            ->orderBy('show_date', 'desc')
            ->orderBy('show_time', 'asc')
            ->paginate(20);

        return view('admin.showtimes.index', compact('showtimes'));
    }

    public function createShowtime()
    {
        $movies = Movie::where('status', '!=', 'ended')->get();
        $studios = Studio::with('cinema')->get();
        return view('admin.showtimes.create', compact('movies', 'studios'));
    }

    public function storeShowtime(Request $request)
    {
        $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'studio_id' => 'required|exists:studios,id',
            'show_date' => 'required|date',
            'show_time' => 'required',
            'price' => 'required|integer|min:0',
        ]);

        Showtime::create($request->all());
        return redirect()->route('admin.showtimes')->with('success', 'Jadwal tayang berhasil ditambahkan!');
    }

    public function deleteShowtime($id)
    {
        Showtime::findOrFail($id)->delete();
        return redirect()->route('admin.showtimes')->with('success', 'Jadwal tayang berhasil dihapus!');
    }

    // =========================================================================
    // CINEMA MANAGEMENT
    // =========================================================================

    public function cinemasList()
    {
        $cinemas = Cinema::with('city')->orderBy('name')->paginate(15);
        $cities = City::all();
        return view('admin.cinemas.index', compact('cinemas', 'cities'));
    }

    public function storeCinema(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'city_id' => 'required|exists:cities,id',
            'address' => 'nullable|string|max:500',
        ]);

        Cinema::create($request->all());
        return redirect()->route('admin.cinemas')->with('success', 'Bioskop berhasil ditambahkan!');
    }

    public function deleteCinema($id)
    {
        Cinema::findOrFail($id)->delete();
        return redirect()->route('admin.cinemas')->with('success', 'Bioskop berhasil dihapus!');
    }

    // =========================================================================
    // BOOKING MANAGEMENT
    // =========================================================================

    public function bookings(Request $request)
    {
        $bookings = Booking::with(['user', 'showtime.movie', 'showtime.studio.cinema'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, function ($q) use ($request) {
                $q->where('booking_code', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', '%' . $request->search . '%'));
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function updateBookingStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Status booking berhasil diperbarui!');
    }

    // =========================================================================
    // REPORTS
    // =========================================================================

    public function reports(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));

        $bookings = Booking::with(['showtime.movie', 'showtime.studio.cinema'])
            ->where('status', 'confirmed')
            ->whereBetween('created_at', [$startDate, Carbon::parse($endDate)->endOfDay()])
            ->get();

        $totalRevenue = $bookings->sum('total_price');
        $totalTickets = $bookings->sum('seat_count');

        // Revenue per movie
        $revenueByMovie = $bookings->groupBy(fn($b) => $b->showtime->movie->title)
            ->map(fn($group) => [
                'revenue' => $group->sum('total_price'),
                'tickets' => $group->sum('seat_count'),
            ]);

        // Revenue per cinema
        $revenueByCinema = $bookings->groupBy(fn($b) => $b->showtime->studio->cinema->name)
            ->map(fn($group) => [
                'revenue' => $group->sum('total_price'),
                'tickets' => $group->sum('seat_count'),
            ]);

        return view('admin.reports', compact(
            'bookings', 'totalRevenue', 'totalTickets',
            'revenueByMovie', 'revenueByCinema', 'startDate', 'endDate'
        ));
    }

    /**
     * Web Settings.
     */
    public function settings()
    {
        $settings = \App\Models\Setting::all();
        return view('admin.settings', compact('settings'));
    }

    /**
     * Update Web Settings.
     */
    public function updateSettings(Request $request)
    {
        $data = $request->except('_token');
        
        foreach ($data as $key => $value) {
            \App\Models\Setting::where('key', $key)->update(['value' => $value]);
        }

        return back()->with('success', 'Pengaturan web berhasil diperbarui.');
    }

    /**
     * Food Management (m.food).
     */
    public function foods()
    {
        $foods = \App\Models\Food::paginate(10);
        return view('admin.foods.index', compact('foods'));
    }

    public function createFood()
    {
        return view('admin.foods.create');
    }

    public function storeFood(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'category' => 'required|in:snack,drink,combo,other',
            'price' => 'required|integer',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('public/foods');
            $data['image'] = str_replace('public/', 'storage/', $path);
        }

        \App\Models\Food::create($data);

        return redirect()->route('admin.foods')->with('success', 'Menu m.food berhasil ditambahkan.');
    }

    public function editFood($id)
    {
        $food = \App\Models\Food::findOrFail($id);
        return view('admin.foods.edit', compact('food'));
    }

    public function updateFood(Request $request, $id)
    {
        $food = \App\Models\Food::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string',
            'category' => 'required|in:snack,drink,combo,other',
            'price' => 'required|integer',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('public/foods');
            $data['image'] = str_replace('public/', 'storage/', $path);
        }

        $food->update($data);

        return redirect()->route('admin.foods')->with('success', 'Menu m.food berhasil diperbarui.');
    }

    public function deleteFood($id)
    {
        $food = \App\Models\Food::findOrFail($id);
        $food->delete();
        return back()->with('success', 'Menu m.food berhasil dihapus.');
    }

    // =========================================================================
    // PROMO MANAGEMENT
    // =========================================================================

    public function promos()
    {
        $promos = \App\Models\Promo::orderBy('sort_order')->paginate(10);
        return view('admin.promos.index', compact('promos'));
    }

    public function createPromo()
    {
        return view('admin.promos.create');
    }

    public function storePromo(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'badge_text' => 'required|string|max:50',
            'badge_color' => 'required|string|max:20',
            'gradient_from' => 'required|string|max:20',
            'gradient_to' => 'required|string|max:20',
            'icon' => 'required|string|max:50',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'sort_order' => 'nullable|integer',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');
        \App\Models\Promo::create($data);

        return redirect()->route('admin.promos')->with('success', 'Promo berhasil ditambahkan!');
    }

    public function editPromo($id)
    {
        $promo = \App\Models\Promo::findOrFail($id);
        return view('admin.promos.edit', compact('promo'));
    }

    public function updatePromo(Request $request, $id)
    {
        $promo = \App\Models\Promo::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'badge_text' => 'required|string|max:50',
            'badge_color' => 'required|string|max:20',
            'gradient_from' => 'required|string|max:20',
            'gradient_to' => 'required|string|max:20',
            'icon' => 'required|string|max:50',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'sort_order' => 'nullable|integer',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');
        $promo->update($data);

        return redirect()->route('admin.promos')->with('success', 'Promo berhasil diperbarui!');
    }

    public function deletePromo($id)
    {
        \App\Models\Promo::findOrFail($id)->delete();
        return back()->with('success', 'Promo berhasil dihapus!');
    }
}
