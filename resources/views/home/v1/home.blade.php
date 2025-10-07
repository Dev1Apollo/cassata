<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="/docs/4.0/assets/img/favicons/favicon.ico">
    <title>Home</title>
    <!-- Bootstrap core CSS -->
    <link href="{{asset('/assets/home/v1/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('/assets/home/v1/css/pricing.css')}}" rel="stylesheet">
</head>

<body>
    <div class="loading" style="display: none;"></div>
    <div class="d-flex flex-column flex-md-row align-items-center p-3 px-md-4 mb-3 bg-white border-bottom box-shadow">
        <h5 class="my-0 mr-md-auto font-weight-normal">
            <img src="{{asset('assets/logo.jpeg')}}" width="110" height="32" alt="{{env('APP_NAME')}}" class="navbar-brand-image" />
        </h5>
        <nav class="my-2 my-md-0 mr-md-3">
            <a class="p-2 text-dark" href="#features">Features</a>
            <a class="p-2 text-dark" href="#pricing">Pricing</a>
        </nav>
        <a class="btn btn-outline-primary" href="{{url('/login')}}">Sign in</a>
    </div>
    <main role="main">
        <section class="jumbotron text-center" style="background-color: #1D0B09;">
            <div class="container">
                <h1 class="jumbotron-heading" style="color: white;">CASSATA</h1>
                <h4 class="jumbotron-heading" style="color: white;">COMPREHENSIVE GRC MANAGEMENT PLATFORM</h4>
                <p style="color: white;" class="lead text-muted">CASSATA is a one-stop shop for all your cybersecurity and IT compliance needs. Our intuitive platform streamlines your GRC processes, empowering you to achieve compliance and reduce risk.</p>
                <p>
                    <a href="javascript:;" data-toggle="modal" data-target="#RequestDemoModal" class="btn btn-primary my-2">Request Demo</a>
                    <a href="{{url('/login')}}" class="btn btn-secondary my-2">Sign in</a>
                </p>
            </div>
        </section>
        <div class="pricing-header px-3 py-3 pt-md-5 pb-md-4 mx-auto text-center" id="features">
            <h1 class="display-4">Features</h1>
            <p class="lead">CUSTOMIZABLE SAAS SOLUTION FOR YOUR ISMS, PIMS, AND DATA PRIVACY</p>
        </div>
        <div class="album py-5 bg-light">
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card mb-4 box-shadow">
                            <img class="card-img-top" data-src="holder.js/100px225?theme=thumb&bg=55595c&fg=eceeef&text=Thumbnail" alt="Card image cap">
                            <div class="card-body">
                                <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-outline-secondary">View</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary">Edit</button>
                                    </div>
                                    <small class="text-muted">9 mins</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card mb-4 box-shadow">
                            <img class="card-img-top" data-src="holder.js/100px225?theme=thumb&bg=55595c&fg=eceeef&text=Thumbnail" alt="Card image cap">
                            <div class="card-body">
                                <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-outline-secondary">View</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary">Edit</button>
                                    </div>
                                    <small class="text-muted">9 mins</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card mb-4 box-shadow">
                            <img class="card-img-top" data-src="holder.js/100px225?theme=thumb&bg=55595c&fg=eceeef&text=Thumbnail" alt="Card image cap">
                            <div class="card-body">
                                <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-outline-secondary">View</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary">Edit</button>
                                    </div>
                                    <small class="text-muted">9 mins</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card mb-4 box-shadow">
                            <img class="card-img-top" data-src="holder.js/100px225?theme=thumb&bg=55595c&fg=eceeef&text=Thumbnail" alt="Card image cap">
                            <div class="card-body">
                                <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-outline-secondary">View</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary">Edit</button>
                                    </div>
                                    <small class="text-muted">9 mins</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card mb-4 box-shadow">
                            <img class="card-img-top" data-src="holder.js/100px225?theme=thumb&bg=55595c&fg=eceeef&text=Thumbnail" alt="Card image cap">
                            <div class="card-body">
                                <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-outline-secondary">View</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary">Edit</button>
                                    </div>
                                    <small class="text-muted">9 mins</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card mb-4 box-shadow">
                            <img class="card-img-top" data-src="holder.js/100px225?theme=thumb&bg=55595c&fg=eceeef&text=Thumbnail" alt="Card image cap">
                            <div class="card-body">
                                <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-outline-secondary">View</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary">Edit</button>
                                    </div>
                                    <small class="text-muted">9 mins</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card mb-4 box-shadow">
                            <img class="card-img-top" data-src="holder.js/100px225?theme=thumb&bg=55595c&fg=eceeef&text=Thumbnail" alt="Card image cap">
                            <div class="card-body">
                                <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-outline-secondary">View</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary">Edit</button>
                                    </div>
                                    <small class="text-muted">9 mins</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card mb-4 box-shadow">
                            <img class="card-img-top" data-src="holder.js/100px225?theme=thumb&bg=55595c&fg=eceeef&text=Thumbnail" alt="Card image cap">
                            <div class="card-body">
                                <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-outline-secondary">View</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary">Edit</button>
                                    </div>
                                    <small class="text-muted">9 mins</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card mb-4 box-shadow">
                            <img class="card-img-top" data-src="holder.js/100px225?theme=thumb&bg=55595c&fg=eceeef&text=Thumbnail" alt="Card image cap">
                            <div class="card-body">
                                <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-outline-secondary">View</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary">Edit</button>
                                    </div>
                                    <small class="text-muted">9 mins</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="pricing-header px-3 py-3 pt-md-5 pb-md-4 mx-auto text-center" id="pricing">
            <h1 class="display-4">Pricing</h1>
            <p class="lead">Quickly build an effective pricing table for your potential customers with this Bootstrap example. It's built with default Bootstrap components and utilities with little customization.</p>
        </div>
        <div class="container">
            <div class="card-deck mb-3 text-center">
                <div class="card mb-4 box-shadow">
                    <div class="card-header">
                        <h4 class="my-0 font-weight-normal">Free</h4>
                    </div>
                    <div class="card-body">
                        <h1 class="card-title pricing-card-title">$0 <small class="text-muted">/ mo</small></h1>
                        <ul class="list-unstyled mt-3 mb-4">
                            <li>10 users included</li>
                            <li>2 GB of storage</li>
                            <li>Email support</li>
                            <li>Help center access</li>
                        </ul>
                        <button type="button" class="btn btn-lg btn-block btn-outline-primary">Sign up for free</button>
                    </div>
                </div>
                <div class="card mb-4 box-shadow">
                    <div class="card-header">
                        <h4 class="my-0 font-weight-normal">Pro</h4>
                    </div>
                    <div class="card-body">
                        <h1 class="card-title pricing-card-title">$15 <small class="text-muted">/ mo</small></h1>
                        <ul class="list-unstyled mt-3 mb-4">
                            <li>20 users included</li>
                            <li>10 GB of storage</li>
                            <li>Priority email support</li>
                            <li>Help center access</li>
                        </ul>
                        <button type="button" class="btn btn-lg btn-block btn-primary">Get started</button>
                    </div>
                </div>
                <div class="card mb-4 box-shadow">
                    <div class="card-header">
                        <h4 class="my-0 font-weight-normal">Enterprise</h4>
                    </div>
                    <div class="card-body">
                        <h1 class="card-title pricing-card-title">$29 <small class="text-muted">/ mo</small></h1>
                        <ul class="list-unstyled mt-3 mb-4">
                            <li>30 users included</li>
                            <li>15 GB of storage</li>
                            <li>Phone and email support</li>
                            <li>Help center access</li>
                        </ul>
                        <button type="button" class="btn btn-lg btn-block btn-primary">Contact us</button>
                    </div>
                </div>
            </div>
            <footer class="pt-4 my-md-5 pt-md-5 border-top">
                <div class="row">
                    <div class="col-12 col-md">
                        <img class="mb-2" src="{{asset('assets/favicon.jpeg')}}" alt="" width="24" height="24">
                        <!-- <small class="d-block mb-3 text-muted">&copy; {{date('Y')}} </small> -->
                        Copyright &copy; {{date('Y')}}
                        <a href="javascript:;" class="link-secondary"> Designed by Zerogrey</a>.
                        All rights reserved.
                    </div>
                </div>
            </footer>
        </div>
    </main>
    <script src="{{asset('assets/dist/js/jquery.min.js')}}"></script>
    <!-- <script src="{{asset('/assets/home/v1/js/jquery.min.js')}}"></script> -->
    <script src="{{asset('/assets/home/v1/js/popper.min.js')}}"></script>
    <script src="{{asset('/assets/home/v1/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('/assets/home/v1/js/holder.min.js')}}"></script>
