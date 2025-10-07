<?php

namespace App\Repositories\ThirPartyRiskManagement;

interface TpraChangeManagementRepositoryInterface
{
    /**
     * Get's a post by it's ID
     *
     * @param int
     */


    public function getReferenceBIAIdNo($year);


    public function createOrUpdateBIA($request, $id = null);

    public function getReferenceTaskIdNo($cr_id, $year);

    public function createOrUpdateTask($request);
    public function deleteBIA($id = null);
    public function deleteTask($id = null);
}
