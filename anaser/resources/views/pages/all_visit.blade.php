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

                    .badge-custom {
                        background-color: #28a745;
                        color: #fff;
                        margin-bottom: 1px;
                        font-weight: 100 !important;
                        padding: 2px 0px;
                        font-size: 14px;
                    }

                </style>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="ibox">
                        
                            <div class="ibox-head">
                                
                                <div class="ibox-title">
                                    <br>
                                    <form method="POST" action="{{ route('search_billid') }}">@csrf
                                        <div class="van-search input-group mb-3">
                                            
                                                <input type="text" name="search_value" class="form-control" placeholder="Immatriculation..." autocomplete="off">
                                                <div class="input-group-append">
                                                    <button class="btn input-group-text" type="submit">Chercher</button>
                                                </div>
                                        
                                        </div>
                                    </form>
                                    
                                </div>


                                <div class="ibox-tools">
                                    <div class="dropdown-menu dropdown-menu-right">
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
                                            <th>Centre/Région</th>
                                            <th>Ajouté Par</th>
                                            <th width="0px">Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($bills as $key => $b)
                                            
                                        <tr>
                                            <th scope="row">{{ ($key + 1) }}</th>
                                            <td>A23/{{ $b->id }}</td>
                                            <td>
                                                <span class="badge badge-success">{{ $b->car_no }}</span>      
                                            </td>
                                            <td>{{ $b->car_type }}</td>
                                            <td>{{ $b->tarif }}</td>
                                            <td>{{ $b->centre_name }}</td>
                                            <td>                                             
                                                @if($b->trans_status)
                                                    <span class="badge badge-custom">Transféré</span>
                                                    <br>
                                                @endif
                                                
                                                {{ $b->agent}}
                                            </td> 
                                            <td>{{ $b->created_at}}</td> 
                                            <td>
                                                <button class="editbillbtn btn btn-default btn-xs m-r-5" data-toggle="modal" data-target="#editbillModal" data-id="{{ $b->id }}" data-carno="{{ $b->car_no }}" ><i class="fa fa-pencil font-van"></i></button>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                {{ $bills->links() }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="editbillModal" tabindex="-1" role="dialog" aria-labelledby="editbillModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editbillModalLabel"><b>Modifier Visite</b></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                {!! view("pages.edit_bill_form")->render() !!}
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Fermer</button>
                            </div>
                        </div>
                    </div>
                </div>

@endsection