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
                    <div class="col-xl-6">
                        <div class="ibox">
                        
                            <div class="ibox-head">
                                
                               <!-- <div class="ibox-title">
                                    <br>
                                    <form method="POST" action="{{ route('search_billid') }}">@csrf
                                        <div class="van-search input-group mb-3">
                                            
                                                <input type="text" name="search_value" class="form-control" placeholder="écrivez ici...">
                                                <div class="input-group-append">
                                                    <button class="btn input-group-text" type="submit">Chercher</button>
                                                </div>
                                        
                                        </div>
                                    </form>
                                    
                                </div>


                                <div class="ibox-tools">
                                    <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                                    <a class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a class="dropdown-item btn-outline-primary" data-toggle="modal" data-target="#createbillModal" >Ajouter Nouveau</a>
                                        <a class="dropdown-item">option 2</a>
                                    </div>
                                </div> -->
                                
                            </div>
                           
                            <div class="ibox-body table-responsive">
                                <table class="table  table-bordered">
                                    <thead class="thead-default">
                                        <tr>
                                            <th>#</th>
                                            <th>Région</th>
                                            <th>Centre</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($centers as $key => $c)
                                            
                                        <tr>
                                            <th scope="row">{{ ($key + 1) }}</th>
                                            <td>{{ $c->city_name }}</td>
                                            <td>{{ $c->center }}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                {{ $centers->links() }}
                            </div>
                        </div>
                    </div>

                </div>

@endsection