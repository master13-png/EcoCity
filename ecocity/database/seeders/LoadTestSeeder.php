<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LoadTestSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $password = bcrypt(Str::random(24));
            $offset = rows('users')->max('id') ?? 0;
            $users = [];
            for ($i = 1; $i <= 2000; $i++) {
                $users[] = [
                    'id' => $offset + $i, 'name' => "Волонтёр $i", 'phone' => '+7799'.sprintf('%07d', $i),
                    'email' => "load$i@example.org", 'password' => $password, 'created_at' => now(),
                ];
            }
            foreach (array_chunk($users, 250) as $batch) {
                rows('users')->insert($batch);
            }
            $direction = rows('directions')->value('id') ?? rows('directions')->insertGetId(['name' => 'Озеленение']);
            $teams = [];
            for ($i = 0; $i < 300; $i++) {
                $first = $offset + 1 + $i * 6;
                $team = rows('teams')->insertGetId(['name' => "Экогруппа $i", 'captain_id' => $first]);
                foreach (range($first, $first + 5) as $user) {
                    $members[] = ['user_id' => $user, 'team_id' => $team, 'created_at' => now()];
                }
                $teams[] = [$team, $first];
            }
            foreach (array_chunk($members, 250) as $batch) {
                rows('members')->insert($batch);
            }
            for ($i = 0; $i < 200; $i++) {
                $start = now()->addDays(40 + $i);
                $event = rows('events')->insertGetId([
                    'name' => "Акция $i", 'direction_id' => $direction, 'description' => str_repeat('Уборка парка. ', 5),
                    'address' => 'Астана', 'capacity' => 30, 'version' => 1, 'status' => 'open',
                    'starts' => $start, 'ends' => $start->copy()->addHour(), 'opens' => now(), 'closes' => $start,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
                for ($j = 0; $j < 3; $j++) {
                    [$team,$first] = $teams[($i * 3 + $j) % 300];
                    $id = rows('bookings')->insertGetId(['team_id' => $team, 'event_id' => $event, 'status' => 'yes']);
                    foreach (range($first, $first + 5) as $user) {
                        $people[] = ['user_id' => $user, 'booking_id' => $id];
                    }
                }
            }
            foreach (array_chunk($people, 250) as $batch) {
                rows('participants')->insert($batch);
            }
        });
    }
}
