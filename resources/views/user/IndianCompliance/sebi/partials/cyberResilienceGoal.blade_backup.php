<div class="page-wrapper">
    <div class="page-body">
        <div class="container-fluid">
            <div class="container-fluid">
                <div class="row row-cards">
                    <?php
                    $sCount = count($sebis[0]['specifications']);
                    $sCol = 0;
                    ?>
                    @if($sCount == 1)
                    <?php $sCol = 4; ?>
                    <div class="col-md-1"></div>
                    @else
                    <?php $sCol = 10; ?>
                    @endif
                    <div class="col-md-2">
                        <div class="card" style="border: 1px solid #000; padding: 0; margin-top: 38px; height: 30px; display: flex; ">
                            <div class="text-center d-block  cs-datalistbox" style=" padding: 5px 8px; ">
                                Cyber Resilience Goal
                            </div>
                        </div>
                        <div class="card" style="border:1px solid #000;padding: 0;">
                            <div class="text-center d-block  cs-datalistbox" style=" padding: 10px 3px; ">
                                Cybersecurity Function
                            </div>
                        </div>
                    </div>
                    @if($sCount == 1)
                    <div class="col-md-1"></div>
                    @endif
                    <div class="col-md-{{ $sCol }}">
                        <div class="row">
                            <div class="col-md-12 p-0">
                                <div class="card" style="padding: 0;">
                                    <div class=" text-center d-block  cs-datalistbox" style="background: #d9d9d9; padding: 0px; ">
                                        Cyber Resilience Goal: EVOLVE<br>
                                        <b>(EV.ST)</b>
                                    </div>
                                </div>
                            </div>
                            <?php $iCounter = 1; ?>
                            @foreach($sebis as $sebi)
                            <?php $count = count($sebi['specifications']);
                            $Col = 0;
                            if ($count == 1) {
                                $Col = 12;
                            } else {
                                $Col = 12 / $count;
                            }
                            ?>
                            <div class="col-md-12  p-0 cs-datalistbox">
                                <a href="{{ route('user.indian_compliance.sebiCs.cyberResilienceGoal', $sebi['id']) }}">
                                    <p style="background: {{ $sebi['backgroundcolor'] }}; padding: 5px 0;text-align: center;margin-bottom:2px ;font-size: 12px; font-weight: bold;">
                                        {{ $sebi['domain'] }}
                                    </p>
                                </a>
                                <div class="d-flex">
                                    <?php $jCounter = 1; ?>
                                    @foreach($sebi['specifications'] as $specification)
                                    <div class="col-lg-{{ $Col }}" style=" background: {{ $specification['backgroundcolor'] }};padding: 0px 0;">
                                        <a href="{{ route('user.indian_compliance.sebiCs.cybersecurityFunction',['id' => $specification['id'], 'pid' => $specification['parent_id']]) }}">
                                            <h3>{!! $specification['control_name'] !!}</h3>
                                        </a>
                                        <ul style="list-style-type: none;padding: 0;height: @if($sCount == 1) 250px @else 340px @endif">
                                            <li style="height:  @if($sCount == 1) 80px; @else 120px; @endif">{!! $specification['description'] !!}</li>
                                            @foreach($specification['children'] as $option)
                                            <li>
                                                {!! $option['control_name'] !!}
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