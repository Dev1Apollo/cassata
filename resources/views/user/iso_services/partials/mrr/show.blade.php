@extends('user.layouts.layout')
@section('content')
<div class="page-header d-print-none">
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
                    <a href="#" onclick="history.back()" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid">
        <div class="row row-cards">
            <div class="col-lg-12">
                <div class="card card-lg">
                    <div class="card-body">
                        <table class="table table-stripped table-bordered">
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;"
                                    width="50%">{{ __('MRR Type') }}</th>
                                <td>{{$mrr['mrr_type']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;"
                                    width="50%">{{ __('Date') }}</th>
                                <td>{{date('d-m-Y',strtotime($mrr['mrr_date']))}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;"
                                    width="50%">{{ __('Internal Audit') }}</th>
                                <td>{{$mrr['internal_audit']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;"
                                    width="50%">{{ __('Compliance') }}</th>
                                <td>{{$mrr['compliance']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;"
                                    width="50%">
                                    {{ __('Techniques, Products, or Procedures (Techniques, products, or procedures for continual improvement)') }}
                                </th>
                                <td>{{$mrr['techniques']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;"
                                    width="50%">
                                    {{ __('Results of Measurement (Results of measurement of the effectiveness of Management System controls)') }}
                                </th>
                                <td>{{$mrr['results_of_measurements']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;"
                                    width="50%">
                                    {{ __('IT and Non-IT Incidents (IT and Non-IT incidences escalated by Management Council)') }}
                                </th>
                                <td>{{$mrr['it_non_it_incidents']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;"
                                    width="50%">{{ __('Changes (Changes affecting the organization’s approach)') }}</th>
                                <td>{{$mrr['changes']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;"
                                    width="50%">{{ __('Trends Related to Threats and Vulnerabilities') }}</th>
                                <td>{{$mrr['trends']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;"
                                    width="50%">{{ __('Feedback') }}</th>
                                <td>{{$mrr['feedback']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;"
                                    width="50%">{{ __('Business Circumstances') }}</th>
                                <td>{{$mrr['business_circumstances']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;"
                                    width="50%">{{ __('Recommendations') }}</th>
                                <td>{{$mrr['recommendations']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;"
                                    width="50%">{{ __('Other Points') }}</th>
                                <td>{{$mrr['other_points']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;"
                                    width="50%">{{ __('Mode of the meeting') }}</th>
                                <td>{{$mrr['mode_of_meeting']}}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left !important;width: 50%;text-transform: none !important;">
                                    Periodic Review</th>
                                <td>
                                    <table class="table table-stripped table-bordered">
                                        <tr>
                                            <th>
                                                Periodic Review
                                            </th>
                                        </tr>
                                        @foreach($mrr['periodic'] as $periodic)
                                        <tr>
                                            <td><?php echo $periodic['periodic_review']; ?></td>
                                        </tr>
                                        @endforeach
                            </tr>
                        </table>
                        </td>
                        </tr>
                        <tr>
                            <th style="text-align: left !important;width: 50%;text-transform: none !important;">To</th>
                            <td>
                                <table class="table table-stripped table-bordered">
                                    <tr>
                                        <th>
                                            User
                                        </th>
                                        <th>
                                            Sign/Acknowledge/Approve
                                        </th>
                                        <th>
                                            Date
                                        </th>
                                    </tr>
                                    @foreach($mrr['to_users'] as $user)
                                    @if(isset($user['user']))
                                    <tr>
                                        <td class="text-center">{{$user['user']['name']}}</td>
                                        <td class="text-center">
                                            @if(!empty($user['signature_date']))
                                            Completed
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if(!empty($user['signature_date']))
                                            {{date('d-m-Y',strtotime($user['signature_date']))}}
                                            @endif
                                        </td>
                                    </tr>
                                    @endif
                                    @endforeach
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <th style="text-align: left !important;width: 50%;text-transform: none !important;">CC</th>
                            <td>
                                <table class="table table-stripped table-bordered">
                                    <tr>
                                        <th>
                                            User
                                        </th>
                                    </tr>
                                    @foreach($mrr['cc_users'] as $user)
                                    @if(isset($user['user']))
                                    <tr>
                                        <td>{{$user['user']['name']}}</td>
                                    </tr>
                                    @endif
                                    @endforeach
                                </table>
                            </td>
                        </tr>
                        </table>
                        <?php $verify_mrr = \App\Models\IsoMrr::verifyMrrUser($mrr['id']); ?>
                        @if(!empty($verify_mrr) && empty($verify_mrr['signature_date']))
                        <form method="post" action="{{url('/user/sign-iso-mrr')}}">@csrf
                            <input type="hidden" name="iso_mrr_id" value="{{$mrr['id']}}">
                            <h2 class="mt-4">Sign/Acknowledge/Approve</h2>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="sign" value="1" id="sign"
                                    required>
                                <label class="form-check-label" for="sign">Sign</label>
                            </div>
                            <div class="btn-list justify-content-left">
                                <button type="submit" class="btn btn-primary">
                                    Submit
                                </button>
                            </div>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop
@section('javascript')
@parent

@stop