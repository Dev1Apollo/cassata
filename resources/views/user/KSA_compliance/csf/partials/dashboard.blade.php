<div class="page-wrapper">

    <div class="page-body">
        <div class="container-fluid">

            @foreach($csf as $CSF)
            <?php

            $totalSpecification = count($CSF['specifications']);
            $dmfRate = 0;
            if ($totalSpecification > 0) {
                $dmfRate =  round(100 / $totalSpecification, 1);
            }
            $rate = 0;

            $percentage = 0;
            $specificationRate = 0;
            foreach ($CSF['specifications'] as $key => $specification) {
                $specificationRate = count($CSF['specifications'][$key]['specifications']);

                if ($specificationRate > 0) {
                    $rate = round($dmfRate / $specificationRate, 1);
                }
                foreach ($CSF['specifications'][$key]['specifications'] as $k => $csf_specification) {
                    if (!empty($csf_specification['submissions'])) {
                        $totalSubmitCount = 0;
                        $totalImplementedCount = 0;
                        $total_Submit_Count = 0;
                        $totalNotImplementedCount = 0;
                        foreach ($csf_specification['submissions'] as $submit) {
                            if (in_array($submit['csf_specification_answer_id'], [1, 2])) {
                                $totalSubmitCount++;
                            }
                            if ($submit['csf_specification_answer_id'] == 1) {
                                $totalImplementedCount++;
                            }
                            if (in_array($submit['csf_specification_answer_id'], [1, 2, 3])) {
                                $total_Submit_Count++;
                            }
                            if ($submit['csf_specification_answer_id'] == 3) {
                                $totalNotImplementedCount++;
                            }
                        }
                        if ($totalImplementedCount != 0) {
                            $percentageRate = round(($totalImplementedCount * 100) / $totalSubmitCount, 1);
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
                    }
                }
            }
            $percentage = min(100, round($percentage, 1));
            // $percentage = ($totalWeight > 0)
            //     ? min(100, round($weightedSum / $totalWeight, 1))
            //     : 0;
            // echo $percentage;
            ?>
            <div class="row text-center ">
                <h2 class="text-center text-white position-relative" style="background: #177b57; padding: 10px;">
                    <div style="display:inline-block">{{ $CSF['domain'] }}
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
                </h2>

            </div>
            <div class="row row-cards" style="border:1px solid #177b57;padding-bottom: 10px;">
                <?php
                $iCounter = 0;
                $specification_Rate = [];
                $totalQuestion = [];
                $percentageRate = [];
                $rate_percentage = [];
                foreach ($CSF['specifications'] as $key => $specifications) {
                    $specification_Rate[$iCounter] = count($specifications['specifications']);
                    $percentageRate[$iCounter] = round((100 / $specification_Rate[$iCounter]), 1);
                    foreach ($specifications['specifications'] as $specification) {
                        $totalQuestion[$iCounter] = count($specification['details']);
                        if (!empty($specification['submissions'])) {
                            $percentage_Rate = 0;
                            $totalSubmit_Count = 0;
                            $totalImplemented_Count = 0;
                            $total_SubmitCount = 0;
                            $totalNotImplemented_Count = 0;
                            foreach ($specification['submissions'] as $submission) {
                                if (in_array($submission['csf_specification_answer_id'], [1, 2])) {
                                    $totalSubmit_Count++;
                                }
                                if ($submission['csf_specification_answer_id'] == 1) {
                                    $totalImplemented_Count++;
                                }
                                if (in_array($submit['csf_specification_answer_id'], [1, 2, 3])) {
                                    $total_SubmitCount++;
                                }
                                if ($submit['csf_specification_answer_id'] == 3) {
                                    $totalNotImplemented_Count++;
                                }
                            }
                            if ($totalImplemented_Count != 0) {

                                $percentage_Rate = round(($totalImplemented_Count * 100) / $totalSubmit_Count, 1);
                                if ($percentage_Rate == 100 || $percentage_Rate == 0) {
                                    $rate_percentage[$iCounter] = ($rate_percentage[$iCounter] ?? 0) + ($percentageRate[$iCounter] * 100) / $percentage_Rate;
                                } else {
                                    $rate_percentage[$iCounter] = ($rate_percentage[$iCounter] ?? 0) + ($percentageRate[$iCounter] * $percentage_Rate) / 100;
                                }
                            } else {
                                if ($total_SubmitCount != 0 && $totalNotImplemented_Count != 0) {
                                    $percentageRate = ($totalNotImplemented_Count * 100) / $total_SubmitCount;
                                    if ($percentage_Rate == 100 || $percentage_Rate == 0) {
                                        $rate_percentage[$iCounter] = ($rate_percentage[$iCounter] ?? 0) + ($percentageRate[$iCounter] * 100) / $percentage_Rate;
                                    } else {
                                        $rate_percentage[$iCounter] = ($rate_percentage[$iCounter] ?? 0) + ($percentageRate[$iCounter] * $percentage_Rate) / 100;
                                    }
                                }
                            }
                        }
                    }
                    // $totalSubmit_Count[$iCounter] = 0;
                    // $totalImplemented_Count[$iCounter] = 0;
                    // foreach ($specifications['specifications'] as $k => $csf_specification) {
                    //     $specification_Rate[$iCounter] = count($csf_specification['details']);
                    //     if (!empty($csf_specification['submissions'])) {
                    //         foreach ($csf_specification['submissions'] as $submit) {
                    //             if (in_array($submit['csf_specification_answer_id'], [1, 2])) {
                    //                 $totalSubmit_Count[$iCounter]++;
                    //             }
                    //             if ($submit['csf_specification_answer_id'] == 1) {
                    //                 $totalImplemented_Count[$iCounter]++;
                    //             }
                    //         }
                    //         if ($totalImplemented_Count[$iCounter] != 0) {
                    //             $percentage_Rate[$iCounter] = round(($totalImplemented_Count[$iCounter] * 100) / $totalSubmit_Count[$iCounter], 2);
                    //             // $percentage += round(($rate * 100) / $percentageRate, 2);
                    //         }
                    //     }
                    // }


                    if ($iCounter == 0) {
                ?>
                        <div class="col-md-2   mt-3 ">
                            <div class="card" style="border:1px solid #177b57;border-radius: 10px 10px 0 0; padding: 0;">
                                <div class="card-header text-left text-white d-block"
                                    style="background: #177b57; padding: 10px 50px 10px 10px;border-radius: 10px 10px 0 0; ">
                                    <div style="display:inline-block">{{ $specifications['control_id'] }} - {{ $specifications['control_name'] }}

                                        <!-- <span class="percentage-text-2">
                                        <div class="radial-progress" style="--value:  {{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? round($rate_percentage[$iCounter],2) : 0 }};">
                                            <div class="progress-value"> {{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? round($rate_percentage[$iCounter],2) : 0 }}%</div>
                                        </div>
                                    </span> -->
                                        <div class="progress-wrap">
                                            <div class="progress progress-1 ">
                                                <div class="progress-bar" style="width: {{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? min(100,round($rate_percentage[$iCounter],1)) : 0 }}%" role="progressbar" aria-valuenow="38" aria-valuemin="0" aria-valuemax="100" aria-label="{{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? round($rate_percentage[$iCounter],2) : 0 }}% Complete">
                                                    <span class="visually-hidden">{{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? min(100,round($rate_percentage[$iCounter],1)) : 0 }}% Complete</span>
                                                </div>
                                            </div>
                                            <div class="progress-text">{{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? min(100, round($rate_percentage[$iCounter],1)) : 0 }}%</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body" style=" padding: 5px;">
                                    <?php foreach ($specifications['specifications'] as $detail) {  ?>
                                        <div class="cs-databox"><a href="{{ route('user.ksa_compliance.csf.create', ['id' => $detail['id'], 'year' => $year]) }}">{{ $detail['csf_specification_name'] }}</a></div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <?php }
                    if (in_array($iCounter, [1, 2, 3])) {
                        if ($iCounter == 1) {
                        ?>
                            <div class="col-md-10   mt-3 ">
                            <?php }
                        if ($iCounter == 1) {
                            ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card" style="border:1px solid #177b57;border-radius: 10px 10px 0 0; padding: 0;">
                                            <div class="card-header text-center text-white d-block"
                                                style="background: #177b57; padding: 10px;border-radius: 10px 10px 0 0; ">
                                                <div style="display:inline-block">
                                                    {{ $specifications['control_id'] }} - {{ $specifications['control_name'] }}

                                                    <!-- <span class="percentage-text-2">
                                                    <div class="radial-progress" style="--value:  {{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? round($rate_percentage[$iCounter],2) : 0 }};">
                                                        <div class="progress-value"> {{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? round($rate_percentage[$iCounter],2) : 0 }}%</div>
                                                    </div>
                                                </span> -->
                                                    <div class="progress-wrap">
                                                        <div class="progress progress-1 ">
                                                            <div class="progress-bar" style="width: {{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? min(100, round($rate_percentage[$iCounter],1)) : 0 }}%" role="progressbar" aria-valuenow="38" aria-valuemin="0" aria-valuemax="100" aria-label="{{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? round($rate_percentage[$iCounter],2) : 0 }}% Complete">
                                                                <span class="visually-hidden">{{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? min(100, round($rate_percentage[$iCounter],1)) : 0 }}% Complete</span>
                                                            </div>
                                                        </div>
                                                        <div class="progress-text">{{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? min(100, round($rate_percentage[$iCounter],1)) : 0 }}%</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body d-flex justify-content-between" style=" padding: 10px;gap: 10px;">
                                                <?php
                                                $jCounter = 0;
                                                foreach ($specifications['specifications'] as $detail) {  ?>
                                                    <div class="cs-databox-2"><a href="{{ route('user.ksa_compliance.csf.create', ['id' => $detail['id'], 'year' => $year]) }}">{{ $detail['csf_specification_name'] }}</a></div>
                                                <?php
                                                    if ($jCounter == 4) {
                                                        break;
                                                    }
                                                    $jCounter++;
                                                } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                            <?php if ($iCounter == 2) { ?>
                                <div class="row d-flex justify-content-between">
                                <?php } ?>
                                <?php if ($iCounter == 2) { ?>
                                    <div class="col-md-9   mt-3 ">
                                        <div class="card" style="border:1px solid #177b57;border-radius: 10px 10px 0 0; padding: 0;">
                                            <div class="card-header text-center text-white d-block"
                                                style="background: #177b57; padding: 10px;border-radius: 10px 10px 0 0; ">
                                                <div style="display:inline-block">
                                                    {{ $specifications['control_id'] }} - {{ $specifications['control_name'] }}

                                                    <!-- <span class="percentage-text-2">
                                                    <div class="radial-progress" style="--value:  {{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? round($rate_percentage[$iCounter],2) : 0 }};">
                                                        <div class="progress-value"> {{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? round($rate_percentage[$iCounter],2) : 0 }}%</div>
                                                    </div>
                                                </span> -->
                                                    <div class="progress-wrap">
                                                        <div class="progress progress-1 ">
                                                            <div class="progress-bar" style="width: {{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? min(100, round($rate_percentage[$iCounter],1)) : 0 }}%" role="progressbar" aria-valuenow="38" aria-valuemin="0" aria-valuemax="100" aria-label="{{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? round($rate_percentage[$iCounter],2) : 0 }}% Complete">
                                                                <span class="visually-hidden">{{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? min(100, round($rate_percentage[$iCounter],1)) : 0 }}% Complete</span>
                                                            </div>
                                                        </div>
                                                        <div class="progress-text">{{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? min(100, round($rate_percentage[$iCounter],1)) : 0 }}%</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body" style=" padding:5px 10px;">
                                                <?php
                                                $kCounter = 0;
                                                $totalSpecifications = count($specifications['specifications']);
                                                foreach ($specifications['specifications'] as $detail) {
                                                    if ($kCounter == 0 || $kCounter == 7 || $kCounter == 14) {
                                                        echo '<div class=" d-flex justify-content-between" style="gap: 10px;padding: 5px 0;">';
                                                    }
                                                    if ($kCounter == 3 || $kCounter == 10) {
                                                        echo '<div class=" d-flex justify-content-between" style="gap: 10px;padding: 5px 0;">';
                                                    }
                                                    //echo '<a href="' . route('user.ksa_compliance.csf.create', ['id' => $detail['id'], 'year' => $year]) . '">';
                                                    echo '<div class="cs-databox-2"><a href="' . route('user.ksa_compliance.csf.create', ['id' => $detail['id'], 'year' => $year]) . '">' . $detail['csf_specification_name'] . '</a></div>';
                                                    //echo '</a>';
                                                    if ($kCounter == 2 || $kCounter == 9 || $kCounter == 17) {
                                                        echo '</div>';
                                                    }
                                                    if ($kCounter == 6 || $kCounter == 13) {
                                                        echo '</div>';
                                                    }
                                                    $kCounter++;
                                                } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                            <?php if ($iCounter == 3) { ?>
                                <div class="col-md-3   mt-3 ">
                                    <div class="card" style="border:1px solid #177b57;border-radius: 10px 10px 0 0; padding: 0;">
                                        <div class="card-header text-left text-white d-block"
                                            style="background: #177b57; padding: 10px;border-radius: 10px 10px 0 0; ">
                                            <div style="display:inline-block">
                                                {{ $specifications['control_id'] }} - {{ $specifications['control_name'] }}

                                                <!-- <span class="percentage-text-2">
                                                <div class="radial-progress" style="--value:  {{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? round($rate_percentage[$iCounter],2) : 0 }};">
                                                    <div class="progress-value"> {{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? round($rate_percentage[$iCounter],2) : 0 }}%</div>
                                                </div>
                                            </span> -->
                                                <div class="progress-wrap">
                                                    <div class="progress progress-1 ">
                                                        <div class="progress-bar" style="width: {{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? min(100,round($rate_percentage[$iCounter],1)) : 0 }}%" role="progressbar" aria-valuenow="38" aria-valuemin="0" aria-valuemax="100" aria-label="{{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? round($rate_percentage[$iCounter],2) : 0 }}% Complete">
                                                            <span class="visually-hidden">{{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? min(100,round($rate_percentage[$iCounter],1)) : 0 }}% Complete</span>
                                                        </div>
                                                    </div>
                                                    <div class="progress-text">{{ isset($rate_percentage[$iCounter]) && $rate_percentage[$iCounter] != 0 ? min(100,round($rate_percentage[$iCounter],1)) : 0 }}%</div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="card-body" style=" padding: 10px;">
                                            <?php foreach ($specifications['specifications'] as $detail) {  ?>
                                                <div class="cs-databox-3"><a href="{{ route('user.ksa_compliance.csf.create', ['id' => $detail['id'], 'year' => $year]) }}">{{ $detail['csf_specification_name'] }}</a></div>
                                            <?php } ?>
                                        </div>

                                    </div>
                                </div>
                            <?php } ?>
                            <?php if ($iCounter == 3) { ?>
                            </div>
                        <?php }
                            if ($iCounter == 3) { ?>
            </div>
        <?php } ?>
<?php
                    }
                    $iCounter++;
                } ?>
        </div>
        @endforeach

    </div>
</div>
</div>