<!DOCTYPE html>
<html>
<head>
        <style>
            #customers {
                font-family: Arial, Helvetica, sans-serif;
                border-collapse: collapse;
                width: 100%;
            }

            #customers td, #customers th {
                border: 1px solid #ddd;
                padding: 8px;
            }

            #customers tr:nth-child(even){background-color: #f2f2f2;}

            #customers tr:hover {background-color: #ddd;}

            #customers th {
                padding-top: 12px;
                padding-bottom: 12px;
                text-align: left;
                background-color: #04AA6D;
                color: white;
            }

            li {
                display: block;
            }

            
            .container {
                display: flex;
                align-items: center;
                height: 100vh;
            }

            .centered-content {
                text-align: center;
            }

            /* .logo {
                margin-right: 10px; 
            } */

            #summaryTable {
                font-family: Arial, Helvetica, sans-serif;
                border-collapse: collapse;
                width: 50%;
                margin-top: 20px;
                float: left;
            }

            #summaryTable th, #summaryTable td {
                border: 1px solid #ddd;
                padding: 8px;
                text-align: center;
            }

            #summaryTable th {
                background-color: #04AA6D;
                color: white;
            }

        </style>
        <title>Reboursement</title>
</head>
<body>

    <div class="container">
        <div class="centered-content">
            <h1>ANASER - Les tickets remboursés</h1>
            <h4> {{ $mon_centre }} </h4>
        </div>
    </div>
    <table id="customers" >
        <thead>
            <tr>
                <th>Ticket No</th>
                <th>Vehicule No</th>
                <th>Region/Centre</th>
                <th>Confirmé Par</th>
                <th>Note</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($refundedBills as $bill)
                <tr>
                    <td>{{ $bill['ticket_no'] }}</td>
                    <td>{{ $bill['car_no'] }}</td>
                    <td>{{ $bill['centre'] }}</td>
                    <td>{{ $bill['refund_by'] }}</td>
                    <td><p>{{ $bill['refund_note'] }}</p></td>
                    <td>{{ $bill['refund_at'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h4 style="text-align:right;margin-top:100px"><a href="">Signature</a></h4>
</body>
</html>
