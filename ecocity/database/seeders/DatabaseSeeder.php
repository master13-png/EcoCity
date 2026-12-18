<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    private function add($table, $data, $day = 0)
    {
        return DB::table($table)->insertGetId($data + [
            'created_at' => now()->addDays($day), 'updated_at' => now(),
        ]);
    }

    public function run(): void
    {
        $password = bcrypt('userpass1');
        foreach (range(1, 30) as $i) {
            $this->add('users', [
                'name' => fake('ru_RU')->name(),
                'email' => sprintf('user%02d@ecocity.wsk', $i),
                'phone' => '+770123456'.sprintf('%02d', $i),
                'password' => $password,
                'blocked' => $i === 30 ? 'Нарушение правил сообщества' : null,
            ], -60);
        }
        foreach (['' => 'Администратор EcoCity', 2 => 'Второй администратор'] as $suffix => $name) {
            $this->add('users', ['name' => $name, 'email' => "admin$suffix@ecocity.wsk",
                'admin' => true, 'password' => bcrypt("adminpass$suffix")], -60);
        }
        foreach (['Уборка парков и скверов', 'Очистка берегов водоёмов',
            'Уборка городских улиц', 'Озеленение территорий'] as $name) {
            $this->add('directions', compact('name'));
        }
        foreach ([
            ['Зелёный патруль', 1, 5], ['Чистый берег', 6, 12], ['Эко-десант', 13, 20],
            ['Листопад', 21, 23], ['Городские садовники', 24, 25], ['Одиночка', 26, 26],
            ['Старая гвардия', 27, 27],
        ] as [$name,$first,$last]) {
            $ended = $first === 27 ? now()->subDays(30) : null;
            $team = $this->add('teams', ['name' => $name, 'captain_id' => $ended ? null : $first, 'ended' => $ended], -45);
            foreach (range($first, $last) as $user) {
                $this->add('members', ['team_id' => $team, 'user_id' => $user, 'ended' => $ended,
                    'reason' => $ended ? 'Команда расформирована' : null], $user === 5 ? -10 : -40);
            }
        }
        foreach ([[27, 4], [28, 1], [28, 3], [29, 2]] as [$user,$team]) {
            $this->add('requests', ['user_id' => $user, 'team_id' => $team,
                'status' => $user === 29 ? 'no' : 'pending', 'updated_at' => now()->subHours(2)], -1);
        }
        foreach ([1, 2] as $n) {
            $this->add('invites', ['team_id' => 2, 'uses' => 0, 'revoked' => false,
                'digest' => hash('sha256', 'TESTINVITE000000000000000000000000000000'.$n),
                'expires' => now()->addHours($n === 1 ? 72 : -1)]);
        }
        foreach ([null, 'Листопад', 'Новые лица', null, null] as $i => $team) {
            $user = DB::table('users')->find(29);
            $this->add('applications', [
                'name' => $i === 3 ? $user->name : fake('ru_RU')->name(),
                'phone' => $i === 3 ? $user->phone : "+7702555440$i",
                'email' => $i === 3 ? $user->email : "guest$i@example.org",
                'team' => $team, 'direction_id' => 1, 'times' => '["Выходные дни"]',
                'status' => ['pending', 'pending', 'pending', 'yes', 'no'][$i],
            ]);
        }
        foreach (['Добро пожаловать', 'Команда зарегистрирована', 'Новая заявка'] as $i => $message) {
            $this->add('notices', ['user_id' => 1, 'message' => $message, 'seen' => $i === 0]);
        }
        $this->events();
    }

    private function events()
    {
        $date = fn ($d, $h) => now('Asia/Almaty')->addDays($d)->setTime($h, 0)->utc();
        foreach ([
            ['Субботник в Центральном парке', 1, 7, 10, 14, -5, 5, 20, 'open', [1, 2]],
            ['Очистка берега реки Есиль', 2, 7, 13, 17, -5, 6, 15, 'open', [3]],
            ['Чистые улицы Старого города', 3, 12, 9, 12, -3, 10, 10, 'open', [3, 1]],
            ['Высадка деревьев в сквере Победы', 4, 2, 10, 15, -10, -1, 30, 'closed', [4, 5]],
            ['Весенняя уборка набережной', 2, -20, 10, 13, -35, -22, 25, 'done', [1, 3]],
            ['Эко-марафон', 3, 15, 8, 12, -10, 10, 50, 'cancelled', [2]],
            ['Озеленение школьного двора', 4, 30, 10, 13, 5, 25, 20, 'draft', []],
            ['Уборка лесопарка', 1, 25, 10, 14, 2, 20, 40, 'open', []],
        ] as $i => [$name,$direction,$day,$start,$end,$open,$close,$capacity,$status,$teams]) {
            $place = ['Центральный парк', 'Мост «Атырау»', 'ул. Кенесары, 15', 'Сквер Победы',
                'Набережная Есиля', 'Площадь Республики', 'Школа № 8', 'Лесопарк'][$i];
            $reason = $i === 5 ? 'Неблагоприятный прогноз погоды: штормовое предупреждение' : null;
            $id = $this->add('events', compact('name', 'capacity', 'status', 'reason') + [
                'direction_id' => $direction, 'address' => "Астана, $place",
                'description' => ['Очистим аллеи от мусора и соберём сухие ветки вдоль прогулочных дорожек.',
                    'Соберём пластик и стекло у воды, передадим отходы на переработку.',
                    'Очистим тротуары и дворы вместе с соседями. Перчатки и мешки выдадим на месте.',
                    'Посадим молодые деревья и подготовим почву. Садовый инвентарь предоставим.'][$direction - 1],
                'starts' => $date($day, $start), 'ends' => $date($day, $end),
                'opens' => $date($open, 0), 'closes' => $date($close, 23), 'version' => 1,
            ], -36);
            $previous = 'draft';
            foreach (['open', 'closed', 'done'] as $step) {
                if ($previous === $status) {
                    break;
                }
                if ($step === 'closed' && $status === 'cancelled') {
                    $step = $status;
                }
                $this->add('history', ['previous' => $previous, 'status' => $step, 'user_id' => 31,
                    'event_id' => $id, 'created_at' => match ($step) {
                        'open' => $date(min($open, 0), 0),'closed' => $date($close, 23),
                        'done' => $date($day, $end),default => now()
                    }]);
                $previous = $step;
            }
            foreach ($teams as $team) {
                $booking = $this->add('bookings', ['event_id' => $id, 'team_id' => $team,
                    'status' => $id === 6 ? 'cancelled' : ($id === 3 && $team === 1 ? 'wait' : 'yes')]);
                foreach (DB::table('members')->where('team_id', $team)->pluck('user_id') as $user) {
                    if ($id === 5 && $user === 5) {
                        continue;
                    }
                    $this->add('participants', ['booking_id' => $booking, 'user_id' => $user,
                        'present' => $id === 5 ? $user < 19 : null]);
                }
            }
        }
    }
}
