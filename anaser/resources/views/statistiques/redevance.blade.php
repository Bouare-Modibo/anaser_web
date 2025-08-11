@extends('layout.template')
@section('content')

                <style>
                    .leftone{
                        text-align: left!important;
                    }
                    
                    .section_section {
                        border: 1px solid #ccc;
                        padding: 10px;
                        margin-bottom: 20px;
                    }
                    
                    /* ul {
                        list-style-type: none;
                        margin: 0;
                        padding: 0;
                    }
                    
                    li {
                        margin-bottom: 5px;
                    } */
                    
                    .med_tablee {
                        border-collapse: collapse;
                        width: 100%;
                        margin: auto;
                        text-align: center;
                        padding-top: 10px; /* Adjust the value as needed */
                        padding-bottom: 10px; /* Adjust the value as needed */
                    }
                    
                    .med_th_td {
                        border: 1px solid #ccc;
                        /* padding: 0px; */
                        
                        text-align: center;
                        padding-top: 10px; /* Adjust the value as needed */
                        padding-bottom: 10px; /* Adjust the value as needed */
                    }

                    .med_th_td2 { 
                        text-align: left !important;
                    }
                    
                    .med_th {
                        background-color: #f2f2f2;
                    }


                    .grid-container {
                        display: grid;
                        align-content: space-evenly;
                        grid-template-columns: auto auto auto;
                        gap: 10px;
                        background-color: #FFF;
                        }

                    .grid-container > div {
                        background-color: rgba(255, 255, 255, 0.8);
                        text-align: center;
                        padding: 20px 1px;
                        font-size: 25px;
                    }

                    .grid-containertwo {
                        display: grid;
                        align-content: space-evenly;
                        grid-template-columns: auto auto auto;

                        background-color: #FFF;
                    }

                    .grid-containertwo > div {
                        background-color: rgba(255, 255, 255, 0.8);
                        text-align: left;
                        padding: 1px 0;
                    }
                </style>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="ibox">
                        
                            <div class="ibox-head">
                                
                                <div class="ibox-title">
                                    <form class="form-inline" method="post" action="{{ route('redevance') }}">@csrf
                                        <label class="" for="ex-email">Date de début:</label>
                                        <input class="form-control mb-2 mr-sm-2 mb-sm-0" id="ex-email" name="date1" type="date" required>
                                        <label class="sr" for="ex-pass">Date de fin:</label>
                                        <input class="form-control mb-2 mr-sm-2 mb-sm-0" id="ex-pass" name="date2" type="date" required>
                                        <div class="form-check mb-2 mr-sm-2 mb-sm-0">
                                        </div>
                                        <button class="btn btn-success" type="submit">Rechercher</button>
                                    </form>
                                    
                                </div>
                                <div class="ibox-title">
                                </div>

                                @if ($date1 && $date2)
                                    <form method="post" action="{{ route('export_redevance_pdf') }}" target="_blank">
                                        @csrf
                                        <button class="btn btn-danger" type="submit">Imprimer</button>
                                        <input type="hidden" value="{{ $date1 }}" name="date11" id="" required>
                                        <input type="hidden" value="{{ $date2 }}" name="date22" id="" required>
                                    </form>
                                @endif

                            </div>
                           
                            <div class="ibox-body table-responsive">

                                <table class="med_tablee ">
                                    <tr class="med_th">
                                        <th class="med_th_td" rowspan="2"   width="70px"><h4><b>CENTRES</b></h4></th>
                                        <td colspan="4" class="med_th_td med_th" width="80px"><b> VALEUR DES TICKETS VENDU</b></td>
                                    </tr>

                                    <tr class="med_th">
                                        <td class="med_th_td" width="80px"><b> VL (XOF) </b></td>
                                        <td class="med_th_td" width="80px"><b> TP (XOF)</b></td>
                                        <td class="med_th_td" width="80px"><b> PL (XOF)</b></td>
                                        <td class="med_th_td" width="80px"><b> TOTAL (XOF)</b></td>
                                    </tr>
                                    
                                    @foreach($locationBillTarifs as $c)
                                        <tr>
                                            <td class="med_th_td med_th_td2" width="80px"><b>{{ $c['name'] }}</b></td>
                                            <td class="med_th_td" width="100px"><b>{{ str_replace(',', ' ', number_format($c['totalVLTarif'])) }}</b></td>
                                            <td class="med_th_td" width="80px"><b>{{ str_replace(',', ' ', number_format($c['totalTPTarif'])) }}</b></td>
                                            <td class="med_th_td" width="100px"><b>{{ str_replace(',', ' ', number_format($c['totalPLTarif'])) }}</b></td>
                                            <td class="med_th_td" width="80px"><b>{{ str_replace(',', ' ', number_format($c['totalTarif'])) }}</b></td>
                                        </tr>
                                    @endforeach

                                    <tr class="med_th" >
                                        <td class="med_th_td med_th_td2" width="80px"><b>TOTAUX</b></td>
                                        <td class="med_th_td" width="100px"><b>{{ str_replace(',', ' ', number_format($totalVLTarif)) }}</b></td>
                                        <td class="med_th_td" width="80px"><b>{{ str_replace(',', ' ', number_format($totalTPTarif)) }}</b></td>
                                        <td class="med_th_td" width="100px"><b>{{ str_replace(',', ' ', number_format($totalPLTarif)) }}</b></td>
                                        <td class="med_th_td" width="80px"><b>{{ str_replace(',', ' ', number_format($totalTarif)) }}</b></td>
                                    </tr>
                                
                                </table>
                
                            </div>
                        </div>
                    </div>
                </div>

@endsection