
    <form action="{{route('overw_user_code')}}"  method="post" name="userformoverwrite" onsubmit="return validatepasscodeowuser()">@csrf        
        
        <div class="form-group">
            <h2 style="color:#722F37;" id="fnameu">Agent: </h2>
        </div>

        <div class="form-group">
            <label>Mot de passe *</label>
            <input class="form-control" name="passcode" type="password">
        </div>

        <div class="form-group">
            <label>Confirmer mot de passe *</label>
            <input class="form-control" name="cpasscode" type="password" >
        </div>

        <input class="form-control" id="idu" name="agent_id" type="hidden" readonly>
       

        <div class="form-group">
            <button class="btn btn-primary" type="submit">Enregistrer</button>
        </div> 
    </form>

    <script>
        $(document).on('click', '.bntuseroverw', function(e) {
            e.preventDefault();
            let fname = $(this).data('fname');
            let id = $(this).data('id');
            console.log("User info: " + fname + " " + id);
 
            document.getElementById('fnameu').innerText = "Admin: " + fname;
            $("#idu").val(id);

        })
    </script>

    <script>
        function validatepasscodeowuser() {
            let a = document.forms["userformoverwrite"]["passcode"].value;
            let b = document.forms["userformoverwrite"]["cpasscode"].value;
            if (a!=b) {
                alert("Les deux mots de passe saisis sont différents");
                return false;
            }
        }
    </script>
