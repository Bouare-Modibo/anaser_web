<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\User;
use App\Models\Location;
use Dompdf\Dompdf;
use App\Models\Agent;
use Carbon\Carbon;
use App\Http\Controllers\Options;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StatistiquePdfController extends Controller{
    
    public function export_statistique_pdf(Request $request){

        $date1 = $request->date11;
        $date2 = $request->date22;
    
        $locations = Location::all();

        $totalVLCount = $totalTPCount = $totalPLCount = $totalBills = 0;

        $locationBillCounts = [];
    
        foreach ($locations as $location) {
            $billsQuery = Bill::where('location_id', $location->id)->where('delete_status', false);
    
            if ($date1 && $date2) {
                $billsQuery->whereBetween('created_at', [$date1, Carbon::parse($date2)->addDay()]);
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

        $pdfOptions = new Options();
        $pdfOptions->set('isRemoteEnabled', true);

        $pdf = new Dompdf($pdfOptions);
    
        $date1Formatted = Carbon::parse($date1)->format('d-m-Y');
        $date2Formatted = Carbon::parse($date2)->format('d-m-Y');

        $view = view('pdf.statistique_pdf', compact('locationBillCounts', 'date1Formatted', 'date2Formatted', 'totalVLCount', 'totalTPCount', 'totalPLCount', 'totalBills'));
        $html = $view->render();

        // Load HTML content into Dompdf
        $pdf->loadHtml($html);

        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');

        // Render PDF (first page)
        $pdf->render();

        // Generate a unique file name for the PDF
        $fileName = 'statistique_pdf' . Carbon::now()->format('Ymd_His') . '.pdf';

                return response($pdf->output(), 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="' . $fileName . '"',
                ]);

    }

    public function export_redevance_pdf(Request $request) {
        $date1 = $request->date11;
        $date2 = $request->date22;
    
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

        
        $pdfOptions = new Options();
        $pdfOptions->set('isRemoteEnabled', true);

        $pdf = new Dompdf($pdfOptions);
    
        $date1Formatted = Carbon::parse($date1)->format('d-m-Y');
        $date2Formatted = Carbon::parse($date2)->format('d-m-Y');

        $view = view('pdf.redevance_pdf', compact('locationBillTarifs', 'date1Formatted', 'date2Formatted', 'totalVLTarif', 'totalTPTarif', 'totalPLTarif', 'totalTarif'));
        $html = $view->render();

        // Load HTML content into Dompdf
        $pdf->loadHtml($html);

        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');

        // Render PDF (first page)
        $pdf->render();

        // Generate a unique file name for the PDF
        $fileName = 'redevance_pdf' . Carbon::now()->format('Ymd_His') . '.pdf';
    
                return response($pdf->output(), 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="' . $fileName . '"',
                ]);

    }
}
