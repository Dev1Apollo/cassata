<?php

namespace App\Repositories\Pdpl;

interface PdplRepositoryInterface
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
    public function getSystemEvaluation($year, $id = null);

    /**
     * Get's all categories.
     *
     * @return mixed
     */
    public function getEvaluationRegulation($year, $id = null);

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

    /**
     * Get's all categories.
     *
     * @return mixed
     */
    public function systemEvaluationCreateOrUpdate($request, $id = null);
}
