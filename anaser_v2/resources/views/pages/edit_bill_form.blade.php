
    <form action="{{route('bill-update')}}"  method="post">@csrf        
        <div class="form-group">
            <label>Vehicule No</label>
            <input class="form-control" id="carnoid" name="car_no" type="text">
        </div>
        <div class="form-group">
            <input class="form-control" id="idid" name="carid" type="number" readonly>
        </div>

        <div class="form-group">
            <button class="btn btn-outline-primary" type="submit">Valider</button>
        </div>
    </form>

    <script>
        $(document).on('click', '.editbillbtn', function(e) {
            e.preventDefault();
            let car = $(this).data('carno');
            let billid = $(this).data('id');
            console.log("Bills info:" + car + billid);

            $("#carnoid").val(car); 
            $("#idid").val(billid);
        })
    </script>
