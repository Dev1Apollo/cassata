<?php
$currentRoute = request()->route()->getName(); // Get the current route name
$routeName = request()->route()->getName();
$routeurl = request()->url();

$subscription = \App\Models\TenantSubscription::where("tenant_id", auth()->user()->tenant_id)
    ->pluck('module_id')
    ->toArray();

    $alwaysShowIds = [1, 17];
?>
@foreach($menu as $item)
<?php
$shouldShow = in_array($item['id'], array_merge($subscription, $alwaysShowIds));
if (!$shouldShow) {
    continue; 
}

$isActive = false;

// Group of SEBI Compliance routes to map to this menu item
$customRouteGroups = [
    'Indian Compliance' => [ // assuming 'SEBI SC' is your menu item name
        'user.indian_compliance.sebiCs.basic',
        'user.indian_compliance.sebiCs.general',
        'user.indian_compliance.sebiCs.standard',
        'user.indian_compliance.sebiCs.guideline',
        'user.indian_compliance.sebiCs.compliance_formats',
        'user.indian_compliance.sebiCs.annexures',
        'user.indian_compliance.sebiCs.create'
    ],
    "User Management" => [
        'user.departments.edit',
        'user.roles.edit',
        'user.users.edit',
        'user.groups.edit'
    ],
    "Document Management" => [
        'user.documents.show',
        'user.documents.edit',
        'user.documents.archiveDocumentList',
    ],
    "Risk Management" => [
        "user.risk.register.create",
        "user.risk.register.edit",
        "user.tprm.create",
        "user.tprm.creatVendore",
        "user.tprm.editVendore",
        "user.questionnaires.create",
        "user.questionnaires.edit",
        "user.tprm.diligence",
        "user.tprm.showVendore",
        "user.tprm.show",
        "user.tprm.bia_list",
        "user.tprm.changeRequestBIACreate",
        "user.tprm.changeRequestTaskList",
        "user.tprm.changeRequestTaskCreate",
        "user.tprm.changeRequestTaskEdit",
        "user.tprm.changeRequestBIAEdit",
        "user.tprm.changeRequestBIAShow",
        "user.tprm.showQuestionnaire",
        "user.tprm.decision",
        "user.tprm.showDecision",
        "user.tprm.monitoring"
    ],
    "Process Management" => [
        "user.am.create",
        "user.am.edit",
        "user.am.asset_import",
        "user.process_management.cm.changeRequestCreate",
        "user.process_management.cm.changeRequestEdit",
        "user.process_management.cm.changeRequestShow",
        "user.process_management.cm.bia_list",
        "user.process_management.cm.changeRequestBIACreate",
        "user.process_management.cm.changeRequestTaskList",
        "user.process_management.cm.changeRequestTaskCreate",
        "user.process_management.cm.changeRequestTaskEdit",
        "user.process_management.cm.changeRequestBIAEdit",
        "user.process_management.cm.changeRequestBIAShow",
        "user.charters.show",
        "user.charters.create",
        "user.charters.edit",
        "user.charters.review",
        "user.charters.review.charter",
        "user.process_management.im.create",
        'user.process_management.im.createClassificationTriage',
        'user.process_management.im.createResponseContainment',
        'user.process_management.im.createNotificationCommunication',
        'user.process_management.im.createResolutionRecovery',
        'user.process_management.im.createPostIncidentAnalysisImprovement',
        'user.process_management.im.createClosure',
        'user.process_management.im.edit'
    ],
    "ISO Management" => [
        'user.iso27001.mrr.circular_create',
        'user.iso27001.mrr.create',
        "user.iso27001.mrr.circular_edit",
        'user.iso27001.mrr.edit',
        "user.iso27001.mrr.show",
        "user.iso27001.internalaudit.create",
        "user.iso27001.internalaudit.edit",
        'user.iso27701.mrr.circular_create',
        'user.iso27701.mrr.create',
        "user.iso27701.mrr.circular_edit",
        'user.iso27701.mrr.edit',
        "user.iso27701.mrr.show",
        "user.iso27701.internalaudit.create",
        "user.iso27701.internalaudit.edit",
        'user.iso22301.mrr.circular_create',
        'user.iso22301.mrr.create',
        "user.iso22301.mrr.circular_edit",
        'user.iso22301.mrr.edit',
        "user.iso22301.mrr.show",
        "user.iso22301.internalaudit.create",
        "user.iso22301.internalaudit.edit"
    ],
    "Data Privacy Management" => [
        "user.risk_assessment.dpia2.create",
        "user.risk_assessment.dpia2.edit",
        "user.risk_assessment.tia.create",
        "user.risk_assessment.tia.edit",
        "user.risk_assessment.pbd.create",
        "user.risk_assessment.pbd.edit",
        "user.privacyservices.compliance.internalaudit.create",
        "user.privacyservices.compliance.internalaudit.edit",
        "user.privacy_services.compliance.ropa.create",
        "user.privacy_services.compliance.ropa.edit",
        "user.privacy_services.compliance.dsar.create",
        "user.privacy_services.compliance.dsar.edit",
    ],
    "KSA Compliance" =>  [
        "user.ksa_compliance.pdpl.system_evaluation",
        "user.ksa_compliance.pdpl.evaluation_regulation",
        "user.ksa_compliance.specification",
        "user.ksa_compliance.create",
        'user.ksa_compliance.csf.specification',
        'user.ksa_compliance.csf.create'

    ],
    "Testing & Assessment" => [
        "user.indian_compliance.technical.reportShow",
        "user.indian_compliance.technical.findingreportShow",
        "user.indian_compliance.technical.downloadfindingReport",
        "user.indian_compliance.technical.asset_class_impact_reportShow",
        "user.indian_compliance.technical.biareportShow",
        "user.indian_compliance.technical.create",
        "user.indian_compliance.technical.edit",
        "user.indian_compliance.technical.detailCreate",
        "user.indian_compliance.technical.findingList",
        "user.indian_compliance.technical.findingCreate",
        "user.indian_compliance.technical.findingEdit",
        "user.indian_compliance.technical.findingshow",
        "user.indian_compliance.technical.assetClassImpactList",
        "user.indian_compliance.technical.assetClassImpactCreate",
        "user.indian_compliance.technical.assetClassImpactEdit",
        "user.indian_compliance.technical.biaList",
        "user.indian_compliance.technical.biaCreate",
        "user.indian_compliance.technical.report.vapt_report",
        "user.indian_compliance.technical.report.vapt_finding_report"
    ],
    "Tenant Management" => [
        "user.tenants.edit"
    ]
    // Add other custom groups here if needed
];

