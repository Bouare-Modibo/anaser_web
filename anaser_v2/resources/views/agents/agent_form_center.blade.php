
    <form id="addbillformcenter" name="agentform" action="{{route('create_agent')}}" onsubmit="return validatepasscodecenter()" method="post" >@csrf 
        
        <div class="form-group">
            <label>Prénom et Nom *</label>
            <input class="form-control" name="fname" type="text" placeholder="Moussa Traoré" required>
        </div>

        <div class="form-group">
            <label>Nom d'utilisateur *</label>
            <input class="form-control" name="username" type="text" placeholder="User name" required>
        </div>

        <div class="form-group">
            <label>Email *</label>
            <input class="form-control" name="email" type="email" placeholder="test@gmail.com" required>
        </div>

        <div class="form-group">
            <label>Centre *</label>
            <input class="form-control" id="centername" name="center_name" type="text" readonly>
            <input class="form-control" id="centerid" name="centrechoix" type="hidden" readonly>
        </div>


        <div class="form-group">
            <label>Mot de passe *</label>
            <input class="form-control" name="passcode" type="password">
        </div>

        <div class="form-group">
            <label>Confirmer mot de passe *</label>
            <input class="form-control" name="cpasscode" type="password" >
        </div>

        <div class="form-group">
            <button class="btn btn-primary addbillbtn" type="submit">Enregistrer</button>
        </div> 
    </form>

    <script>
        
    </script>

    <script>
        function validatepasscodecenter() {
            let a = document.forms["agentform"]["passcode"].value;
            let b = document.forms["agentform"]["cpasscode"].value;
            if (a!=b) {
                alert("Les deux mots de passe saisis sont différents");
                return false;
            }
        }
    </script>

    <script>

        // create agents --form
        $(document).on('click', '#createagentformebutton', function(e) {
            e.preventDefault();

            console.log("Creating Agent fro my center");
            $.ajax({
                url: '{{ route('agent_specific_center') }}',
                method: 'get',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    console.log(response);

                    $("#centerid").val(response.centerid);
                    $("#centername").val(response.centername);
                }
            });
        })

    </script>
