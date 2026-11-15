<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Cinema;
use App\Models\City;
use App\Models\Showtime;
use App\Models\Booking;
use App\Models\Food;
use App\Models\FoodOrder;
use App\Models\FoodOrderItem;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PublicController extends Controller
{
    /**
     * Homepage - Show movie listings.
     */
    public function index(Request $request)
    {
        $nowShowing = Movie::where('status', 'now_showing')
            ->orderBy('release_date', 'desc')
            ->get();

        $comingSoon = Movie::where('status', 'coming_soon')
            ->orderBy('release_date', 'asc')
            ->get();

        $promos = Promo::active()->get();

        return view('public.index', compact('nowShowing', 'comingSoon', 'promos'));
    }

    /**
     * Movie Detail - Show movie info + schedules.
     */
    public function movieDetail(Request $request, $id)
    {
        $movie = Movie::findOrFail($id);
        $selectedDate = $request->get('date', Carbon::today()->format('Y-m-d'));
        $selectedCity = $request->get('city', null);

        // Get 7 days from today
        $dates = [];
        for ($i = 0; $i < 7; $i++) {
            $dates[] = Carbon::today()->addDays($i);
        }

        // Get cities that have showtimes for this movie on selected date
        $showtimeQuery = Showtime::where('movie_id', $movie->id)
            ->whereDate('show_date', $selectedDate)
            ->with(['studio.cinema.city']);

        $showtimes = $showtimeQuery->get();

        // Group by Cinema
        $cinemaSchedules = [];
        foreach ($showtimes as $showtime) {
            $cinema = $showtime->studio->cinema;
            $cityName = $cinema->city->name;
            
            if ($selectedCity && $cityName !== $selectedCity) {
                continue;
            }

            $key = $cinema->id;
            if (!isset($cinemaSchedules[$key])) {
                $cinemaSchedules[$key] = [
                    'cinema' => $cinema,
                    'city' => $cityName,
                    'showtimes' => [],
                ];
            }
            $cinemaSchedules[$key]['showtimes'][] = $showtime;
        }

        // Available cities for filter
        $availableCities = City::whereHas('cinemas.studios.showtimes', function ($q) use ($movie, $selectedDate) {
            $q->where('movie_id', $movie->id)->whereDate('show_date', $selectedDate);
        })->get();

        return view('public.movie_detail', compact(
            'movie', 'dates', 'selectedDate', 'selectedCity',
            'cinemaSchedules', 'availableCities'
        ));
    }

    /**
     * Seat Selection Page.
     */
    public function selectSeat($showtimeId)
    {
        $showtime = Showtime::with(['movie', 'studio.cinema'])->findOrFail($showtimeId);
        $bookedSeats = $showtime->booked_seats;
        $allSeats = $showtime->studio->getSeatLabels();

        return view('public.select_seat', compact('showtime', 'bookedSeats', 'allSeats'));
    }

    /**
     * Process Booking.
     */
    public function processBooking(Request $request)
    {
        $request->validate([
            'showtime_id' => 'required|exists:showtimes,id',
            'seats' => 'required|array|min:1|max:6',
            'seats.*' => 'required|string',
            'payment_method' => 'required|string',
        ]);

        $showtime = Showtime::with('studio')->findOrFail($request->showtime_id);
        $bookedSeats = $showtime->booked_seats;

        // Verify seats are available
        foreach ($request->seats as $seat) {
            if (in_array($seat, $bookedSeats)) {
                return back()->with('error', "Kursi $seat sudah dipesan. Silakan pilih kursi lain.");
            }
        }

        $totalPrice = count($request->seats) * $showtime->price;

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'showtime_id' => $showtime->id,
            'total_price' => $totalPrice,
            'status' => 'confirmed',
            'booking_code' => Booking::generateBookingCode(),
            'seats_json' => json_encode($request->seats),
            'seat_count' => count($request->seats),
            'payment_method' => $request->payment_method,
        ]);

        return redirect()->route('public.ticket', $booking->id)
            ->with('success', 'Pemesanan berhasil! Berikut adalah e-ticket Anda.');
    }

    /**
     * Show E-Ticket.
     */
    public function showTicket($bookingId)
    {
        $booking = Booking::with(['showtime.movie', 'showtime.studio.cinema', 'user'])
            ->where('user_id', Auth::id())
            ->findOrFail($bookingId);

        return view('public.ticket', compact('booking'));
    }

    /**
     * Download E-Ticket as PDF.
     */
    public function downloadTicket($bookingId)
    {
        $booking = Booking::with(['showtime.movie', 'showtime.studio.cinema', 'user'])
            ->where('user_id', Auth::id())
            ->findOrFail($bookingId);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('public.ticket_pdf', compact('booking'));
        return $pdf->download('E-Ticket-' . $booking->booking_code . '.pdf');
    }

    /**
     * Booking History.
     */
    public function history()
    {
        $bookings = Booking::with(['showtime.movie', 'showtime.studio.cinema'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('public.history', compact('bookings'));
    }

    /**
     * Cinema List Page.
     */
    public function cinemas(Request $request)
    {
        $selectedCity = $request->get('city', null);
        $cities = City::with('cinemas')->get();
        
        $cinemas = Cinema::with('city')
            ->when($selectedCity, function ($q) use ($selectedCity) {
                $q->whereHas('city', fn($c) => $c->where('name', $selectedCity));
            })
            ->orderBy('name')
            ->get();

        return view('public.cinemas', compact('cities', 'cinemas', 'selectedCity'));
    }

    /**
     * m.food Index - Browse snacks & drinks.
     */
    public function mFoodIndex(Request $request)
    {
        $category = $request->get('category', 'all');
        $foods = Food::where('is_available', true)
            ->when($category != 'all', function ($q) use ($category) {
                $q->where('category', $category);
            })
            ->get();

        $cinemas = Cinema::orderBy('name')->get();

        return view('public.mfood.index', compact('foods', 'category', 'cinemas'));
    }

    /**
     * Process m.food Order.
     */
    public function orderFood(Request $request)
    {
        $request->validate([
            'cinema_id' => 'required|exists:cinemas,id',
            'items' => 'required|array',
            'items.*.id' => 'required|exists:foods,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $totalPrice = 0;
        $orderItems = [];

        foreach ($request->items as $item) {
            $food = Food::findOrFail($item['id']);
            $price = $food->price * $item['qty'];
            $totalPrice += $price;
            
            $orderItems[] = [
                'food_id' => $food->id,
                'quantity' => $item['qty'],
                'price' => $food->price,
            ];
        }

        $order = FoodOrder::create([
            'user_id' => Auth::id(),
            'cinema_id' => $request->cinema_id,
            'total_price' => $totalPrice,
            'status' => 'confirmed',
            'order_code' => FoodOrder::generateOrderCode(),
            'pickup_code' => strtoupper(substr(md5(uniqid()), 0, 6)),
        ]);

        foreach ($orderItems as $item) {
            $order->items()->create($item);
        }

        return redirect()->route('public.mfood.receipt', $order->id)
            ->with('success', 'Pesanan m.food berhasil! Silakan ambil di konter.');
    }

    /**
     * m.food Receipt.
     */
    public function mFoodReceipt($orderId)
    {
        $order = FoodOrder::with(['items.food', 'cinema', 'user'])
            ->where('user_id', Auth::id())
            ->findOrFail($orderId);

        return view('public.mfood.receipt', compact('order'));
    }

    /**
     * m.food History.
     */
    public function foodHistory()
    {
        $orders = FoodOrder::with(['items.food', 'cinema'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('public.mfood.history', compact('orders'));
    }
}
