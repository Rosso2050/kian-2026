<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Untitled') | User Manager</title>

    <link rel="apple-touch-icon" sizes="57x57" href="{{asset('apple-touch-icon-57x57.png')}}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{asset('apple-touch-icon-60x60.png')}}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{asset('apple-touch-icon-72x72.png')}}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{asset('apple-touch-icon-76x76.png')}}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{asset('apple-touch-icon-114x114.png')}}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{asset('apple-touch-icon-120x120.png')}}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{asset('apple-touch-icon-144x144.png')}}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{asset('apple-touch-icon-152x152.png')}}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{asset('apple-touch-icon-180x180.png')}}">
    <link rel="icon" type="image/png" href="{{asset('favicon-32x32.png')}}" sizes="32x32">
    <link rel="icon" type="image/png" href="{{asset('android-chrome-192x192.png')}}" sizes="192x192">
    <link rel="icon" type="image/png" href="{{asset('favicon-96x96.png')}}" sizes="96x96">
    <link rel="icon" type="image/png" href="{{asset('favicon-16x16.png')}}" sizes="16x16">
    <link rel="manifest" href="{{asset('manifest.json')}}">

    <meta name="msapplication-TileColor" content="#2b5797">
    <meta name="msapplication-TileImage" content="{{asset('mstile-144x144.png')}}">
    <meta name="theme-color" content="#000000">

    <link href='https://fonts.googleapis.com/css?family=Oswald:400,300|Open+Sans:400,600,700' rel='stylesheet'
          type='text/css'>

    <link rel="stylesheet" type="text/css" href="{{asset('stylesheets/auth.css').'?'.VERSION}}">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.4.0/animate.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.7.3/css/bootstrap-select.min.css"
          rel="stylesheet">
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/v/bs/jqc-1.12.3/dt-1.10.12/datatables.min.css"/>
    <link rel="stylesheet" type="text/css" href="{{asset('stylesheets/bootstrap-datetimepicker.min.css')}}">
    <link href="{{asset('site/css/jquery.orgchart.css')}}?v={{VERSION}}" media="all" rel="stylesheet"
          type="text/css"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.1/css/select2.min.css" rel="stylesheet"
          type="text/css">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
        a{
            color: #93928a;
        }
        a:hover {
            color: #515049;
        }
    </style>

    @stack('extra_css')
</head>
<body>

@yield('navbar')

<div id="main" class="container">
    <div class="col-sm-2 col-sm-offset-5" id="auth-main-header">
        <div>
            <i style="font-size: 48px" class="fa fa-cog"></i>
            <hr>
            <h5>@yield('title')</h5>
        </div>
    </div>
    @yield('content')
</div>

@stack('modal')

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script type="text/javascript"
        src="https://cdn.datatables.net/v/bs/jqc-1.12.3/dt-1.10.12/datatables.min.js"></script>

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"
        integrity="sha256-Sk3nkD6mLTMOF0EOpNtsIry+s1CsaqQC1rVLTAy+0yc= sha512-K1qjQ+NcF2TYO/eI3M6v8EiNYZfA95pQumfvcVrTHtwQVDG+aHRqLi/ETn2uB+1JqwYqVG3LIvdm9lj6imS/pQ=="
        crossorigin="anonymous"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
<script type="text/javascript"
        src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.7.3/js/bootstrap-select.min.js"></script>
<script type="text/javascript" src="{{asset('javascripts__')}}?v=<?= VERSION ?>"></script>
<script type="text/javascript" src="{{asset('site/js/jquery.orgchart.min.js')}}?v=<?= VERSION ?>"></script>
<script type="text/javascript" src="{{asset('javascripts/validator.min.js')}}?v=<?= VERSION ?>"></script>
<script type="text/javascript" src="{{asset('javascripts/jquery.magnify.js')}}?v=<?= VERSION ?>"></script>

<script type="text/javascript" src="{{asset('js/moment.min.js')}}"></script>
<script type="text/javascript" src="{{asset('js/bootstrap-datetimepicker.min.js')}}"></script>
<script type="text/javascript"
        src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.1/js/select2.min.js"></script>

@stack('extra_js')
</body>
</html>