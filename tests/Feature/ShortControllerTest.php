<?php

namespace Tests\Feature;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;
use App\Actions\GenerateShortUrlAction;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShortControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_can_create_a_short(): void
    {
        $this->mock(GenerateShortUrlAction::class, function ($mock) {
            $mock->shouldReceive('handle')->andReturn('123456');
        });

        $this->post('/short', [
            'original_url' => 'https://www.google.com',
        ])
        ->assertRedirect('/short/123456');

        $this->assertDatabaseHas('shorts', [
            'short_url' => '/s/123456',
            'original_url' => 'https://www.google.com',
        ]);
    }
}
