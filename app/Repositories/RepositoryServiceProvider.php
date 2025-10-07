<?php

namespace App\Repositories;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Repositories\Roles\RolesRepositoryInterface;
use App\Repositories\Users\UsersRepositoryInterface;
use App\Repositories\Tenants\TenantRepositoryInterface;
use App\Repositories\Departments\DepartmentRepositoryInterface;
use App\Repositories\Documents\DocumentRepositoryInterface;
use App\Repositories\IsoServices\MrrRepositoryInterface;
use App\Repositories\Risk\Threat\ThreatRepositoryInterface;
use App\Repositories\Risk\Bia\BiaRepositoryInterface;
use App\Repositories\Risk\ThreatDefination\ThreatDefinationRepositoryInterface;
use App\Repositories\Risk\RiskRegister\RiskRegisterRepositoryInterface;
use App\Repositories\Support\SupportRepositoryInterface;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(
            'App\Repositories\Tenants\TenantRepositoryInterface',
            'App\Repositories\Tenants\TenantRepository',
        );

        $this->app->bind(
            'App\Repositories\Roles\RolesRepositoryInterface',
            'App\Repositories\Roles\RolesRepository',
        );

        $this->app->bind(
            'App\Repositories\Users\UsersRepositoryInterface',
            'App\Repositories\Users\UsersRepository',
        );

        $this->app->bind(
            'App\Repositories\Groups\GroupRepositoryInterface',
            'App\Repositories\Groups\GroupRepository',
        );

        $this->app->bind(
            'App\Repositories\Documents\DocumentRepositoryInterface',
            'App\Repositories\Documents\DocumentRepository',
        );

        $this->app->bind(
            'App\Repositories\Departments\DepartmentRepositoryInterface',
            'App\Repositories\Departments\DepartmentRepository',
        );

        $this->app->bind(
            'App\Repositories\Risk\Threat\ThreatRepositoryInterface',
            'App\Repositories\Risk\Threat\ThreatRepository',
        );

        $this->app->bind(
            'App\Repositories\Risk\Bia\BiaRepositoryInterface',
            'App\Repositories\Risk\Bia\BiaRepository',
        );

        $this->app->bind(
            'App\Repositories\Risk\ThreatDefination\ThreatDefinationRepositoryInterface',
            'App\Repositories\Risk\ThreatDefination\ThreatDefinationRepository',
        );

        $this->app->bind(
            'App\Repositories\Risk\RiskRegister\RiskRegisterRepositoryInterface',
            'App\Repositories\Risk\RiskRegister\RiskRegisterRepository',
        );

        $this->app->bind(
            'App\Repositories\IsoServices\MrrRepositoryInterface',
            'App\Repositories\IsoServices\MrrRepository',
        );

        $this->app->bind(
            'App\Repositories\Dmfs\DmfsRepositoryInterface',
            'App\Repositories\Dmfs\DmfsRepository',
        );

        $this->app->bind(
            'App\Repositories\Csf\CsfRepositoryInterface',
            'App\Repositories\Csf\CsfRepository',
        );

        $this->app->bind(
            'App\Repositories\PackageMaster\PackageMasterRepositoryInterface',
            'App\Repositories\PackageMaster\PackageMasterRepository',
        );

        $this->app->bind(
            'App\Repositories\SebiCs\SebiRepositoryInterface',
            'App\Repositories\SebiCs\SebiRepository',
        );

        $this->app->bind(
            'App\Repositories\Pdpl\PdplRepositoryInterface',
            'App\Repositories\Pdpl\PdplRepository',
        );

        $this->app->bind(
            'App\Repositories\Support\SupportRepositoryInterface',
            'App\Repositories\Support\SupportRepository',
        );

        $this->app->bind(
            'App\Repositories\Technicals\TechnicalRepositoryInterface',
            'App\Repositories\Technicals\TechnicalRepository',
        );

        $this->app->bind(
            'App\Repositories\Questionnaire\QuestionnaireRepositoryInterface',
            'App\Repositories\Questionnaire\QuestionnaireRepository',
        );

        $this->app->bind(
            'App\Repositories\ThirPartyRiskManagement\ThirPartyRiskManagementRepositoryInterface',
            'App\Repositories\ThirPartyRiskManagement\ThirPartyRiskManagementRepository',
        );

        $this->app->bind(
            'App\Repositories\Charters\CharterRepositoryInterface',
            'App\Repositories\Charters\CharterRepository',
        );
        $this->app->bind(
            'App\Repositories\PrivacyServices\CM\ChangeManagementRepositoryInterface',
            'App\Repositories\PrivacyServices\CM\ChangeManagementRepository'
        );

        $this->app->bind(
            'App\Repositories\ThirPartyRiskManagement\TpraChangeManagementRepositoryInterface',
            'App\Repositories\ThirPartyRiskManagement\TpraChangeManagementRepository'
        );

        $this->app->bind(
            'App\Repositories\Qdbs\QdbsRepositoryInterface',
            'App\Repositories\Qdbs\QdbsRepository'
        );
    }
}