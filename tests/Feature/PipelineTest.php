<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PipelineTest extends TestCase
{
    use RefreshDatabase;

    public function test_opportunities_can_move_through_the_pipeline(): void
    {
        $item = ['title' => 'Product designer', 'company' => 'Acme', 'work_mode' => 'remote', 'stage' => 'saved'];
        $id = $this->postJson('/pipeline', $item)->assertCreated()->json('id');
        $item['stage'] = 'interview';
        $this->putJson("/pipeline/{$id}", $item)->assertOk()->assertJsonPath('stage', 'interview');
        $this->getJson('/pipeline')->assertOk()->assertJsonCount(1);
        $this->deleteJson("/pipeline/{$id}")->assertNoContent();
        $this->getJson('/pipeline')->assertJsonCount(0);
    }

    public function test_invalid_stages_are_rejected(): void
    {
        $this->postJson('/pipeline', ['title' => 'Designer', 'company' => 'Acme', 'work_mode' => 'remote', 'stage' => 'unknown'])
            ->assertUnprocessable()->assertJsonValidationErrors('stage');
    }
}
