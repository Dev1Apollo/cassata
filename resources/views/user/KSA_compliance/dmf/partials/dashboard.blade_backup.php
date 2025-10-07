<style>

</style>
<div class="page-body">
    <div class="container-fluid dmframe" style="background: #518c63; padding: 20px;">
        <?php $iCounter = 1;
        ?>
        @foreach($dmfs as $dmf)
        <?php
        // if ($iCounter == 2) {
        //     dd($dmf);
        // }
        //$id = $dmf['specifications'][$key]['id'];

        $totalSpecification = count($dmf['specifications']);
        $dmfRate = 0;
        if ($totalSpecification > 0) {
            $dmfRate =  round(100 / $totalSpecification, 1);
        }
        $rate = 0;

        $percentage = 0;
        $specificationRate = 0;

        //dd($dmf['specifications']);
        foreach ($dmf['specifications'] as $key => $specification) {

            $specificationRate = count($dmf['specifications'][$key]['dmf_specification']);
            if ($specificationRate > 0) {
                $rate = round($dmfRate / $specificationRate, 1);
            }
            foreach ($dmf['specifications'][$key]['dmf_specification'] as $k => $dmf_specification) {
                if (!empty($dmf_specification['dmf_specification_detail_submit'])) {
                    $totalSubmitCount = 0;
                    $totalImplementedCount = 0;
                    $total_Submit_Count = 0;
                    $totalNotImplementedCount = 0;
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
                    if ($totalImplementedCount != 0) {
                        $percentageRate = ($totalImplementedCount * 100) / $totalSubmitCount;
                        if ($percentageRate == 100 || $percentageRate == 0) {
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
        $percentage = round($percentage, 1);
        // $percentage  = 0;

        // $TotalCount = $dmf['TotalCount'];
        // $TotalSubmissionCount = $dmf['TotalSubmissionCount'];
        // if ($TotalSubmissionCount > 0 && $TotalCount > 0) {
        //     $percentage = round(($TotalSubmissionCount * 100) / $TotalCount, 2);
        // }
        ?>
        @if($iCounter == 1)
        <div class="row text-center ">
            <div class="col-lg-12">
                <h2 class="text-center p-1 text-white" style="background:#2a5652">
                    KSA Data Management and Personal Data Protection Framework
                </h2>
            </div>
            <a href="{{ route('user.ksa_compliance.specification',['id' => $dmf['id'], 'year' => $year]) }}">
                <div class="col-md-12 card p-2 mx-auto my-2 text-center d-flex">
                    <h2>
                        <div style="display:inline-block">
                            <span>{!! $dmf['svg_icon'] !!}</span>
                            <!-- {{ $iCounter }}.  -->
                            {{ $dmf['domain'] }}
                            <!-- <span class="percentage-text">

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
            </a>
        </div>

        @elseif($iCounter >= 2 && $iCounter <= 11)
            @if($iCounter==2 || $iCounter==8)
            @if($iCounter==2)
            <div class="row row-cards">
            @endif
            <div class="col-md-6 mt-3">
                <div class=" h-100" style="background: #9dbd77;">
                    @if($iCounter==2)
                    <h4 class="text-center p-1 text-white" style="background:#2a5652">Data Assetization</h4>
                    @endif
                    @if($iCounter==8)
                    <h4 class="text-center p-1 text-white" style="background:#2a5652">Data Usage</h4>
                    @endif
                    <div class="row row-cards p-3 pt-0">
                        @endif
                        <div class="col-6">
                            <a href="{{ route('user.ksa_compliance.specification',['id' => $dmf['id'], 'year' => $year]) }}">
                                <div class="card">
                                    <div style="display:inline-block">
                                        <div class="box-1">

                                            <span>{!! $dmf['svg_icon'] !!}</span>
                                            <span class="card-title">
                                                <!-- {{ $iCounter }}.  -->
                                                {{ $dmf['domain'] }} </span>
                                            <!-- <span class="percentage-text">
                                            ({{ $percentage }}%)
                                        </span> -->
                                            <!-- <div class="radial-progress" style="--value:  {{ $percentage }};">
                                                <div class="progress-value"> {{ $percentage }}%</div>
                                            </div> -->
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
                            </a>
                        </div>

                        @if($iCounter == 7 || $iCounter == 11)
                    </div>
                </div>
            </div>
            @if($iCounter==11)
    </div>
    @endif
    @endif
    @elseif($iCounter >= 12 && $iCounter <= 13)
        @if($iCounter==12)
        <div class="col-md-12 card mx-auto my-2 text-center" style="background: #9dbd77;border:0!important">
        <h2 class="text-white" style="background: #2a5652;">Data Classification and Availability</h2>
        <div class="row row-cards  p-2">
            @endif
            <div class="col-md-6">
                <a href="{{ route('user.ksa_compliance.specification',['id' => $dmf['id'], 'year' => $year]) }}">
                    <div class="row row-cards">
                        <div class="col-6 mx-auto">
                            <div class="card">
                                <!-- style="background: linear-gradient(90deg, #4caf50 {{ $percentage }}%, #e0e0e0 {{ $percentage }}%);" -->
                                <div style="display:inline-block">
                                    <div class="box-1">
                                        <span>{!! $dmf['svg_icon'] !!}</span>
                                        <span class="card-title">
                                            <!-- {{ $iCounter }}.  -->
                                            {{ $dmf['domain'] }}</span>
                                        <!-- <span class="percentage-text">
                                        ({{ $percentage }}%)
                                    </span> -->
                                        <!-- <div class="radial-progress" style="--value:  {{ $percentage }};">
                                        <div class="progress-value"> {{ $percentage }}%</div>
                                    </div> -->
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
                    </div>
                </a>
            </div>
            @if($iCounter == 13)
        </div>
</div>
@endif
@elseif($iCounter >= 14 && $iCounter <= 15)
    @if($iCounter==14)
    <div class="col-md-12 card mx-auto my-2 text-center" style="background: #9dbd77;border:0!important">
    <h2 class="text-white" style="background: #2a5652;">Data Protection</h2>
    <div class="row row-cards p-2">
        @endif
        <div class="col-md-6">
            <a href="{{ route('user.ksa_compliance.specification',['id' => $dmf['id'], 'year' => $year]) }}">
                <div class="row row-cards">
                    <div class="col-6 mx-auto">
                        <div class="card">
                            <div style="display:inline-block">
                                <div class="box-1">
                                    <span>{!! $dmf['svg_icon'] !!}</span>
                                    <span class="card-title">
                                        <!-- {{ $iCounter }}.  -->
                                        {{ $dmf['domain'] }}</span>
                                    <!-- <span class="percentage-text">
                                    ({{ $percentage }}%)
                                </span> -->
                                    <!-- <div class="radial-progress" style="--value:  {{ $percentage }};">
                                        <div class="progress-value"> {{ $percentage }}%</div>
                                    </div> -->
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
                </div>
            </a>
        </div>
        @if($iCounter == 15)
    </div>
    </div>
    @endif
    @endif
    <?php $iCounter++; ?>
    @endforeach
    </div>
    </div>