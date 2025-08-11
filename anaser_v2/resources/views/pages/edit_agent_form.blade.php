
    <form action="{{route('update_agent')}}"  method="post">@csrf        
    <div class="form-group">
            <label>Prénom et Nom *</label>
            <input class="form-control" id="fnamee" name="fname" type="text" placeholder="Moussa Traoré" required>
        </div>

        <div class="form-group">
            <label>Nom d'utilisateur *</label>
            <input class="form-control" id="usernamee" name="username" type="text" placeholder="User name" required>
        </div>

        <div class="form-group">
            <label>Email *</label>
            <input class="form-control" id="emaill" name="email" type="email" placeholder="test@gmail.com" required>
        </div>

        <div class="form-group">
            <label>Centre *</label>
            <select name="centrechoixedit" id="centrechoixedit" class="form-control" required>
                            
            </select>
            <p style="color:red;">Selectionnez le centre à nouveau</p>
        </div>

            <input class="form-control" id="idid" name="agent_id" type="hidden" readonly>
       

        <div class="form-group">
            <button class="btn btn-primary addbillbtn" type="submit">Enregistrer</button>
        </div> 
    </form>

    <script>
        $(document).on('click', '.editagentbtn', function(e) {
            e.preventDefault();
            
            let fname = $(this).data('fname');
            let email = $(this).data('email');
            let username = $(this).data('username');
            let id = $(this).data('id');
            console.log("Agent info:" + fname + " " + id);

            $("#fnamee").val(fname); 
            $("#emaill").val(email);
            $("#usernamee").val(username); 
            $("#idid").val(id);
            console.log("Editing Agent");
            $.ajax({
                url: '{{ route('agent_centers') }}',
                method: 'get',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    console.log(response);
                    $("#centrechoixedit").empty();
                    $("#centrechoixedit").append('<option value="" disabled selected> - Veuillez sélectionner un centre - </option>');
                    response["centers"].forEach(function(c) {
                            $("#centrechoixedit").append('<option value="' + c["id"] + '">' + c["center"] +'</option>');     
                    });
                }
            });
        })
    </script>
