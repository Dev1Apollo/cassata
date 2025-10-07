<?php
namespace App\Repositories\Risk\Bia;

interface BiaRepositoryInterface
{

	/**
     * Create Default threat
     *
     * @return mixed
     */
    public function getBia($year);    
    public function createOrUpdate($request,$threat_details);    

}