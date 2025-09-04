<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Short;
use PHPUnit\Framework\Attributes\Test;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShortRedirectControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_can_show_a_short(): void
    {
        Short::factory()->create([
            'short_url' => '/s/123456',
            'original_url' => 'https://www.google.com',
        ]);

        $response = $this->get('/s/123456');

        $response->assertRedirect('https://www.google.com');
    }
}
