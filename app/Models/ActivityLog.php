<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    public static function createOrUpdate($request)
    {
        $data = $request;
        $activity_log = new ActivityLog;
        $activity_log->tableName = $data['tableName'];
        $activity_log->tableAutoId = $data['tableAutoId'];
        $activity_log->tableMainField = $data["tableMainField"];
        $activity_log->action = $data["action"];
        $activity_log->tenant_id = $data["tenant_id"] ?? 0;
        $activity_log->actionBy = $data["actionBy"];
        $activity_log->save();
        return $activity_log;
    }
}
