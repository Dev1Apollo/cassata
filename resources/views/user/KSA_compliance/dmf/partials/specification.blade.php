<div class="page-body">
    <div class="container-fluid">
        <!-- <div class="row">
            <h2 class="text-center">
                {{ $title }}
            </h2>
        </div> -->
        <div class="row ">
            <div class="col-lg-2  py-5 dash-left">
                <div style="border-right: 1px solid #ccc; height: 45px;align-content: center; background-color: #B784A7; color: white;text-align: center;">Domain</div>
                <div style="border-right: 1px solid #ccc; height: 40px;margin-top: 40px;align-content: center; background-color: #B784A7; color: white;text-align: center;">Dimension</div>
                <div style="border-right: 1px solid #ccc; height: 80px;margin-top: 40px;align-content: center; background-color: #B784A7; color: white;text-align: center;">Control</div>
                <div style="border-right: 1px solid #ccc; height: calc(100% - 240px);margin-top: 10px; background-color: #B784A7; color: white;text-align: center;padding-top: 25px;">Specifications</div>
            </div>
            <div class="col-lg-10  py-5 dash-right">
                <?php $iCounter = 1;
                $totalQuestion = 0;

                $totalSubmitCount = 0;
                $totalImplementedCount = 0;
                $total_Submit_Count = 0;
                $totalNotImplementedCount = 0;
                foreach ($dmfs as $dmf) {
                    foreach ($dmf['dmf_specification'] as $dmf_specification) {
                        if (!empty($dmf_specification['dmf_control_specification_detail'])) {
                            $totalQuestion += count($dmf_specification['dmf_control_specification_detail']);
                        } else {
                            $totalQuestion += 1;
                        }
                        if (!empty($dmf_specification['dmf_specification_detail_submit'])) {
                            foreach ($dmf_specification['dmf_specification_detail_submit'] as $submit) {
                                if (in_array($submit['dmf_specification_answer_id'], [1, 2])) {
                                    $totalSubmitCount++;
                                }
                                if ($submit['dmf_specification_answer_id'] == 1) {
                                    $totalImplementedCount++;
                                }
                                if (in_array($submit['dmf_specification_answer_id'], [1, 2, 3])) {
                                    $total_Submit_Count++;
                                }
                                if ($submit['dmf_specification_answer_id'] == 3) {
                                    $totalNotImplementedCount++;
                                }
                            }
                        }
                    }
                }
                $TotalCount = $totalQuestion - $totalNotImplementedCount;

                //$DMFPercentage = round(($totalSubmitCount * 100) / $TotalCount, 1);
                $DMFPercentage = round(($totalImplementedCount * 100) / $TotalCount, 1);
                ?>
                <h3 class="level-1 rectangle">{{ $title }}
                    <span class="percentage-text" style="top: 5px;">
                        <div class="radial-progress" style="--value:  {{ $DMFPercentage }};">
                            <div class="progress-value"> {{ $DMFPercentage }}%</div>
                        </div>
                    </span>
                </h3>
                <?php $columnNew = 0;
                $totalCount = 0;
                $QuestionStrategy = 0;
                $SubmitCountStrategy = 0;
                $ImplementedCountStrategy = 0;
                $Submit_CountStrategy = 0;
                $NotImplementedCountStrategy = 0;

                $DMFPercentage_Strategy = [];
                ?>
                @foreach($dmfs as $dmf)


                @if($dmf['type'] == 1)
                <?php
                $columnNew++;
                //dd($dmf['dmf_specification']);
                $totalQuestionStrategy = 0;
                $totalSubmitCountStrategy = 0;
                $totalImplementedCountStrategy = 0;
                $total_Submit_CountStrategy = 0;
                $totalNotImplementedCountStrategy = 0;
                foreach ($dmf['dmf_specification'] as $dmf_specification) {

                    if (!empty($dmf_specification['dmf_control_specification_detail'])) {
                        $totalQuestionStrategy += count($dmf_specification['dmf_control_specification_detail']);
                    } else {
                        $totalQuestionStrategy += 1;
                    }
                    if (!empty($dmf_specification['dmf_specification_detail_submit'])) {
                        foreach ($dmf_specification['dmf_specification_detail_submit'] as $submit) {
                            if (in_array($submit['dmf_specification_answer_id'], [1, 2])) {
                                $totalSubmitCountStrategy++;
                            }
                            if ($submit['dmf_specification_answer_id'] == 1) {
                                $totalImplementedCountStrategy++;
                            }
                            if (in_array($submit['dmf_specification_answer_id'], [1, 2, 3])) {
                                $total_Submit_CountStrategy++;
                            }
                            if ($submit['dmf_specification_answer_id'] == 3) {
                                $totalNotImplementedCountStrategy++;
                            }
                        }
                    }
                }
                //if($totalQuestionStrategy;
                $TotalCount_Strategy = $totalQuestionStrategy - $totalNotImplementedCountStrategy;
                if ($TotalCount_Strategy > 0) {
                    $DMFPercentage_Strategy[] = round(($totalImplementedCountStrategy * 100) / $TotalCount_Strategy, 1);
                    //$DMFPercentage_Strategy[] = round(($totalSubmitCountStrategy * 100) / $TotalCount_Strategy, 1);
                } else {
                    $DMFPercentage_Strategy[] = 0;
                }
                $QuestionStrategy += $totalQuestionStrategy;
                $SubmitCountStrategy += $totalImplementedCountStrategy;
                //$SubmitCountStrategy += $totalSubmitCountStrategy;
                $ImplementedCountStrategy = 0;
                $Submit_CountStrategy = 0;
                $NotImplementedCountStrategy += $totalNotImplementedCountStrategy;
                ?>
                @endif
                <?php $totalCount++;
                ?>
                @endforeach
                <?php
                $TotalCountStrategy = $QuestionStrategy - $NotImplementedCountStrategy;
                $DMFPercentageStrategy = round(($SubmitCountStrategy * 100) / $TotalCountStrategy, 1);
                ?>
                <?php $colmnPer = 0;
                if ($columnNew > 0) {
                    $colmnPer = round(($columnNew * 100) / $totalCount);
                }
                ?>
                <ol class="level-2-wrapper" style="grid-template-columns: {{ $colmnPer }}% 1fr !important;">
                    <li>
                        <h4 class="level-2 rectangle">Strategy
                            <span class="percentage-text" style="bottom: 3px;">
                                <div class="radial-progress" style="--value:  {{ $DMFPercentageStrategy }};">
                                    <div class="progress-value"> {{ $DMFPercentageStrategy }}%</div>
                                </div>
                            </span>
                        </h4>

                        <ol class="level-3-wrapper {{ $columnNew }}" style="grid-template-columns: repeat({{ $columnNew }}, 1fr) !important;">
                            <?php $kCounter = 0; ?>
                            @foreach($dmfs as $dmf)

                            @if($dmf['type'] == 1)
                            <li>
                                <h5 class="level-3 rectangle" style="padding-right:39px">{{ $dmf['control_name'] }}
                                    <span class="percentage-text" style="top: 22px;">
                                        <div class="radial-progress" style="--value:  {{ $DMFPercentage_Strategy[$kCounter] }};">
                                            <div class="progress-value"> {{ $DMFPercentage_Strategy[$kCounter] }}%</div>
                                        </div>
                                    </span>
                                </h5>
                                <ol class="level-4-wrapper">
                                    @foreach($dmf['dmf_specification'] as $specification)

                                    <?php $specificationCount = 0;
                                    $implementedCount = 0;
                                    ?>
                                    @if(!empty($specification['dmf_specification_detail_submit']))
                                    @foreach($specification['dmf_specification_detail_submit'] as $submit)
                                    @if(in_array($submit['dmf_specification_answer_id'], [1, 2]))
                                    <?php $specificationCount++; ?>
                                    @if($submit['dmf_specification_answer_id'] == 1)
                                    <?php $implementedCount++; ?>
                                    @endif
                                    @endif
                                    @endforeach
                                    @endif
                                    <?php
                                    $bgcolor = "";
                                    $percentage = 0;
                                    if ($implementedCount != 0) {
                                        $percentage = round(($implementedCount * 100) / $specificationCount);
                                    }
                                    if ($percentage == 100) {
                                        $bgcolor = "#008000";
                                    } else if ($percentage > 0 && $percentage < 100) {
                                        $bgcolor = "#FFC000";
                                    } else {
                                        $bgcolor = "#ccc";
                                    }
                                    ?>
                                    <a href="{{ route('user.ksa_compliance.create',['id' => $specification['id'],'year' => $year]) }}">
                                        <li>
                                            <h6 class="level-4 rectangle" style="background : {{$bgcolor}} !important;">{{ $specification['specification_name'] }}</h6>
                                        </li>
                                    </a>
                                    @endforeach
                                </ol>
                            </li>
                            <?php $kCounter++; ?>
                            @endif
                            @endforeach
                        </ol>
                    </li>
                    <?php $columns = 0;
                    $totalCount = 0;
                    $QuestionExecution = 0;
                    $SubmitCountExecution = 0;
                    $ImplementedCountExecution = 0;
                    $Submit_CountExecution = 0;
                    $NotImplementedCountExecution = 0;

                    $DMFPercentage_Execution = [];
                    ?>
                    @foreach($dmfs as $dmf)


                    @if($dmf['type'] == 2)
                    <?php
                    $columns++;
                    //dd($dmf['dmf_specification']);
                    $totalQuestionExecution = 0;
                    $totalSubmitCountExecution = 0;
                    $totalImplementedCountExecution = 0;
                    $total_Submit_CountExecution = 0;
                    $totalNotImplementedCountExecution = 0;
                    foreach ($dmf['dmf_specification'] as $dmf_specification) {

                        if (!empty($dmf_specification['dmf_control_specification_detail'])) {
                            $totalQuestionExecution += count($dmf_specification['dmf_control_specification_detail']);
                        } else {
                            $totalQuestionExecution += 1;
                        }
                        if (!empty($dmf_specification['dmf_specification_detail_submit'])) {
                            foreach ($dmf_specification['dmf_specification_detail_submit'] as $submit) {
                                if (in_array($submit['dmf_specification_answer_id'], [1, 2])) {
                                    $totalSubmitCountExecution++;
                                }
                                if ($submit['dmf_specification_answer_id'] == 1) {
                                    $totalImplementedCountExecution++;
                                }
                                if (in_array($submit['dmf_specification_answer_id'], [1, 2, 3])) {
                                    $total_Submit_CountExecution++;
                                }
                                if ($submit['dmf_specification_answer_id'] == 3) {
                                    $totalNotImplementedCountExecution++;
                                }
                            }
                        }
                    }
                    //if($totalQuestionExecution;
                    $TotalCount_Execution = $totalQuestionExecution - $totalNotImplementedCountExecution;
                    if ($TotalCount_Execution > 0) {
                        $DMFPercentage_Execution[] = round(($totalImplementedCountExecution * 100) / $TotalCount_Execution, 1);
                        //$DMFPercentage_Execution[] = round(($totalSubmitCountExecution * 100) / $TotalCount_Execution, 1);
                    } else {
                        $DMFPercentage_Execution[] = 0;
                    }
                    $QuestionExecution += $totalQuestionExecution;
                    $SubmitCountExecution += $totalImplementedCountExecution;
                    //$SubmitCountExecution += $totalSubmitCountExecution;
                    $ImplementedCountExecution = 0;
                    $Submit_CountExecution = 0;
                    $NotImplementedCountExecution += $totalNotImplementedCountExecution;
                    ?>
                    @endif
                    <?php $totalCount++;
                    ?>
                    @endforeach
                    <?php
                    $TotalCountExecution = $QuestionExecution - $NotImplementedCountExecution;
                    $DMFPercentageExecution = round(($SubmitCountExecution * 100) / $TotalCountExecution, 1);
                    ?>
                    <?php $colmnPer = 0;
                    if ($columns > 0) {
                        $colmnPer = round(($columns * 100) / $totalCount);
                    }
                    ?>
                    <li>
                        <h4 class="level-2 rectangle" style="background: #4a427d;">Execution
                            <span class="percentage-text" style="bottom: 3px;">

                                <div class="radial-progress" style="--value:  {{ $DMFPercentageExecution }};">
                                    <div class="progress-value"> {{ $DMFPercentageExecution }}%</div>
                                </div>
                            </span>
                        </h4>
                        <ol class="level-3-2-wrapper {{ $columns }}" style="grid-template-columns: repeat({{ $columns }}, 1fr) !important;">
                            <?php $tCounter = 0; ?>
                            @foreach($dmfs as $dmf)
                            @if($dmf['type'] == 2)
                            <li>
                                <h5 class=" level-3-2 rectangle" style="padding-right:39px">{{ $dmf['control_name'] }}
                                    <span class="percentage-text" style="top: 22px;">
                                        <div class="radial-progress" style="--value:  {{ $DMFPercentage_Execution[$tCounter] }};">
                                            <div class="progress-value"> {{ $DMFPercentage_Execution[$tCounter] }}%</div>
                                        </div>
                                    </span>
                                </h5>
                                <ol class="level-4-wrapper">
                                    @foreach($dmf['dmf_specification'] as $specification)
                                    <?php $specificationCount = 0;
                                    $implementedCount = 0;
                                    ?>
                                    @if(!empty($specification['dmf_specification_detail_submit']))
                                    @foreach($specification['dmf_specification_detail_submit'] as $submit)
                                    @if(in_array($submit['dmf_specification_answer_id'], [1, 2]))
                                    <?php $specificationCount++; ?>
                                    @if($submit['dmf_specification_answer_id'] == 1)
                                    <?php $implementedCount++; ?>
                                    @endif
                                    @endif
                                    @endforeach
                                    @endif
                                    <?php
                                    $bgcolor = "";
                                    $percentage = 0;
                                    if ($implementedCount != 0) {
                                        $percentage = round(($implementedCount * 100) / $specificationCount);
                                    }
                                    if ($percentage == 100) {
                                        $bgcolor = "#008000";
                                    } else if ($percentage > 0 && $percentage < 100) {
                                        $bgcolor = "#FFC000";
                                    } else {
                                        $bgcolor = "#ccc";
                                    }
                                    ?>
                                    <a href="{{ route('user.ksa_compliance.create',['id' => $specification['id'],'year' => $year]) }}">
                                        <li>
                                            <h6 class="level-4 rectangle" style="background : {{$bgcolor}} !important;">{{ $specification['specification_name'] }}</h6>
                                        </li>
                                    </a>

                                    @endforeach
                                </ol>
                            </li>
                            <?php $tCounter++; ?>
                            @endif
                            @endforeach
                        </ol>
                    </li>
                </ol>
                <?php $iCounter++; ?>

            </div>
        </div>
    </div>
</div>