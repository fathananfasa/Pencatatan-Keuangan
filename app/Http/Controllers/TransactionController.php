<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $month = $this->validMonth($request->string('month')->toString());
        $type = in_array($request->string('type')->toString(), ['expense', 'income'], true)
            ? $request->string('type')->toString()
            : 'all';
        $user = $request->user();
        $query = $user->transactions()->forMonth($month);

        $transactions = $query->with('category')
            ->when($type !== 'all', fn ($query) => $query->where('type', $type))
            ->latest('occurred_at')->latest('id')->paginate(25)->withQueryString();
        $monthTransactions = $user->transactions()->forMonth($month);

        return view('transactions.index', [
            'transactions' => $transactions,
            'month' => $month,
            'type' => $type,
            'categories' => $user->categories()->active()->get(),
            'monthOptions' => collect(range(0, 5))->mapWithKeys(function (int $offset): array {
                $date = now('Asia/Jakarta')->startOfMonth()->subMonths($offset);

                return [$date->format('Y-m') => $date->translatedFormat('F Y')];
            }),
            'summary' => [
                'income' => (clone $monthTransactions)->where('type', 'income')->sum('amount'),
                'expense' => (clone $monthTransactions)->where('type', 'expense')->sum('amount'),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        return view('transactions.create', [
            'categories' => $request->user()->categories()->active()->get(),
        ]);
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $transaction = $request->user()->transactions()->create($request->validated());

        return redirect()->route('transactions.index', ['month' => $transaction->occurred_at->format('Y-m')])
            ->with('status', 'Catatan tersimpan.');
    }

    public function edit(Request $request, Transaction $transaction): View
    {
        Gate::authorize('update', $transaction);

        return view('transactions.edit', [
            'transaction' => $transaction,
            'categories' => $request->user()->categories()->active()->get(),
        ]);
    }

    public function update(UpdateTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        Gate::authorize('update', $transaction);
        $transaction->update($request->validated());

        return redirect()->route('transactions.index', ['month' => $transaction->occurred_at->format('Y-m')])
            ->with('status', 'Catatan diperbarui.');
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        Gate::authorize('delete', $transaction);
        $month = $transaction->occurred_at->format('Y-m');
        $transaction->delete();

        return redirect()->route('transactions.index', ['month' => $month])
            ->with('status', 'Catatan dihapus.');
    }

    private function validMonth(string $month): string
    {
        return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) === 1
            ? $month
            : now()->format('Y-m');
    }
}
