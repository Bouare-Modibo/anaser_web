<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {


    Route::get('/', function () {
        $user = auth()->user();
        // dd($user);
        if ($user && ($user->role_id === 11 || $user->role_id === 33)) {
            return redirect()->route('admin.home');
        // } elseif ($user && $user->role_id === 2) {
        //     return redirect()->route('user.home');
        } else {
            return redirect()->route('user.home');
        }
    })->name('home');

    //Route::get('/hellocar', 'App\Http\Controllers\BillController@storeticket')->name('hellocar');

    // Only for admins
    Route::middleware(['role:11,33'])->group(function () {
        Route::get('/admin/home', 'App\Http\Controllers\HomeController@index')->name('admin.home');

        Route::any('/all-agents', 'App\Http\Controllers\HomeController@all_agents')->name('all-agents');
        Route::any('/agent_centers', 'App\Http\Controllers\HomeController@agent_centers')->name('agent_centers');

        Route::any('/statistiques', 'App\Http\Controllers\StatistiqueController@car_number')->name('statistiques');
        Route::any('/redevance', 'App\Http\Controllers\StatistiqueController@redevance')->name('redevance');

        Route::any('/all-users', 'App\Http\Controllers\AgentController@all_users')->name('all-users');
    });

    // only for users
    Route::middleware(['role:2,4'])->group(function () {
        Route::get('/user/home', 'App\Http\Controllers\UserHomeController@index')->name('user.home');

        Route::any('/redevance-centre', 'App\Http\Controllers\UserHomeController@redevance_centre')->name('redevance-centre');
        Route::any('/statistiques-centre', 'App\Http\Controllers\UserHomeController@car_number_centre')->name('statistiques-centre');

        Route::any('/all-users-centre', 'App\Http\Controllers\AgentController@all_users_center')->name('all-users-centre');
        Route::any('/all-agents-centre', 'App\Http\Controllers\AgentController@all_agents_center')->name('all-agents-centre');
    });

    Route::any('/all-visites', 'App\Http\Controllers\HomeController@all_records')->name('all-visites');
    Route::any('/search_billid', 'App\Http\Controllers\HomeController@all_records')->name('search_billid');
    Route::any('/search_agent_name', 'App\Http\Controllers\HomeController@all_agents')->name('search_agent_name');
    Route::any('/bill-update', 'App\Http\Controllers\HomeController@update_bill')->name('bill-update');
    Route::any('/all-centers', 'App\Http\Controllers\HomeController@all_centers')->name('all-centers');

    Route::any('/export_centre_statistique_pdf', 'App\Http\Controllers\UserHomeController@export_centre_statistique_pdf')->name('export_centre_statistique_pdf');
    Route::any('/centre_search_for_range', 'App\Http\Controllers\UserHomeController@centre_search_for_range')->name('centre_search_for_range');
    Route::any('/centre_search_for_range_for_agent', 'App\Http\Controllers\UserHomeController@centre_search_for_range_for_agent')->name('centre_search_for_range_for_agent');
    Route::any('/centre_search_for_range_for_agent_print_pdf', 'App\Http\Controllers\UserHomeController@centre_search_for_range_for_agent_print_pdf')->name('centre_search_for_range_for_agent_print_pdf');
    Route::any('/centre_search_for_range_for_agent_export_excel', 'App\Http\Controllers\UserHomeController@centre_search_for_range_for_agent_export_excel')->name('centre_search_for_range_for_agent_export_excel');
    Route::any('/centre_search_for_range_for_agent_excel', 'App\Http\Controllers\UserHomeController@centre_search_for_range_for_agent_excel')->name('centre_search_for_range_for_agent_excel');
    Route::any('/centre_search_for_range_exporting', 'App\Http\Controllers\UserHomeController@centre_search_for_range_exporting')->name('centre_search_for_range_exporting');
    Route::any('/centre_search_for_range_exporting_excel', 'App\Http\Controllers\UserHomeController@centre_search_for_range_exporting_excel')->name('centre_search_for_range_exporting_excel');

    Route::any('/export_redevance_centre_pdf', 'App\Http\Controllers\UserHomeController@export_redevance_centre_pdf')->name('export_redevance_centre_pdf');
    Route::any('/export_statistique_pdf', 'App\Http\Controllers\StatistiquePdfController@export_statistique_pdf')->name('export_statistique_pdf');
    Route::any('/export_redevance_pdf', 'App\Http\Controllers\StatistiquePdfController@export_redevance_pdf')->name('export_redevance_pdf');


    Route::any('/create_agent', 'App\Http\Controllers\AgentController@create_agent')->name('create_agent');
    Route::any('/update_agent', 'App\Http\Controllers\AgentController@update_agent')->name('update_agent');
    Route::any('/agent_specific_center', 'App\Http\Controllers\AgentController@agent_specific_center')->name('agent_specific_center');
    Route::any('/overw_code', 'App\Http\Controllers\AgentController@overw_code')->name('overw_code');
    Route::any('/deleteanagent', 'App\Http\Controllers\AgentController@deleteanagent')->name('deleteanagent');

    Route::any('/add.bill', 'App\Http\Controllers\HomeController@create_bill')->name('add.bill');
    Route::any('/try', 'App\Http\Controllers\HomeController@try');

    Route::any('/create_user', 'App\Http\Controllers\AgentController@create_user')->name('create_user');
    Route::any('/update_user', 'App\Http\Controllers\AgentController@update_user')->name('update_user');
    Route::any('/overw_user_code', 'App\Http\Controllers\AgentController@overw_user_code')->name('overw_user_code');
    Route::any('/deleteauser', 'App\Http\Controllers\AgentController@deleteauser')->name('deleteauser');
    Route::any('/search_user_name', 'App\Http\Controllers\AgentController@all_users')->name('search_user_name');


    Route::any('/search_for_range', 'App\Http\Controllers\HomeController@search_for_range')->name('search_for_range');
    Route::any('/export_for_range_pdf', 'App\Http\Controllers\HomeController@export_for_range_pdf')->name('export_for_range_pdf');
    Route::any('/export_for_range_excel', 'App\Http\Controllers\HomeController@export_for_range_excel')->name('export_for_range_excel');
    Route::any('/vl', 'App\Http\Controllers\HomeController@vl')->name('vl');



    Route::any('/transfering-tickets', 'App\Http\Controllers\TransferedBillController@transfering_tickets')->name('transfering-tickets');
    Route::any('/transfering-selected-tickets', 'App\Http\Controllers\TransferedBillController@transfering_selected_tickets')->name('transfering-selected-tickets');
    Route::any('/transfered-tickets-list', 'App\Http\Controllers\TransferedBillController@transfered_tickets_list')->name('transfered-tickets-list');
    Route::any('/open_transfered_tickets', 'App\Http\Controllers\TransferedBillController@open_transfered_tickets')->name('open_transfered_tickets');
    Route::any('/update-agents-id-74264515', 'App\Http\Controllers\AgentController@updateAgentIds')->name('update-agents-id-74264515');

    Route::any('/backup', 'App\Http\Controllers\HomeController@export_for_range_csv2')->name('backup');
    Route::any('/hello', 'App\Http\Controllers\AgentController@rr')->name('hello');


});