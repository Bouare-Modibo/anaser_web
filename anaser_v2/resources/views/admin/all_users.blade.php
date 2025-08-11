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
                                    <form method="POST" action="{{ route('search_user_name') }}">@csrf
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
                                        @if($cuser->role_id == 11)
                                            <a class="dropdown-item btn-outline-primary" id="createuserButton" data-toggle="modal" data-target="#createuserModal" >Ajouter Utilisateur</a>
                                        @endif
                                    </div>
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
                                            @if($cuser->role_id == 11)
                                                <th>Actions</th>
                                            @endif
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
                                                @if($cuser->role_id == 11)
                                                    <td>                                                      
                                                        <button class="edituserbtn btn btn-default btn-xs m-r-5" data-toggle="modal" data-target="#edituserModal" data-id="{{ $a->id }}" data-fname="{{ $a->name }}" data-username="{{ $a->user_name }}" data-email="{{ $a->email }}"><i class="fa fa-pencil font-van"></i></button>
                                                        <button class="bntuseroverw btn btn-default btn-xs" data-toggle="modal" data-target="#overuserModal" data-id="{{ $a->id }}" data-fname="{{ $a->name }}"><i class="fa fa-user font-van"></i></button>
                                                        <button class="btn btn-default btn-xs" id="deleteuserButton" data-aid="{{ $a->id }}" data-toggle="tooltip" data-original-title="Supprimer"><i class="fa fa-trash font-van"></i></button>                                                   
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {{ $users->links() }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="createuserModal" tabindex="-1" role="dialog" aria-labelledby="createuserModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="createagentModalLabel"><b>Créer un nouveau utilisateur</b></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                {!! view("admin.user_form")->render() !!}
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Fermer</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="overuserModal" tabindex="-1" role="dialog" aria-labelledby="overuserModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="overuserModalLabel"><b>Créer nouveau mot de passe pour utilisateur</b></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                {!! view("admin.overwrite_code_user_form")->render() !!}
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Fermer</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="edituserModal" tabindex="-1" role="dialog" aria-labelledby="edituserModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="edituserModalLabel"><b>Modifier utilisateur Info.</b></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                {!! view("admin.edit_user_form")->render() !!}
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Fermer</button>
                            </div>
                        </div>
                    </div>
                </div>

                <script>

                        // create users --form
                        $(document).on('click', '#createuserButton', function(e) {
                            e.preventDefault();

                            console.log("Creating Users");
                            $.ajax({
                                url: '{{ route('agent_centers') }}',
                                method: 'get',
                                data: {
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    console.log(response);
                                    $("#centrechoix").empty();
                                    $("#centrechoix").append('<option value="" disabled selected> - Veuillez sélectionner un centre - </option>');
                                    response["centers"].forEach(function(c) {
                                            $("#centrechoix").append('<option value="' + c["id"] + '">' + c["center"] +'</option>');     
                                    });
                                }
                            });
                        })

                </script>

                <script>

                    //Delete an agent
                    $(document).on('click', '#deleteuserButton', function(e) {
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
                                console.log("Deleting User");
                                console.log(agentid);
                                $.ajax({
                                    url: '{{ route('deleteauser') }}',
                                    method: 'post',
                                    data: {
                                        useridd: agentid,
                                        _token: '{{ csrf_token() }}'
                                    },
                                    success:function(response) {
                                        //console.log(response);
                                        if(response.status =="success"){
                                            $('.tableuser').load(location.href+' .tableuser');
                                            Swal.fire(
                                            'Supprimé!',
                                            'Admit a été supprimé.',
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