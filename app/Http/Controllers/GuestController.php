<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
// app/Http/Controllers/GuestController.php

  public function dashboard(Request $request)
    {
        $exchangeRate = 4000;

        // Totals
        $totalGuests = Guest::count();
        $attendedGuests = Guest::where('attended', true)->count();
        $totalUSD = Guest::sum('money_usd') + (Guest::sum('money_khr') / $exchangeRate);
        $totalKHR = Guest::sum('money_khr') + (Guest::sum('money_usd') * $exchangeRate);
        $pureUSD = Guest::sum('money_usd');
        $pureKHR = Guest::sum('money_khr');

        // ========= Filtering, Sorting, Search =========
        $query = Guest::query();

        if ($request->attended !== null && $request->attended !== '') {
            $query->where('attended', $request->attended);
        }

        if ($request->sort) {
            switch ($request->sort) {
                case 'usd_asc': $query->orderBy('money_usd', 'asc'); break;
                case 'usd_desc': $query->orderBy('money_usd', 'desc'); break;
                case 'khr_asc': $query->orderBy('money_khr', 'asc'); break;
                case 'khr_desc': $query->orderBy('money_khr', 'desc'); break;
            }
        }

        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $guests = $query->orderBy('name')->paginate(20)->withQueryString();

        // AJAX: return only table
        if ($request->ajax()) {
            return view('guests.table', [
                'guests' => $guests,
                'showActions' => false
            ])->render();
        }

        return view('dashboard', compact(
            'totalGuests', 'attendedGuests', 'totalUSD', 'totalKHR', 'pureUSD', 'pureKHR', 'guests'
        ));
    }


public function index(Request $request)
{
    $search = $request->query('search');

    $guests = Guest::when($search, function ($q, $search) {
        return $q->where('name', 'like', "%$search%");
    })
    ->orderBy('name')
    ->paginate(20)
    ->withQueryString();

    if ($request->ajax()) {
        // Return only the table
        return view('guests.table', ['guests' => $guests, 'showActions' => true]);
    }
    return view('guests.index', compact('guests', 'search'));
}

    public function create()
    {
        return view('guests.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'money_usd' => 'nullable|numeric',
            'money_khr' => 'nullable|numeric',
            'note' => 'nullable|string'
        ]);

        $moneyUSD = $request->money_usd ?? 0;
        $moneyKHR = $request->money_khr ?? 0;

        Guest::create([
            'attended' => $moneyUSD > 0 || $moneyKHR > 0,
            'name' => $request->name,
            'money_usd' => $moneyUSD,
            'money_khr' => $moneyKHR,
            'note' => $request->note
        ]);

        return redirect()->route('guests.index')->with('success', 'Guest added!');
    }

    public function edit(Guest $guest)
    {
        return view('guests.edit', compact('guest'));
    }

    public function update(Request $request, Guest $guest)
    {
        $request->validate([
            'money_usd' => 'nullable|numeric',
            'money_khr' => 'nullable|numeric',
            'note' => 'nullable|string'
        ]);

        $moneyUSD = $request->money_usd ?? 0;
        $moneyKHR = $request->money_khr ?? 0;

        $guest->update([
            // Auto mark attended if any money is entered
            'attended' => $moneyUSD > 0 || $moneyKHR > 0,
            'money_usd' => $moneyUSD,
            'money_khr' => $moneyKHR,
            'note' => $request->note
        ]);

        return redirect()->route('guests.index')->with('success','Guest updated!');
    }

}
