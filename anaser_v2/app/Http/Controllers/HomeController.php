<?php

namespace App\Http\Controllers;
use Session;
use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\DeletedBill;
use App\Models\User;
use App\Models\Location;
use Dompdf\Dompdf;
use App\Models\Agent;
use Carbon\Carbon;
use App\Http\Controllers\Options;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PDF;
use Illuminate\Support\Facades\App;

class HomeController extends Controller{

    public function __construct(){
        $this->middleware(['auth']);
    }

    public function ticket_number(){

        $number = "0000";
        $patients = Bill::All();
        if(!$patients->count()){
          $number = $number . "1";
          return $number;
        }else{
          $last_p = Bill::get()->last();
          $current_id = $last_p["id"] + 1;
          $number = $number . $current_id;
          return $number;
        }
    }
    
    public function index(Request $request){
        
        $currentDate = Carbon::today()->toDateString();
    
        $data = [
            'cuser'=> $request->user(), // Assuming you get the logged-in user here
            'ptitle'=> "",
            'tadmin'=> User::count(),
            'tagent'=> Agent::count(),
            'tbill'=> Bill::where('delete_status', false)->count(), // Count only where delete_status is false
            'tcentre'=> Location::count(),
            'dailybill'=> Bill::whereDate('created_at', $currentDate)->where('delete_status', false)->count(), // Count only where delete_status is false
        ];
    
        return view('index', $data);
    }
    

    public function all_centers(Request $request){
      $data = [
          'cuser'=> $request->user(), // 1,
          'centers'=> Location::paginate(10),
          'ptitle'=> "Nos Centres",
        ];

      return view('pages.all_centers', $data);
    }

    public function all_records(Request $request){

        $search_value = $request->search_value;

        $query = Bill::join('agents', 'bills.agentmail', '=', 'agents.email')
            ->join('locations', 'agents.centre', '=', 'locations.center')
            ->select('bills.*', 'locations.center as centre_name', 'agents.email as agent')
            ->where('bills.delete_status', false)
            ->latest();

        $currentUser = $request->user();

        if ($currentUser->role_id == 11 || $currentUser->role_id == 33) {
            if ($search_value) {
                $query->where('bills.car_no', 'LIKE', '%' . $search_value . '%');
            }
        } else {
            $query->where('locations.id', '=', $currentUser->location_id);
            if ($search_value) {
                $query->where('bills.car_no', 'LIKE', '%' . $search_value . '%');
            }
        }


    
        $allBillsWithCentre = $query->paginate(15);

        // dd($allBillsWithCentre);
    
        $data = [
            'cuser' => $currentUser,
            'ptitle' => "Toutes les visites",
            'bills' => $allBillsWithCentre,
        ];
    
        return view('pages.all_visit', $data);
    }


