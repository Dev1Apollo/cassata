<?php

namespace App\Repositories\SebiCs;

interface SebiRepositoryInterface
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
    public function cyberResilienceGoal($year, $id);

    /**
     * Get's all categories.
     *
     * @return mixed
     */
    public function cybersecurityFunction($year, $id, $pid);

    /**
     * Get's all Questionnaire.
     *
     * @return mixed
     */
    public function getQuestionnaire($year, $id, $pid);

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
    public function createOrUpdateBasicFrom($request, $id = null);

    /**
     * Get's all categories.
     *
     * @return mixed
     */
    public function getStandardQuestionnaire($year);

    public function createOrUpdateComplianceLink($request);
}
