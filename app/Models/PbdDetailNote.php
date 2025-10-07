<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PbdDetailNote extends Model
{
    use HasFactory;

    public function created_user()
    {
        return $this->belongsto('App\Models\User', 'user_id', 'id');
    }

    public static function createNotes($pbd_detail_id, $userid, $type, $notes)
    {
        if (!empty($notes)) {
            $note = new PbdDetailNote;
            $note->type = $type;
            $note->pbd_detail_id = $pbd_detail_id;
            $note->user_id = $userid;
            $note->notes = $notes;
            $note->save();

            $dataNew = array(
                "tableName" => "pbd_detail_notes",
                "tableAutoId" => $note->id,
                "tableMainField" => "Privacy Management",
                "action" => "Pbd Detail Note Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }
    }
}
