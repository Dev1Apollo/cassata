<?php

namespace App\Repositories\IsoServices;

interface MrrRepositoryInterface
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
     * Update or create Roles
     *
     * @return mixed
     */
    public function createOrUpdate($request, $id = null);

    /**
     * Update or create Roles
     *
     * @return mixed
     */
    public function circularCreateOrUpdate($request, $id = null);
    /**
     * Destory Roles
     *
     * @return mixed
     */
    //public function destroy($id);

}
