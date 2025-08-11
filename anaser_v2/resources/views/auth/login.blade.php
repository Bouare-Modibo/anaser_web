<!DOCTYPE html>
<html>

<head>

    <style>
        .brand {
            font-size: 44px!important;
            text-align: center;
            margin: 40px 0!important;
        }

        .content {
            max-width: 700px!important;
            margin: 55px auto!important;
            height: 500px!important;
        }

        .content form {
            padding: 51px 130px 78px 130px!important;
            background-color: #fff!important;
        }

        .btn-info {
            color: #fff;
            background-color: #001f62d1!important;
            border-color: #001f62!important;
        }

        .btn-info:hover{
            background-color:#e74c3c !important;
        }
    </style>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width initial-scale=1.0">
    <title>ANASER</title>
    <!-- GLOBAL MAINLY STYLES-->
    <link href="{{ asset('template/assets/vendors/bootstrap/dist/css/bootstrap.min.css')}}" rel="stylesheet" />
    <link href="{{ asset('template/assets/vendors/font-awesome/css/font-awesome.min.css')}}" rel="stylesheet" />
    <link href="{{ asset('template/assets/vendors/themify-icons/css/themify-icons.css')}}" rel="stylesheet" />
    <!-- THEME STYLES-->
    <link href="{{ asset('template/assets/css/main.css')}}" rel="stylesheet" />
    <!-- PAGE LEVEL STYLES-->
    <link href="{{ asset('template/assets/css/pages/auth-light.css')}}" rel="stylesheet" />
    <link rel="icon" type="image/x-icon" href="{{ asset('template/assets/favicon.png')}}">
</head>

<body class="bg-silver-300">
    <div class="content">
        <div class="brand">
            <a class="link" href="index.html">TMS Overture de session</a>
        </div>
        <form id="login-form" action="{{route('login')}}" method="post"> @csrf
            <div class="auth-logo text-center mb-4">
                <img src="{{ asset('template/assets/anaserlogo.png')}}" alt="">
            </div>
           <!-- <h2 class="login-title">ANASER</h2> -->
            <div class="form-group">
                <div class="input-group-icon right">
                    <div class="input-icon"><i class="fa fa-envelope"></i></div>
                    <input class="form-control" type="email" name="email" placeholder="Email" autocomplete="off" required>
                </div>
            </div>
            <div class="form-group">
                <div class="input-group-icon right">
                    <div class="input-icon"><i class="fa fa-lock font-16"></i></div>
                    <input class="form-control" type="password" name="password" placeholder="Mot de passe" required autocomplete="off">
                </div>
            </div>
            <div class="form-group">
                <button class="btn btn-info btn-block" type="submit">Se connecter</button>
            </div>
        </form>
    </div>
    <!-- BEGIN PAGA BACKDROPS-->
    <div class="sidenav-backdrop backdrop"></div>

    <!-- END PAGA BACKDROPS-->
    <!-- CORE PLUGINS -->
    <script src="{{ asset('template/assets/vendors/jquery/dist/jquery.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('template/assets/vendors/popper.js/dist/umd/popper.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('template/assets/vendors/bootstrap/dist/js/bootstrap.min.js')}}" type="text/javascript"></script>
    <!-- PAGE LEVEL PLUGINS -->
    <script src="{{ asset('template/assets/vendors/jquery-validation/dist/jquery.validate.min.j')}}" type="text/javascript"></script>
    <!-- CORE SCRIPTS-->
    <script src="{{ asset('template/assets/js/app.js ')}}" type="text/javascript"></script>

</body>

</html>