<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Short;
use PHPUnit\Framework\Attributes\Test;
use App\Actions\GenerateShortUrlAction;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShortTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_can_create_a_short(): void
    {
        $this->mock(GenerateShortUrlAction::class, function ($mock) {
            $mock->shouldReceive('handle')->andReturn('123456');
        });

        $shortUrl = Short::createShortUrl('https://www.google.com');

        $this->assertEquals('/s/123456', $shortUrl->short_url);
        $this->assertEquals('https://www.google.com', $shortUrl->original_url);

        $this->assertDatabaseHas('shorts', [
            'short_url' => '/s/123456',
            'original_url' => 'https://www.google.com',
        ]);
    }
}
