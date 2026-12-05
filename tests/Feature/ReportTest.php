<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\Transaction;
use App\Models\User;
use App\Support\CategoryPreset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        CategoryPreset::seedFor($this->user);
    }

    public function test_report_lists_expenses_by_category_with_percentages(): void
    {
        $this->transaction('Belanja Bulanan', TransactionType::Expense, 573355, '2026-12-01');
        $this->transaction('Makan & Minum', TransactionType::Expense, 26645, '2026-12-02');

        $rows = $this->actingAs($this->user)->get('/reports?month=2026-12')->assertOk()->viewData('expenseRows');

        $this->assertSame('Belanja Bulanan', $rows[0]['name']);
        $this->assertEqualsWithDelta(95.6, $rows[0]['percentage'], 0.1);
    }

    public function test_report_compares_with_the_previous_month(): void
    {
        $this->transaction('Belanja Bulanan', TransactionType::Expense, 573355, '2026-12-01');
        $this->transaction('Belanja Bulanan', TransactionType::Expense, 400000, '2026-11-01');

        $row = $this->actingAs($this->user)->get('/reports?month=2026-12')->viewData('expenseRows')[0];

        $this->assertSame(400000, $row['previous_amount']);
        $this->assertEqualsWithDelta(43.3, $row['change_percentage'], 0.1);
    }

    public function test_change_percentage_is_null_when_the_category_is_new(): void
    {
        $this->transaction('Belanja Bulanan', TransactionType::Expense, 100000, '2026-12-01');

        $row = $this->actingAs($this->user)->get('/reports?month=2026-12')->viewData('expenseRows')[0];

        $this->assertNull($row['change_percentage']);
    }

    public function test_empty_month_returns_zero_rows_without_dividing_by_zero(): void
    {
        $response = $this->actingAs($this->user)->get('/reports?month=2026-01')->assertOk();

        $this->assertSame([], $response->viewData('expenseRows')->all());
        $this->assertSame(0, $response->viewData('expenseTotal'));
        $this->assertFalse($response->viewData('hasData'));
    }

    public function test_reports_do_not_include_other_users_data(): void
    {
        $other = User::factory()->create();
        CategoryPreset::seedFor($other);
        $category = $other->categories()->where('name', 'Belanja Bulanan')->firstOrFail();
        Transaction::factory()->for($other)->create(['category_id' => $category->id, 'type' => TransactionType::Expense, 'amount' => 999999, 'occurred_at' => '2026-12-01']);

        $response = $this->actingAs($this->user)->get('/reports?month=2026-12')->assertOk();

        $this->assertSame([], $response->viewData('expenseRows')->all());
        $this->assertSame(0, $response->viewData('expenseTotal'));
    }

    private function transaction(string $categoryName, TransactionType $type, int $amount, string $occurredAt): void
    {
        $category = $this->user->categories()->where('name', $categoryName)->firstOrFail();
        Transaction::factory()->for($this->user)->create([
            'category_id' => $category->id,
            'type' => $type,
            'amount' => $amount,
            'occurred_at' => $occurredAt,
        ]);
    }
}
