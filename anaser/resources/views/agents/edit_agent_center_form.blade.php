
    <form action="{{route('update_agent')}}"  method="post">@csrf        
        <div class="form-group">
            <label>Prénom et Nom *</label>
            <input class="form-control" id="fnameec" name="fname" type="text" placeholder="Moussa Traoré" required>
        </div>

        <div class="form-group">
            <label>Nom d'utilisateur *</label>
            <input class="form-control" id="usernameec" name="username" type="text" placeholder="User name" required>
        </div>

        <div class="form-group">
            <label>Email *</label>
            <input class="form-control" id="emaillc" name="email" type="email" placeholder="test@gmail.com" required>
        </div>

        <div class="form-group">
            <label>Centre *</label>
            <input class="form-control" id="centernameedit" name="center_name" type="text" readonly>
            <input class="form-control" id="centeridedit" name="centrechoixedit" type="hidden" readonly>
        </div>

            <input class="form-control" id="ididcenter" name="agent_id" type="hidden" readonly>
       

        <div class="form-group">
            <button class="btn btn-primary addbillbtn" type="submit">Enregistrer</button>
        </div> 
    </form>

    <script>

        // create agents --form
        $(document).on('click', '.editagentformebutton', function(e) {
            e.preventDefault();

            console.log("Editing Agent For my center");


            let fname = $(this).data('cfname');
            let email = $(this).data('cemail');
            let username = $(this).data('cusername');
            let id = $(this).data('cid');
            console.log("Agent info:" + fname + " " + id);

            $("#fnameec").val(fname); 
            $("#emaillc").val(email);
            $("#usernameec").val(username); 
            $("#ididcenter").val(id);
            console.log("Editing Agent For my center");

            $.ajax({
                url: '{{ route('agent_specific_center') }}',
                method: 'get',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    console.log(response);

                    $("#centeridedit").val(response.centerid);
                    $("#centernameedit").val(response.centername);
                }
            });
        })

    </script>