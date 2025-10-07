<?php

namespace App\Repositories\Support;

interface SupportRepositoryInterface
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
    public function all($year);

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
    public function createOrUpdateTicketLog($request);

    /**
     * Get's all categories.
     *
     * @return mixed
     */
    public function getTicketLog($id);
}
