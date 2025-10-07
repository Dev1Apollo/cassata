<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmSoftware extends Model
{
    use HasFactory;
    protected $table = 'am_softwares'; // Explicitly define the table name

    public static function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        $year = date('Y');
        if ($id) {
            $hardware = AmSoftware::find($id);
        } else {
            $hardware = new AmSoftware;
        }
        $hardware->software_name = $data['software_name'];
        $hardware->description = $data['description'];
        $hardware->website = $data['website'];
        $hardware->vendor = $data['vendor'];
        $hardware->price = $data['price'];
        $hardware->serial_number = $data['serial_number'];
        $hardware->quantity = $data['quantity'];
        $hardware->purchase_date = $data['purchase_date'];
        $hardware->renewal_date = $data['renewal_date'];
        $hardware->renewal_owner = $data['renewal_owner'];
        $hardware->renewal_method = $data['renewal_method'];
        $hardware->renewal_period = $data['renewal_period'];
        $hardware->renewal_link = $data['renewal_link'];
        $hardware->allocation = $data['allocation'];
        $hardware->department = $data['department'];
        $hardware->email_id_registered = $data['email_id_registered'];
        $hardware->remarks = $data['remarks'];
        $hardware->status = $data['status'];
        $hardware->year = date('Y');
        $hardware->tenant_id = auth()->user()->tenant_id;
        $hardware->entry_date = date('Y-m-d');
        $hardware->created_by = auth()->user()->id;
        $hardware->save();
        return $hardware;
    }
}
