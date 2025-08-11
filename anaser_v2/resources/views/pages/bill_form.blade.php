
    <form id="addbillform" name="addbillform2">@csrf 
        
        <div class="form-group">
            <label>Vehicule No</label>
            <input class="form-control" name="car_no" type="text" placeholder="Immatricilation">
        </div>
        <div class="form-group">
            <label>Tarif</label>
            <input class="form-control" name="tarif" type="number" placeholder="tarif">
        </div>

        <div class="form-group">
            <button class="btn btn-outline-primary addbillbtn" type="submit">Valider</button>
        </div> 
    </form>

    <script>
        $(document).on('click', '.addbillbtn', function(e) {
            e.preventDefault();
            let car = document.forms["addbillform2"]["car_no"].value;
            let tarif = document.forms["addbillform2"]["tarif"].value;
            console.log("Bills info:" + car + tarif);

            $.ajax({
                url: '{{ route('add.bill') }}',
                method: 'post',
                data: {
                    car_no: car,
                    tarif: tarif,
                    _token: '{{ csrf_token() }}'
                },
                success:function(response) {
                    //console.log(response);
                    if(response.status =="success"){
                        $('#createbillModal').modal('hide');
                        $('#addbillform')[0].reset();
                        $('.billstable').load(location.href+' .billstable');
                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: 'Voiture a été ajouté avec succes',
                            showConfirmButton: false,
                            timer: 2500
                        })
                       
                    }else{
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: "Quelque chose s'est mal passé (Contactez le fournisseur)"
                        })
                    }
                },
                error:function(err) {
                    //console.log(response);
                    let error = err.responseJSON;
                    $.each(error.errors, function(index, value){
                        $('.errorMsgContainer').append('<span class="text-danger">'+value+'</span>'+'<br/>');
                    });

                }

            });

        })
    </script>
