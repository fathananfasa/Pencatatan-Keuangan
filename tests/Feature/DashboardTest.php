<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\Transaction;
use App\Models\User;
use App\Support\CategoryPreset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_totals_only_include_the_selected_month(): void
    {
        $user = User::factory()->create();
        CategoryPreset::seedFor($user);
        $expense = $user->categories()->where('name', 'Belanja Bulanan')->firstOrFail();
        $income = $user->categories()->where('name', 'Gaji')->firstOrFail();
        Transaction::factory()->for($user)->create(['category_id' => $income->id, 'type' => TransactionType::Income, 'amount' => 5000000, 'occurred_at' => '2026-12-01']);
        Transaction::factory()->for($user)->create(['category_id' => $expense->id, 'type' => TransactionType::Expense, 'amount' => 573355, 'occurred_at' => '2026-12-02']);
        Transaction::factory()->for($user)->create(['category_id' => $expense->id, 'type' => TransactionType::Expense, 'amount' => 100000, 'occurred_at' => '2026-11-02']);

        $this->actingAs($user)->get('/?month=2026-12')->assertOk()->assertViewHas('incomeTotal', 5000000)->assertViewHas('expenseTotal', 573355)->assertViewHas('balance', 4426645);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_a_month_with_no_transactions_shows_zeros(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/?month=2026-01')->assertOk()->assertViewHas('expenseTotal', 0)->assertViewHas('balance', 0);
    }
}
