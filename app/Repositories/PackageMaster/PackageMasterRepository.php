<?php

namespace App\Repositories\PackageMaster;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class TenantRepository.
 */

use App\Models\PackageMaster;
use DB;

class PackageMasterRepository implements PackageMasterRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */
    public function find($id)
    {
        return PackageMaster::find($id)->toArray();
    }


    public function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        //Default modules to get first
        if ($id) {
            $packageMaster = PackageMaster::find($id);
            $packageMaster->package_name = self::getRefNo($data['currency_type'], $data['module_name'], $id);
        } else {
            $packageMaster = new PackageMaster;
            $packageMaster->package_name = self::getRefNo($data['currency_type'], $data['module_name'], $id = null);
        }
        // package_name
        $packageMaster->country_name = $data['country_name'];
        $packageMaster->currency_type = $data['currency_type'];
        $packageMaster->module = $data['module'];
        $packageMaster->price = $data['price'];
        $packageMaster->tax = $data['tax'];
        $packageMaster->save();
        //Create or Update User
        return $packageMaster;
    }

    public function getRefNo($currency_type, $module, $id)
    {

        $nice_name = str_acronym($module);
        if ($module == "ISO Management") {
            $nice_name = "ISO";
        }
        if ($module == "Data Privacy Management") {
            $nice_name = "DPM";
        }
        if ($id != "") {
            $record = PackageMaster::where('id', $id)->first();
            $number = ltrim($id, '0');
            $reference_no = str_pad($number, 4, "0", STR_PAD_LEFT);
        } else {
            $last_record = PackageMaster::orderby('id', 'DESC')->first();
            if (is_object($last_record)) {
                $number = ltrim($last_record->id, '0');
                $number = $number + 1;
                $reference_no = str_pad($number, 4, "0", STR_PAD_LEFT);
            } else {
                $reference_no = "0001";
            }
        }
        $reference_no = $currency_type . "-" . $nice_name . '-' . $reference_no;
        return $reference_no;
    }

    public function destroy($id) {}
}