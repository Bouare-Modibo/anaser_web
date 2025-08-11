@php
    use Illuminate\Support\Facades\Session;
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width initial-scale=1.0">
    <title>ANASER</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('template/assets/favicon.png')}}">


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- GLOBAL MAINLY STYLES-->
    <!-- <link href="{{ asset('template/assets/vendors/bootstrap/dist/css/bootstrap.min.css')}}" rel="stylesheet" /> -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <link href="{{ asset('template/assets/vendors/font-awesome/css/font-awesome.min.css')}}" rel="stylesheet" />
    <link href="{{ asset('template/assets/vendors/themify-icons/css/themify-icons.css')}}" rel="stylesheet" />
    <!-- PLUGINS STYLES-->
    <link href="{{ asset('template/assets/vendors/jvectormap/jquery-jvectormap-2.0.3.css')}}" rel="stylesheet" />
    <!-- THEME STYLES-->
    <link href="{{ asset('template/assets/css/main.min.css')}}" rel="stylesheet" />
    <!-- PAGE LEVEL STYLES-->


        <!-- Boot  -->
        <link rel='stylesheet' href='https://cdn.datatables.net/1.13.2/css/dataTables.bootstrap5.min.css' />
    <!-- Boot  -->

    <!-- Sweet Alert  -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Sweet Alert End  -->

    <style>
        .content-wrapper {
            position: relative;
            background-color: #f7f7f7;
            background-color: #f2f2f2;
            background-color: #f1f1f1;
            margin-left: 220px;
            padding: 0 15px 60px 15px;
            -webkit-transition: margin .2s ease-in-out;
            -o-transition: margin .2s ease-in-out;
            transition: margin .2s ease-in-out;
            min-height: 838px;
        }

        .headerlogo {
            max-width: 42%;
        }

    </style>
</head>

