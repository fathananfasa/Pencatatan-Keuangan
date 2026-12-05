<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Support\CategoryPreset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        CategoryPreset::seedFor($this->user);
    }

    public function test_a_user_can_add_a_category_with_keywords(): void
    {
        $this->actingAs($this->user)->post('/categories', [
            'name' => 'Peliharaan', 'type' => 'expense', 'keywords' => 'kucing, makanan kucing, vet',
        ])->assertRedirect('/categories');

        $category = $this->user->categories()->where('name', 'Peliharaan')->firstOrFail();
        $this->assertSame(['kucing', 'makanan kucing', 'vet'], $category->keywords);
    }

    public function test_category_name_must_be_unique_per_user_and_type(): void
    {
        $this->actingAs($this->user)->post('/categories', ['name' => 'Transport', 'type' => 'expense'])->assertSessionHasErrors('name');
    }

    public function test_a_category_in_use_cannot_be_deleted_but_can_be_deactivated(): void
    {
        $category = $this->user->categories()->where('name', 'Transport')->firstOrFail();
        Transaction::factory()->for($this->user)->create(['category_id' => $category->id, 'type' => TransactionType::Expense]);

        $this->actingAs($this->user)->delete('/categories/'.$category->id)->assertRedirect()->assertSessionHasErrors('category');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        $this->actingAs($this->user)->put('/categories/'.$category->id, [
            'name' => $category->name, 'type' => $category->type->value, 'is_active' => false,
        ])->assertRedirect('/categories');
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'is_active' => false]);
    }

    public function test_a_user_cannot_modify_another_users_category(): void
    {
        $other = User::factory()->create();
        CategoryPreset::seedFor($other);
        $category = $other->categories()->firstOrFail();

        $this->actingAs($this->user)->put('/categories/'.$category->id, [
            'name' => 'Kategori lain', 'type' => $category->type->value,
        ])->assertForbidden();
        $this->actingAs($this->user)->delete('/categories/'.$category->id)->assertForbidden();
    }

    public function test_a_category_with_no_transactions_can_be_deleted(): void
    {
        $category = Category::factory()->for($this->user)->create(['name' => 'Hobi', 'type' => TransactionType::Expense]);

        $this->actingAs($this->user)->delete('/categories/'.$category->id)->assertRedirect('/categories');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }
}
