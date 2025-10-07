<?php

namespace App\Repositories\PrivacyServices\CM;

interface ChangeManagementRepositoryInterface
{
    /**
     * Get's a post by it's ID
     *
     * @param int
     */
    public function find($id);

    /**
     * Get's all categories.
     *
     * @return mixed
     */
    public function all();

    /**
     * Update or create Documents
     *
     * @return mixed
     */
    public function createOrUpdate($request, $id = null);
    /**
     * Destory Documents
     *
     * @return mixed
     */
    public function destroy($id);

    public function getReferenceIdNo($year);

    public function getReferenceBIAIdNo($year);

    public function changeRequestUpdateStage($request, $id = null);

    public function createOrUpdateBIA($request, $id = null);

    public function getReferenceTaskIdNo($cr_id, $year);

    public function createOrUpdateTask($request);
    public function deleteBIA($id = null);
    public function deleteTask($id = null);
}
