<!DOCTYPE html>
<html>
<head>
        <style>
            
            .container {
                display: flex;
                align-items: center;
                height: 100vh;
            }

            .centered-content {
                text-align: center;
            }

            .leftone{
                text-align: left!important;
            }
            
            .section_section {
                border: 1px solid #ccc;
                padding: 10px;
                margin-bottom: 20px;
            }
            
            .med_tablee {
                border-collapse: collapse;
                width: 100%;
                margin: auto;
                text-align: center;
                padding-top: 10px; /* Adjust the value as needed */
                padding-bottom: 10px; /* Adjust the value as needed */
            }
            
            .med_th_td {
                border: 1px solid #ccc;
                /* padding: 0px; */
                
                text-align: center;
                padding-top: 10px; /* Adjust the value as needed */
                padding-bottom: 10px; /* Adjust the value as needed */
            }

            .med_th_td2 { 
                text-align: left !important;
            }
            
            .med_th {
                background-color: #f2f2f2;
            }


            .grid-container {
                display: grid;
                align-content: space-evenly;
                grid-template-columns: auto auto auto;
                gap: 10px;
                background-color: #FFF;
                }

            .grid-container > div {
                background-color: rgba(255, 255, 255, 0.8);
                text-align: center;
                padding: 20px 1px;
                font-size: 25px;
            }

            .grid-containertwo {
                display: grid;
                align-content: space-evenly;
                grid-template-columns: auto auto auto;

                background-color: #FFF;
            }

            .grid-containertwo > div {
                background-color: rgba(255, 255, 255, 0.8);
                text-align: left;
                padding: 1px 0;
            }

        </style>
        <title>Rapport</title>
</head>
<body>

    <div class="container">
        <div class="centered-content">
            <h1>ANASER</h1>
            <h4>Rapport du {{ $date1Formatted }} au {{ $date2Formatted }}</h4>
        </div>
    </div>

    <table class="med_tablee">
        <tr class="med_th" >
            <th class="med_th_td" rowspan="2"   width="70px"><h4><b>CENTRES</b></h4></th>
            <td colspan="4" class="med_th_td" width="80px"><b> NOMBRES DES VEHICULES CONTROLES AU COURS DU MOIS</b></td>
        </tr>

        <tr class="med_th" >
            <td class="med_th_td" width="80px"><b> VL </b></td>
            <td class="med_th_td" width="80px"><b> TP </b></td>
            <td class="med_th_td" width="80px"><b> PL</b></td>
            <td class="med_th_td" width="80px"><b> TOTAL</b></td>
        </tr>
        
        @foreach($locationBillCounts as $c)
            <tr>
                <td class="med_th_td med_th_td2" width="80px"><b>{{ $c['name'] }}</b></td>
                <td class="med_th_td" width="100px"><b>{{ str_replace(',', ' ', number_format($c['vlCount'])) }}</b></td>
                <td class="med_th_td" width="80px"><b>{{ str_replace(',', ' ', number_format($c['tpCount'])) }}</b></td>
                <td class="med_th_td" width="100px"><b>{{ str_replace(',', ' ', number_format($c['plCount'])) }}</b></td>
                <td class="med_th_td" width="80px"><b>{{ str_replace(',', ' ', number_format($c['totalBillCount'])) }}</b></td>
            </tr>
        @endforeach

        <tr class="med_th" >
            <td class="med_th_td med_th_td2" width="80px"><b>TOTAUX</b></td>
            <td class="med_th_td" width="100px"><b>{{ str_replace(',', ' ', number_format($totalVLCount)) }}</b></td>
            <td class="med_th_td" width="80px"><b>{{ str_replace(',', ' ', number_format($totalTPCount)) }}</b></td>
            <td class="med_th_td" width="100px"><b>{{ str_replace(',', ' ', number_format($totalPLCount)) }}</b></td>
            <td class="med_th_td" width="80px"><b>{{ str_replace(',', ' ', number_format($totalBills)) }}</b></td>
        </tr>
    
    </table>

    <h4 style="text-align:right;margin-top:100px"><a href="">Signature</a></h4>
</body>
</html>
