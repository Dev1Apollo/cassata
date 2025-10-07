<?php

namespace App\Repositories\PackageMaster;

interface PackageMasterRepositoryInterface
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
    //public function all();

    /**
     * Update or create Tenants
     *
     * @return mixed
     */
    public function createOrUpdate($request, $id = null);



    /**
     * Destory Tenants
     *
     * @return mixed
     */
    public function destroy($id);
}
