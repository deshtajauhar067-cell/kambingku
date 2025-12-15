<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function download(Order $order)
    {
        // Optional: pastikan hanya seller / buyer terkait yang bisa download
        // if (auth()->id() !== $order->buyer_id && auth()->id() !== $order->product->seller_id) {
        //     abort(403);
        // }

        $pdf = Pdf::loadView('invoice.order', compact('order'))
                    ->setPaper('A4', 'portrait');

        return $pdf->download('invoice-order-' . $order->id . '.pdf');
    }
}
