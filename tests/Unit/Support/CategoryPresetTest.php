<?php

namespace Tests\Unit\Support;

use App\Models\User;
use App\Support\CategoryPreset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryPresetTest extends TestCase
{
    use RefreshDatabase;

    public function test_defaults_contain_twelve_categories_split_by_type(): void
    {
        $definitions = CategoryPreset::definitions();

        $this->assertCount(12, $definitions);
        $this->assertCount(8, array_filter($definitions, fn (array $definition): bool => $definition['type'] === 'expense'));
        $this->assertCount(4, array_filter($definitions, fn (array $definition): bool => $definition['type'] === 'income'));
    }

    public function test_belanja_bulanan_is_seeded_with_its_synonyms(): void
    {
        $user = User::factory()->create();

        CategoryPreset::seedFor($user);

        $category = $user->categories()->where('name', 'Belanja Bulanan')->firstOrFail();
        $this->assertSame(['belanja', 'belanja bulanan', 'belanjaan', 'groceries'], $category->keywords);
        $this->assertTrue($category->is_active);
        $this->assertFalse($category->is_fallback);
    }
}