    public function search_for_range(Request $request){
        $date1 = $request->date1;
        $date2 = $request->date2;
        $center_id = $request->center;
        $center = "Tous les centres";
    
        $data = [
            'cuser' => $request->user(),
            'ptitle' => "Visites",
            'date1' => $date1,
            'date2' => $date2,
        ];
    
        if (empty($date1) || empty($date2)) {
            $data += [
                'bills' => [],
                'billsCount' => 0,
                'amout' => 0,
            ];
        } else {
            // $date1 = Carbon::parse($date1)->subDay(); // Remove a day from date1
            $date2 = Carbon::parse($date2)->addDay(); // Add a day to date2
            // dd($date1, $date2);

            $query = Bill::join('agents', 'bills.agentmail', '=', 'agents.email')
                ->join('locations', 'agents.centre', '=', 'locations.center')
                ->select('bills.*', 'locations.center as centre_name')
                ->where('bills.delete_status', false)
                ->whereBetween('bills.created_at', [$date1, $date2]);
    
            if (!empty($center_id)) {
                $query->where('agents.location_id', '=', $center_id);
                $location = Location::find($center_id);
                $center = $location->center;
            }

            $billsWithinDateRange = $query->paginate(300);
            $billsCount = $billsWithinDateRange->total();
            // $amountSum = $billsWithinDateRange->sum('tarif');
            $tarifSum = $query->sum('tarif');
    
            // $billsWithinDateRange = $query->get();
            // $billsCount = $billsWithinDateRange->count();
            // $tarifSum = 0;

            // foreach ($billsWithinDateRange as $bill) {
            //     // Assuming 'tarif' is a property of the Bill object
            //     $tarifSum += $bill->tarif;
            // }
            // dd($tarifSum);
    
            $data += [
                'bills' => $billsWithinDateRange,
                'billsCount' => $billsCount,
                'amout' => $tarifSum,
                'center' => $center,
                'center_id' => $center_id,
            ];
        }
    
        return view('rapport.all_visit_report', $data);
    }

   
    public function export_for_range_csv2(Request $request){

        $billsWithinDateRange = Bill::all();
    
        $fileName = 'bills_report_' . Carbon::now()->format('Ymd_His') . '.csv';
    
        $headers = [
            'id',
            'no',
            'car_no',
            'tarif',
            'region',
            'centre', // Include missing properties in the headers
            'delete_status',
            'payment_method',
            'created_at',
            'updated_at',
            'agent_id',
            'agentmail',
            'car_type',
            'location_id',
            'trans_status',
        ];
    
        $stream = fopen('php://temp', 'r+');
    
        fputcsv($stream, $headers);
    
        foreach ($billsWithinDateRange as $bill) {
            $data = [
                'A23/' . $bill->id,
                $bill->no,
                $bill->car_no,
                $bill->tarif,
                $bill->region,
                $bill->centre,
                $bill->delete_status,
                $bill->payment_method,
                $bill->created_at,
                $bill->updated_at,
                $bill->agent_id,
                $bill->agentmail,
                $bill->car_type,
                $bill->location_id,
                $bill->trans_status,
            ];
    
            fputcsv($stream, $data);
        }
    
        rewind($stream);
        Storage::disk('public')->put($fileName, $stream);
    
        fclose($stream);
    
        $downloadLink = asset('storage/app/public/' . $fileName);
    
        return redirect($downloadLink);
    }
    

