<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['reservation'])->latest();

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtre par provider
        if ($request->filled('provider')) {
            $query->where('provider', $request->provider);
        }

        // Filtre par recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('reservation', function ($q) use ($search) {
                $q->where('nom_client', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })->orWhere('transaction_id', 'like', "%{$search}%");
        }

        $payments = $query->paginate(15)->withQueryString();

        // Totaux
        $totals = [
            'total'    => Payment::where('status', 'succeeded')->sum('amount'),
            'count'    => Payment::count(),
            'pending'  => Payment::where('status', 'pending')->count(),
            'failed'   => Payment::where('status', 'failed')->count(),
        ];

        return view('admin.payments.index', compact('payments', 'totals'));
    }
}
