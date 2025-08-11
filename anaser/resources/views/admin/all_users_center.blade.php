@extends('layout.template')
@section('content')
                <style>
                    .btn-color {
                        color: #fff;
                        background-color: #3498db;
                        border-color: #17a2b8;
                    }

                    tbody {
                        font-size: large !important;
                    }

                    .table td, .table th {
                        padding: 0.75rem;
                        vertical-align: center !important;
                        border-top: 1px solid #e9ecef;
                    }

                    table {
                        border-collapse: collapse!important;
                    }

                    .badge, .label {
                        padding: 11px 15px;
                        line-height: inherit;
                        font-size: 15px;
                        font-weight: 600;
                        color: #fff;
                        border-radius: 10px;
                    }

                    .badge-success {
                        color: #fff;
                        background-color: #3498db;
                    }

                    .font-van {
                        font-size: 25px;
                    }

                    .ibox .ibox-head {
                        padding: 0 20px;
                        border-bottom: 1px solid #eee;
                        display: -webkit-box;
                        display: -webkit-flex;
                        display: -ms-flexbox;
                        display: flex;
                        -webkit-box-pack: justify;
                        -webkit-justify-content: space-between;
                        -ms-flex-pack: justify;
                        justify-content: space-between;
                        -webkit-box-align: center;
                        -webkit-align-items: center;
                        -ms-flex-align: center;
                        align-items: center;
                        height: 60px;
                    }

                    .ibox .ibox-head .ibox-title {
                        font-size: 10px;
                        font-weight: 600;
                    }

                </style>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="ibox">
                        
                            <div class="ibox-head">
                                
                                <div class="ibox-title">
                                    <br>
                                    <form method="POST" action="">@csrf
                                        <div class="van-search input-group mb-3">
                                            
                                                <input type="text" name="search_value" class="form-control" placeholder="écrivez ici...">
                                                <div class="input-group-append">
                                                    <button class="btn input-group-text" type="submit">Chercher</button>
                                                </div>
                                        
                                        </div>
                                    </form>
                                    
                                </div>


                                <div class="ibox-tools">

                                </div>
                                
                            </div>
                           
                            <div class="ibox-body table-responsive">
                                <table class="table table-bordered tableuser">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Prénom et Nom</th>
                                            <th>Nom d'utilisateur</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Centre</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($users as $key => $a)        
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <td>{{ $a->name }}</td>
                                                <td>{{ $a->user_name }}</td>
                                                <td>{{ $a->email }}</td>
                                                <td>
                                                    @if($a->role_id == 11)
                                                        Super Administrateur
                                                    @elseif($a->role_id == 2)
                                                        Administrateur
                                                    @elseif($a->role_id == 33)
                                                        Super Gestionnaire
                                                    @elseif($a->role_id == 4)
                                                        Gestionnaire
                                                    @else
                                                        Unknown Role
                                                    @endif
                                                </td>
                                                <td>{{ $a->centre}}</td>
                                                <td ><i class="fa fa-check text-success"></i></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {{ $users->links() }}
                            </div>
                        </div>
                    </div>
                </div>

@endsection