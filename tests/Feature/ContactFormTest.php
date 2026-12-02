<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_valid_message_is_stored(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'subject' => 'Project inquiry',
            'message' => "Hi, I'd like to talk about a small Laravel project.",
        ]);

        $response
            ->assertRedirect('/')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'jane@example.com',
            'name' => 'Jane Doe',
            'subject' => 'Project inquiry',
        ]);
    }

    public function test_invalid_input_is_rejected_and_not_stored(): void
    {
        $response = $this->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'subject' => '',
            'message' => 'short',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_incoming_html_is_stripped_before_storage(): void
    {
        $this->post('/contact', [
            'name' => '  <script>alert(1)</script>Jane  ',
            'email' => 'jane@example.com',
            'subject' => '<b>Hello</b> world',
            'message' => 'A clean plain-text message body for the portfolio.',
        ]);

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Jane',
            'subject' => 'Hello world',
        ]);
    }

    public function test_the_endpoint_is_throttled(): void
    {
        $payload = [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'subject' => 'Project inquiry',
            'message' => "Hi, I'd like to talk about a small Laravel project.",
        ];

        // throttle:5,1 allows five submissions per minute per IP.
        for ($i = 0; $i < 5; $i++) {
            $this->post('/contact', $payload)->assertSessionHas('success');
        }

        $this->post('/contact', $payload)->assertStatus(429);
    }
}
