<?php

namespace App\Repositories\ThirPartyRiskManagement;

interface ThirPartyRiskManagementRepositoryInterface
{
    /**
     * Get's a post by it's ID
     *
     * @param int
     */
    public function find($id);
    public function findVendor($id);
    public function findCategory();
    public function findSubCategory($id = null);
    /**
     * Get's all categories.
     *
     * @return mixed
     */
    //public function all();

    /**
     * Update or create Tenants
     *
     * @return mixed
     */
    public function createOrUpdate($request, $id = null);
    public function createOrUpdateVendor($request, $id = null);
    /**
     * Tenant Permissions
     *
     * @return mixed
     */

    public function permissions($id);

    /**
     * Destory Tenants
     *
     * @return mixed
     */
    public function destroy($id);
    public function  vendorQuestionnaires($year);

    public function showVendorQuestionnaires($id, $year);
    public function createOrUpdatevendorQuestionnairesSubmission($request);

    public function tpraCount($year);
}
