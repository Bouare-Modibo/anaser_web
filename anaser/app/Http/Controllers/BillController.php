<?php

namespace App\Http\Controllers;
use Session;
use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\Agent;
use App\Models\DeletedBill;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Hash;

class BillController extends Controller{
    
    public function bill_index(Request $request){
      // $bill = Bill::latest()->get();
      $bill = Bill::join('agents', 'bills.agentmail', '=', 'agents.email')
                  ->join('locations', 'agents.centre', '=', 'locations.center')
                  ->select('bills.*', 'locations.center as centre')
                  ->where('bills.delete_status', false)
                  ->latest()
                  ->get();

        return response()->json([
                'bills'=> $bill,
                'status'=> 200,
        ], 200);
    }
    

    public function mytickets(Request $request){
        
        $cuser = $request->currentuser;
    
        $bills = Bill::join('locations', 'bills.location_id', '=', 'locations.id')
            ->select('bills.*', 'locations.center as centre')
            ->where('bills.agentmail', $cuser)
            ->where('bills.delete_status', false)
            ->latest()
            ->take(50)
            ->get();
    
        return response()->json([
            'bills' => $bills,
            'status' => 200,
        ], 200);
    }

    public function myticketstocancel(Request $request){
    
        $cuser = $request->currentuser;
    
        $bills = Bill::join('locations', 'bills.location_id', '=', 'locations.id')
            ->select('bills.*', 'locations.center as centre')
            ->where('bills.agentmail', $cuser)
            ->where('bills.delete_status', false)
            ->whereDate('bills.created_at', now()->toDateString())
            ->latest()
            ->take(50)
            ->get();
    
        return response()->json([
            'bills' => $bills,
            'status' => 200,
        ], 200);
    }
    

