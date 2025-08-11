
    <form action="{{route('update_user')}}"  method="post">@csrf        
    <div class="form-group">
            <label>Prénom et Nom *</label>
            <input class="form-control" id="fnameuser" name="fname" type="text" placeholder="Moussa Traoré" required>
        </div>

        <div class="form-group">
            <label>Nom d'utilisateur *</label>
            <input class="form-control" id="usernameu" name="username" type="text" placeholder="User name" required>
        </div>

        <div class="form-group">
            <label>Email *</label>
            <input class="form-control" id="emailu" name="email" type="email" placeholder="test@gmail.com" required>
        </div>

        <div class="form-group">
            <label>Centre *</label>
            <select name="centrechoixeditu" id="centrechoixeditu" class="form-control" required>
                            
            </select>
            <p style="color:red;">Selectionnez le centre à nouveau</p>
        </div>

            <input class="form-control" id="ididu" name="agent_id" type="hidden" readonly>
       

        <div class="form-group">
            <button class="btn btn-primary" type="submit">Enregistrer</button>
        </div> 
    </form>

    <script>
        $(document).on('click', '.edituserbtn', function(e) {
            e.preventDefault();
            let fname = $(this).data('fname');
            let email = $(this).data('email');
            let username = $(this).data('username');
            let id = $(this).data('id');
            console.log("User info:" + fname + " " + id);

            $("#fnameuser").val(fname); 
            $("#emailu").val(email);
            $("#usernameu").val(username); 
            $("#ididu").val(id);
            console.log("Editing User");
            $.ajax({
                url: '{{ route('agent_centers') }}',
                method: 'get',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    console.log(response);
                    $("#centrechoixeditu").empty();
                    $("#centrechoixeditu").append('<option value="" disabled selected> - Veuillez sélectionner un centre - </option>');
                    response["centers"].forEach(function(c) {
                            $("#centrechoixeditu").append('<option value="' + c["id"] + '">' + c["center"] +'</option>');     
                    });
                }
            });
        })
    </script>
