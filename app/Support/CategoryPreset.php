<?php

namespace App\Support;

use App\Enums\TransactionType;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CategoryPreset
{
    /**
     * The default categories every new user receives.
     *
     * @return array<int, array{name: string, type: string, keywords: array<int, string>, is_fallback: bool}>
     */
    public static function definitions(): array
    {
        return [
            [
                'name' => 'Makan & Minum',
                'type' => TransactionType::Expense->value,
                'keywords' => ['makan', 'minum', 'kopi', 'sarapan', 'makan siang', 'makan malam', 'jajan', 'warung', 'resto', 'restoran', 'cafe', 'gofood', 'grabfood'],
                'is_fallback' => false,
            ],
            [
                'name' => 'Belanja Bulanan',
                'type' => TransactionType::Expense->value,
                'keywords' => ['belanja', 'belanja bulanan', 'belanjaan', 'groceries'],
                'is_fallback' => false,
            ],
            [
                'name' => 'Transport',
                'type' => TransactionType::Expense->value,
                'keywords' => ['transport', 'bensin', 'ojol', 'grab', 'gojek', 'parkir', 'tol', 'angkot'],
                'is_fallback' => false,
            ],
            [
                'name' => 'Tagihan & Utilitas',
                'type' => TransactionType::Expense->value,
                'keywords' => ['tagihan', 'listrik', 'air', 'internet', 'pulsa', 'kuota', 'wifi', 'pdam', 'pln', 'iuran'],
                'is_fallback' => false,
            ],
            [
                'name' => 'Kesehatan',
                'type' => TransactionType::Expense->value,
                'keywords' => ['obat', 'dokter', 'klinik', 'rumah sakit', 'vitamin', 'apotek'],
                'is_fallback' => false,
            ],
            [
                'name' => 'Hiburan',
                'type' => TransactionType::Expense->value,
                'keywords' => ['hiburan', 'nonton', 'bioskop', 'game', 'langganan', 'netflix', 'spotify', 'liburan'],
                'is_fallback' => false,
            ],
            [
                'name' => 'Cicilan & Utang',
                'type' => TransactionType::Expense->value,
                'keywords' => ['cicilan', 'utang', 'hutang', 'kredit', 'pinjaman'],
                'is_fallback' => false,
            ],
            [
                'name' => 'Lain-lain',
                'type' => TransactionType::Expense->value,
                'keywords' => [],
                'is_fallback' => true,
            ],
            [
                'name' => 'Gaji',
                'type' => TransactionType::Income->value,
                'keywords' => ['gaji', 'gajian', 'payroll', 'upah'],
                'is_fallback' => false,
            ],
            [
                'name' => 'Usaha',
                'type' => TransactionType::Income->value,
                'keywords' => ['usaha', 'jualan', 'dagangan', 'omzet', 'bonus', 'komisi', 'freelance', 'proyek'],
                'is_fallback' => false,
            ],
            [
                'name' => 'Transfer Masuk',
                'type' => TransactionType::Income->value,
                'keywords' => ['transfer masuk', 'transferan', 'kiriman', 'ditransfer', 'refund'],
                'is_fallback' => false,
            ],
            [
                'name' => 'Lain Masuk',
                'type' => TransactionType::Income->value,
                'keywords' => [],
                'is_fallback' => true,
            ],
        ];
    }

    public static function seedFor(User $user): void
    {
        $timestamp = now();
        $rows = [];

        foreach (self::definitions() as $position => $definition) {
            $rows[] = [
                'user_id' => $user->id,
                'name' => $definition['name'],
                'type' => $definition['type'],
                'keywords' => json_encode($definition['keywords'], JSON_THROW_ON_ERROR),
                'is_active' => true,
                'is_fallback' => $definition['is_fallback'],
                'position' => $position,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        DB::transaction(function () use ($rows): void {
            Category::insert($rows);
        });
    }
}
