
    <form id="addbillform" name="agentform" action="{{route('create_agent')}}" onsubmit="return validatepasscode()" method="post" >@csrf 
        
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
            <select name="centrechoix" id="centrechoix" class="form-control" required>
                            
            </select>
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
        function validatepasscode() {
            let a = document.forms["agentform"]["passcode"].value;
            let b = document.forms["agentform"]["cpasscode"].value;
            if (a!=b) {
                alert("Les deux mots de passe saisis sont différents");
                return false;
            }
        }
    </script>
