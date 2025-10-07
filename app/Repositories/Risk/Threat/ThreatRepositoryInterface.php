<?php
namespace App\Repositories\Risk\Threat;

interface ThreatRepositoryInterface
{

	/**
     * Create Default threat
     *
     * @return mixed
     */
    public function createDefaultThreats($year);
    /**
     * Get Threat year wise
     *
     * @return mixed
     */
    public function getThreat($year);

     /**
     * Get Threat year wise
     *
     * @return mixed
     */
    public function updateThreatProfile($request,$year);

}