<body class="fixed-navbar">
    <div class="page-wrapper">
        <!-- START HEADER-->
        <header class="header">
            <div class="page-brand">
                <a class="link" href="{{ route('home') }}">
                    <span class="brand">ANASER
                        <span class="brand-tip"></span>
                    </span>
                    <span class="brand-mini">TMS</span>
                </a>
            </div>
            <div class="flexbox flex-1">
                <!-- START TOP-LEFT TOOLBAR-->
                <ul class="nav navbar-toolbar">
                    <li>
                        <a class="nav-link sidebar-toggler js-sidebar-toggler"><i class="ti-menu"></i></a>
                    </li>
                </ul>
                <ul class="nav navbar-toolbar">
                    <img class="headerlogo" src="{{ asset('template/assets/anaserlogo.png')}}" alt="">
                </ul>
                <!-- END TOP-LEFT TOOLBAR-->
                <!-- START TOP-RIGHT TOOLBAR-->
                <ul class="nav navbar-toolbar">
                    <li class="dropdown dropdown-user">
                        <a class="nav-link dropdown-toggle link" data-toggle="dropdown">
                            <img src="{{ asset('template/assets/img/admin-avatar.png')}}" />
                            <span></span>{{ $cuser->user_name}}<i class="fa fa-angle-down m-l-5"></i></a>
                        <ul class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href=""><i class="fa fa-user"></i>Profile</a>
                            <li class="dropdown-divider"></li>
                            <a class="dropdown-item" href="{{ route('logout') }}" 
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"  style="color:red;"><i class="fa fa-power-off"></i>Se déconnecter</a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                @csrf
                            </form>
                        </ul>
                    </li>
                </ul>
                <!-- END TOP-RIGHT TOOLBAR-->
            </div>
        </header>
        <!-- END HEADER-->
        <!-- START SIDEBAR-->
        <nav class="page-sidebar" id="sidebar">
            <div id="sidebar-collapse">
                <ul class="side-menu metismenu">

             
                    @if(auth()->user()->role_id == 11 || auth()->user()->role_id == 33)

                        <li>
                            <a class="active" href="{{ route('home') }}"><i class="sidebar-item-icon fa fa-th-large"></i>
                                <span class="nav-label"><b>Tableau de bord</b></span>
                            </a>
                        </li>

                        <!-- START Actions-->
                        <li class="heading">Actions</li>
                        <li>
                            <a href="{{route('all-visites')}}"><i class="sidebar-item-icon fa fa-file-text"></i>
                                <span class="nav-label"><b>Toutes les visites</b></span></i></a>
                        </li>

                        <li>
                            <a href="{{route('statistiques')}}"><i class="sidebar-item-icon fa fa-bar-chart"></i>
                                <span class="nav-label"><b>Statistiques</b></span></a>
                        </li>
                        <li>
                            <a href="{{route('redevance')}}"><i class="sidebar-item-icon fa fa-dollar"></i>
                                <span class="nav-label"><b>Redevance Anaser</b></span></a>
                        </li>
                        <li>
                            <a href="{{route('search_for_range')}}"><i class="sidebar-item-icon fa fa-edit"></i>
                                <span class="nav-label"><b>Rapports Avancés</b></span></a>
                        </li>
                        <li>
                            <a href="{{route('all-centers')}}"><i class="sidebar-item-icon fa fa-table"></i>
                                <span class="nav-label"><b>Nos Centres</b></span></a>
                        </li>
                        <!-- END Actions-->

                        <!-- START Equipe-->
                        <li class="heading">Equipe</li>
                        <li>
                            <a href="{{route('all-users')}}"><i class="sidebar-item-icon fa fa-file-text"></i>
                                <span class="nav-label"><b>Utilisateurs</b></span></a>
                        </li>
                        <li>
                            <a href="{{route('all-agents')}}"><i class="sidebar-item-icon fa fa-smile-o"></i>
                                <span class="nav-label"><b>Agents</b></span>
                            </a>
                        </li>
                        <!-- END Equipe-->

                    @else


                        <li>
                            <a class="active" href="{{ route('home') }}"><i class="sidebar-item-icon fa fa-th-large"></i>
                                <span class="nav-label"><b>Tableau de bord</b></span>
                            </a>
                        </li>

                        <!-- START Actions-->
                        <li class="heading">Actions</li>
                        <li>
                            <a href="{{route('all-visites')}}"><i class="sidebar-item-icon fa fa-file-text"></i>
                                <span class="nav-label"><b>Toutes les visites</b></span></i></a>
                        </li>

                        @if(auth()->user()->role_id == 2)


                            <li>
                                <a href="javascript:;"><i class="sidebar-item-icon fa fa-table"></i>
                                    <span class="nav-label"><b>Transfert</b></span><i class="fa fa-angle-left arrow"></i></a>
                                <ul class="nav-2-level collapse">
                                    <li>
                                        <a href="{{route('transfering-tickets')}}"><b>Transfert de tickets</b></a>
                                    </li>
                                    <li>
                                        <a href="{{route('transfered-tickets-list')}}"><b>Tickets transferés</b></a>
                                    </li>
                                </ul>
                            </li>
                        @endif

                        <li>
                            <a href="{{route('statistiques-centre')}}"><i class="sidebar-item-icon fa fa-bar-chart"></i>
                                <span class="nav-label"><b>Centre Statistiques</b></span></a>
                        </li>
                        <li>
                            <a href="{{route('redevance-centre')}}"><i class="sidebar-item-icon fa fa-dollar"></i>
                                <span class="nav-label"><b>Centre Redevance</b></span></a>
                        </li>
                        <li>
                            <a href="{{route('centre_search_for_range')}}"><i class="sidebar-item-icon fa fa-edit"></i>
                                <span class="nav-label"><b>Centre Rapports Avancé</b></span></a>
                        </li>
                        <li>
                            <a href="{{route('centre_search_for_range_for_agent')}}"><i class="sidebar-item-icon fa fa-close"></i>
                                <span class="nav-label"><b>Agent Fermeture Caisse</b></span></a>
                        </li>
                        <li>
                            <a href="{{route('all-centers')}}"><i class="sidebar-item-icon fa fa-table"></i>
                                <span class="nav-label"><b>Les Centres</b></span></a>
                        </li>
                        <!-- END Actions-->

                        <!-- START Equipe-->
                        <li class="heading">Equipe</li>
                        <li>
                            <a href="{{route('all-users-centre')}}"><i class="sidebar-item-icon fa fa-file-text"></i>
                                <span class="nav-label"><b>Nos Utilisateurs</b></span></a>
                        </li>
                        <li>
                            <a href="{{route('all-agents-centre')}}"><i class="sidebar-item-icon fa fa-smile-o"></i>
                                <span class="nav-label"><b>Nos Agents</b></span>
                            </a>
                        </li>
                        <!-- END Equipe-->

                    @endif

                </ul>
            </div>
        </nav>

        <!-- END SIDEBAR-->
        <div class="content-wrapper">


            <div class="page-heading">
                <h1 class="page-title" style="text-align:center;">{{$ptitle}}</h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="index.html"><i class="la la-home font-20"></i></a>
                    </li>
                    <br/>
                </ol>
            </div>

            
                @if(Session::has('message'))
                    <div class="alert alert-success alert-dismissable fade show">
                        <button class="close" data-dismiss="alert" aria-label="Close">×</button><strong>Success! </strong> {{ session('message') }}
                    </div>
                @endif

                @if(Session::has('error'))
                    <div class="alert alert-danger alert-dismissable fade show">
                        <button class="close" data-dismiss="alert" aria-label="Close">×</button><strong>Error! </strong> {{ session('error') }}
                    </div>
                @endif

            <div class="page-content fade-in-up">


            <!-- START PAGE CONTENT-->

                @yield("content")

            <!-- END PAGE CONTENT-->
            </div>
            <footer class="page-footer">
                <div class="font-13"><a class="px-4" href="http://www.newtecmali.com/" style="color:black;">2023 ©<b> Newtec Mali </b>- All rights reserved.</a></div>
                
                <div class="to-top"><i class="fa fa-angle-double-up"></i></div>
            </footer>
        </div>
    </div>

    <!-- BEGIN PAGA BACKDROPS-->
    <div class="sidenav-backdrop backdrop"></div>
    <div class="preloader-backdrop">
        <div class="page-preloader">Loading</div>
    </div>
    <!-- END PAGA BACKDROPS-->

    <style>
        .visitors-table tbody tr td:last-child {
            display: flex;
            align-items: center;
        }

        .visitors-table .progress {
            flex: 1;
        }

        .visitors-table .progress-parcent {
            text-align: right;
            margin-left: 10px;
        }
    </style>

    <!-- CORE PLUGINS-->
    <script src="{{ asset('template/assets/vendors/jquery/dist/jquery.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('template/assets/vendors/popper.js/dist/umd/popper.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('template/assets/vendors/bootstrap/dist/js/bootstrap.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('template/assets/vendors/metisMenu/dist/metisMenu.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('template/assets/vendors/jquery-slimscroll/jquery.slimscroll.min.js')}}" type="text/javascript"></script>
    <!-- PAGE LEVEL PLUGINS-->
    <script src="{{ asset('template/assets/vendors/chart.js/dist/Chart.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('template/assets/vendors/jvectormap/jquery-jvectormap-2.0.3.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('template/assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js')}}" type="text/javascript"></script>
    <script src="{{ asset('template/assets/vendors/jvectormap/jquery-jvectormap-us-aea-en.js')}}" type="text/javascript"></script>
    <!-- CORE SCRIPTS-->
    <script src="{{ asset('template/assets/js/app.min.js')}}" type="text/javascript"></script>
    <!-- PAGE LEVEL SCRIPTS-->
    <!--<script src="{{ asset('template/assets/js/scripts/dashboard_1_demo.js')}}" type="text/javascript"></script> -->


    <!--=============== boot ================-->
    <script src="https://cdn.datatables.net/1.13.2/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.2/js/dataTables.bootstrap5.min.js" type="text/javascript"></script>
<!--=============== boot ================-->

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function () {
        
        window.setTimeout(function() {
            $(".alert").fadeTo(1500, 0).slideUp(1500, function(){
                $(this).remove(); 
            });
        }, 5000);
        
        });
    </script>

</body>

</html>