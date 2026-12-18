<?php

namespace App;

use Illuminate\Support\Facades\Gate;

class Inbox
{
    public function mark($id = null)
    {
        Gate::authorize('account');
        $q = rows('notices')->where('user_id', auth()->id());
        if ($id) {
            $q->where('id', $id);
            abort_unless($q->exists(), 404);
        }
        $q->update(['seen' => true]);

        return success();
    }

    public function audit()
    {
        $q = rows('audit')->leftJoin('users', 'user_id', '=', 'users.id')->select('audit.*', 'users.name');
        foreach (['action', 'object', 'user_id'] as $key) {
            if (request()->filled($key)) {
                $q->where($key, request($key));
            }
        }
        foreach (['from' => '>=', 'to' => '<='] as $key => $op) {
            if (request($key)) {
                $q->whereRaw("date(audit.created_at + interval 5 hour) $op ?", [request($key)]);
            }
        }

        return view('audit', ['items' => pageList($q->latest('audit.id'), 25)]);
    }
}
