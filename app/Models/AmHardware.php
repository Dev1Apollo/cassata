<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AmHardware extends Model
{
    use HasFactory;
    protected $table = 'am_hardwares'; // Explicitly define the table name

    public static function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        $year = date('Y');
        if ($id) {
            $hardware = AmHardware::find($id);
        } else {
            $hardware = new AmHardware;
        }
        $hardware->category = $data['category'];
        $hardware->sub_category = $data['sub_category'];
        $hardware->hostname = $data['hostname'];
        $hardware->serial_number = $data['serial_number'];
        $hardware->status = $data['status'];
        $hardware->sub_status = $data['sub_status'];
        $hardware->make = $data['make'];
        $hardware->model = $data['model'];
        $hardware->RAM = $data['RAM'];

        $hardware->OS = $data['OS'];
        $hardware->insured = $data['insured'];
        $hardware->user_name = $data['user_name'];
        $hardware->location = $data['location'];

        $hardware->vendor = $data['vendor'];
        $hardware->purchase_date = $data['purchase_date'];
        $hardware->purchase_price = $data['purchase_price'];
        $hardware->remarks = $data['remarks'];

        $hardware->date_of_update = date('Y-m-d');
        $hardware->year = date('Y');
        $hardware->tenant_id = auth()->user()->tenant_id;
        $hardware->entry_date = date('Y-m-d');
        $hardware->history_1 = $data['history_1'];
        $hardware->history_2 = $data['history_1'];
        $hardware->history_3 = $data['history_1'];
        $hardware->created_by = auth()->user()->id;
        $hardware->save();
        return $hardware;
    }
}
