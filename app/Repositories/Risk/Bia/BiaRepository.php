<?php

namespace App\Repositories\Risk\Bia;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class BiaRepository.
 */

use App\Models\Bia;
use App\Models\BiaRating;
use App\Models\ActivityLog;

class BiaRepository implements BiaRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */

    public function getBia($year)
    {
        $bia = $bia = Bia::with('bia_rating')->where('year', $year)->first();
        $bia = toArray($bia);
        return $bia;
    }


    public  function createOrUpdate($request, $threat_details)
    {
        $data = $request->all();
        $bia = Bia::where('year', $data['year'])->first();
        if (!is_object($bia)) {
            $bia = new Bia;
            $bia->year = $data['year'];
            $bia->save();

            $dataNew = array(
                "tableName" => "bias",
                "tableAutoId" => $bia->id,
                "tableMainField" => "Risk Management",
                "action" => "Business Impact Assessment Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }
        BiaRating::where('bia_id', $bia->id)->wherein('threat_asset_id', $data['asset_class_id'])->delete();
        foreach ($data['asset_class_id'] as $bkey => $assetid) {
            $bia_rating = new BiaRating;
            $bia_rating->bia_id = $bia->id;
            $bia_rating->threat_asset_id = $assetid;
            $bia_rating->confidentiality = $data['confidentiality'][$bkey];
            $bia_rating->criticality = $data['criticality'][$bkey];
            $bia_rating->integrity = $data['integrity'][$bkey];
            $bia_rating->availability = $data['availability'][$bkey];
            $bia_rating->compliance = $data['compliance'][$bkey];
            $bia_rating->financial = $data['financial'][$bkey];
            $bia_rating->health_safety = $data['health_safety'][$bkey];
            $bia_rating->operational = $data['operational'][$bkey];
            $bia_rating->reputational = $data['reputational'][$bkey];
            $bia_rating->sustainability = $data['sustainability'][$bkey];
            if ($data['action'] == "Baseline") {
                $bia_rating->is_final = 1;
            }
            $bia_rating->save();

            $dataNew = array(
                "tableName" => "bia_ratings",
                "tableAutoId" => $bia_rating->id,
                "tableMainField" => "Risk Management",
                "action" => "Business Impact Assessment Rating Create",
                "tenant_id" => auth()->user()->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }
        if ($data['action'] == "Baseline") {
            if (isset($threat_details['threat']['threat_rows'])) {
                $asset_class_ids = array_column($threat_details['threat']['threat_rows'], 'id');
                $bia_baseline_count = BiaRating::wherein('threat_asset_id', $asset_class_ids)->where('is_final', 1)->count();
                if (count($asset_class_ids) == $bia_baseline_count) {
                    Bia::where('id', $bia->id)->update(['is_final' => 1]);
                }
            }
        }
    }
}
