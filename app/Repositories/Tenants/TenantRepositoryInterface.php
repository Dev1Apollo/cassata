<?php

namespace App\Repositories\Tenants;

interface TenantRepositoryInterface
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

    /**
     * Update Tenants Password
     *
     * @return mixed
     */
    public function tenantUpdatePassword($request);
}
