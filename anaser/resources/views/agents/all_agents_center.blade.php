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
                                    <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                                    @if($cuser->role_id == 2)  
                                        <a class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item btn-outline-primary" id="createagentformebutton" data-toggle="modal" data-target="#createagentformeModal" >Ajouter Agent</a>                                      
                                        </div>
                                    @endif
                                </div>
                                
                            </div>
                           
                            <div class="ibox-body table-responsive">
                                <table class="table table-bordered tableagent">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Prénom et Nom</th>
                                            <th>Nom d'utilisateur</th>
                                            <th>Email</th>
                                            <th>Centre</th>
                                            <th>Status</th>
                                            @if($cuser->role_id == 2)
                                                <th>Actions</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($agents as $key => $a)        
                                            <tr>
                                                <th scope="row">{{ ($key + 1) }}</th>
                                                <td>{{ $a->fname }}</td>
                                                <td>{{ $a->user_name }}</td>
                                                <td>{{ $a->email }}</td>
                                                <td>{{ $a->centre}}</td>
                                                <td ><i class="fa fa-check text-success"></i></td>
                                                @if($cuser->role_id == 2)
                                                    <td>
                                                        <button class="editagentformebutton btn btn-default btn-xs m-r-5" data-toggle="modal" data-target="#editagentcenterModal" data-cid="{{ $a->id }}" data-cfname="{{ $a->fname }}" data-cusername="{{ $a->user_name }}" data-cemail="{{ $a->email }}" ><i class="fa fa-pencil font-van"></i></button>
                                                        <button class="overwritebtn btn btn-default btn-xs" data-toggle="modal" data-target="#overwritecodeagentModal" data-id="{{ $a->id }}" data-fname="{{ $a->fname }}"><i class="fa fa-user font-van"></i></button>
                                                        <!-- <button class="btn btn-default btn-xs" id="deleteagentButton" data-aid="{{ $a->id }}" data-toggle="tooltip" data-original-title="Supprimer"><i class="fa fa-trash font-van"></i></button> -->
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {{ $agents->links() }}
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="modal fade" id="createagentformeModal" tabindex="-1" role="dialog" aria-labelledby="createagentformeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="createagentformeModalLabel"><b>Créer un nouveau agent pour mon centre</b></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                {!! view("agents.agent_form_center")->render() !!}
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Fermer</button>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="modal fade" id="overwritecodeagentModal" tabindex="-1" role="dialog" aria-labelledby="overwritecodeagentModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="overwritecodeagentModalLabel"><b>Créer nouveau mot de passe</b></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                {!! view("pages.overwrite_code_agent_form")->render() !!}
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Fermer</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="editagentcenterModal" tabindex="-1" role="dialog" aria-labelledby="editagentcenterModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editagentcenterModalLabel"><b>Modifier Agent (pour mon centre) Info.</b></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                {!! view("agents.edit_agent_center_form")->render() !!}
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Fermer</button>
                            </div>
                        </div>
                    </div>
                </div>

                <script>

                    //Delete an agent
                    $(document).on('click', '#deleteagentButton', function(e) {
                        e.preventDefault();
                        Swal.fire({
                            title: 'Etes-vous sûr',
                            text: "Vous ne pourrez pas revenir en arrière!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Oui',
                            cancelButtonText: 'Annuler'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                let agentid = $(this).data('aid');
                                console.log("Deleting");
                                console.log(agentid);
                                $.ajax({
                                    url: '{{ route('deleteanagent') }}',
                                    method: 'post',
                                    data: {
                                        agentidd: agentid,
                                        _token: '{{ csrf_token() }}'
                                    },
                                    success:function(response) {
                                        //console.log(response);
                                        if(response.status =="success"){
                                            $('.tableagent').load(location.href+' .tableagent');
                                            Swal.fire(
                                            'Supprimé!',
                                            'Agent a été supprimé.',
                                            'success'
                                            )                                  
                                        }
                                    }
                                });
                            }
                        })  
                    });

                </script>
                


@endsection