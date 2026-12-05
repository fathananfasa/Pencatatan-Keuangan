<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\Category;
use App\Models\User;
use App\Support\CategoryPreset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeding_creates_the_twelve_presets_in_definition_order(): void
    {
        $user = User::factory()->create();

        CategoryPreset::seedFor($user);

        $categories = $user->categories()->orderBy('position')->get();

        $this->assertSame([
            'Makan & Minum',
            'Belanja Bulanan',
            'Transport',
            'Tagihan & Utilitas',
            'Kesehatan',
            'Hiburan',
            'Cicilan & Utang',
            'Lain-lain',
            'Gaji',
            'Usaha',
            'Transfer Masuk',
            'Lain Masuk',
        ], $categories->pluck('name')->all());
        $this->assertSame(range(0, 11), $categories->pluck('position')->all());
        $this->assertSame(
            array_merge(array_fill(0, 8, TransactionType::Expense), array_fill(0, 4, TransactionType::Income)),
            $categories->pluck('type')->all(),
        );
    }

    public function test_seeding_marks_the_lain_categories_as_fallbacks_without_keywords(): void
    {
        $user = User::factory()->create();

        CategoryPreset::seedFor($user);

        $fallbacks = $user->categories()->where('is_fallback', true)->orderBy('position')->get();

        $this->assertSame(['Lain-lain', 'Lain Masuk'], $fallbacks->pluck('name')->all());
        $this->assertSame([], $fallbacks[0]->keywords);
        $this->assertSame([], $fallbacks[1]->keywords);
        $this->assertSame(TransactionType::Expense, $fallbacks[0]->type);
        $this->assertSame(TransactionType::Income, $fallbacks[1]->type);
        $this->assertSame(10, $user->categories()->where('is_fallback', false)->count());
    }

    public function test_seeding_is_scoped_to_the_given_user(): void
    {
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();

        CategoryPreset::seedFor($firstUser);
        CategoryPreset::seedFor($secondUser);

        $this->assertSame(12, $firstUser->categories()->count());
        $this->assertSame(12, $secondUser->categories()->count());
        $this->assertSame(
            $firstUser->categories()->orderBy('position')->pluck('name')->all(),
            $secondUser->categories()->orderBy('position')->pluck('name')->all(),
        );
        $this->assertSame(0, $firstUser->categories()->whereIn('id', $secondUser->categories()->select('id'))->count());
    }

    public function test_creating_a_category_without_a_position_uses_the_next_position_for_that_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        CategoryPreset::seedFor($user);

        $category = $user->categories()->create([
            'name' => 'Kopi',
            'type' => TransactionType::Expense,
            'keywords' => ['kopi'],
        ]);
        $firstCategoryOfOtherUser = $otherUser->categories()->create([
            'name' => 'Gaji',
            'type' => TransactionType::Income,
            'keywords' => ['gaji'],
        ]);

        $this->assertSame(12, $category->position);
        $this->assertSame(1, $firstCategoryOfOtherUser->position);
    }

    public function test_active_scope_returns_active_categories_ordered_by_position(): void
    {
        $user = User::factory()->create();
        $user->categories()->create([
            'name' => 'Transport',
            'type' => TransactionType::Expense,
            'keywords' => ['bensin'],
            'position' => 2,
        ]);
        $user->categories()->create([
            'name' => 'Makan & Minum',
            'type' => TransactionType::Expense,
            'keywords' => ['makan'],
            'position' => 1,
        ]);
        $user->categories()->create([
            'name' => 'Hiburan',
            'type' => TransactionType::Expense,
            'keywords' => ['nonton'],
            'position' => 3,
            'is_active' => false,
        ]);

        $this->assertSame(
            ['Makan & Minum', 'Transport'],
            Category::query()->active()->pluck('name')->all(),
        );
    }
}
