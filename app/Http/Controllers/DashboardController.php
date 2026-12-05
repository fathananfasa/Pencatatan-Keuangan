<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Support\ChartPalette;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $month = $this->validMonth($request->string('month')->toString());
        $user = $request->user();
        $transactions = $user->transactions()->with('category')->forMonth($month)->get();
        $incomeTotal = (int) $transactions->where('type', TransactionType::Income)->sum('amount');
        $expenseTotal = (int) $transactions->where('type', TransactionType::Expense)->sum('amount');
        $topCategories = $transactions->where('type', TransactionType::Expense)
            ->groupBy('category_id')->map(function ($items, $categoryId) use ($expenseTotal): array {
                $amount = (int) $items->sum('amount');

                return ['name' => $items->first()->category->name, 'amount' => $amount, 'percentage' => $expenseTotal > 0 ? round($amount / $expenseTotal * 100, 1) : 0.0, 'color' => ChartPalette::colors()[$items->first()->category->position % count(ChartPalette::colors())]];
            })->sortByDesc('amount')->take(3)->values();
        $recentTransactions = $transactions->sortByDesc(fn ($transaction) => $transaction->occurred_at->timestamp)->take(5);
        $monthOptions = collect(range(0, 5))->mapWithKeys(function (int $offset): array {
            $date = CarbonImmutable::now('Asia/Jakarta')->startOfMonth()->subMonths($offset);

            return [$date->format('Y-m') => $date->translatedFormat('F Y')];
        });

        return view('dashboard', compact('month', 'incomeTotal', 'expenseTotal', 'recentTransactions', 'topCategories', 'monthOptions') + ['balance' => $incomeTotal - $expenseTotal]);
    }

    private function validMonth(string $month): string
    {
        return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) === 1 ? $month : now('Asia/Jakarta')->format('Y-m');
    }
}
