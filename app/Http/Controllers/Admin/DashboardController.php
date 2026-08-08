<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman cetak resi / invoice untuk pesanan.
     */
    public function printReceipt($transaction_id)
    {
        $order = Order::with('items')->where('transaction_id', $transaction_id)->firstOrFail();
        return view('admin.print_receipt', compact('order'));
    }

    public function paymentProof(Request $request, Order $order)
    {
        abort_unless($order->payment_proof_path, 404);

        $disk = Storage::disk('public');
        abort_unless($disk->exists($order->payment_proof_path), 404);

        if ($request->query('download') === '1') {
            return $disk->download($order->payment_proof_path);
        }

        return $disk->response($order->payment_proof_path);
    }
}
