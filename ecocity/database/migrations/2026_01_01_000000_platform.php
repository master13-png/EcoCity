<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('phone')->nullable()->unique();
            $t->boolean('admin')->default(false);
            $t->boolean('temporary')->default(false);
            $t->text('blocked')->nullable();
            $t->index('name');
            $t->index('created_at');
        });
        Schema::create('directions', function (Blueprint $t) {
            $t->id();
            $t->string('name')->index();

            $t->timestamps();
        });
        Schema::create('teams', function (Blueprint $t) {
            $t->id();
            $t->string('name')->index();
            $t->text('description')->nullable();
            $t->foreignId('captain_id')->nullable()->constrained('users');
            $t->dateTime('ended')->nullable()->index();
            $t->string('active_name')->storedAs('if(ended is null,name,null)')->unique();
            $t->timestamps();
        });
        Schema::create('members', function (Blueprint $t) {
            $t->id();
            $t->foreignId('team_id')->constrained('teams');
            $t->foreignId('user_id')->constrained('users');
            $t->dateTime('ended')->nullable()->index();
            $t->string('reason')->nullable()->index();
            $t->unsignedBigInteger('active_user')->storedAs('if(ended is null,user_id,null)')->unique();
            $t->timestamps();
        });
        Schema::create('requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('team_id')->constrained('teams');
            $t->foreignId('user_id')->constrained('users');
            $t->string('status')->index();
            $t->string('reason')->nullable()->index();

            $t->timestamps();
        });
        Schema::create('invites', function (Blueprint $t) {
            $t->id();
            $t->foreignId('team_id')->constrained('teams');
            $t->string('digest')->unique();
            $t->dateTime('expires')->index();
            $t->integer('uses')->index();
            $t->boolean('revoked')->index();

            $t->timestamps();
        });
        Schema::create('events', function (Blueprint $t) {
            $t->id();
            $t->string('name')->index();
            $t->foreignId('direction_id')->constrained('directions');
            $t->string('address')->index();
            $t->text('description');
            $t->dateTime('starts')->index();
            $t->dateTime('ends')->index();
            $t->dateTime('opens')->index();
            $t->dateTime('closes')->index();
            $t->integer('capacity')->index();
            $t->string('status')->index();
            $t->text('reason')->nullable();
            $t->string('image')->nullable()->index();
            $t->integer('version')->index();

            $t->timestamps();
        });
        Schema::create('history', function (Blueprint $t) {
            $t->id();
            $t->foreignId('event_id')->constrained('events');
            $t->foreignId('user_id')->nullable()->constrained('users');
            $t->string('previous')->index();
            $t->string('status')->index();
            $t->text('reason')->nullable();

            $t->timestamps();
        });
        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('event_id')->constrained('events');
            $t->foreignId('team_id')->constrained('teams');
            $t->string('status')->index();
            $t->text('reason')->nullable();
            $t->unsignedBigInteger('active_team')->storedAs("if(status in ('yes','wait'),team_id,null)");
            $t->unique(['event_id', 'active_team']);
            $t->timestamps();
        });
        Schema::create('participants', function (Blueprint $t) {
            $t->id();
            $t->foreignId('booking_id')->constrained('bookings');
            $t->foreignId('user_id')->constrained('users');
            $t->boolean('present')->nullable()->index();
            $t->unique(['booking_id', 'user_id']);
            $t->timestamps();
        });
        Schema::create('applications', function (Blueprint $t) {
            $t->id();
            $t->string('name')->index();
            $t->string('email')->index();
            $t->string('phone')->index();
            $t->string('team')->nullable()->index();
            $t->foreignId('direction_id')->constrained('directions');
            $t->json('times');
            $t->text('comment')->nullable();
            $t->string('status')->index();
            $t->text('reason')->nullable();

            $t->timestamps();
        });
        Schema::create('notices', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('users');
            $t->text('message');
            $t->boolean('seen')->index();

            $t->timestamps();
        });
        Schema::create('audit', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained('users');
            $t->string('action')->index();
            $t->string('object')->index();
            $t->integer('target')->nullable()->index();
            $t->json('changes');
            $t->string('ip')->nullable()->index();

            $t->timestamps();
        });
        DB::statement('alter table events add check(capacity > 0), add check(ends > starts), add check(closes >= opens)');
    }

    public function down(): void
    {
        Schema::dropIfExists('audit');
        Schema::dropIfExists('notices');
        Schema::dropIfExists('applications');
        Schema::dropIfExists('participants');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('history');
        Schema::dropIfExists('events');
        Schema::dropIfExists('invites');
        Schema::dropIfExists('requests');
        Schema::dropIfExists('members');
        Schema::dropIfExists('teams');
        Schema::dropIfExists('directions');
        Schema::table('users', function (Blueprint $t) {
            $t->dropIndex(['name']);
            $t->dropIndex(['created_at']);
            $t->dropColumn(['phone', 'admin', 'temporary', 'blocked']);
        });
    }
};
