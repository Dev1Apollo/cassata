<!-- @extends('user.layouts.layout')
@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{ $title }}
                </h2>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid">
        <div class="row row-cards">
            <div class="col-lg-12">
                @if(in_array(pathinfo(url('user/media/view?filename='.$document['file']), PATHINFO_EXTENSION), ['pdf']))
                <iframe src="{{url('user/media/view?filename='.$document['file'])}}" width='100%' height='500px' frameborder='0'
                    class="document-frame"></iframe>
                @elseif(in_array(pathinfo(url('user/media/view?filename='.$document['file']), PATHINFO_EXTENSION), ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx']))
                <iframe src="https://docs.google.com/viewer?url={{ urlencode(url('user/media/view?filename='.$document['file'])) }}&embedded=true" width='100%' height='500px' frameborder='0'
                    class="document-frame"></iframe>
                @else
                @endif
            </div>
        </div>
    </div>
</div>
@stop
@section('javascript')
@parent
@stop -->

<!DOCTYPE html>
<html>

<head>
    <title>Document Viewer</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        .viewer-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
    </style>
</head>

<body>
    <div class="viewer-container">
        <!-- Use the correct route name and parameter -->
        <iframe src="{{ route('user.media.view', ['filename' => $document['file']]) }}"
            allowfullscreen></iframe>
    </div>
</body>

</html>