    public function export_for_range_pdf(Request $request){

        $date1 = $request->date11;
        $date2 = $request->date22;
        // $date11 = Carbon::parse($request->date11)->subDay();
        $date33 = Carbon::parse($request->date2)->addDay();
        $center = $request->center_id;

        $query = Bill::join('agents', 'bills.agentmail', '=', 'agents.email')
            ->join('locations', 'agents.centre', '=', 'locations.center')
            ->select('bills.*', 'locations.center as centre_name')
            ->where('bills.delete_status', false)
            ->whereBetween('bills.created_at', [$date1, $date33]);
            
        if (!empty($center)) {
            $query->where('agents.location_id', '=', $center);
        }
        
        

        $billsWithinDateRange = $query->get();        
        
        
        $billCount = $billsWithinDateRange->count(); 
        
        $amount = 0;
        
        foreach ($billsWithinDateRange as $bill) {
            // Assuming 'tarif' is a property of the Bill object
            $amount += $bill->tarif;
        }
        
        // Somewhere in your code
        $pdfOptions = new Options();
        $pdfOptions->set('isRemoteEnabled', true);

        // To retrieve the options
        // $options = $pdfOptions->getOptions();

        $pdf = new Dompdf($pdfOptions);

        // Load the HTML view for the PDF content
        $view = view('pdf.bills_report', compact('billsWithinDateRange', 'billCount', 'amount', 'date1', 'date2'));
        $html = $view->render();

        // Load HTML content into Dompdf
        $pdf->loadHtml($html);

        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');

        // Render PDF (first page)
        $pdf->render();

        // Generate a unique file name for the PDF
        $fileName = 'bills_report_' . Carbon::now()->format('Ymd_His') . '.pdf';

                return response($pdf->output(), 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="' . $fileName . '"',
                ]);
    }

    public function export_for_range_excel(Request $request){

        $date1 = $request->date11;
        $date2 = $request->date22;
        $dateRange = Carbon::parse($date1)->format('d-m-Y') . " au " . Carbon::parse($date2)->format('d-m-Y');

        $date33 = Carbon::parse($request->date2)->addDay();
        $center = $request->center_id;

        $query = Bill::join('agents', 'bills.agentmail', '=', 'agents.email')
            ->join('locations', 'agents.centre', '=', 'locations.center')
            ->select('bills.*', 'locations.center as centre_name')
            ->where('bills.delete_status', false)
            ->whereBetween('bills.created_at', [$date1, $date33]);
            
        if (!empty($center)) {
            $query->where('agents.location_id', '=', $center);
        }
        
        

        $billsWithinDateRange = $query->get();        
        
        
        $billCount = $billsWithinDateRange->count(); 
        
        $amount = 0;
        
        foreach ($billsWithinDateRange as $bill) {
            $amount += $bill->tarif;
        }
        
        // Generate CSV content
        $fileName = 'general_advance_bills_report_' . Carbon::now()->format('Ymd_His') . '.csv';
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
        fputcsv($stream, ['Date:', $dateRange], ';');
        fputcsv($stream, ['Nombre de tickets:', $billCount], ';');
        fputcsv($stream, ['Montant (XOF):', $amount], ';');
        

        rewind($stream);
        $csvContent = stream_get_contents($stream);
        fclose($stream);

        // Provide CSV as a direct download
        return response($csvContent, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ]);

    }
    

    public function all_agents(Request $request){
       
      $search_value = $request->search_value;
  
      $query = Agent::query();
  
      if ($search_value) {
          $query->where('fname', 'LIKE', '%' . $search_value . '%');
      }
  
      $allagents = $query->paginate(10);
  
      $data = [
          'cuser' => $request->user(),
          'ptitle' => "Nos Agents",
          'agents' => $allagents,
      ];
  
      return view('pages.all_agents', $data);
    }    

    public function update_bill(Request $request){

      $cleaned_carno = preg_replace('/[^a-zA-Z0-9]/', '', $request->car_no);
      $carNumber = strtoupper($cleaned_carno); 

      
      if (empty($carNumber)) {
            return back()->with("error", "Car number cannot be empty");
      }

      $bill_id = $request->carid;
      $bill = DB::table('bills')
                ->where('id', $bill_id)
                ->update([
                  'car_no' => $carNumber,
                ]);

      if ($bill) { 
        return back()->with("message", "Visite été modifié avec succès");
      } else {
        return back()->with("error", "Erreur veuillez contacter le fournisseur");
      }
    }


    public function create_bill(Request $request){
    	dd("Call the provider");
        $no = $this->ticket_number();
        $car_no = $request->car_no;
        $tarif = $request->tarif;
		
        $car = Bill::create([
                    'car_no' => $car_no,
                    'tarif' => $tarif,
                    'no' => $no
                ]);

        if ($car) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'failed']);
        }
    }

    public function agent_centers(Request $request){
      
        $data = [
            'cuser'=> $request->user(),
            'centers' => Location::all(),
        ];
        return response()->json($data);
    }


    public function try(Request $request){

      $cuser = "admin@van";
    
      $today = now()->format('Y-m-d');
      
      $userBillCount = Bill::join('agents', 'bills.agentmail', '=', 'agents.email')
          ->where('agents.email', $cuser)
          ->whereDate('bills.created_at', $today)
          ->count(); // Count the number of bills for today by the current user
  
      $userTotalTariff = Bill::join('agents', 'bills.agentmail', '=', 'agents.email')
          ->where('agents.email', $cuser)
          ->whereDate('bills.created_at', $today)
          ->sum('bills.tarif'); // Calculate the sum of tariffs for today by the current user
      
      return response()->json([
          'userBillCount' => $userBillCount,
          'userTotalTariff' => $userTotalTariff,
          'status' => 200,
      ], 200);

    }
}
