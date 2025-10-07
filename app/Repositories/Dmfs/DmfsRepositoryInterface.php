<?php

namespace App\Repositories\Dmfs;

interface DmfsRepositoryInterface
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
    public function getDmfs($id, $year);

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
