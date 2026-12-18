<?php

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

function rows($name)
{
    return DB::table($name);
}
function recordOf($table, $id, $lock = false)
{
    $query = rows($table);
    if ($lock) {
        $query->lockForUpdate();
    }

    return $query->find($id) ?? abort(404);
}
function saveRow($table, $data, $id = null)
{
    $data['updated_at'] = now();
    $old = $id ? recordOf($table, $id) : null;
    if ($id) {
        rows($table)->where('id', $id)->update($data);
    } else {
        $id = rows($table)->insertGetId($data + ['created_at' => now()]);
    }
    if (! in_array($table, ['audit', 'notices'])) {
        $fields = collect($data)->except(['password', 'digest', 'remember_token', 'updated_at']);
        journal($table, $id, $old ? 'update' : 'create', [
            'old' => collect($old)->only($fields->keys()), 'new' => $fields,
        ]);
    }

    return $id;
}
function journal($object, $target, $action, $changes = [])
{
    saveRow('audit', [
        'user_id' => auth()->id(), 'object' => $object, 'target' => $target,
        'action' => $action, 'changes' => json_encode($changes, JSON_UNESCAPED_UNICODE),
        'ip' => request()->ip(),
    ]);
}
function inform($ids, $message)
{
    foreach ($ids as $id) {
        saveRow('notices', ['user_id' => $id, 'message' => $message, 'seen' => false]);
    }
}
function rejectIf($condition, $message, $args = [])
{
    if ($condition) {
        throw ValidationException::withMessages([
            'operation' => trans("eco.$message", $args) === "eco.$message" ? $message : trans("eco.$message", $args),
        ]);
    }
}
function localTime($date, $format = 'd.m.Y H:i')
{
    return Carbon::parse($date)->tz('Asia/Almaty')->format($format);
}
function telephone($number)
{
    return preg_replace('/^\\+7(\\d{3})(\\d{3})(\\d{2})(\\d{2})$/', '+7 ($1) $2-$3-$4', (string) $number);
}
function myTeam()
{
    return rows('teams')->join('members', 'teams.id', '=', 'members.team_id')
        ->where('members.active_user', auth()->id())->first('teams.*');
}
function roster($id)
{
    return rows('members')->where('team_id', $id)->whereNull('ended')->pluck('user_id');
}
function pageList($query, $size = 15)
{
    return $query->paginate($size)->withQueryString();
}
function success($url = null, $message = 'Изменения сохранены')
{
    return ($url ? redirect($url) : back())->with('notice',$message);
}
