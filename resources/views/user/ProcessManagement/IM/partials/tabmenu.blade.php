<!-- <div class="card-header p-0">
    <ul class="nav nav-tabs card-header-tabs nav-fill" data-bs-toggle="tabs" role="tablist">
        <li class="nav-item equal-tab" role="presentation">
            <a href="{{ route('user.process_management.im.create',$incident->id ?? '') }}"
                class="nav-link {{ Route::is('user.process_management.im.create') || Route::is('user.process_management.im.edit')  ? 'active' : '' }}"
                style="background-color: #3498db; color: white; border-color: #2980b9;">
                Identification &<br /> Initial Reporting
            </a>
        </li>

        <li class="nav-item equal-tab" role="presentation">
            <a href="{{ $incident && $incident->reported_datetime ? route('user.process_management.im.createClassificationTriage',$incident->id ?? '') : 'javascript:void(0);' }}"
                class="nav-link {{ Route::is('user.process_management.im.createClassificationTriage') ? 'active' : '' }} {{ !$incident || !$incident->reported_datetime ? 'disabled' : '' }}"
                style="{{ !$incident || !$incident->reported_datetime ? 'pointer-events: none; opacity: 0.6; background-color: #f39c12; color: #1a1a1a; border-color: #e67e22;' : 'background-color: #f39c12; color: white; border-color: #e67e22;' }}">
                Classification &<br /> Triage
            </a>
        </li>

        <li class="nav-item equal-tab" role="presentation">
            <a href="{{ $incident && $incident->incident_category ? route('user.process_management.im.createResponseContainment',$incident->id ?? '') : 'javascript:void(0);' }}"
                class="nav-link {{ Route::is('user.process_management.im.createResponseContainment') ? 'active' : '' }} {{ !$incident || !$incident->incident_category ? 'disabled' : '' }}"
                style="{{ !$incident || !$incident->incident_category ? 'pointer-events: none; opacity: 0.6; background-color: #e74c3c; color: #1a1a1a; border-color: #c0392b;' : 'background-color: #e74c3c; color: white; border-color: #c0392b;' }}">
                Response &<br /> Containment
            </a>
        </li>

        <li class="nav-item equal-tab" role="presentation">
            <a href="{{ $incident && $incident->containment_status ? route('user.process_management.im.createNotificationCommunication',$incident->id ?? '') : 'javascript:void(0);' }}"
                class="nav-link {{ Route::is('user.process_management.im.createNotificationCommunication') ? 'active' : '' }} {{ !$incident || !$incident->containment_status ? 'disabled' : '' }}"
                style="{{ !$incident || !$incident->containment_status ? 'pointer-events: none; opacity: 0.6; background-color: #9b59b6; color: #1a1a1a; border-color: #8e44ad;' : 'background-color: #9b59b6; color: white; border-color: #8e44ad;' }}">
                Notification &<br /> Communication
            </a>
        </li>

        <li class="nav-item equal-tab" role="presentation">
            <a href="{{ $incident && $incident->resolution_datetime ? route('user.process_management.im.createResolutionRecovery',$incident->id ?? '') : 'javascript:void(0);' }}"
                class="nav-link {{ Route::is('user.process_management.im.createResolutionRecovery') ? 'active' : '' }} {{ !$incident || !$incident->resolution_datetime ? 'disabled' : '' }}"
                style="{{ !$incident || !$incident->resolution_datetime ? 'pointer-events: none; opacity: 0.6; background-color: #2ecc71; color: #1a1a1a; border-color: #27ae60;' : 'background-color: #2ecc71; color: white; border-color: #27ae60;' }}">
                Resolution /<br /> Recovery
            </a>
        </li>

        <li class="nav-item equal-tab" role="presentation">
            <a href="{{ $incident && $incident->rca_status ? route('user.process_management.im.createPostIncidentAnalysisImprovement',$incident->id ?? '') : 'javascript:void(0);' }}"
                class="nav-link {{ Route::is('user.process_management.im.createPostIncidentAnalysisImprovement') ? 'active' : '' }} {{ !$incident || !$incident->rca_status ? 'disabled' : '' }}"
                style="{{ !$incident || !$incident->rca_status ? 'pointer-events: none; opacity: 0.6; background-color: #1abc9c; color: #1a1a1a; border-color: #16a085;' : 'background-color: #1abc9c; color: white; border-color: #16a085;' }}">
                Post-Incident<br />Analysis & Improvement
            </a>
        </li>

        <li class="nav-item equal-tab" role="presentation">
            <a href="{{ $incident && $incident->closed_by ? route('user.process_management.im.createClosure',$incident->id ?? '') : 'javascript:void(0);' }}"
                class="nav-link {{ Route::is('user.process_management.im.createClosure') ? 'active' : '' }} {{ !$incident || !$incident->closed_by ? 'disabled' : '' }}"
                style="{{ !$incident || !$incident->closed_by ? 'pointer-events: none; opacity: 0.6; background-color: #34495e; color: #1a1a1a; border-color: #2c3e50;' : 'background-color: #34495e; color: white; border-color: #2c3e50;' }} height: 56px;">
                Closure
            </a>
        </li>
    </ul>
