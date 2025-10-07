@extends('user.layouts.layout')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.partials.flash')
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{$title}}
                </h2>
            </div>
        </div>
    </div>
</div>
<div class="container mt-5">
    <h2></h2>
    <form action="{{route('user.risk_assessment.dpia.update')}}" method="post">@csrf
        <input type="hidden" name="step" value="{{$question_step}}">
        @if($question_step == 1)
        <table class="table table-bordered question-table">
            <thead>
                <tr>
                    <th style="background-color: #B784A7; color: white;">Question</th>
                    <th style="background-color: #B784A7; color: white;">Explanation</th>
                    <th style="background-color: #B784A7; color: white;">Response (YES/NO)</th>
                </tr>
            </thead>
            <tbody>
                <!-- Row 1 -->
                @foreach($questions as $question)
                <?php $details = \App\Models\DpiaRiskDetail::getSelectedAnswer($question, $dpia_details) ?>
                <tr>
                    <td>{{$question['question']}}</td>
                    <td>
                        <?php echo $question['explanation']; ?>
                    </td>
                    <td>
                        <select class="form-select" name="answers[{{$question['id']}}]" required>
                            <option value="">Select</option>
                            <option value="YES" @if(isset($details['answer']) && $details['answer']=="YES" ) selected @endif>YES</option>
                            <option value="NO" @if(isset($details['answer']) && $details['answer']=="NO" ) selected @endif>NO</option>
                        </select>
                    </td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="3" class="text-end">
                        <button name="save" type="submit" class="btn btn-primary">Save</button>
                        <button name="save_next" type="submit" href="" class="btn btn-secondary">Save & Next</button>
                    </td>
                </tr>
            </tbody>
        </table>
        @elseif($question_step == 2)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th class="text-center">REF #</th>
                    <th class="text-center">Requirement</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($questions as $question)
                @if($question['dropdown_show'] == 0 && empty($question['ref']))
                <tr>
                    <td colspan="3"><strong>{{$question['requirement']}}</strong></td>
                </tr>
                @elseif($question['dropdown_show'] == 0 && !empty($question['ref']))
                <tr>
                    <td>{{$question['ref']}}</td>
                    <td>{{$question['requirement']}}</td>
                    <td></td>
                </tr>
                @else
                <?php $details = \App\Models\DpiaRiskDetail::getSelectedAnswer($question, $dpia_details) ?>
                <tr>
                    <td>{{$question['ref']}}</td>
                    <td>{{$question['requirement']}}</td>
                    <td>
                        <select class="form-control" name="answers[{{$question['id']}}]" required>
                            <option value="">Select</option>
                            <option value="YES" @if(isset($details['answer']) && $details['answer']=="YES" ) selected @endif>YES</option>
                            <option value="NO" @if(isset($details['answer']) && $details['answer']=="NO" ) selected @endif>NO</option>
                            <option value="Need to Discuss" @if(isset($details['answer']) && $details['answer']=="Need to Discuss" ) selected @endif>Need to Discuss</option>
                        </select>
                    </td>
                </tr>
                @endif
                @endforeach
                <tr>
                    <td colspan="3" class="text-end">
                        <button type="submit" name="save" class="btn btn-primary">Save</button>
                    </td>
                </tr>
            </tbody>
        </table>
        @endif
    </form>
</div>
@endsection