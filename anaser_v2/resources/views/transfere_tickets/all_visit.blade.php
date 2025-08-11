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

                    .selectCheckboxtrans {
                        width: 20px;
                        height: 20px;
                        margin-right: 5px;
                    }

                    .selectCheckboxtrans:checked {
                        background-color: #4CAF50; /* Green */
                        border: 2px solid #4CAF50;
                    }

                </style>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="ibox">
                        
                            <div class="ibox-head">
                                
                                <div class="ibox-title">
                                    <br>
                                    <form method="POST" action="{{ route('transfering-tickets') }}">@csrf
                                        <div class="van-search input-group mb-3">
                                            
                                                <input type="text" name="search_value" class="form-control" placeholder="écrivez ici..." required>
                                                <div class="input-group-append">
                                                    <button class="btn input-group-text" type="submit">Chercher</button>
                                                </div>
                                        
                                        </div>
                                    </form>
                                    
                                </div>


                                <!-- <div class="ibox-tools">
                                    <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                                    <a class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></a>
                                    <div class="dropdown-menu dropdown-menu-right">

                                    </div>
                                </div> -->
                                
                            </div>
                           
                            <div class="ibox-body table-responsive">
                                <form id="transForm" action="{{ route('transfering-selected-tickets') }}" method="post">
                                        @csrf


                                        <table>
                                            <tr>
                                                <td>
                                                    <button id="transselected" style="background-color: #af4c77; /* Green */
                                                    border: none;
                                                    color: white;
                                                    padding: 15px 18px;
                                                    text-align: center;
                                                    text-decoration: none;
                                                    display: inline-block;
                                                    font-size: 16px;
                                                    margin: 4px 2px;
                                                    cursor: pointer;
                                                    border-radius: 4px;">
                                                    Transferer
                                                    </button>
                                                </td>
                                                </tr><tr>
                                                <td>
                                                    <div>
                                                        <label for="centreAgentSelect">Sélectionnez un agent de centre :</label>
                                                        <select id="centreAgentSelect" name="theagent" required>
                                                            <option selected disabled hidden></option>
                                                            @foreach($centre_agents as $centre_agent)
                                                                <option value="{{ $centre_agent->id }}">{{ $centre_agent->fname }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>

                                        <table class="table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <th>#</th>
                                                    <th>No</th>
                                                    <th>Véhicule No</th>
                                                    <th>Type Véhicule</th>
                                                    <th>Tarif (XOF)</th>
                                                    <th>Centre/Région</th>
                                                    <th>Ajouté Par</th>
                                                    <th width="0px">Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($bills as $key => $b)
                                                    
                                                <tr>
                                                    <td><input type="checkbox" class="selectCheckboxtrans" name="selectedtickIds[]" value="{{ $b->id }}"></td>
                                                    <th scope="row">{{ ($key + 1) }}</th>
                                                    <td>A23/{{ $b->id }}</td>
                                                    <td>
                                                        <span class="badge badge-success">{{ $b->car_no }}</span>      
                                                    </td>
                                                    <td>{{ $b->car_type }}</td>
                                                    <td>{{ $b->tarif }}</td>
                                                    <td>{{ $b->centre_name }}</td>
                                                    <td>{{ $b->agent}}</td> 
                                                    <td>{{ $b->created_at}}</td> 
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                        {{ $bills->links() }}
                                    
                                    <input type="hidden" id="selectedtickIdsInput" name="selectedtickIds" value="">
                                </form>
                            </div>
                        </div>
                    </div>
                </div>


                <script>
                    $(document).ready(function () {

                        $("#transselected").click(function () {
                            // Initialize an array to store selected IDs
                            var selectedIdstwo = [];

                            // Collect selected checkboxes and get their values
                            $(".selectCheckboxtrans:checked").each(function () {
                                console.log("Hello = " + $(this).val());
                                selectedIdstwo.push($(this).val());

                            });

                            // Set the value of the hidden input with selected IDs
                            $("#selectedtickIdsInput").val(selectedIdstwo.join(','));

                            // Submit the form to the controller
                            $("#transForm").submit();
                        });
                    });
                </script>

@endsection