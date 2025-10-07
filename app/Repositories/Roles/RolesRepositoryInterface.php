<?php
namespace App\Repositories\Roles;

interface RolesRepositoryInterface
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
    public function createOrUpdate($request,$id=null);
    /**
     * Destory Roles
     *
     * @return mixed
     */
    public function destroy($id);

}