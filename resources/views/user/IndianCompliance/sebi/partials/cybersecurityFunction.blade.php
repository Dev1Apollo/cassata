<div class="page-wrapper csframe">
    <div class="page-body">
        <div class="container-fluid">
            <div class="container-fluid">
                <div class="row row-cards">
                    <div class="col-md-1"></div>
                    <div class="col-md-2">
                        <!-- <div class="card" style="border: 1px solid #000; padding: 0; margin-top: 38px; height: 30px; display: flex; ">
                            <div class="text-center d-block  cs-datalistbox" style=" padding: 5px 8px; line-height: 11px;">
                                Cyber Resilience Goal
                            </div>
                        </div>
                        <div class="card" style="border:1px solid #000;padding: 0;">
                            <div class="text-center d-block  cs-datalistbox" style=" padding: 2px 2px; ">
                                Cybersecurity Function
                            </div>
                        </div> -->
                    </div>
                    <?php
                    $SebiRate = 0;
                    if (count($sebis) > 0) {
                        $SebiRate =  round(100 / count($sebis));
                    }
                    $rate = 0;
                    $specificationRate = 0;
                    $percentage = 0;
                    $totalSubmitCount = 0;
                    $totalImplementedCount = 0;
                    $total_Submit_Count = 0;
                    $totalNotImplementedCount = 0;
                    foreach ($sebis as $sebi) {
                        $specificationRate = count($sebi);

                        if ($specificationRate > 0) {
                            $rate = round($SebiRate / $specificationRate);
                        }
                        foreach ($sebi['submissions'] as $submission) {
                            if (!empty($sebi['submissions'])) {

                                foreach ($submission as $sub) {
                                    foreach ($sub['submissions'] as $submit) {
                                        if (($submit['applicability'] == "Applicabe" && $submit['status'] == "Compliant") || ($submit['applicability'] == "Applicabe" && $submit['status'] == "In-Progress")) {
                                            $totalSubmitCount++;
                                        }
                                        if (($submit['applicability'] == "Applicabe" && $submit['status'] == "Compliant")) {
                                            $totalImplementedCount++;
                                        }
                                        if ($submit['applicability'] == "Exempted") {
                                            $totalNotImplementedCount++;
                                        }
                                        if ($submit['applicability'] != "" && $submit['status'] != "") {
                                            $total_Submit_Count++;
                                        }
                                    }
                                }
                            }
                        }
                    }
                    if ($totalImplementedCount != 0) {
                        $percentageRate = round(($totalImplementedCount * 100) / $totalSubmitCount);
                        if ($percentageRate == 100) {
                            $percentage += ($rate * 100) / $percentageRate;
                        } else {
                            $percentage += ($rate * $percentageRate) / 100;
                        }
                    } else {
                        if ($total_Submit_Count != 0 && $totalNotImplementedCount != 0) {
                            $percentageRate = ($totalNotImplementedCount * 100) / $total_Submit_Count;
                            if ($percentageRate == 100 || $percentageRate == 0) {
                                $percentage += ($rate * 100) / $percentageRate;
                            } else {
                                $percentage += ($rate * $percentageRate) / 100;
                            }
                        }
                    }
                    $percentage = round($percentage);

                    ?>
                    <!-- <div class="col-md-1"></div> -->
                    <div class="col-md-7">
                        <div class="row">
                            <div class="col-md-12 p-0">
                                <div class="card" style="padding: 0;">
                                    <div class=" text-center d-block  cs-datalistbox tophead" style="background: #d9d9d9; padding: 0px; font-weight:bold;padding-top:10px">
                                        <div style="display:inline-block">
                                            Cyber Resilience Goal: EVOLVE
                                            <b>(EV.ST)</b>
                                            <!-- <span class="percentage-text-2">
                                            <div class="radial-progress" style="--value:  {{ $percentage }};">
                                                <div class="progress-value"> {{ $percentage }}%</div>
                                            </div>
                                        </span> -->
                                            <div class="progress-wrap">
                                                <div class="progress progress-1 ">
                                                    <div class="progress-bar" style="width: {{ $percentage }}%" role="progressbar" aria-valuenow="38" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $percentage }}% Complete">
                                                        <span class="visually-hidden">{{ $percentage }}% Complete</span>
                                                    </div>
                                                </div>
                                                <div class="progress-text">{{ $percentage }}%</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php $iCounter = 1;
                            $specification_Rate = [];
                            $totalQuestion = [];
                            $percentageRate = [];
                            $rate_percentage = [];
                            ?>
                            @foreach($sebis as $sebi)
                            <?php $count = count($sebi['specifications']);
                            $Col = 0;
                            if ($count == 1) {
                                $Col = 12;
                            } else {
                                $Col = 12 / $count;
                            }
                            ?>
                            <?php
                            $specification_Rate[$iCounter] = count($sebi['specifications']);
                            $percentageRate[$iCounter] = round((100 / $specification_Rate[$iCounter]));
                            $percentage_Rate = 0;
                            $totalSubmit_Count = 0;
                            $totalImplemented_Count = 0;
                            $total_SubmitCount = 0;
                            $totalNotImplemented_Count = 0;
                            foreach ($sebi['submissions'] as $submission) {
                                $totalQuestion[$iCounter] = count($submission);
                                if (!empty($sebi['submissions'])) {

                                    foreach ($submission as $sub) {
                                        foreach ($sub['submissions'] as $submit) {
                                            if (($submit['applicability'] == "Applicabe" && $submit['status'] == "Compliant") || ($submit['applicability'] == "Applicabe" && $submit['status'] == "In-Progress")) {
                                                $totalSubmit_Count++;
                                            }
                                            if (($submit['applicability'] == "Applicabe" && $submit['status'] == "Compliant")) {
                                                $totalImplemented_Count++;
                                            }

                                            if ($submit['applicability'] == "Exempted") {
                                                $totalNotImplemented_Count++;
                                            }
                                            if ($submit['applicability'] != "" && $submit['status'] != "") {
                                                $total_SubmitCount++;
                                            }
                                        }
                                    }
                                }
                            }
                            if ($totalImplemented_Count != 0) {
                                $percentage_Rate = round(($totalImplemented_Count * 100) / $totalSubmit_Count);
                                if ($percentage_Rate == 100 || $percentage_Rate == 0) {
                                    $rate_percentage[$iCounter] = ($rate_percentage[$iCounter] ?? 0) + ($percentageRate[$iCounter] * 100) / $percentage_Rate;
                                } else {
                                    $rate_percentage[$iCounter] = ($rate_percentage[$iCounter] ?? 0) + ($percentageRate[$iCounter] * $percentage_Rate) / 100;
                                }
                            } else {
                                if ($total_SubmitCount != 0 && $totalNotImplemented_Count != 0) {
                                    $percentage_Rate = ($totalNotImplemented_Count * 100) / $total_SubmitCount;
                                    if ($percentage_Rate == 100 || $percentage_Rate == 0) {
                                        $rate_percentage[$iCounter] = ($rate_percentage[$iCounter] ?? 0) + ($percentageRate[$iCounter] * 100) / $percentage_Rate;
                                    } else {
                                        $rate_percentage[$iCounter] = ($rate_percentage[$iCounter] ?? 0) + ($percentageRate[$iCounter] * $percentage_Rate) / 100;
                                    }
                                }
                            }
                            ?>
                            <div class="col-md-12  p-0 cs-datalistbox">
                                <!-- <a href="{{ route('user.indian_compliance.sebiCs.cyberResilienceGoal', $sebi['id']) }}"> -->
                                <!-- <a href="#" data-bs-toggle="modal" data-bs-target="#cyberResilienceModal"
                                    onclick="loadPopupContent('{{ route('user.indian_compliance.sebiCs.cyberResilienceGoal', $sebi['id']) }}')">
                                    <div style="background: {{ $sebi['backgroundcolor'] }}; padding: 8px 0;text-align: center;margin-bottom:2px ;font-size: 12px; font-weight: bold;">
                                        {{ $sebi['domain'] }}
                                        <span class="percentage-text-2">
                                            <div class="radial-progress" style="--value:  {{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? round($rate_percentage[$iCounter],2) : 0 }};">
                                                <div class="progress-value"> {{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? round($rate_percentage[$iCounter],2) : 0 }}%</div>
                                            </div>
                                        </span>
                                    </div>
                                </a> -->
                                <a href="#" data-bs-toggle="modal" data-bs-target="#cyberResilienceModal" class="head2"
                                    onclick="loadPopupContent('{{ route('user.indian_compliance.sebiCs.cyberResilienceGoal', ['id' =>$sebi['id'],'year' => $year]) }}')" style="@if($iCounter == 1) background: {{ $sebi['backgroundcolor'] }};padding: 8px 0; @elseif($iCounter == 2) background: {{ $sebi['backgroundcolor'] }}; padding:1px 10px ; text-align:left!important;line-height: 15.5px; @elseif($iCounter == 3) background: {{ $sebi['backgroundcolor'] }};padding: 8px 0; @else background: {{ $sebi['backgroundcolor'] }};padding: 8px 0; @endif text-align: center;margin-bottom:2px ;font-size: 12px; font-weight: bold;">
                                    <div style="@if($iCounter == 1) background: {{ $sebi['backgroundcolor'] }};padding: 8px 0; @elseif($iCounter == 2) background: {{ $sebi['backgroundcolor'] }}; padding:1px 10px ; text-align:left!important;line-height: 15.5px; @elseif($iCounter == 3) background: {{ $sebi['backgroundcolor'] }};padding: 8px 0; @else background: {{ $sebi['backgroundcolor'] }};padding: 8px 0; @endif text-align: center;margin-bottom:2px ;font-size: 12px; font-weight: bold;">
                                        <div style="display:inline-block">{{ $sebi['domain'] }}
                                            <div class="progress-wrap">
                                                <div class="progress progress-1 ">
                                                    <div class="progress-bar" style="width: {{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? round($rate_percentage[$iCounter]) : 0 }}%" role="progressbar" aria-valuenow="38" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $percentage }}% Complete">
                                                        <span class="visually-hidden">{{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? round($rate_percentage[$iCounter]) : 0 }};% Complete</span>
                                                    </div>
                                                </div>
                                                <div class="progress-text">{{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? round($rate_percentage[$iCounter]) : 0 }}%</div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                                <div class="d-flex">
                                    <?php $jCounter = 1; ?>
                                    @foreach($sebi['specifications'] as $specification)
                                    <div class="col-lg-{{ $Col }}" style=" background: {{ $specification['backgroundcolor'] }};padding: 0px 0;">
                                        <!-- <a href="{{ route('user.indian_compliance.sebiCs.cybersecurityFunction',['id' => $specification['id'], 'pid' => $specification['parent_id']]) }}"> -->
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#cyberResilienceModal"
                                            onclick="loadPopupContent('{{ route('user.indian_compliance.sebiCs.cybersecurityFunction', ['id' => $specification['id'], 'pid' => $specification['parent_id'],'year' => $year]) }}')">
                                            <h3>{!! $specification['control_name'] !!}</h3>
                                        </a>
                                        <ul style="list-style-type: none;padding: 0;height:auto">
                                            <li style="height: auto;">{!! $specification['description'] !!}</li>
                                            @foreach($specification['children'] as $option)
                                            <li>
                                                <a href="{{ route('user.indian_compliance.sebiCs.create',['id' => $option['id'], 'pid' => $option['parent_id'],'year' => $year]) }}">{!! $option['control_name'] !!}</a>
                                            </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <?php $jCounter++; ?>
                                    @endforeach
                                </div>
                            </div>
                            <?php $iCounter++; ?>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>