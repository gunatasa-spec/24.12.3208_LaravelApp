<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventController extends Controller
{
    // Halaman detail event
    public function show(Event $event)
    {
        $categories = Category::all();

        return view('event-detail', compact('event', 'categories'));
    }

    // Halaman checkout
    public function checkout(Event $event)
    {
        return view('checkout', compact('event'));
    }

    public function processCheckout(Request $request, Event $event)
    {
        if ($event->stock <= 0) {
            return redirect()->route('events.show', $event)
                ->with('error', 'Maaf, tiket untuk event ini sudah habis.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
        ]);

        $orderId = 'TRX-' . strtoupper(Str::random(6));
        while (Transaction::where('order_id', $orderId)->exists()) {
            $orderId = 'TRX-' . strtoupper(Str::random(6));
        }

        $totalPrice = $event->price + 5000;

        $transaction = Transaction::create([
            'event_id' => $event->id,
            'order_id' => $orderId,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'total_price' => $totalPrice,
            'status' => 'Success',
        ]);

        $event->decrement('stock');

        return redirect()->route('ticket.show', $transaction);
    }
}
