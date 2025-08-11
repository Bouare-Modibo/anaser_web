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

                    .ttvan {
                        font-size: 18px;
                        font-weight: 600;
                    }

                    .ibox .ibox-head {
                        padding: 45px 20px;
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
                        height: 50px;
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
                    <div class="col-lg-8">
                        <div class="ibox">
                        
                            <div class="ibox-head">
                                
                                <div class="ibox-title">
                                   
                                    <form class="form-inline" method="post" action="{{ route('centre_search_for_range_for_agent') }}">@csrf
                                        <label class="" for="ex-email">Date:</label>
                                        <input class="form-control mb-2 mr-sm-2 mb-sm-0" id="ex-email" name="date1" type="date">
                                        <select class="form-control" name="agentid" required>
                                            <option value="" disabled selected>Choisir un agent</option>
                                            @foreach($agents as $a)
                                                <option value="{{ $a->id }}" >{{ $a->email }}</option>
                                            @endforeach
                                        </select>
                                        <div class="form-check mb-2 mr-sm-2 mb-sm-0">
                                        </div>
                                        <button class="btn btn-success" type="submit">Rechercher</button>
                                    </form>


                                    
                                </div>


                                <div class="ibox-tools">
                                    @if($billsCount !== 0 || $sentBillsCount !== 0 || $receivedBillsCount !== 0)
                                        <form class="form-inline" method="post" action="{{ route('centre_search_for_range_for_agent_export_excel') }}">@csrf
                                            <button class="btn btn-danger" type="submit">Exporter Excel</button>
                                            <input type="hidden" value="{{ $date }}" name="date" id="" required>
                                            <input type="hidden" value="{{ $agentid }}" name="agentid" id="" required>
                                        </form>
                                    @endif
                                </div>
                                
                            </div>
                           
                            <div class="ibox-body table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>No</th>
                                            <th>Véhicule No</th>
                                            <th>Agent</th>
                                            <th>Tarif (XOF)</th>
                                            <th>Centre/Région</th>
                                            <th width="0px">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($bills as $key => $b)
                                            
                                        <tr>
                                            <th scope="row">{{ ($key + 1) }}</th>
                                            <td>A23/{{ $b->id }}</td>
                                            <td>
                                                <span class="">{{ $b->car_no }}</span>      
                                            </td>
                                            <td>
                                                @if($b->trans_status)
                                                    <span class="badge badge-custom">Transféré</span>
                                                    <br>
                                                @endif
                                                {{ $b->agentmail }}
                                            </td>
                                            <td>{{ $b->tarif }}</td>
                                            <td>{{ $b->centre_name }}</td>
                                            <td>{{ $b->created_at}}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="ibox">
                            <div class="ibox-head">
                                <div class="ttvan">Statistiques</div>
                            </div>
                            <div class="ibox-body">
                                <ul class="list-group list-group-divider list-group-full">
                                    @if($billsCount !== 0 || $sentBillsCount !== 0 || $receivedBillsCount !== 0)
                                        <li class="list-group-item"><b>Total :</b>
                                            <span class="float-right text-success"> {{ str_replace(',', ' ', number_format($totalBillsCount)) }} </span>
                                        </li>
                                        <li class="list-group-item"><b>Tickets délivrés :</b>
                                            <span class="float-right text-success"> {{ str_replace(',', ' ', number_format($billsCount)) }} </span>
                                        </li>
                                        <li class="list-group-item"><b>Tickets reçus :</b>
                                            <span class="float-right text-success"> {{ str_replace(',', ' ', number_format($receivedBillsCount)) }} </span>
                                        </li>
                                        <li class="list-group-item"><b>Tickets transférés :</b>
                                            <span class="float-right text-success"> {{ str_replace(',', ' ', number_format($sentBillsCount)) }} </span>
                                        </li>
                                        <li class="list-group-item"><b>Date:</b>
                                            <span class="float-right text-success">{{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</span>
                                        </li>

                                        <li class="list-group-item"><b>Montant (XOF):</b>
                                            <span class="float-right text-danger"><b>{{ str_replace(',', ' ', number_format($amount)) }} XOF</b> </span>
                                        </li>

                                        <li class="list-group-item"><b>Centre:</b>
                                            <span class="float-right text-danger"><b>{{ $center }}</b> </span>
                                        </li>

                                        <li class="list-group-item"><b>Agent:</b>
                                            <span class="float-right text-danger"><b>{{ $agent }}</b> </span>
                                        </li>

                                        <li class="list-group-item">
                                            <form method="post" action="{{ route('centre_search_for_range_for_agent_print_pdf') }}" target="_blank">@csrf
                                                <button class="btn btn-danger" type="submit">Exporter</button>
                                                <input type="hidden" value="{{ $date }}" name="date" id="" required>
                                                <input type="hidden" value="{{ $agentid }}" name="agentid" id="" required>
                                            </form>
                                        </li>
                                    @endif
                                </ul>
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