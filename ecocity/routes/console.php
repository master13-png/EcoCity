<?php

use App\Lifecycle;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('events:close-registrations', function (Lifecycle $service) {
    $total = 0;
    foreach (rows('events')->where('status', 'open')->where('closes', '<=', now())->pluck('id') as $id) {
        $total += (int) $service->transition($id, 'closed', null, true);
    }
    $this->info("Закрыто мероприятий: $total");
});
Schedule::command('events:close-registrations')->everyMinute();