</body>
<div class="modal fade" id="RequestDemoModal" tabindex="-1" role="dialog" aria-labelledby="RequestDemoModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="RequestDemoModalLabel">Requesting demo of Cassata</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="javascript:;" method="post" id="RequestDemoForm">@csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="requestername" class="col-form-label">Name of the requester <span class="asteric">*</span></label>
                        <input type="text" name="requester_name" class="form-control" placeholder="Enter Name of the requester" id="requestername" required>
                    </div>
                    <div class="form-group">
                        <label for="organizationName" class="col-form-label">Name of the Organization <span class="asteric">*</span></label>
                        <input type="text" name="organization_name" class="form-control" placeholder="Enter Name of the Organization" id="organizationName" required>
                    </div>
                    <div class="form-group">
                        <label for="email" class="col-form-label">Email <span class="asteric">*</span></label>
                        <input type="email" name="email" class="form-control" id="email" placeholder="Enter Email" required>
                    </div>
                    <div class="form-group">
                        <label for="message-text" class="col-form-label">Comments (Optional):</label>
                        <textarea name="comments" class="form-control" id="message-text" placeholder="Enter Comments..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="javascript:;" class="btn btn-success">How do we respect your privacy?</a>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    });
    var ajaxUrl = '{{ route("requestDemo") }}';
    $("#RequestDemoForm").submit(function(e) {
        e.preventDefault();
        var formdata = new FormData(this);
        ajaxFormRequest(ajaxUrl, 'POST', formdata);
    });

    function ajaxFormRequest(url, requestType, formdata) {
        $.ajax({
            url: url,
            type: requestType,
            data: formdata,
            processData: false,
            contentType: false,
            beforeSend: function() {
                $('.loading').show();
            },
            success: function(resp) {
                if (resp.status) {
                    alert(resp.message);
                    window.location.href = resp.data.url;
                } else {
                    alert(resp.message);
                }
            },
            error: function(error) {
                ajaxError(error);
                $('.loading').hide();
            },
            complete: function() {
                $('.loading').hide();
            }
        });
    }

    function ajaxError(error) {
        $.each(error.responseJSON.errors, function(key, value) {
            var name = $("input[name='" + key + "']");
            if (name.length == 0) {
                var name = $("select[name='" + key + "']");
                if (name.length == 0) {
                    var name = $("select[name='" + key + "[]']");
                    if (name.length == 0) {
                        var name = $("textarea[name='" + key + "']");
                    }
                }
            }
            if (key.indexOf(".") != -1) {
                var arr = key.split(".");
                name = $("input[name='" + arr[0] + "[]']:eq(" + arr[1] + ")");
            }
            var key = key.split('.').join('-');
            var error_html = '<h4 class="text-center address-error  text-danger pt-3 error-triggered ' + key + '">' + value[0] + '</h4>';
            console.log(name);
            name.after(error_html);
            setTimeout(function() {
                $('.' + key).css({
                    'display': 'none'
                });
                $('.' + key).remove();
            }, 8000);
        });
        $('html,body').animate({
            scrollTop: $('.error-triggered').first().stop().offset().top - 200
        }, 1000);
    }
</script>

</html>