    public function storeticket(Request $request){



        $request->validate([
            'car' => 'required|string',
            'agentmail' => 'required|email',
            'tarif' => 'required|numeric',
            'vtype' => 'required|string',
        ]);

		$cleaned_carno = preg_replace('/[^a-zA-Z0-9]/', '', $request->car);
		$carNumber = strtoupper($cleaned_carno);

		if (empty($carNumber)) {
    		return response()->json(['status' => '400', 'message' => 'Car number is required'], 400);
		}
    
        try {
            DB::beginTransaction();
    
            $agent = Agent::where('email', $request->agentmail)->first();
    
            if (!$agent) {
                return response()->json(['status' => '404', 'message' => 'Agent not found'], 404);
            }
    
            $location_id = $agent->location_id;
            $existingBill = Bill::where('car_no', $carNumber)->where('created_at', '>=', now()->subDays(15))->first();
    
            if ($existingBill) {
                return response()->json(['status' => '409', 'message' => 'Ticket already exists'], 409);
            }
    
            $currentDateTime = now()->format('YmdHis');
            $uniqueComponent = Bill::max('id') + 1;
            $no = $currentDateTime . str_pad($uniqueComponent, 8, '0', STR_PAD_LEFT);
    
            $car = Bill::create([
                'car_no' => $carNumber,
                'agent_id' => $agent->id,
                'agentmail' => $request->agentmail,
                'tarif' => $request->tarif,
                'car_type' => $request->vtype,
                'location_id' => $location_id,
                'delete_status' => false,
                'no' => $no,
            ]);
            DB::commit();
    
            return response()->json([
                'status' => '200', 
                'message' => 'Ticket added',
                'car' => $car
            ], 200);
    
        } catch (QueryException $e) {
            DB::rollBack();
            return response()->json(['status' => '500', 'message' => 'Ticket not added' . $e->getMessage()], 500);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => '500', 'message' => 'Failed to perform the operation'], 500);
        }
    }


    public function updateticket(Request $request, $id){
        try {
            if (empty($request->car)) {
                return response()->json(['status' => '400', 'message' => 'Car number cannot be empty'], 400);
            }

            $cleaned_carno = str_replace([' ', '-', '_'], '', $request->car);
            $carNumber = strtoupper($cleaned_carno);

            $ticket = Bill::findOrFail($id);
    
            // Check if the car number already exists within the last 15 days
            $existingBill = Bill::where('car_no', $carNumber)
                ->where('created_at', '>=', now()->subDays(15))
                ->where('id', '!=', $id) // Exclude the current ticket being updated
                ->first();
    
            if ($existingBill) {
                return response()->json(['status' => '409', 'message' => 'This car number already exists in the last 15 days'], 409);
            }

            $ticket->update([
                'car_no' => $carNumber,
            ]);
    
            return response()->json(['status' => '200', 'message' => 'Car number updated'], 200);
    
        } catch (ModelNotFoundException $e) {
            return response()->json(['status' => '404', 'message' => 'Ticket not found'], 404);
        } catch (QueryException $e) {
            return response()->json(['status' => '500', 'message' => 'Failed to update the car number'], 500);
        } catch (\Exception $e) {
            return response()->json(['status' => '500', 'message' => 'An error occurred'], 500);
        }
    }

    
    public function updateCanceledTicket(Request $request, $id) {
        try {
            
            if (empty($id)) {
                return response()->json(['status' => '400', 'message' => 'Ticket id cannot be empty'], 400);
            }
    
            $agent = Agent::where('email', $request->agentmail)->first();
    
            if (!$agent) {
                return response()->json(['status' => '404', 'message' => 'Agent not found'], 404);
            }
    
            $location_id = $agent->location_id;
    
            $ticket = Bill::findOrFail($id);
    
            $ticket->update([
                'delete_status' => false,
                'agent_id' => $agent->id,
                'agentmail' => $request->agentmail,
                'location_id' => $location_id,
            ]);

            $ticket->created_at = now();
            $ticket->touch();
    
            DB::beginTransaction();
    
            try {
                DeletedBill::where('bill_id', $id)->delete();
                DB::commit();
            } catch (QueryException $e) {
                DB::rollBack();
                return response()->json(['status' => '500', 'message' => 'Ticket not deleted. Error: ' . $e->getMessage()], 500);
            }
    
            return response()->json(['status' => '200', 'message' => 'Ticket updated'], 200);
    
        } catch (ModelNotFoundException $e) {
            return response()->json(['status' => '404', 'message' => 'Ticket not found'], 404);
        } catch (Exception $e) {
            return response()->json(['status' => '500', 'message' => 'Internal server error: ' . $e->getMessage()], 500);
        }
    }

    public function verifylogin(Request $request) {
        $email = $request->email;
        $pass = $request->pass;
        
        $agent = Agent::where('email', $email)->first();

        $count = 0;
        if ($agent && Hash::check($pass, $agent->passcode)) {
            $count = 1; 
        }
        return $count;
    }
    
    public function getAgentLastRecord(Request $request) {
        $cuser = $request->currentuser;
    
        $lastBill = Bill::join('agents', 'bills.agentmail', '=', 'agents.email')
            ->join('locations', 'agents.centre', '=', 'locations.center')
            ->select('bills.*', 'locations.center as centre')
            ->where('bills.delete_status', false)
            ->where('agents.email', $cuser) // Filter by current user's email
            ->latest('bills.created_at') // Order by bill creation date in descending order
            ->first(); // Get only the first (latest) record
    
        return response()->json([
            'lastBill' => $lastBill,
            'status' => 200,
        ], 200);
    }

    public function getCloseData(Request $request) {
        $cuser = $request->currentuser;
    
        $today = now()->format('Y-m-d');
        $today2 = now()->format('d-m-Y');
        
        $userBillCount = Bill::join('agents', 'bills.agentmail', '=', 'agents.email')
            ->where('agents.email', $cuser)
            ->where('bills.delete_status', false)
            ->whereDate('bills.created_at', $today)
            ->count(); // Count the number of bills for today by the current user
    
        $userTotalTariff = Bill::join('agents', 'bills.agentmail', '=', 'agents.email')
            ->where('agents.email', $cuser)
            ->where('bills.delete_status', false)
            ->whereDate('bills.created_at', $today)
            ->sum('bills.tarif'); // Calculate the sum of tariffs for today by the current user
        
        return response()->json([
            'userBillCount' => $userBillCount,
            'userTotalTariff' => $userTotalTariff,
            'date' => $today2,
            'userself' => $cuser,
            'status' => 200,
        ], 200);
    }   
}
