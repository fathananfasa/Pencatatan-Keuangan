<?php

namespace App\Enums;

enum TransactionType: string
{
    case Expense = 'expense';
    case Income = 'income';

    public function label(): string
    {
        return $this === self::Expense ? 'Pengeluaran' : 'Pemasukan';
    }
}
