<?php
namespace App\Repositories\Risk\ThreatDefination;

interface ThreatDefinationRepositoryInterface
{

	/**
     * Create Default threat
     *
     * @return mixed
     */
    public function createOrUpdate($request);
}