if (isset($customRouteGroups[$item['name']]) && in_array($routeName, $customRouteGroups[$item['name']])) {
        $isActive = true;
    }

    if (isset($item['route_name']) && $item['route_name'] == $routeName) {
        $isActive = true;
    }

    foreach ($item['items'] as $submenu) {
        if (isset($submenu['route_name']) && $submenu['route_name'] != "" && route($submenu['route_name']) == $routeurl) {
            $isActive = true;
            break;
        }
        if (!empty($submenu['items'])) {
            foreach ($submenu['items'] as $subsubmenu) {
                if (isset($subsubmenu['route_name']) && $subsubmenu['route_name'] != "" && route($subsubmenu['route_name']) == $routeurl) {
                    $isActive = true;
                    break;
                }
            }
        }
    }
    ?>

@if($item['name'] == "User Management" && auth()->user()->user_type == "tenant_user")
@continue
@endif

<li class="nav-item dropdown {{ $isActive ? 'active' : '' }}">
    <?php
    if ($item['name'] == "User Management") {
        if (auth()->user()->user_type == "super") {
            $displayName = "TM"; // Always TM
        } else {
            $displayName = "UM"; // Always UM
        }
    } elseif ($item['name'] == "ISO Management") {
        $displayName = "ISO";
    } elseif ($item['name'] == "Data Privacy Management") {
        $displayName = "DPM"; // ✅ Always show DPM
    } else {
        $displayName = str_acronym($item['name']);
    }
    ?>

    @if($displayName !="Settings")
    <a data-nice_name="{{$displayName}}" title="{{$item['name']}}"
        class="nav-link dropdown-toggle {{ $item['isDisabled'] ? 'disabled-link' : 'menuClick' }} {{ (isset($item['route_name']) && $item['route_name'] == $routeName) ? 'active' : '' }}"
        href="{{ isset($item['route_name']) && $item['route_name'] != '' ? route($item['route_name']) : '#navbar-base' }}"
        data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false"
        style="{{ $item['isDisabled'] ? 'pointer-events: none; opacity: 0.5; cursor: not-allowed;' : '' }}">
        <span class="nav-link-icon d-md-none d-lg-inline-block">
            <?php echo $item['svg_icon']; ?>
        </span>
        <span class="nav-link-title">
            {{$displayName}}
            <!--aria-expanded true -->
        </span>
    </a>
    <div class="dropdown-menu">
        <div class="dropdown-menu-columns">
            <div class="dropdown-menu-column">
                @foreach($item['items'] as $submenu)
                <div class="dropend">
                    <a @if(!empty($submenu['items']))
                        class="dropdown-item dropdown-toggle 1 {{ $submenu['isDisabled'] ? 'disabled-link' : '' }}"
                        href="javascript:;" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button"
                        aria-expanded="false" @else
                        class="dropdown-item {{ (route($submenu['route_name']) == $routeurl) ? 'active' : '' }}"
                        @if(!empty($submenu['route_name'])) href="{{route($submenu['route_name'])}}" @else
                        href="javascript:;" @endif @endif
                        style="{{ $submenu['isDisabled'] ? 'pointer-events: none; opacity: 0.5; cursor: not-allowed;' : '' }}">
                        {{$submenu['name']}}
                    </a>
                    @if(!empty($submenu['items']))
                    <div class="dropdown-menu">
                        @foreach($submenu['items'] as $subsubmenu)

                        @if(in_array($subsubmenu['permission_name'], $user_permissions))
                        @php $menu_url = "javascript:;"; @endphp
                        @if(!empty($subsubmenu['route_name']))
                        @php $menu_url = route($subsubmenu['route_name']); @endphp
                        @endif
                        <a href="{{$menu_url}}"
                            class="dropdown-item 1 {{ $subsubmenu['isDisabled'] ? 'disabled-link' : '' }} {{ ($menu_url == $routeurl) ? 'active' : '' }}"
                            style=" {{ $subsubmenu['isDisabled'] ? 'pointer-events: none; opacity: 0.5; cursor: not-allowed;' : '' }}">
                            {{$subsubmenu['name']}}
                        </a>
                        @endif
                        @endforeach
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</li>
@endforeach