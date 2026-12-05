<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_creating_a_transaction_inherits_type_from_its_category(): void
    {
        $user = User::factory()->create();
        $category = $this->expenseCategory($user);

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'amount' => 25000,
            'occurred_at' => '2026-12-05',
            'source' => 'manual',
            'note' => 'kopi',
        ]);

        $this->assertSame(TransactionType::Expense, $transaction->fresh()->type);
    }

    public function test_for_month_scope_only_returns_that_month(): void
    {
        $user = User::factory()->create();

        $this->transactionFor($user, ['occurred_at' => '2026-12-01']);
        $this->transactionFor($user, ['occurred_at' => '2026-12-31']);
        $this->transactionFor($user, ['occurred_at' => '2026-11-30']);

        $this->assertCount(2, Transaction::forMonth('2026-12')->get());
    }

    public function test_a_user_cannot_update_another_users_transaction(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $transaction = $this->transactionFor($owner);

        $this->assertFalse($intruder->can('update', $transaction));
        $this->assertTrue($owner->can('update', $transaction));
    }

    public function test_a_user_cannot_delete_another_users_transaction(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $transaction = $this->transactionFor($owner);

        $this->assertFalse($intruder->can('delete', $transaction));
        $this->assertTrue($owner->can('delete', $transaction));
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function transactionFor(User $user, array $attributes = []): Transaction
    {
        return Transaction::factory()->for($user)->create($attributes);
    }

    private function expenseCategory(User $user): Category
    {
        return $user->categories()->create([
            'name' => 'Makan & Minum',
            'type' => TransactionType::Expense,
            'keywords' => ['kopi'],
        ]);
    }
}
