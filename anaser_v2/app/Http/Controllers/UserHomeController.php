<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\User;
use App\Models\Location;
use Dompdf\Dompdf;
use App\Models\Agent;
use Carbon\Carbon;
use App\Models\TransferedBill;
use App\Http\Controllers\Options;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class UserHomeController extends Controller{
    
    public function index(Request $request){

        $currentDate = now()->toDateString();
    
        $currentUser = $request->user();
    
        $data = [
            'cuser' => $currentUser,
            'ptitle' => "",
            'tadmin' => User::where('location_id', $currentUser->location_id)->count(),
            'tagent' => Agent::where('location_id', $currentUser->location_id)->count(),
            'tbill' => Bill::where('location_id', $currentUser->location_id)
                           ->where('delete_status', false) // Add this condition
                           ->count(),
            'dailybill' => Bill::where('location_id', $currentUser->location_id)
                               ->where('delete_status', false) // Add this condition
                               ->whereDate('created_at', $currentDate)
                               ->count(),
        ];    
        return view('users_centre.index_users_centre', $data);
    }
    


    public function car_number_centre(Request $request) {
        $date1 = $request->date1;
        $date2 = $request->date2;
    
        $currentUser = $request->user();
    
        $location = Location::find($currentUser->location_id);
    
        if (!$location) {
            abort(404, 'Location not found for the current user');
        }
    
        $bills = Bill::where('location_id', $location->id)->where('delete_status', false);
    
        if ($date1 && $date2) {
            $bills->whereBetween('created_at', [$date1, Carbon::parse($date2)->addDay()]);
            $dateRange = Carbon::parse($date1)->format('d-m-Y') . " au " . Carbon::parse($date2)->format('d-m-Y');
        } else {
            $bills->whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', Carbon::now()->month);
            $dateRange = strtoupper(Carbon::now()->format('F'));
        }
    
        $bills = $bills->get();
    
        $totalVLCount = 0;
        $totalTPCount = 0;
        $totalPLCount = 0;
        $totalBills = $bills->count();
    
        foreach ($bills as $bill) {
            switch ($bill->car_type) {
                case 'VL':
                    $totalVLCount++;
                    break;
                case 'TP':
                    $totalTPCount++;
                    break;
                case 'PL':
                    $totalPLCount++;
                    break;
            }
        }
    
        $locationBillCounts = [
            'id' => $location->id,
            'name' => $location->center,
            'totalBillCount' => $totalBills,
            'vlCount' => $totalVLCount,
            'tpCount' => $totalTPCount,
            'plCount' => $totalPLCount,
        ];
    
        $data = [
            'cuser' => $currentUser,
            'ptitle' => "{$location->center} -- REALISATIONS AU COURS DU {$dateRange}",
            'center' => $location->center,
            'locationBillCounts' => [$locationBillCounts], // Wrap in an array
            'date1' => $date1 ?? null,
            'date2' => $date2 ?? null,
        ];
    
        return view('statistiques.car_number_centre', $data);
    }   
    
    
    public function redevance_centre(Request $request) {
        $date1 = $request->date1;
        $date2 = $request->date2;
    
        $currentUser = $request->user();
    
        $location = Location::find($currentUser->location_id);
    
        if (!$location) {
            abort(404, 'Location not found for the current user');
        }
    
        $bills = Bill::where('location_id', $location->id)->where('delete_status', false);
    
        if ($date1 && $date2) {
            $bills->whereBetween('created_at', [$date1, Carbon::parse($date2)->addDay()]);
            $dateRange = Carbon::parse($date1)->format('d-m-Y') . " au " . Carbon::parse($date2)->format('d-m-Y');
        } else {
            $bills->whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', Carbon::now()->month);
            $dateRange = strtoupper(Carbon::now()->format('F'));
        }
    
        $bills = $bills->get();
    
        $totalVLTarif = 0;
        $totalTPTarif = 0;
        $totalPLTarif = 0;
        $totalTarif = 0;
    
        foreach ($bills as $bill) {
            switch ($bill->car_type) {
                case 'VL':
                    $totalVLTarif += $bill->tarif;
                    break;
                case 'TP':
                    $totalTPTarif += $bill->tarif;
                    break;
                case 'PL':
                    $totalPLTarif += $bill->tarif;
                    break;
            }
    
            $totalTarif += $bill->tarif;
        }
    
        $locationBillTarifs = [
            'id' => $location->id,
            'name' => $location->center,
            'totalVLTarif' => $totalVLTarif,
            'totalTPTarif' => $totalTPTarif,
            'totalPLTarif' => $totalPLTarif,
            'totalTarif' => $totalTarif,
        ];
    
        $data = [
            'cuser' => $currentUser,
            'ptitle' => "{$location->center} -- REALISATIONS AU COURS DU {$dateRange}",
            'center' => $location->center,
            'locationBillTarifs' => [$locationBillTarifs], // Wrap in an array
            'date1' => $date1 ?? null,
            'date2' => $date2 ?? null,
        ];
    
        return view('statistiques.redevance_centre', $data);
    }
    


    public function centre_search_for_range(Request $request){
        $date1 = $request->date1;
        $date2 = $request->date2;
        
        $currentUser = $request->user();
        $location = Location::find($currentUser->location_id);
    
        if (!$location) {
            abort(404, 'Location not found for the current user');
        }
    
        $center = $location->center;
    
        $data = [
            'cuser' => $currentUser,
            'ptitle' => "Visites pour $center centre",
            'date1' => $date1,
            'date2' => $date2,
        ];
    
        if (empty($date1) || empty($date2)) {
            $data += [
                'bills' => [],
                'billsCount' => 0,
                'amount' => 0,
            ];
        } else {
            // $date1 = Carbon::parse($date1)->subDay();
            $date2 = Carbon::parse($date2)->addDay();
    
            $query = Bill::join('agents', 'bills.agentmail', '=', 'agents.email')
                ->join('locations', 'agents.centre', '=', 'locations.center')
                ->select('bills.*', 'locations.center as centre_name')
                ->where('bills.delete_status', false)
                ->whereBetween('bills.created_at', [$date1, $date2])
                ->where('agents.location_id', '=', $currentUser->location_id);
    
            $billsWithinDateRange = $query->paginate(300);
            $billsCount = $billsWithinDateRange->total();
            // $amountSum = $billsWithinDateRange->sum('tarif');
            $amountSum = $query->sum('tarif');
    
            $data += [
                'bills' => $billsWithinDateRange,
                'billsCount' => $billsCount,
                'amount' => $amountSum,
                'center' => $center,
            ];
        }
    
        return view('rapport.visit_report_single_centre', $data);
    } 


    public function centre_search_for_range_for_agent(Request $request){
        $selected_agentid = $request->agentid;
        $selected_date = $request->date1;
    
        $currentUser = $request->user();
        $location = Location::find($currentUser->location_id);
        $agents = Agent::where('location_id', $currentUser->location_id)->get();
    
        if (!$location) {
            abort(404, 'Location not found for the current user');
        }
    
        $center = $location->center;
    
        $data = [
            'cuser' => $currentUser,
            'ptitle' => "Visites pour $center centre",
            'agents' => $agents,
        ];
    
        // Define the date range
        if ($selected_date) {
            // Parse dates from request, ensuring they're valid
            $startDate = Carbon::parse($selected_date)->startOfDay();
            $endDate = Carbon::parse($selected_date)->endOfDay();
            $date = $selected_date;
        } else {
            // Default to today if no dates are provided
            $startDate = Carbon::today();
            $endDate = Carbon::tomorrow()->subSecond();
            $date = Carbon::now()->format('d-m-Y');
        }
    
        if (empty($selected_agentid)) {
            $data += [
                'sentBillsCount' => 0,
                'receivedBillsCount' => 0,
                'totalBillsCount' => 0,
                'amount' => 0,
                'bills' => [],
                'billsCount' => 0,
            ];
        } else {
            $the_agent = Agent::find($selected_agentid);
    
            // Query for the bills handled by the selected agent
            $query = Bill::join('agents', 'bills.agentmail', '=', 'agents.email')
                ->join('locations', 'agents.centre', '=', 'locations.center')
                ->select('bills.*', 'locations.center as centre_name')
                ->where('bills.delete_status', false)
                ->where('bills.agent_id', $the_agent->id)
                ->where('agents.location_id', $currentUser->location_id)
                ->whereBetween('bills.created_at', [$startDate, $endDate]);
    
            $billsWithinDateRange = $query->paginate(200);
            $billsCount = $billsWithinDateRange->total();
            // $amountSum = $query->sum('tarif');
    
            // Count of sent bills (bills transferred away from the selected agent)
            $sentBillsCount = TransferedBill::where('sfrom_id', $the_agent->id)
                ->where('status', true) // Only consider active transfers
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count();
    
            // Count of received bills (bills transferred to the selected agent)
            $receivedBillsCount = TransferedBill::where('ato_id', $the_agent->id)
                ->where('status', true) // Only consider active transfers
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count();
    
            // Calculate total bills count considering the transfers
            $totalBillsCount = $receivedBillsCount + $billsCount - $sentBillsCount;
            $amountSum = $totalBillsCount * 2500;
    
            $data += [
                'sentBillsCount' => $sentBillsCount,
                'receivedBillsCount' => $receivedBillsCount,
                'totalBillsCount' => $totalBillsCount,
                'bills' => $billsWithinDateRange,
                'billsCount' => $billsCount,
                'amount' => $amountSum,
                'center' => $center,
                'agent' => $the_agent->fname,
                'agentid' => $the_agent->id,
                'date' => $date,
            ];
        }

        return view('rapport.visit_report_single_centre_agent', $data);
    }  
    
    public function centre_search_for_range_for_agent_print_pdf(Request $request){

        $selected_agentid = $request->agentid;
        $selected_date = $request->date;
    
        $currentUser = $request->user();
        $location = Location::find($currentUser->location_id);
    
        if (!$location) {
            return abort(404, 'Location not found for the current user');
        }
    
        // Define date range based on the selected date or default to today
        $startDate = $selected_date ? Carbon::parse($selected_date)->startOfDay() : Carbon::today();
        $endDate = $selected_date ? Carbon::parse($selected_date)->endOfDay() : Carbon::tomorrow()->subSecond();
        $date = $selected_date ?: Carbon::now()->format('d-m-Y');
    
        if (empty($selected_agentid)) {
            return back()->with('error', 'No agent selected.');
        }
    
        $the_agent = Agent::find($selected_agentid);
        if (!$the_agent) {
            return abort(404, 'Agent not found');
        }
    
        // Get the count of bills handled by the selected agent
        $billsCount = Bill::where('agent_id', $the_agent->id)
            ->where('delete_status', false)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
    
        // Count of sent and received bills
        $sentBillsCount = TransferedBill::where('sfrom_id', $the_agent->id)
            ->where('status', true)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
    
        $receivedBillsCount = TransferedBill::where('ato_id', $the_agent->id)
            ->where('status', true)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
    
        // Calculate the total bills count considering the transfers
        $totalBillsCount = $receivedBillsCount + $billsCount - $sentBillsCount;
        $amountSum = $totalBillsCount * 2500;
    
        // Prepare data array to pass to the PDF
        $data = [
            'sentBillsCount' => $sentBillsCount,
            'receivedBillsCount' => $receivedBillsCount,
            'totalBillsCount' => $totalBillsCount,
            'billsCount' => $billsCount,
            'amount' => $amountSum,
            'center' => $location->center,
            'agent' => $the_agent->fname,
            'date' => $date,
        ];

        return $this->generatePDF($data);
    }
    
    private function generatePDF($data){

        $pdfOptions = new Options();
        $pdfOptions->set('isRemoteEnabled', true);

        $pdf = new Dompdf($pdfOptions);
        $view = view('rapport.centre_search_for_range_for_agent_print_pdf', $data);
    
        $pdf->loadHtml($view->render());
        // $pdf->setPaper('A4', 'portrait');
        $pdf->setPaper([0, 0, 380, 350], 'portrait');
        $pdf->render();
    
        $fileName = 'rapport_fermeture_caisse' . Carbon::now()->format('Ymd_His') . '.pdf';
                return response($pdf->output(), 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="' . $fileName . '"',
                ]);
    }

    public function centre_search_for_range_for_agent_export_excel(Request $request){
        $selected_agentid = $request->agentid;
        $selected_date = $request->date;
    
        $currentUser = $request->user();
        $location = Location::find($currentUser->location_id);
        $the_agent = Agent::find($selected_agentid);
    
        if (!$location) {
            abort(404, 'Location not found for the current user');
        }
    
        if (!$the_agent) {
            abort(404, 'Agent not found');
        }
    
        // Define the date range
        if ($selected_date) {
            // Use the provided date
            $startDate = Carbon::parse($selected_date)->startOfDay();
            $endDate = Carbon::parse($selected_date)->endOfDay();
            $formattedDate = Carbon::parse($selected_date)->format('dmY'); // Format date for file name
        } else {
            // Default to today
            $startDate = Carbon::today()->startOfDay();
            $endDate = Carbon::today()->endOfDay();
            $formattedDate = Carbon::today()->format('dmY'); // Format date for file name
        }
    
        // Retrieve the agent's first name
        $agentFirstName = $the_agent->fname;

        $fileName = 'rapport_fermeture_caisse_excel_' . $agentFirstName . '_' . $formattedDate . '_' . Carbon::now()->format('H_i_s') . '.csv';
        $headers = [
            'Immatriculation',
            'Agent',
            'Tarif',
            'Centre',
            'Date',
        ];
    
        $stream = fopen('php://temp', 'r+');
    
        // Write the CSV headers
        fputcsv($stream, $headers, ';'); 
    
        $center = $location->center;
    
        $billsWithinDateRange = Bill::join('agents', 'bills.agentmail', '=', 'agents.email')
            ->join('locations', 'agents.centre', '=', 'locations.center')
            ->select('bills.*', 'locations.center as centre_name')
            ->where('bills.delete_status', false)
            ->where('bills.agentmail', $the_agent->email)
            ->where('agents.location_id', $currentUser->location_id)
            ->whereBetween('bills.created_at', [$startDate, $endDate])
            ->get();
    
        foreach ($billsWithinDateRange as $bill) {
            fputcsv($stream, [
                $bill->car_no,
                $bill->agentmail,
                $bill->tarif,
                $bill->centre_name,  
                $bill->created_at->setTimezone('Europe/Paris')->format('d-m-Y H:i:s')
            ], ';');
        }
    
        rewind($stream);
        $content = stream_get_contents($stream);
        fclose($stream);
    
            return response($content, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"$fileName\"",
            ]);
    }
    
    
    public function centre_search_for_range_for_agent_excel(Request $request){
        $date = Carbon::now();
        $selected_agentid = 25;
        // $selected_agentid = $request->agentid;
        
        $currentUser = $request->user();
        $location = Location::find($currentUser->location_id);
        $agents = Agent::where('location_id', $currentUser->location_id)->get();
        $the_agent = Agent::find($selected_agentid);
    
        $fileName = 'bills_report_' . Carbon::now()->format('Ymd_His') . '.csv';
        $headers = [
            'id',
            'Agent',
            'car_no',
            'Heure',
            'created_at',
        ];
    
        $stream = fopen('php://temp', 'r+');
    
        // Write the CSV headers
        fputcsv($stream, $headers, ';');  // Use ';' as a delimiter
    
        if (!$location) {
            abort(404, 'Location not found for the current user');
        }
    
        $center = $location->center;
        $todayStart = Carbon::today();
        $todayEnd = Carbon::tomorrow();
    
        $billsWithinDateRange = Bill::join('agents', 'bills.agentmail', '=', 'agents.email')
            ->join('locations', 'agents.centre', '=', 'locations.center')
            ->select('bills.*', 'locations.center as centre_name')
            ->where('bills.delete_status', false)
            ->where('bills.agentmail', $the_agent->email)
            ->where('agents.location_id', $currentUser->location_id)
            ->whereBetween('bills.created_at', [$todayStart, $todayEnd])->get();
    
        foreach ($billsWithinDateRange as $bill) {
            fputcsv($stream, [
                $bill->id,
                $bill->agentmail,
                $bill->car_no,
                $bill->created_at->setTimezone('Europe/Paris')->format('H:i:s'), // Adjust the timezone
                $bill->created_at->setTimezone('Europe/Paris')->format('d-m-Y H:i:s') // Adjust the timezone
            ], ';');  // Use ';' as a delimiter
        }            
            
        rewind($stream);
        $content = stream_get_contents($stream);
        fclose($stream);
    
        return response($content, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ]);
    }
    
    

    // Exporting pdf
    public function export_centre_statistique_pdf(Request $request){

        $date1 = $request->date11;
        $date2 = $request->date22;
    
        $currentUser = $request->user();
    
        $location = Location::find($currentUser->location_id);
    
        if (!$location) {
            abort(404, 'Location not found for the current user');
        }
    
        $bills = Bill::where('location_id', $location->id)->where('delete_status', false);
    
        if ($date1 && $date2) {
            $bills->whereBetween('created_at', [$date1, Carbon::parse($date2)->addDay()]);
            $dateRange = "{$date1} au {$date2}";
        } else {
            $bills->whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', Carbon::now()->month);
            $dateRange = strtoupper(Carbon::now()->format('F'));
        }
    
        $bills = $bills->get();
    
        $totalVLCount = 0;
        $totalTPCount = 0;
        $totalPLCount = 0;
        $totalBills = $bills->count();
        foreach ($bills as $bill) {
            switch ($bill->car_type) {
                case 'VL':
                    $totalVLCount++;
                    break;
                case 'TP':
                    $totalTPCount++;
                    break;
                case 'PL':
                    $totalPLCount++;
                    break;
            }
        }
    
        $locationBillCounts[] = [
            'id' => $location->id,
            'name' => $location->center,
            'totalBillCount' => $totalBills,
            'vlCount' => $totalVLCount,
            'tpCount' => $totalTPCount,
            'plCount' => $totalPLCount,
        ];

        $centre = $location->center;

        $pdfOptions = new Options();
        $pdfOptions->set('isRemoteEnabled', true);

        $pdf = new Dompdf($pdfOptions);
    
        $date1Formatted = Carbon::parse($date1)->format('d-m-Y');
        $date2Formatted = Carbon::parse($date2)->format('d-m-Y');

        $view = view('pdf.centre_statistique_pdf', compact('locationBillCounts', 'date1Formatted', 'date2Formatted', 'centre'));
        $html = $view->render();

        // Load HTML content into Dompdf
        $pdf->loadHtml($html);

        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');

        // Render PDF (first page)
        $pdf->render();

        // Generate a unique file name for the PDF
        $fileName = 'centre_statistique' . Carbon::now()->format('Ymd_His') . '.pdf';

                return response($pdf->output(), 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="' . $fileName . '"',
                ]);

    }

    public function export_redevance_centre_pdf(Request $request){

        $date1 = $request->date11;
        $date2 = $request->date22;

        // dd($date1, $date2);
    
        $currentUser = $request->user();
    
        $location = Location::find($currentUser->location_id);
    
        if (!$location) {
            abort(404, 'Location not found for the current user');
        }
    
        $bills = Bill::where('location_id', $location->id)->where('delete_status', false);
    
        if ($date1 && $date2) {
            $bills->whereBetween('created_at', [$date1, Carbon::parse($date2)->addDay()]);
            $dateRange = "{$date1} au {$date2}";
        } else {
            $bills->whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', Carbon::now()->month);
            $dateRange = strtoupper(Carbon::now()->format('F'));
        }
    
        $bills = $bills->get();
    
        $totalVLTarif = 0;
        $totalTPTarif = 0;
        $totalPLTarif = 0;
        $totalTarif = 0;
    
        foreach ($bills as $bill) {
            switch ($bill->car_type) {
                case 'VL':
                    $totalVLTarif += $bill->tarif;
                    break;
                case 'TP':
                    $totalTPTarif += $bill->tarif;
                    break;
                case 'PL':
                    $totalPLTarif += $bill->tarif;
                    break;
            }
    
            $totalTarif += $bill->tarif;
        }
    
        $locationBillTarifs = [
            'id' => $location->id,
            'name' => $location->center,
            'totalVLTarif' => $totalVLTarif,
            'totalTPTarif' => $totalTPTarif,
            'totalPLTarif' => $totalPLTarif,
            'totalTarif' => $totalTarif,
        ];

        // dd($locationBillTarifs);

        $centre = $location->center;

        $pdfOptions = new Options();
        $pdfOptions->set('isRemoteEnabled', true);

        $pdf = new Dompdf($pdfOptions);
    
        $date1Formatted = Carbon::parse($date1)->format('d-m-Y');
        $date2Formatted = Carbon::parse($date2)->format('d-m-Y');

        $view = view('pdf.centre_redevance_pdf', compact('locationBillTarifs', 'date1Formatted', 'date2Formatted', 'centre'));
        $html = $view->render();

        // Load HTML content into Dompdf
        $pdf->loadHtml($html);

        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');

        // Render PDF (first page)
        $pdf->render();

        // Generate a unique file name for the PDF
        $fileName = 'centre_statistique' . Carbon::now()->format('Ymd_His') . '.pdf';
                return response($pdf->output(), 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="' . $fileName . '"',
                ]);

    }


    public function centre_search_for_range_exporting(Request $request){

        $date1 = $request->date11;
        $date2 = $request->date22;
        // $date11 = Carbon::parse($request->date11)->subDay();
        $date22 = Carbon::parse($request->date22)->addDay();
        $center = $request->center;
    
        $currentUser = $request->user();
        $location = Location::find($currentUser->location_id);
    
        if (!$location) {
            abort(404, 'Location not found for the current user');
        }

        if($center == $location->center){
                $query = Bill::join('agents', 'bills.agentmail', '=', 'agents.email')
                                ->join('locations', 'agents.centre', '=', 'locations.center')
                                ->select('bills.*', 'locations.center as centre_name')
                                ->where('bills.delete_status', false)
                                ->where('agents.location_id', '=', $currentUser->location_id)
                                ->whereBetween('bills.created_at', [$date1, $date22]);
            
                $billsWithinDateRange = $query->get();
            
                $billCount = $billsWithinDateRange->count();
                
                $tarifSum = $billsWithinDateRange->sum('tarif');
            
                $amount = $tarifSum;
                $centre = $location->center;
            
                $pdfOptions = new Options();
                $pdfOptions->set('isRemoteEnabled', true);
                $pdf = new Dompdf($pdfOptions);
            
                $view = view('pdf.bills_report_for_single_center', compact('billsWithinDateRange', 'billCount', 'amount', 'date1', 'date2', 'centre'));
                $html = $view->render();
            
                $pdf->loadHtml($html);
            
                $pdf->setPaper('A4', 'portrait');
            
                $pdf->render();
            
                $fileName = 'bills_report_for_single_center' . Carbon::now()->format('Ymd_His') . '.pdf';
            
                return response($pdf->output(), 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="' . $fileName . '"',
                ]);
        }else{
            return back()->with("error", "Printing Erreur veuillez contacter le fournisseur");
        }
    }

    public function centre_search_for_range_exporting_excel(Request $request)
    {
        $date1 = $request->date11;
        $date2 = $request->date22;
        $date22 = Carbon::parse($date2)->addDay();
        $center = $request->center;
    
        $currentUser = $request->user();
        $location = Location::find($currentUser->location_id);
    
        if (!$location) {
            abort(404, 'Location not found for the current user');
        }
    
        if ($center == $location->center) {
            $query = Bill::join('agents', 'bills.agentmail', '=', 'agents.email')
                ->join('locations', 'agents.centre', '=', 'locations.center')
                ->select('bills.*', 'locations.center as centre_name')
                ->where('bills.delete_status', false)
                ->where('agents.location_id', '=', $currentUser->location_id)
                ->whereBetween('bills.created_at', [$date1, $date22]);
    
            $billsWithinDateRange = $query->get();
    
            // Calculate the necessary statistics
            $billCount = $billsWithinDateRange->count();
            $tarifSum = $billsWithinDateRange->sum('tarif');
            $centre = $location->center;  // The center is fetched from the location model
    
            // Generate CSV content
            $fileName = 'advance_bills_report_' . Carbon::now()->format('Ymd_His') . '.csv';
            $headers = [
                'Ticket No',
                'Vehicule',
                'Region/Centre',
                'Tarif',
                'Agent',
                'Date',
            ];
    
            $stream = fopen('php://temp', 'r+');

            // Write the headers
            fputcsv($stream, $headers, ';');  // Use ';' as delimiter
    
            // Write the data rows
            foreach ($billsWithinDateRange as $bill) {
                fputcsv($stream, [
                    $bill->id,
                    $bill->car_no,
                    $bill->centre_name,
                    $bill->tarif,
                    $bill->agentmail,
                    $bill->created_at->setTimezone('Europe/Paris')->format('d-m-Y H:i:s'), // Adjust timezone
                ], ';');
            }
    
            // Add a summary section at the end
            fputcsv($stream, [], ';');  // Empty line for spacing
            fputcsv($stream, ['Nombre de tickets:', $billCount], ';');
            fputcsv($stream, ['Montant (XOF):', $tarifSum], ';');
            fputcsv($stream, ['Centre:', $centre], ';');
    
            rewind($stream);
            $csvContent = stream_get_contents($stream);
            fclose($stream);
    
            // Provide CSV as a direct download
            return response($csvContent, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"$fileName\"",
            ]);
        } else {
            return back()->with("error", "Printing Error. Please contact the provider.");
        }
    } 

}
