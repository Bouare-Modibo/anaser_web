
    <form action="{{route('overw_code')}}"  method="post" name="agentformoverwrite" onsubmit="return validatepasscodeow()">@csrf        
        
        <div class="form-group">
            <h2 style="color:#722F37;" id="fnameee">Agent: </h2>
        </div>

        <div class="form-group">
            <label>Mot de passe *</label>
            <input class="form-control" name="passcode" type="password">
        </div>

        <div class="form-group">
            <label>Confirmer mot de passe *</label>
            <input class="form-control" name="cpasscode" type="password" >
        </div>

        <input class="form-control" id="ididid" name="agent_id" type="hidden" readonly>
       

        <div class="form-group">
            <button class="btn btn-primary addbillbtn" type="submit">Enregistrer</button>
        </div> 
    </form>

    <script>
        $(document).on('click', '.overwritebtn', function(e) {
            e.preventDefault();
            let fname = $(this).data('fname');
            let id = $(this).data('id');
            console.log("Agent info: " + fname + " " + id);
 
            document.getElementById('fnameee').innerText = "Agent: " + fname;
            $("#ididid").val(id);

        })
    </script>

    <script>
        function validatepasscodeow() {
            let a = document.forms["agentformoverwrite"]["passcode"].value;
            let b = document.forms["agentformoverwrite"]["cpasscode"].value;
            if (a!=b) {
                alert("Les deux mots de passe saisis sont différents");
                return false;
            }
        }
    </script>
