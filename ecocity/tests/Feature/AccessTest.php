<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_blocked_user_is_removed()
    {
        $this->actingAs(User::find(30))->get('/profile')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_and_logout()
    {
        $this->post('/login', ['email' => 'user01@ecocity.wsk', 'password' => 'userpass1'])->assertRedirect('/teams');
        $this->assertAuthenticated();
        $this->get('/logout')->assertStatus(405);
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_notice_privacy()
    {
        $this->actingAs(User::find(2))->post('/notifications/1')->assertNotFound();
    }

    public function test_volunteer_and_honeypot()
    {
        $this->post('/volunteer', ['website' => 'spam'])->assertRedirect('/volunteer/thanks');
        $this->assertDatabaseCount('applications', 5);
        $this->post('/volunteer', [
            'name' => 'Алия Каримова', 'phone' => '87015552244', 'email' => 'test@example.org',
            'format' => 'solo', 'team' => 'Листопад', 'times' => ['Выходные дни'], 'direction_id' => 1, 'consent' => 'on',
        ])->assertRedirect('/volunteer/thanks');
        $this->assertDatabaseHas('applications', ['email' => 'test@example.org', 'team' => null]);
    }

    public function test_event_edition()
    {
        $event = (array) recordOf('events', 1);
        foreach (['starts', 'ends', 'opens', 'closes'] as $key) {
            $event[$key] = almaty($event[$key], 'Y-m-d\\TH:i');
        }
        $event['capacity'] = 25;
        $this->actingAs(User::find(31))->post('/events/1/edit', $event)
            ->assertRedirect('/events/1')->assertSessionHasNoErrors();
        $this->assertDatabaseHas('events', ['id' => 1, 'capacity' => 25, 'version' => 2]);
    }

    public function test_csv()
    {
        $this->actingAs(User::find(31));
        foreach (['/users/export.csv', '/reports/events/5.csv'] as $url) {
            $this->assertStringStartsWith("\xEF\xBB\xBF", $this->get($url)->assertOk()->streamedContent());
        }
    }
}
