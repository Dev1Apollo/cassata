<?php

namespace App\Repositories\Charters;

interface CharterRepositoryInterface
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
     * Update or create Charters
     *
     * @return mixed
     */
    public function create($request);
    /**
     * Destory Charters
     *
     * @return mixed
     */
    public function destroy($id);

    /**
     * Charter Review
     *
     * @return mixed
     */
    public function reviewCharters($id);

    public function addToArchiveCharter($id);
    public function addToCharterList($id);

    public function generateCharterId();
}