</div> -->

<div class="card-header p-0">
    <ul class="nav nav-tabs card-header-tabs equal-width-tabs " data-bs-toggle="tabs" role="tablist">
        <!-- Identification & Initial Reporting (Blue) -->
        <li class="nav-item equal-tab" role="presentation">
            <a href="{{ route('user.process_management.im.create',$incident->id ?? '') }}"
                class="nav-link tab-link {{ Route::is('user.process_management.im.create') || Route::is('user.process_management.im.edit')  ? 'active' : '' }}"
                style="background-color: #3498db; color: white; border-color: #2980b9;">
                <span>Identification &</span>
                <span>Initial Reporting</span>
            </a>
        </li>

        <!-- Classification & Triage (Orange) -->
        <li class="nav-item equal-tab" role="presentation">
            <a href="{{ $incident && $incident->reported_datetime ? route('user.process_management.im.createClassificationTriage',$incident->id ?? '') : 'javascript:void(0);' }}"
                class="nav-link tab-link {{ Route::is('user.process_management.im.createClassificationTriage') ? 'active' : '' }} {{ !$incident || !$incident->reported_datetime ? 'disabled' : '' }}"
                style="{{ !$incident || !$incident->reported_datetime ? 'pointer-events: none; opacity: 0.6; background-color: #f39c12; color: #1a1a1a; border-color: #e67e22;' : 'background-color: #f39c12; color: white; border-color: #e67e22;' }}">
                <span>Classification &</span>
                <span>Triage</span>
            </a>
        </li>

        <!-- Response & Containment (Red) -->
        <li class="nav-item equal-tab" role="presentation">
            <a href="{{ $incident && $incident->incident_category ? route('user.process_management.im.createResponseContainment',$incident->id ?? '') : 'javascript:void(0);' }}"
                class="nav-link tab-link {{ Route::is('user.process_management.im.createResponseContainment') ? 'active' : '' }} {{ !$incident || !$incident->incident_category ? 'disabled' : '' }}"
                style="{{ !$incident || !$incident->incident_category ? 'pointer-events: none; opacity: 0.6; background-color: #e74c3c; color: #1a1a1a; border-color: #c0392b;' : 'background-color: #e74c3c; color: white; border-color: #c0392b;' }}">
                <span>Response &</span>
                <span>Containment</span>
            </a>
        </li>

        <!-- Notification & Communication (Purple) -->
        <li class="nav-item equal-tab" role="presentation">
            <a href="{{ $incident && $incident->containment_status ? route('user.process_management.im.createNotificationCommunication',$incident->id ?? '') : 'javascript:void(0);' }}"
                class="nav-link tab-link {{ Route::is('user.process_management.im.createNotificationCommunication') ? 'active' : '' }} {{ !$incident || !$incident->containment_status ? 'disabled' : '' }}"
                style="{{ !$incident || !$incident->containment_status ? 'pointer-events: none; opacity: 0.6; background-color: #9b59b6; color: #1a1a1a; border-color: #8e44ad;' : 'background-color: #9b59b6; color: white; border-color: #8e44ad;' }}">
                <span>Notification &</span>
                <span>Communication</span>
            </a>
        </li>

        <!-- Resolution & Recovery (Green) -->
        <li class="nav-item equal-tab" role="presentation">
            <a href="{{ $incident && $incident->resolution_datetime ? route('user.process_management.im.createResolutionRecovery',$incident->id ?? '') : 'javascript:void(0);' }}"
                class="nav-link tab-link {{ Route::is('user.process_management.im.createResolutionRecovery') ? 'active' : '' }} {{ !$incident || !$incident->resolution_datetime ? 'disabled' : '' }}"
                style="{{ !$incident || !$incident->resolution_datetime ? 'pointer-events: none; opacity: 0.6; background-color: #2ecc71; color: #1a1a1a; border-color: #27ae60;' : 'background-color: #2ecc71; color: white; border-color: #27ae60;' }}">
                <span>Resolution /</span>
                <span>Recovery</span>
            </a>
        </li>

        <!-- Post-Incident Analysis & Improvement (Teal) -->
        <li class="nav-item equal-tab" role="presentation">
            <a href="{{ $incident && $incident->rca_status ? route('user.process_management.im.createPostIncidentAnalysisImprovement',$incident->id ?? '') : 'javascript:void(0);' }}"
                class="nav-link tab-link {{ Route::is('user.process_management.im.createPostIncidentAnalysisImprovement') ? 'active' : '' }} {{ !$incident || !$incident->rca_status ? 'disabled' : '' }}"
                style="{{ !$incident || !$incident->rca_status ? 'pointer-events: none; opacity: 0.6; background-color: #1abc9c; color: #1a1a1a; border-color: #16a085;' : 'background-color: #1abc9c; color: white; border-color: #16a085;' }}">
                <span>Post-Incident</span>
                <span>Analysis & Improvement</span>
            </a>
        </li>

        <!-- Closure (Dark Gray) -->
        <li class="nav-item equal-tab" role="presentation">
            <a href="{{ $incident && $incident->closed_by ? route('user.process_management.im.createClosure',$incident->id ?? '') : 'javascript:void(0);' }}"
                class="nav-link tab-link {{ Route::is('user.process_management.im.createClosure') ? 'active' : '' }} {{ !$incident || !$incident->closed_by ? 'disabled' : '' }}"
                style="{{ !$incident || !$incident->closed_by ? 'pointer-events: none; opacity: 0.6; background-color: #34495e; color: #1a1a1a; border-color: #2c3e50;' : 'background-color: #34495e; color: white; border-color: #2c3e50;' }}">
                <span>Closure</span>
            </a>
        </li>
    </ul>
