<?php

namespace App\Http\Controllers;
use Session;
use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\Location;
use Dompdf\Dompdf;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AgentController extends Controller{
    
    public function create_agent(Request $request) {
        $fname = $request->fname;
        $username = $request->username;
        $email = $request->email;
        $centre_id = $request->centrechoix;
        $passcode = $request->passcode;
    
        // Check if the location exists before proceeding to create the agent
        $centre_info = Location::find($centre_id);
    
        if (!$centre_info) {
            return back()->with("error", "Centre not found. Please select a valid location.");
        }
    
        $verify = Agent::create([
            'fname' => $fname,
            'user_name' =>  $username,
            'email' => $email,
            'passcode' => bcrypt($passcode),
            'region' => $centre_info->city_name,
            'centre' => $centre_info->center,         
            'location_id' => $centre_info->id,
        ]);
    
        if ($verify) { 
            return back()->with("message", "Agent été créé avec succès");
        } else {
            return back()->with("error", "Erreur veuillez contacter le fournisseur");
        }
    }

    public function update_agent(Request $request) {
        
        $centre_info = Location::find($request->centrechoixedit);
    
        if (!$centre_info) {
            return back()->with("error", "Centre not found. Please select a valid location.");
        }
    
        $agent = Agent::find($request->agent_id);
    
        if (!$agent) {
            return back()->with("error", "Agent not found. Please select a valid agent to update.");
        }
    
        $updateData = [
            'fname' => $request->fname,
            'user_name' => $request->username,
            'email' => $request->email,
            'region' => $centre_info->city_name,
            'centre' => $centre_info->center,
            'location_id' => $centre_info->id,
        ];
    
        if ($agent->update($updateData)) {
            return back()->with("message", "Agent a été mis à jour avec succès");
        } else {
            return back()->with("error", "Erreur lors de la mise à jour de l'agent. Veuillez réessayer.");
        }
    }

    public function overw_code(Request $request) {
        $agent = Agent::find($request->agent_id);
    
        if (!$agent) {
            return back()->with("error", "Agent not found. Please select a valid agent to update.");
        }
    
        $updateData = [
            'passcode' => bcrypt($request->passcode),
        ];
    
        if ($agent->update($updateData)) {
            return back()->with("message", "Agent a été mis à jour avec succès");
        } else {
            return back()->with("error", "Erreur lors de la mise à jour de l'agent. Veuillez réessayer.");
        }
    }

    public function deleteanagent(Request $request){
      
        $agent_id = $request->agentidd;
        $aa = Agent::find($agent_id)->delete();
        
        if ($aa) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'failed']);
        }
    }

    public function all_users(Request $request){
       
        $search_value = $request->search_value;
    
        $query = User::query();
    
        if ($search_value) {
            $query->where('name', 'LIKE', '%' . $search_value . '%');
        }
    
        $allusers = $query->paginate(10);
    
        $data = [
            'cuser' => $request->user(),
            'ptitle' => "Nos Utilisateurs",
            'users' => $allusers,
        ];
    
        return view('admin.all_users', $data);
    }

    public function all_users_center(Request $request){
        $search_value = $request->search_value;

        $currentUser = $request->user();
        $locationId = $currentUser->location_id;
    
        $query = User::join('locations', 'users.location_id', '=', 'locations.id')
            ->where('locations.id', '=', $locationId);
    
        if ($search_value) {
            $query->where('users.name', 'LIKE', '%' . $search_value . '%');
        }
    
        $allusers = $query->paginate(10);
    
        $data = [
            'cuser' => $currentUser,
            'ptitle' => "Nos Utilisateurs",
            'users' => $allusers,
        ];
    
        return view('admin.all_users_center', $data);
    }

    public function all_agents_center(Request $request){
        $search_value = $request->search_value;

        $currentUser = $request->user();
        $locationId = $currentUser->location_id;
    
        $query = Agent::where('location_id', $locationId);
    
        if ($search_value) {
            $query->where('fname', 'LIKE', '%' . $search_value . '%');
        }
    
        $allagents = $query->paginate(10);
    
        $data = [
            'cuser' => $currentUser,
            'ptitle' => "Nos Agents",
            'agents' => $allagents,
        ];
    
        return view('agents.all_agents_center', $data);
    }    
    

    public function create_user(Request $request) {
        $fname = $request->fname;
        $username = $request->username;
        $email = $request->email;
        $centre_id = $request->centrechoix;
        $passcode = $request->passcode;
        $role_id = $request->role_id;

        $centre_info = Location::find($centre_id);
    
        if (!$centre_info) {
            return back()->with("error", "Centre not found. Please select a valid location.");
        }
    
        $verify = User::create([
            'name' => $fname,
            'email' => $email,
            'password' => bcrypt($passcode),
            'user_name' =>  $request->username,
            'region' => $centre_info->city_name,
            'centre' => $centre_info->center,         
            'location_id' => $centre_info->id,
            'role_id' => $role_id,
        ]);
    
        if ($verify) { 
            return back()->with("message", "Admin été créé avec succès");
        } else {
            return back()->with("error", "Erreur veuillez contacter le fournisseur");
        }
    }

    public function update_user(Request $request) {
        
        $centre_info = Location::find($request->centrechoixeditu);
    
        if (!$centre_info) {
            return back()->with("error", "Centre not found. Please select a valid location.");
        }
    
        $user = User::find($request->agent_id);
    
        if (!$user) {
            return back()->with("error", "Admin not found. Please select a valid agent to update.");
        }
    
        $updateData = [
            'name' => $request->fname,
            'user_name' => $request->username,
            'email' => $request->email,
            'region' => $centre_info->city_name,
            'centre' => $centre_info->center,
            'location_id' => $centre_info->id,
        ];
    
        if ($user->update($updateData)) {
            return back()->with("message", "Admin a été mis à jour avec succès");
        } else {
            return back()->with("error", "Erreur lors de la mise à jour de l'Admin. Veuillez réessayer.");
        }
    }


    public function overw_user_code(Request $request) {
        $user = User::find($request->agent_id);
    
        if (!$user) {
            return back()->with("error", "Admit not found. Please select a valid agent to update.");
        }
    
        $updateData = [
            'password' => bcrypt($request->passcode),
        ];
    
        if ($user->update($updateData)) {
            return back()->with("message", "Admit a été mis à jour avec succès");
        } else {
            return back()->with("error", "Erreur lors de la mise à jour de l'agent. Veuillez réessayer.");
        }
    }

    public function deleteauser(Request $request){
      
        $agent_id = $request->useridd;
        $aa = User::find($agent_id)->delete();
        
        if ($aa) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'failed']);
        }
    }

    public function agent_specific_center(Request $request){

        $current_user = $request->user();
        $center = Location::find($current_user->location_id);
    
        if (!$center) {
            $errorMessage = "Center not found for the current user.";
            return response()->json(['error' => $errorMessage], 404);
        }
    
        $data = [
          'cuser' => $current_user,
          'centerid' => $center->id,
          'centername' => $center->center,
        ];
    
        return response()->json($data);
    }    


    public function updateAgentIds(){
        $bills = Bill::all();

        foreach ($bills as $bill) {
            // Retrieve the corresponding agent record based on agentmail
            $agent = Agent::where('email', $bill->agentmail)->first();

            if ($agent) {
                // Update the agent_id in the bills table
                $bill->update(['agent_id' => $agent->id]);
            }
        }

        return "Agent IDs updated successfully!";
    }

    public function rr(Request $request) {
        $passcode = 1234;
        dd(bcrypt($passcode));
    }
    
}
