<?php

namespace Tests\Feature;

use App\Letter;
use App\Models\User;
use App\Seats;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\SendQueuedMailable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PlatformTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function asUser($id)
    {
        return $this->actingAs(User::findOrFail($id));
    }

    private function account()
    {
        return ['name' => 'Иван Иванов', 'email' => 'sample@example.org', 'phone' => '8 (701) 777-77-77',
            'password' => 'example123', 'password_confirmation' => 'example123'];
    }

    public function test_public_pages()
    {
        $this->withoutExceptionHandling();
        foreach (['/', '/about', '/events', '/events/1', '/volunteer', '/login', '/register', '/sitemap.xml', '/robots.txt'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_pages()
    {
        $this->withoutExceptionHandling();
        $this->asUser(31);
        foreach (['/events/new', '/events/1', '/events/5', '/events/7/edit', '/profile', '/users', '/applications',
            '/notifications', '/audit', '/reports', '/reports/events/5', '/teams', '/teams/1'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_member_pages()
    {
        $this->withoutExceptionHandling();
        $this->asUser(1);
        foreach (['/', '/teams/1', '/events/3', '/profile', '/teams/1/edit', '/notifications'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_duplicate_email()
    {
        $this->post('/register', ['email' => ' USER01@ecocity.wsk '] + $this->account())->assertSessionHasErrors('email');
    }

    public function test_phone()
    {
        $this->post('/register', $this->account())->assertRedirect('/teams');
        $this->assertDatabaseHas('users', ['phone' => '+77017777777']);
    }

    public function test_rights()
    {
        $this->asUser(1);
        foreach (['/events/new', '/users', '/audit'] as $url) {
            $this->get($url)->assertForbidden();
        }
        $this->post('/events/1/status', ['status' => 'closed'])->assertForbidden();
    }

    public function test_draft()
    {
        $this->asUser(1)->get('/events/7')->assertNotFound();
    }

    public static function invalidTransitions(): iterable
    {
        $allowed = ['draft' => ['open', 'cancelled'], 'open' => ['draft', 'closed', 'cancelled'],
            'closed' => ['done', 'open', 'cancelled'], 'done' => [], 'cancelled' => []];
        foreach ($allowed as $from => $next) {
            foreach (array_diff(array_keys($allowed), $next) as $to) {
                yield "$from-$to" => [$from, $to];
            }
        }
    }

    #[DataProvider('invalidTransitions')]
    public function test_transition($from, $to)
    {
        rows('events')->where('id', 1)->update(['status' => $from]);
        $this->asUser(31)->post('/events/1/status', ['status' => $to, 'reason' => 'Недопустимый переход'])
            ->assertSessionHasErrors('operation');
        $this->assertDatabaseHas('events', ['id' => 1, 'status' => $from]);
    }

    public function test_premature_completion()
    {
        $this->asUser(31)->post('/events/4/status', ['status' => 'done'])->assertSessionHasErrors('operation');
    }

    public function test_people_capacity()
    {
        $this->assertSame(2, app(Seats::class)->free(recordOf('events', 3)));
        $this->asUser(6)->post('/events/3/register')->assertSessionHasErrors('operation');
    }

    public function test_overlap()
    {
        $this->asUser(1)->post('/events/2/register')->assertSessionHasErrors('operation');
    }

    public function test_minimum()
    {
        $this->asUser(26)->post('/events/1/register')->assertSessionHasErrors('operation');
    }

    public function test_deadline()
    {
        rows('events')->where('id', 1)->update(['closes' => now()->subMinute()]);
        $this->asUser(24)->post('/events/1/register')->assertSessionHasErrors('operation');
    }

    public function test_queue_skips_large_team()
    {
        $this->asUser(6)->post('/events/3/wait')->assertRedirect()->assertSessionHasNoErrors();
        $this->asUser(21)->post('/events/3/wait')->assertRedirect()->assertSessionHasNoErrors();
        $this->asUser(13)->post('/events/3/cancel')->assertRedirect()->assertSessionHasNoErrors();
        foreach ([1 => 'yes', 2 => 'wait', 4 => 'yes'] as $team => $status) {
            $this->assertDatabaseHas('bookings', ['event_id' => 3, 'team_id' => $team, 'status' => $status]);
        }
    }

    public function test_membership_rollback()
    {
        rows('events')->where('id', 1)->update(['capacity' => 12]);
        $this->asUser(1)->post('/teams/1/accept/2')->assertSessionHasErrors('operation');
        $this->assertDatabaseMissing('members', ['active_user' => 28]);
        $this->assertDatabaseHas('requests', ['id' => 2, 'status' => 'pending']);
    }

    public function test_closed_roster()
    {
        $this->asUser(22)->post('/teams/4/leave')->assertSessionHasErrors('operation');
    }

    public function test_captain()
    {
        $this->asUser(1)->post('/teams/1/leave')->assertSessionHasErrors('operation');
        $this->asUser(26)->post('/teams/6/leave')->assertRedirect()->assertSessionHasNoErrors();
        $this->assertNotNull(recordOf('teams', 6)->ended);
    }

    private const INVITE = '/invite/TESTINVITE000000000000000000000000000000';

    public function test_invite()
    {
        $this->get(self::INVITE.'2')->assertNotFound();
        $url = self::INVITE.'1';
        $this->get($url)->assertOk();
        $this->post('/register', $this->account())->assertRedirect($url);
        rows('invites')->where('id', 1)->update(['uses' => 5]);
        $this->get($url)->assertNotFound();
    }

    public function test_void_requests()
    {
        $this->asUser(28)->post(self::INVITE.'1')->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame(2, rows('requests')->where('user_id', 28)->where('status', 'voided')->count());
    }

    public function test_volunteer()
    {
        Mail::fake();
        $this->asUser(31)->post('/applications/2', ['decision' => 'yes'])->assertRedirect()->assertSessionHasNoErrors();
        $user = User::whereEmail('guest1@example.org')->firstOrFail();
        $this->assertTrue((bool) $user->temporary);
        $this->assertDatabaseHas('requests', ['team_id' => 4, 'user_id' => $user->id]);
        Mail::assertSent(Letter::class);
    }

    public function test_cancellation()
    {
        Queue::fake();
        $this->asUser(31)->post('/events/1/status', [
            'status' => 'cancelled', 'reason' => 'Штормовое предупреждение',
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame(2, rows('bookings')->where('event_id', 1)->where('status', 'cancelled')->count());
        Queue::assertPushed(SendQueuedMailable::class, 12);
    }

    public function test_revision()
    {
        $data = (array) recordOf('events', 1);
        foreach (['starts', 'ends', 'opens', 'closes'] as $key) {
            $data[$key] = almaty($data[$key], 'Y-m-d\\TH:i');
        }
        $data['version'] = 0;
        $data['name'] = 'Изменённое название';
        $this->asUser(31)->post('/events/1/edit', $data)->assertSessionHasErrors('operation');
        $this->assertNotSame($data['name'], recordOf('events', 1)->name);
    }

    public function test_scheduler()
    {
        rows('events')->where('id', 3)->update(['closes' => now()->subMinute()]);
        foreach ([1, 0] as $count) {
            $this->artisan('events:close-registrations')->expectsOutput("Закрыто мероприятий: $count")->assertSuccessful();
        }
        $this->assertDatabaseHas('bookings', ['event_id' => 3, 'status' => 'expired']);
    }
}
