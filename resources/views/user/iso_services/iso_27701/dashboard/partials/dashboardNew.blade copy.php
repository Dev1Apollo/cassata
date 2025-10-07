<!-- <div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.partials.flash')
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{ $title }}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <form action="{{url('/user/documents/dashboard')}}" method="get">
                        <select class="form-select" name="year" onchange="javascript:this.form.submit()">
                            <option value="">{{ __('Filter By Year') }}</option>
                            @for($y = 2024; $y<=date('Y');$y++)
                                <option value="{{$y}}" @if(isset($year) && $year==$y) selected @endif>{{$y}}</option>
                                @endfor
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> -->
<div class="page-body">
    <div class="container-fluid">
        <div class="row row-cards">
            <!-- <h4 style="margin: 0px;">
                SOA 27701 DASHBOARD
            </h4> -->
            @foreach($DashboardData['SOA_Control_Category'] as $control_category)
            <div class="col-sm-6 col-lg-4">
                <a href="#">
                    <div onclick="window.open('{{ route('user.iso27701.controlCategoryDetails', ['year' => $year]) }}', '_blank', 'width=800,height=600')"
                        style="cursor: pointer;"
                        class="card card-sm @if($control_category['control_category'] == 'Organizational Controls') {{ 'bg-peach' }} @elseif($control_category['control_category'] =='People controls') {{ 'bg-purple' }} @elseif($control_category['control_category'] == 'Physical Controls') {{ 'bg-cyan' }} @else {{ 'bg-lightorange' }} @endif">
                        <div class="card-body">
                            <div class="row align-items-center">

                                @if($control_category['control_category'] == "Organizational Controls")
                                <div class="col-auto">
                                    <span class="bg-white text-peach avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-building">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M3 21l18 0" />
                                            <path d="M9 8l1 0" />
                                            <path d="M9 12l1 0" />
                                            <path d="M9 16l1 0" />
                                            <path d="M14 8l1 0" />
                                            <path d="M14 12l1 0" />
                                            <path d="M14 16l1 0" />
                                            <path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16" />
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium text-title">
                                        {{$control_category['control_category']}}
                                    </div>
                                    <div class="text-peach count-link"
                                        data-url="{{ route('user.iso27701.controlCategoryDetails', ['year' => $year]) }}">
                                        {{$control_category['count']}}
                                    </div>
                                </div>
                                @elseif($control_category['control_category'] == "People controls")
                                <div class="col-auto">
                                    <span class="bg-white text-purple avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-users">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                            <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                            <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium text-title">
                                        {{$control_category['control_category']}}
                                    </div>
                                    <div class="text-purple count-link"
                                        data-url="{{ route('user.iso27701.controlCategoryDetails', ['year' => $year]) }}">
                                        {{$control_category['count']}}
                                    </div>
                                </div>
                                @elseif($control_category['control_category'] == "Physical Controls")
                                <div class="col-auto">
                                    <span class="bg-white text-cyan avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-adjustments-cog">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M4 10a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                            <path d="M6 4v4" />
                                            <path d="M6 12v8" />
                                            <path d="M13.199 14.399a2 2 0 1 0 -1.199 3.601" />
                                            <path d="M12 4v10" />
                                            <path d="M12 18v2" />
                                            <path d="M16 7a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                            <path d="M18 4v1" />
                                            <path d="M18 9v2.5" />
                                            <path d="M19.001 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                            <path d="M19.001 15.5v1.5" />
                                            <path d="M19.001 21v1.5" />
                                            <path d="M22.032 17.25l-1.299 .75" />
                                            <path d="M17.27 20l-1.3 .75" />
                                            <path d="M15.97 17.25l1.3 .75" />
                                            <path d="M20.733 20l1.3 .75" />
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium text-title">
                                        {{$control_category['control_category']}}
                                    </div>
                                    <div class="text-cyan count-link"
                                        data-url="{{ route('user.iso27701.controlCategoryDetails', ['year' => $year]) }}">
                                        {{$control_category['count']}}
                                    </div>
                                </div>
                                @else
                                <div class="col-auto">
                                    <span class="bg-white text-lightorange avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-cpu-2">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M5 5m0 1a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v12a1 1 0 0 1 -1 1h-12a1 1 0 0 1 -1 -1z" />
                                            <path d="M8 10v-2h2m6 6v2h-2m-4 0h-2v-2m8 -4v-2h-2" />
                                            <path d="M3 10h2" />
                                            <path d="M3 14h2" />
                                            <path d="M10 3v2" />
                                            <path d="M14 3v2" />
                                            <path d="M21 10h-2" />
                                            <path d="M21 14h-2" />
                                            <path d="M14 21v-2" />
                                            <path d="M10 21v-2" />
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium text-title">
                                        {{$control_category['control_category']}}
                                    </div>
                                    <div class="text-lightorange count-link"
                                        data-url="{{ route('user.iso27701.controlCategoryDetails', ['year' => $year]) }}">
                                        {{$control_category['count']}}
                                    </div>
                                </div>
                                @endif

                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
            <div class="col-sm-6 col-lg-4">
                <a href="{{ route('user.iso27701.mrr') }} ">
                    <div class="card card-sm bg-peach">
                        <div class="card-body">
                            <div class="row align-items-center">

                                <div class="col-auto">
                                    <span class="bg-white text-peach avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-folder-cog">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M12.5 19h-7.5a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2h4l3 3h7a2 2 0 0 1 2 2v3" />
                                            <path d="M19.001 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                            <path d="M19.001 15.5v1.5" />
                                            <path d="M19.001 21v1.5" />
                                            <path d="M22.032 17.25l-1.299 .75" />
                                            <path d="M17.27 20l-1.3 .75" />
                                            <path d="M15.97 17.25l1.3 .75" />
                                            <path d="M20.733 20l1.3 .75" />
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium text-title">
                                        {{ __("Total MRR")}}
                                    </div>
                                    <div class="text-peach" data-url="{{ route('user.iso27701.mrr') }}">
                                        {{$DashboardData['mrrCount']}}
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-sm-6 col-lg-4">
                <a href="{{ route('user.iso27701.internalaudit') }} ">
                    <div class="card card-sm bg-purple">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-white text-purple avatar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-checkup-list">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                            <path
                                                d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                            <path d="M9 14h.01" />
                                            <path d="M9 17h.01" />
                                            <path d="M12 16l1 1l3 -3" />
                                        </svg>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium text-title">
                                        {{ __("Total Internal Audit")}}
                                    </div>
                                    <div class="text-purple" data-url="{{ route('user.iso27701.internalaudit') }}">
                                        {{$DashboardData['iaCount']}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <br />
        <div class="row row-cards">
            @if(!empty($DashboardData['SOA_Total_VS_Applicable']))
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <div id="Total_VS_Applicable-Chart">

                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if(!empty($DashboardData['policy_count']))
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <div id="policy_count-Chart">

                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if(!empty($DashboardData['implementation_status']))
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <div id="implementation_status-Chart">

                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if(!empty($DashboardData['type_of_control']))
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <div id="type_of_control-Chart">

                        </div>
                    </div>
                </div>
            </div>
            @endif


        </div>


    </div>
</div>