<?php

namespace App\Repositories\Technicals;

interface TechnicalRepositoryInterface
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
     * Get's all categories.
     *
     * @return mixed
     */
    public function createOrUpdate($request, $id = null);

    /**
     * Get's all categories.
     *
     * @return mixed
     */
    public function findingCreateOrUpdate($request);

    /**
     * Get's all categories.
     *
     * @return mixed
     */

    public function getReferenceIdNo($year);

    public function getFindingReferenceIdNo($year);

    public function findingFind($id);

    public function getAssetClassReferenceIdNo($year);

    public function assetClassImpactCreateOrUpdate($request);

    public function assetClassImpactFind($id);

    public function biaCreateOrUpdate($request);
}
