<?php

namespace App\Repositories\Csf;

interface CsfRepositoryInterface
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
    public function all($request);

    /**
     * Get's all categories.
     *
     * @return mixed
     */
    public function getcsfs($id, $year);

    /**
     * Get's all categories.
     *
     * @return mixed
     */
    public function getspecification($id, $year = null);

    /**
     * Get's all categories.
     *
     * @return mixed
     */
    public function createOrUpdate($request, $id = null);
}
