<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Support\ChartPalette;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $month = $this->validMonth($request->string('month')->toString());
        $previousMonth = CarbonImmutable::parse($month.'-01')->subMonthNoOverflow()->format('Y-m');
        $user = $request->user();
        $current = $user->transactions()->with('category')->forMonth($month)->get();
        $previous = $user->transactions()->forMonth($previousMonth)->get()->groupBy(['type', 'category_id']);
        $expenseTotal = (int) $current->where('type', TransactionType::Expense)->sum('amount');
        $incomeTotal = (int) $current->where('type', TransactionType::Income)->sum('amount');

        $rows = function (TransactionType $type) use ($current, $previous, $expenseTotal, $incomeTotal): Collection {
            $total = $type === TransactionType::Expense ? $expenseTotal : $incomeTotal;

            return $current->where('type', $type)->groupBy('category_id')->map(function (Collection $items, int|string $categoryId) use ($type, $previous, $total): array {
                $amount = (int) $items->sum('amount');
                $previousAmount = (int) collect($previous[$type->value][$categoryId] ?? [])->sum('amount');
                $category = $items->first()->category;

                return [
                    'name' => $category->name,
                    'amount' => $amount,
                    'percentage' => $total > 0 ? round($amount / $total * 100, 1) : 0.0,
                    'previous_amount' => $previousAmount,
                    'change_percentage' => $previousAmount > 0 ? round(($amount - $previousAmount) / $previousAmount * 100, 1) : null,
                    'color' => ChartPalette::colors()[$category->position % count(ChartPalette::colors())],
                ];
            })->sortByDesc('amount')->values();
        };

        $expenseRows = $rows(TransactionType::Expense);
        $incomeRows = $rows(TransactionType::Income);

        return view('reports.index', [
            'month' => $month,
            'previousMonth' => $previousMonth,
            'incomeTotal' => $incomeTotal,
            'expenseTotal' => $expenseTotal,
            'net' => $incomeTotal - $expenseTotal,
            'expenseRows' => $expenseRows,
            'incomeRows' => $incomeRows,
            'hasData' => $expenseTotal > 0 || $incomeTotal > 0,
            'monthOptions' => collect(range(0, 5))->mapWithKeys(function (int $offset): array {
                $date = CarbonImmutable::now('Asia/Jakarta')->startOfMonth()->subMonths($offset);

                return [$date->format('Y-m') => $date->translatedFormat('F Y')];
            }),
        ]);
    }

    private function validMonth(string $month): string
    {
        return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) === 1 ? $month : now('Asia/Jakarta')->format('Y-m');
    }
}
