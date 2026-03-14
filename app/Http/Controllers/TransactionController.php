<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('creator')->latest('date')->latest('id')->get();
        return view('admin.transactions.index', compact('transactions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:income,expense',
            'date' => 'required|date',
        ]);

        $validated['created_by'] = Auth::id();
        $transaction = Transaction::create($validated);

        // Send Discord Webhook Notification
        $setting = Setting::first();
        if ($setting && $setting->discord_webhook_url) {
            $formattedAmount = 'Rp ' . number_format($transaction->amount, 0, ',', '.');
            $typeEmoji = $transaction->type === 'income' ? '🟢' : '🔴';
            $typeName = $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran';
            
            $message = [
                'content' => "{$typeEmoji} **Transaksi Baru Masuk!**\n\n**Jenis:** {$typeName}\n**Nominal:** {$formattedAmount}\n**Keterangan:** {$transaction->description}\n**Dicatat Oleh:** " . Auth::user()->name . "\n**Tanggal:** " . \Carbon\Carbon::parse($transaction->date)->format('d-m-Y')
            ];

            try {
                Http::post($setting->discord_webhook_url, $message);
            } catch (\Exception $e) {
                // Ignore connection errors so it doesn't break the app
            }
        }

        return back()->with('success', 'Data transaksi berhasil ditambahkan.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return back()->with('success', 'Transaksi berhasil dihapus ke Recycle Bin.');
    }
}
