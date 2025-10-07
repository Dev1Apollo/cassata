<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link href="{{asset('assets/dist/css/tabler.min.css')}}" rel="stylesheet" />
    <link href="{{asset('assets/dist/css/tabler-flags.min.css')}}" rel="stylesheet" />
    <link href="{{asset('assets/dist/css/tabler-payments.min.css')}}" rel="stylesheet" />
    <link href="{{asset('assets/dist/css/tabler-vendors.min.css')}}" rel="stylesheet" />
    <link href="{{asset('assets/dist/css/custom.css')}}" rel="stylesheet" />
    <style>
    /*body {
        padding: 20px;
        font-family: Arial, sans-serif;
    }*/

    /*.table-responsive {
        overflow-x: auto;
    }*/

    /*.page-title {
        margin-bottom: 20px;
    }*/
    </style>
</head>

<body>
    <div class="page-header d-print-none">
        <div class="container-fluid">
            @include('user.partials.flash')
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">{{ $title ?? '' }} Details
                    </h2>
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
                                <thead class="thead-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Document ID</th>
                                        <th>Name</th>
                                        <th>Version</th>
                                        <th>Status</th>
                                        <th>Publish Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $iCounter=1; ?>
                                    @foreach($documents as $document)
                                    <tr>
                                        <td>{{ $iCounter }}</td>
                                        <td>{{ $document->document_id }}</td>
                                        <td>{{ $document->document_name }}</td>
                                        <td>{{ $document->version  }}</td>
                                        <td>{{ $document->current_status }}</td>
                                        <td>{{ isset($document->effective_on) ? date('d-m-Y',strtotime($document->effective_on)) : '-' }}
                                        </td>
                                    </tr>
                                    <?php $iCounter++; ?>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <footer class="footer footer-transparent d-print-none">
        <div class="container-fluid">
            <div class="row text-center align-items-center flex-row-reverse">
                <div class="col-lg-auto ms-lg-auto">
                    <!-- <ul class="list-inline list-inline-dots mb-0">
					<li class="list-inline-item"><a href="https://tabler.io/docs" target="_blank" class="link-secondary" rel="noopener">Documentation</a></li>
				</ul> -->
                </div>
                <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                    <ul class="list-inline list-inline-dots mb-0">
                        <li class="list-inline-item">
                            Copyright &copy; {{date('Y')}}
                            <a href="javascript:;" class="link-secondary"> Designed by Zerogrey</a>.
                            All rights reserved.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
    <link href="{{asset('assets/datatables/dataTables.bootstrap5.min.css')}}" rel="stylesheet">
    <script src="{{asset('assets/datatables/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('assets/datatables/dataTables.bootstrap5.min.js')}}"></script>
    <script src="http://code.jquery.com/jquery-1.11.3.min.js"></script>
    <script>
    $(document).ready(function() {
        // Check if this is a popup window (opened via window.open())
        var isPopup = window.opener !== null;

        // Auto-close after 10 minutes (600000 milliseconds)
        var closeTimer = setTimeout(function() {
            if (isPopup) {
                window.close();
            } else {
                // For regular tabs, show a message and redirect after a delay
                alert('This window will now close automatically.');
                window.location.href = 'about:blank';
                setTimeout(function() {
                    window.close();
                }, 1000);
            }
        }, 600000); // 10 minutes 600000

        // Manual close button
        $('.btn-secondary').on('click', function() {
            clearTimeout(closeTimer); // Cancel the auto-close
            if (isPopup) {
                window.close();
            } else {
                window.history.back();
            }
        });
    });
    </script>
</body>

</html>