</div>

<style>
.equal-width-tabs {
    display: flex;
    width: 100%;
    table-layout: fixed;
    /* Ensures equal width */
    margin: 0;
    padding: 0;
}

.equal-width-tabs .equal-tab {
    flex: 1;
    min-width: 0;
    /* Allows text to truncate */
    display: table-cell;
    float: none;
    width: 1%;
    /* Trick to make equal width */
    text-align: center;
    position: relative;
}

.equal-width-tabs .tab-link {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    height: 56px;
    padding: 8px 4px;
    font-weight: bold;
    transition: all 0.3s ease;
    white-space: normal;
    text-align: center;
    border-radius: 5px 5px 0 0;
    border-right: 1px solid rgba(0, 0, 0, 0.1);
}

.equal-width-tabs .tab-link span {
    display: block;
    line-height: 1.2;
    font-size: 0.85rem;
}

.equal-width-tabs .tab-link:hover:not(.disabled) {
    filter: brightness(90%);
    text-decoration: none;
}

.equal-width-tabs .tab-link.active {
    border-bottom: 3px solid white;
    filter: brightness(100%);
    font-weight: bold;
}

.equal-width-tabs .tab-link.disabled {
    cursor: not-allowed;
}

/* Remove right border from last tab */
.equal-width-tabs li:last-child .tab-link {
    border-right: none;
}

/* Responsive adjustments */
@media (max-width: 992px) {
    .equal-width-tabs .tab-link span {
        font-size: 0.75rem;
    }
}

@media (max-width: 768px) {
    .equal-width-tabs {
        display: block;
        overflow-x: auto;
        white-space: nowrap;
    }

    .equal-width-tabs .equal-tab {
        display: inline-block;
        width: 140px;
    }

    .equal-width-tabs .tab-link {
        height: 50px;
        padding: 4px 2px;
    }

    .equal-width-tabs .tab-link span {
        font-size: 0.7rem;
    }
}
</style>