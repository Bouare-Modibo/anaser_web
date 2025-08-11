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
                        background-color: #e65e72;
                    }

                    .font-van {
                        font-size: 25px;
                    }

                    .font-van2 {
                        font-size: 22px;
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
                                    <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                                    <a class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a class="dropdown-item btn-outline-primary" data-toggle="modal" data-target="#createbillModal" >Ajouter Nouveau</a>
                                       <!-- <a class="dropdown-item">option 2</a> -->
                                    </div>
                                </div>
                                
                            </div>
                           
                            <div class="ibox-body table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>No</th>
                                            <th>Véhicule No</th>
                                            <th>Type Véhicule</th>
                                            <th>Tarif (XOF)</th>
                                            <!-- <th>Centre/Région</th> -->
                                            <th>assigné à</th>
                                            <th width="0px">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($tickets as $key => $b)
                                            
                                        <tr>
                                            <th scope="row">{{ ($key + 1) }}</th>
                                            <td>A23/{{ $b->id }}</td>
                                            <td>
                                                <a href = "#" id="{{ $b->id }}" class="openticketactivity badge badge-success" data-toggle="modal" data-target="#ticketactivity">{{ $b->car_no }}</a>  
                                            </td>
                                            <td>{{ $b->car_type }}</td>
                                            <td>{{ $b->tarif }}</td>
                                            <!-- <td></td> -->
                                            <td>{{ $b->agent}}</td> 
                                            <td>{{ $b->created_at}}</td> 
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                {{ $tickets->links() }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="ticketactivity" tabindex="-1" role="dialog" aria-labelledby="ticketactivityLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="ticketactivityLabel"><b>Données du Ticket</b></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                {!! view("transfere_tickets.open_ticket_activity")->render() !!}
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Fermer</button>
                            </div>
                        </div>
                    </div>
                </div>

@endsection