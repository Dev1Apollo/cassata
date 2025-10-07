<?php
namespace App\Repositories\Risk\RiskRegister;

interface RiskRegisterRepositoryInterface
{

	/**
     * Create Default threat
     *
     * @return mixed
     */
    public function find($year);
    public function create($request);
}