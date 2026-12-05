<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\CategoryPreset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoiceParseTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_a_proposed_entry_for_a_spoken_expense(): void
    {
        $user = User::factory()->create();
        CategoryPreset::seedFor($user);

        $this->actingAs($user)->postJson('/voice/parse', [
            'transcript' => 'belanja bulanan lima ratus tujuh tiga tiga ratus lima lima',
        ])->assertOk()->assertJson([
            'type' => 'expense', 'amount' => 573355,
            'category_name' => 'Belanja Bulanan', 'unrecognized' => false,
        ]);
    }

    public function test_it_marks_unparseable_transcripts_without_failing(): void
    {
        $user = User::factory()->create();
        CategoryPreset::seedFor($user);

        $this->actingAs($user)->postJson('/voice/parse', [
            'transcript' => 'belanja bulanan tadi',
        ])->assertOk()->assertJson([
            'amount' => null, 'category_name' => 'Belanja Bulanan', 'unrecognized' => true,
        ]);
    }

    public function test_it_requires_authentication_and_a_transcript(): void
    {
        $this->postJson('/voice/parse', ['transcript' => 'makan 25 ribu'])->assertUnauthorized();
        $user = User::factory()->create();
        $this->actingAs($user)->postJson('/voice/parse', ['transcript' => ''])->assertUnprocessable()->assertJsonValidationErrors('transcript');
    }
}
