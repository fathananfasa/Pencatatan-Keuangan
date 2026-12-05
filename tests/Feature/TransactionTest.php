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

    public function test_a_user_can_record_an_expense_manually(): void
    {
        $user = User::factory()->create();
        $category = $this->expenseCategory($user);

        $response = $this->actingAs($user)->post('/transactions', [
            'category_id' => $category->id,
            'amount' => 573355,
            'occurred_at' => '2026-12-05',
            'note' => 'belanja bulanan',
            'source' => 'manual',
        ]);

        $response->assertRedirect(route('transactions.index', ['month' => '2026-12']));
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id, 'amount' => 573355, 'type' => 'expense',
        ]);
    }

    public function test_a_user_cannot_use_another_users_category(): void
    {
        $user = User::factory()->create();
        $foreign = $this->expenseCategory(User::factory()->create());

        $this->actingAs($user)->post('/transactions', [
            'category_id' => $foreign->id, 'amount' => 1000,
            'occurred_at' => '2026-12-05', 'source' => 'manual',
        ])->assertSessionHasErrors('category_id');

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_index_only_lists_own_transactions_for_the_selected_month(): void
    {
        $user = User::factory()->create();

        $this->transactionFor($user, ['occurred_at' => '2026-12-05']);
        $this->transactionFor($user, ['occurred_at' => '2026-12-20']);
        $this->transactionFor($user, ['occurred_at' => '2026-11-30']);
        $this->transactionFor(User::factory()->create(), ['occurred_at' => '2026-12-10']);

        $this->actingAs($user)->get('/transactions?month=2026-12')
            ->assertOk()
            ->assertViewHas('transactions', fn ($transactions) => $transactions->total() === 2);
    }

    public function test_a_user_can_delete_own_transaction_but_not_another_users(): void
    {
        $user = User::factory()->create();
        $own = $this->transactionFor($user, ['occurred_at' => '2026-12-05']);
        $foreign = $this->transactionFor(User::factory()->create(), ['occurred_at' => '2026-12-05']);

        $this->actingAs($user)->delete("/transactions/{$own->id}")
            ->assertRedirect(route('transactions.index', ['month' => '2026-12']));

        $this->assertModelMissing($own);

        $this->actingAs($user)->delete("/transactions/{$foreign->id}")
            ->assertForbidden();

        $this->assertModelExists($foreign);
    }

    public function test_a_user_can_update_own_transaction_but_not_another_users(): void
    {
        $user = User::factory()->create();
        $category = $this->expenseCategory($user);
        $own = $this->transactionFor($user, ['occurred_at' => '2026-12-05']);
        $foreign = $this->transactionFor(User::factory()->create(), ['occurred_at' => '2026-12-05']);

        $this->actingAs($user)->put("/transactions/{$own->id}", [
            'category_id' => $category->id,
            'amount' => 25000,
            'occurred_at' => '2026-12-05',
            'note' => 'kopi',
        ])->assertRedirect(route('transactions.index', ['month' => '2026-12']));

        $this->assertDatabaseHas('transactions', [
            'id' => $own->id, 'category_id' => $category->id, 'amount' => 25000, 'note' => 'kopi',
        ]);

        $this->actingAs($user)->put("/transactions/{$foreign->id}", [
            'category_id' => $category->id,
            'amount' => 25000,
            'occurred_at' => '2026-12-05',
        ])->assertForbidden();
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
