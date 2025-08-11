<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Session;
use App\Models\Bill;
// use App\Models\DeletedBill;
// use App\Models\User;
// use App\Models\Location;
use App\Models\TransferedBill;
use App\Models\TransferedTemp;
use Dompdf\Dompdf;
use App\Models\Agent;
use Carbon\Carbon;
use App\Http\Controllers\Options;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TransferedBillController extends Controller{

    public function transfering_tickets(Request $request){
        $search_value = $request->search_value;
        // Define today's date range
        $startOfDay = Carbon::today()->startOfDay();
        $endOfDay = Carbon::today()->endOfDay();
    
        $query = Bill::join('agents', 'bills.agentmail', '=', 'agents.email')
            ->join('locations', 'agents.centre', '=', 'locations.center')
            ->select('bills.*', 'locations.center as centre_name', 'agents.email as agent')
            ->where('bills.delete_status', false)
            // Filter for today's bills
            ->whereBetween('bills.created_at', [$startOfDay, $endOfDay])
            ->latest();
    
        $currentUser = $request->user();
    
        if ($currentUser->role_id == 2) {
            $centre_agents = Agent::where('location_id', $currentUser->location_id)->get();
    
            $query->where('locations.id', '=', $currentUser->location_id);
    
            if ($search_value) {
                $query->where('bills.id', '=', $search_value);
            }
        } else {
            return back()->with("error", "Vous n'avez pas la permission");
        }
    
        $allBillsWithCentre = $query->paginate(5);
    
        $data = [
            'cuser' => $currentUser,
            'ptitle' => "Transfert de tickets",
            'bills' => $allBillsWithCentre,
            'centre_agents' => $centre_agents,
        ];
    
        return view('transfere_tickets.all_visit', $data);
    }
    


    public function transfered_tickets_list(Request $request){
        $currentUser = $request->user();
    
        $tickets = DB::table('transfered_temps')
                    ->join('bills', 'transfered_temps.bill_id', '=', 'bills.id')
                    ->where('bills.location_id', $currentUser->location_id)
                    ->select('bills.car_no', 'bills.car_type', 'bills.tarif', 'bills.agentmail as agent', 'bills.id', 'transfered_temps.created_at')
                    ->where('bills.delete_status', '=', false)
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);
    
        $data = [
            'tickets'=> $tickets,
            'ptitle' => "Les tickets transferés",
            'cuser' => $currentUser,
        ];
    
        return view('transfere_tickets.all_transfered', $data);
    }


    public function open_transfered_tickets(Request $request){
        $bill_id = $request->id;
        $currentUser = $request->user();
    
        $tickets = DB::table('transfered_bills')
                    ->join('bills', 'transfered_bills.bill_id', '=', 'bills.id')
                    ->join('agents', 'transfered_bills.sfrom_id', '=', 'agents.id')
                    ->join('users', 'transfered_bills.user_id', '=', 'users.id')
                    ->join('locations', 'agents.centre', '=', 'locations.center')
                    ->select('bills.car_no', 'bills.car_type', 'bills.id as bid', 'transfered_bills.assignedto', 'locations.center as centre_name',
                        'transfered_bills.created_at as date', 'agents.fname as from_agent', 'users.name as confirmedby')
                    ->where('bills.location_id', $currentUser->location_id)
                    ->where('transfered_bills.bill_id', '=', $bill_id)
                    ->where('bills.delete_status', '=', false)
                    ->orderBy('transfered_bills.created_at', 'desc')
                    ->get();
    
        // print_r($tickets);
        return response()->json($tickets);
    }
    
    
    public function transfering_selected_tickets(Request $request){
        $selectedIdsString = $request->input('selectedtickIds');
        $agentselected = $request->input('theagent');
        $currentUser = $request->user();
    
        if (empty($agentselected) || empty($selectedIdsString)) {
            return back()->with("error", "Veuillez sélectionner un agent et au moins un ticket avant de procéder au transfert.");
        }
    
        try {
            $selectedIds = explode(',', $selectedIdsString);
    
            foreach ($selectedIds as $bill_id) {
                DB::transaction(function () use ($bill_id, $currentUser, $agentselected) {
                    // Get the current agent handling the bill
                    $currentBillData = Bill::where('id', $bill_id)->value('agent_id');
                    $agentData = Agent::select('fname', 'email')->where('id', $agentselected)->first();
    
                    if (!$currentBillData || !$agentData) {
                        throw new \Exception("Données introuvables pour le transfert.");
                    }
    
                    // Check if the selected agent is the same as the agent who created the ticket
                    if ($currentBillData == $agentselected) {
                        throw new \Exception("Vous ne pouvez pas transférer le ticket à l'agent qui l'a ajouté.");
                    }
    
                    // Find the current active transfer for the bill and mark it as inactive
                    $activeTransfer = TransferedBill::where('bill_id', $bill_id)
                        ->where('status', true)
                        ->first();
                    
                    if ($activeTransfer) {
                        $activeTransfer->update(['status' => false]);
                    }
    
                    // Create a new transfer entry with status set to true
                    $transferdata = [
                        'bill_id' => $bill_id,
                        'user_id' => $currentUser->id,
                        'sfrom_id' => $activeTransfer ? $activeTransfer->sfrom_id : $currentBillData, // Maintain the original agent
                        'ato_id' => $agentselected,
                        'submittedfrom' => $activeTransfer ? $activeTransfer->submittedfrom : $currentBillData,
                        'assignedto' => $agentData->fname,
                        'status' => true,  // Mark this transfer as active
                    ];
    
                    TransferedBill::create($transferdata);
    
                    // Update the bill with the new agent's email and mark transfer status
                    Bill::where('id', $bill_id)->update([
                        'trans_status' => true,
                        'agentmail' => $agentData->email  // Update only the email of the new agent
                    ]);
    
                    // Handle the TransferedTemp table logic
                    if (TransferedTemp::where('bill_id', $bill_id)->exists()) {
                        TransferedTemp::where('bill_id', $bill_id)->update(['created_at' => now()]);
                    } else {
                        TransferedTemp::create([
                            'bill_id' => $bill_id,
                            'user_id' => $currentUser->id,
                        ]);
                    }
                });
            }
    
            return redirect()->back()->with("message", "Transfert réussi!");
        } catch (\Exception $e) {
            return redirect()->back()->with("error", "Une erreur s'est produite lors du transfert : " . $e->getMessage());
        }
    }
    
}
