<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;
use App\Models\Bill;
use Carbon\Carbon;

class StatistiqueController extends Controller{
    

    public function car_number(Request $request) {

        $date1 = $request->date1;
        $date2 = $request->date2;
    
        $locations = Location::all();

        $totalVLCount = $totalTPCount = $totalPLCount = $totalBills = 0;

        $locationBillCounts = [];
    
        foreach ($locations as $location) {
            $billsQuery = Bill::where('location_id', $location->id)->where('delete_status', false);
    
            if ($date1 && $date2) {
                $date22 = Carbon::parse($date2)->addDay();
                $billsQuery->whereBetween('created_at', [$date1, $date22]);
            } else {
                $billsQuery->whereYear('created_at', Carbon::now()->year)
                    ->whereMonth('created_at', Carbon::now()->month);
            }
    
            $bills = $billsQuery->get();
            $vlCount = $tpCount = $plCount = 0;
    
            foreach ($bills as $bill) {
                switch ($bill->car_type) {
                    case 'VL':
                        $vlCount++;
                        $totalVLCount++;
                        break;
                    case 'TP':
                        $tpCount++;
                        $totalTPCount++;
                        break;
                    case 'PL':
                        $plCount++;
                        $totalPLCount++;
                        break;
                }
            }
    
            $totalBills += $bills->count();
            $locationBillCounts[] = [
                'id' => $location->id,
                'name' => $location->center,
                'totalBillCount' => $bills->count(),
                'vlCount' => $vlCount,
                'tpCount' => $tpCount,
                'plCount' => $plCount,
                'locationTotalBills' => $bills->count(), // Total bills per location
            ];
        }
    
        // var_dump($locationBillCounts);
        $ptitle = "REALISATIONS AU COURS " . (
            $date1 && $date2 
            ? "DU " . Carbon::parse($date1)->format('d-m-Y') . " AU " . Carbon::parse($date2)->format('d-m-Y') 
            : strtoupper(Carbon::now()->format('F'))
        );
    
        $data = [
            'cuser' => $request->user(),
            'ptitle' => $ptitle,
            'centers' => $locations,
            'locationBillCounts' => $locationBillCounts,
            'totalVLCount' => $totalVLCount,
            'totalTPCount' => $totalTPCount,
            'totalPLCount' => $totalPLCount,
            'totalBills' => $totalBills,
            'date1' => $date1 ?? null,
            'date2' => $date2 ?? null,
        ];
    
        return view('statistiques.car_number', $data);
    }
       

    public function redevance(Request $request) {
        $date1 = $request->date1;
        $date2 = $request->date2;
    
        $locations = Location::all();
    
        $totalVLTarif = $totalTPTarif = $totalPLTarif = $totalTarif = 0;
    
        $locationBillTarifs = [];
    
        foreach ($locations as $location) {
            $billsQuery = Bill::where('location_id', $location->id)->where('delete_status', false);
    
            if ($date1 && $date2) {
                $billsQuery->whereBetween('created_at', [$date1, Carbon::parse($date2)->addDay()]);
            } else {
                $billsQuery->whereYear('created_at', Carbon::now()->year)
                    ->whereMonth('created_at', Carbon::now()->month);
            }
    
            $bills = $billsQuery->get();
            $vlTarif = $tpTarif = $plTarif = 0;
    
            foreach ($bills as $bill) {
                switch ($bill->car_type) {
                    case 'VL':
                        $vlTarif += $bill->tarif;
                        $totalVLTarif += $bill->tarif;
                        break;
                    case 'TP':
                        $tpTarif += $bill->tarif;
                        $totalTPTarif += $bill->tarif;
                        break;
                    case 'PL':
                        $plTarif += $bill->tarif;
                        $totalPLTarif += $bill->tarif;
                        break;
                }
            }
    
            $totalTarif += $vlTarif + $tpTarif + $plTarif;
            $locationBillTarifs[] = [
                'id' => $location->id,
                'name' => $location->center,
                'totalVLTarif' => $vlTarif,
                'totalTPTarif' => $tpTarif,
                'totalPLTarif' => $plTarif,
                'totalTarif' => $vlTarif + $tpTarif + $plTarif,
            ];
        }
    
        $data = [
            'cuser' => $request->user(),
            'ptitle' => "REALISATIONS AU COURS DU " . (
                $date1 && $date2 
                ? Carbon::parse($date1)->format('d-m-Y') . " AU " . Carbon::parse($date2)->format('d-m-Y') 
                : strtoupper(Carbon::now()->format('F'))
            ),
            'centers' => $locations,
            'locationBillTarifs' => $locationBillTarifs,
            'totalVLTarif' => $totalVLTarif,
            'totalTPTarif' => $totalTPTarif,
            'totalPLTarif' => $totalPLTarif,
            'totalTarif' => $totalTarif,
            'date1' => $date1 ?? null,
            'date2' => $date2 ?? null,
        ];
        
        return view('statistiques.redevance', $data);
    }
    
}
