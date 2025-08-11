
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

                </style>

                <table id="ticketactivitylist" class="table table-striped">
                    <thead>
                        <tr>
                            <th>Véhicule No</th>
                            <th>Type Véhicule</th>
                            <th>Centre/Region</th>
                            <th>A partir de </th>
                            <th>Assigné a</th>
                            <th>Transferé par</th>
                            <th width="0px">Date</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            

                
                <script>
                    $(document).on('click', '.openticketactivity', function(e) {
                        e.preventDefault();
                        let id = $(this).attr('id');
                    

                        console.log("id value is bellow");
                        console.log(id);

                        $.ajax({
                            url: '{{ route('open_transfered_tickets') }}',
                            method: 'get',
                            data: {
                                id: id,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                console.log(response);
                                
                                $('#ticketactivitylist tbody').empty();
                                $('#ticketactivitylist tbody').html('');


                                $.each(response, function (key, value) {
                                    $('#ticketactivitylist').append("<tr>\
                                        <td>" + value.car_no + "</td>\
                                        <td>" + value.car_type + "</td>\
                                        <td>" + value.centre_name + "</td>\
                                        <td>" + value.from_agent + "</td>\
                                        <td>" + value.assignedto + "</td>\
                                        <td>" + value.confirmedby + "</td>\
                                        <td>" + value.date + "</td>\
                                        </tr>");
                                })

                            }
                        });
                    })
                </script>