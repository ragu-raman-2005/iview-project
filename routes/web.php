<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('logout', '\App\Http\Controllers\Auth\LoginController@logout');

 Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::post('changepassword', [App\Http\Controllers\HomeController::class, 'changepassword']);

    Route::get('session_restore/{role}', 'App\Http\Controllers\HomeController@session_restore');

    Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    // Route::get('user_list', 'App\Http\Controllers\HomeController@user_list')->middleware('Admin')->name('user_list');
    Route::get('master-data', 'App\Http\Controllers\HomeController@masterdata')->middleware('Admin')->name('master-data');
    Route::get('my_activity', 'App\Http\Controllers\HomeController@my_activity');
    Route::get('report', 'App\Http\Controllers\HomeController@report');
    Route::get('/role-lookup/{roleNumber}',[\App\Http\Controllers\HomeController::class, 'roleLookup'])->name('role.lookup');
    Route::get('invoicereplacement', 'App\Http\Controllers\HomeController@invoicereplacement');
    Route::get('invoicereplacement_list', [App\Http\Controllers\EmployeeController::class, 'invoicereplacement_list']);
    Route::get('requestor_invoicereplacement_list', [App\Http\Controllers\EmployeeController::class, 'requestor_invoicereplacement_list']);
    Route::post('reupdate-invoice-image', [App\Http\Controllers\EmployeeController::class, 'updateImage']);
    Route::post('reupdate-requestor-invoice-image', [App\Http\Controllers\EmployeeController::class, 'requestor_updateImage']);

    Route::get('pbmreplacement', 'App\Http\Controllers\HomeController@pbmreplacement');
    Route::get('pbmreplacement_list', [App\Http\Controllers\EmployeeController::class, 'pbmreplacement_list']);
    Route::get('non_pbmreplacement_list', [App\Http\Controllers\EmployeeController::class, 'non_pbmreplacement_list']);
    Route::post('reupdate-pbm-image', [App\Http\Controllers\EmployeeController::class, 'pbmupdateImage']);
    Route::post('reupdate-non-pbm-image', [App\Http\Controllers\EmployeeController::class, 'pbmnon_updateImage']);
    Route::get('holidayentry', 'App\Http\Controllers\HomeController@holidayentry');
    Route::post('add-holiday', [App\Http\Controllers\EmployeeController::class, 'addHoliday']);
    Route::get('get-holidays', [App\Http\Controllers\EmployeeController::class, 'getHolidays']);
    Route::post('toggle-holiday', [App\Http\Controllers\EmployeeController::class, 'toggleHoliday']);

    Route::get('mis', 'App\Http\Controllers\HomeController@mis');

    Route::get('bh_budget', 'App\Http\Controllers\HomeController@bh_budget');
    Route::get('ticket-list', 'App\Http\Controllers\HomeController@ticket_list');
    Route::get('misqc_processing', 'App\Http\Controllers\HomeController@misqc_processing');
    Route::get('get_misfilter', 'App\Http\Controllers\EmployeeController@get_misfilter');
    Route::get('overall_misfilter', 'App\Http\Controllers\EmployeeController@overall_misfilter');
    Route::get('poqcmis_processing', 'App\Http\Controllers\HomeController@poqcmis_processing');

    Route::get('get_poqcmisfilter', 'App\Http\Controllers\EmployeeController@get_poqcmisfilter');
    Route::get('qcreport_filter', 'App\Http\Controllers\EmployeeController@qcreport_filter');






    //Admin
    Route::get('activity', [App\Http\Controllers\EmployeeController::class, 'activity']);

    // Route::get('ba_pending', 'App\Http\Controllers\HomeController@ba_pending')->middleware('BA_team')->name('ba_pending');
    // Route::get('bm_pending', 'App\Http\Controllers\HomeController@bm_pending')->middleware('BM_team')->name('bm_pending');


    // scanner User
    Route::get('test', 'App\Http\Controllers\EmployeeController@test');

    Route::get('scan_pending', 'App\Http\Controllers\HomeController@scan_pending');
    Route::get('scticket_list', 'App\Http\Controllers\HomeController@scticket_list');
    Route::any('upload_invoice', '\App\Http\Controllers\EmployeeController@upload_invoice');
    Route::any('bh_budget_process', '\App\Http\Controllers\EmployeeController@bh_budget_process');

    Route::any('get_pending_invoices', '\App\Http\Controllers\EmployeeController@get_pending_invoices');
    Route::get('ticketdetails_scanner', [App\Http\Controllers\EmployeeController::class, 'get_invoices_details']);
    Route::get('get_invoices_detailsbm', [App\Http\Controllers\EmployeeController::class, 'get_invoices_detailsbm']);
    Route::get('get_invoices_detailspobm', [App\Http\Controllers\EmployeeController::class, 'get_invoices_detailspobm']);

    Route::get('get_invoices_detailsfm', [App\Http\Controllers\EmployeeController::class, 'get_invoices_detailsfm']);
    Route::get('get_invoices_detailsfc', [App\Http\Controllers\EmployeeController::class, 'get_invoices_detailsfc']);
    Route::delete('ticketdelete-scanner', [App\Http\Controllers\EmployeeController::class, 'delete_invoice']);
    Route::get('deleted-ticketslist', [App\Http\Controllers\EmployeeController::class, 'deleted_invoice']);
    Route::get('view_invoice_blank', [App\Http\Controllers\EmployeeController::class, 'view_invoice_blank']);
    Route::get('delete-list', [App\Http\Controllers\HomeController::class, 'delete_list']);
    Route::post('assign-ticket', [App\Http\Controllers\EmployeeController::class, 'assign_invoice']);
    Route::post('duplicate_invoice_check', [App\Http\Controllers\EmployeeController::class, 'duplicate_invoice_check']);
    Route::post('assign-ticket2', [App\Http\Controllers\EmployeeController::class, 'assign_invoice2']);
    Route::post('revert_invoice', [App\Http\Controllers\EmployeeController::class, 'revert_invoice']);
    Route::post('bh_revert_invoice', [App\Http\Controllers\EmployeeController::class, 'bh_revert_invoice']);
    Route::post('revert_invoice_fc', [App\Http\Controllers\EmployeeController::class, 'revert_invoice_fc']);


    Route::get('get-tickets', [App\Http\Controllers\EmployeeController::class, 'get_invoice']);
    Route::post('save_checklist_scanner', [App\Http\Controllers\EmployeeController::class, 'save_checklist_scanner']);
    Route::get('scanner_pending_tickets', [App\Http\Controllers\HomeController::class, 'scanner_pending_tickets']);
    Route::get('pending_scanner', [App\Http\Controllers\EmployeeController::class, 'pending_scanner']);
    Route::any('other_upload', [App\Http\Controllers\EmployeeController::class, 'other_upload']);

    Route::any('scanner_requestorupload', [App\Http\Controllers\EmployeeController::class, 'scanner_requestorupload']);

    Route::get('get_reqpending_invoices', [App\Http\Controllers\EmployeeController::class, 'get_reqpending_invoices']);
    Route::post('save_reqchecklist_scanner', [App\Http\Controllers\EmployeeController::class, 'save_reqchecklist_scanner']);

    Route::get('qc_partialmarks', [App\Http\Controllers\EmployeeController::class, 'qc_partialmarks']);
    Route::get('checkponumber', [App\Http\Controllers\EmployeeController::class, 'checkponumber']);

    // Route::get('master-list', [App\Http\Controllers\MasterController::class, 'index']);
    Route::post('master-create', [App\Http\Controllers\MasterController::class, 'master_create']);
    Route::get('master-get', [App\Http\Controllers\MasterController::class, 'master_get']);
    Route::post('master-update', [App\Http\Controllers\MasterController::class, 'master_update']);
    Route::delete('master-delete', [App\Http\Controllers\MasterController::class, 'master_delete']);

    Route::get('feedbacks', [App\Http\Controllers\EmployeeController::class, 'feedbacks']);


    //master-for filter
    Route::get('get_masterfor_details', [App\Http\Controllers\MasterController::class, 'get_masterfor_details']);
    Route::get('get_partial_payment', [App\Http\Controllers\EmployeeController::class, 'get_partial_payment']);
    Route::get('user-list', [App\Http\Controllers\EmployeeController::class, 'index']);
    Route::get('activity-list', [App\Http\Controllers\EmployeeController::class, 'activity_list']);
    Route::get('requestor_activity_list', [App\Http\Controllers\EmployeeController::class, 'requestor_activity_list']);
    Route::get('get_report_data', [App\Http\Controllers\EmployeeController::class, 'get_report_data']);
    Route::post('user-create', [App\Http\Controllers\EmployeeController::class, 'store']);
    Route::get('user-show', [App\Http\Controllers\EmployeeController::class, 'show']);
    Route::post('user-update', [App\Http\Controllers\EmployeeController::class, 'update']);
    Route::delete('user-delete', [App\Http\Controllers\EmployeeController::class, 'delete']);
    Route::delete('otherdocdelete', [App\Http\Controllers\EmployeeController::class, 'otherdocdelete']);
    Route::any('preapproveddocdelete', [App\Http\Controllers\EmployeeController::class, 'preapproveddocdelete']);
    Route::post('reject_reqtickets', [App\Http\Controllers\EmployeeController::class, 'reject_reqtickets']);
    Route::post('doc_reqinvoice_delete', [App\Http\Controllers\EmployeeController::class, 'doc_reqinvoice_delete']);
    Route::get('qc_report_mail', [App\Http\Controllers\EmployeeController::class, 'qc_report_mail']);



    //BM user
    Route::get('get-tickets_bmuser', [App\Http\Controllers\EmployeeController::class, 'processing_invoice']);
    Route::get('get_other_documents_table', [App\Http\Controllers\EmployeeController::class, 'get_other_documents_table']);
    Route::get('get_bm_other_documents_table', [App\Http\Controllers\EmployeeController::class, 'get_bm_other_documents_table']);
    Route::get('view_other_documents', [App\Http\Controllers\EmployeeController::class, 'view_other_documents']);
    Route::post('assign-tickets_bmuser', [App\Http\Controllers\EmployeeController::class, 'assign_invoice_bm']);
    Route::post('assign_invoice_bm_overall', [App\Http\Controllers\EmployeeController::class, 'assign_invoice_bm_overall']);
    Route::get('scanner_qc_mark_post', [App\Http\Controllers\EmployeeController::class, 'scanner_qc_mark_post']);
    Route::get('bm_qc_mark_post', [App\Http\Controllers\EmployeeController::class, 'bm_qc_mark_post']);
    Route::get('fmfc_qc_mark_post', [App\Http\Controllers\EmployeeController::class, 'fmfc_qc_mark_post']);

    Route::get('processing_tickets_bauser', [App\Http\Controllers\HomeController::class, 'ba_processing']);
    Route::get('get_invoice_bauser', [App\Http\Controllers\EmployeeController::class, 'get_invoice_bauser']);

    Route::get('processing_tickets_fsuser', [App\Http\Controllers\HomeController::class, 'fs_processing']);
    Route::get('get_invoice_fsuser', [App\Http\Controllers\EmployeeController::class, 'get_invoice_fsuser']);

    Route::get('processing_tickets_fmuser', [App\Http\Controllers\HomeController::class, 'fm_processing']);
    Route::get('get_invoice_fpuser', [App\Http\Controllers\EmployeeController::class, 'get_invoice_fpuser']);

    Route::get('processing_tickets_bmuser', [App\Http\Controllers\HomeController::class, 'bm_processing']);
    Route::get('get_invoice_bmuser', [App\Http\Controllers\EmployeeController::class, 'get_invoice_bmuser']);
    Route::get('get_invoice_details_bmuser', [App\Http\Controllers\EmployeeController::class, 'get_invoice_details_bmuser']);
    Route::post('save_checklist_bmuser', [App\Http\Controllers\EmployeeController::class, 'save_checklist_bmuser']);
    Route::post('save_checklist_bmuser_overall', [App\Http\Controllers\EmployeeController::class, 'save_checklist_bmuser_overall']);
    Route::post('save_checklist_pobmuser', [App\Http\Controllers\EmployeeController::class, 'save_checklist_pobmuser']);

    Route::post('get_invoice_revert_bmuser', [App\Http\Controllers\EmployeeController::class, 'get_invoice_revert_bmuser']);
    Route::post('upload_preapproved_doc', [App\Http\Controllers\EmployeeController::class, 'upload_preapproved_doc']);
    Route::post('upload_profilepic', [App\Http\Controllers\EmployeeController::class, 'upload_profilepic']);


    //BM
    Route::post('business_maker_hold', [App\Http\Controllers\EmployeeController::class, 'business_maker_hold']);





    //BA user
    Route::get('get-tickets_bauser', [App\Http\Controllers\EmployeeController::class, 'processing_invoice_bussiness_approver']);
    Route::get('get-tickets_bhuser', [App\Http\Controllers\EmployeeController::class, 'processing_invoice_bussiness_head_approver']);
    Route::get('get_invoice_details_bauser', [App\Http\Controllers\EmployeeController::class, 'get_invoice_details_bauser']);
    Route::get('get_invoice_details_bhuser', [App\Http\Controllers\EmployeeController::class, 'get_invoice_details_bhuser']);
    Route::get('processing_bauser', [App\Http\Controllers\EmployeeController::class, 'processing_bauser']);

    Route::post('ba_approve', [App\Http\Controllers\EmployeeController::class, 'get_invoice_approve_bauser']);
    Route::post('bh_approve', [App\Http\Controllers\EmployeeController::class, 'get_invoice_approve_bhuser']);
    Route::post('ba_reject', [App\Http\Controllers\EmployeeController::class, 'get_invoice_reject_bauser']);
    Route::post('save_checklist_bauser', [App\Http\Controllers\EmployeeController::class, 'save_checklist_bauser']);
    Route::get('ba_rejected', [App\Http\Controllers\HomeController::class, 'ba_rejected']);
    Route::any('rejeced_bauser', [App\Http\Controllers\EmployeeController::class, 'rejeced_bauser']);
    Route::post('send_notification_mail',[App\Http\Controllers\EmployeeController::class, 'send_mail_notification']);




    //finance sorter
    Route::get('finance_sorter_bending', [App\Http\Controllers\HomeController::class, 'financesorter_processing']);
    Route::get('processing_invoice_finance_sorter', [App\Http\Controllers\EmployeeController::class, 'processing_invoice_finance_sorter']);
    Route::get('get_invoice_details_financesorter', [App\Http\Controllers\EmployeeController::class, 'get_invoice_details_financesorter']);

    // Route::get('get_invoice_details_financesorter', [App\Http\Controllers\EmployeeController::class,'get_invoice_details_financesorter']);
    Route::post('save_checklist_financesorteruser', [App\Http\Controllers\EmployeeController::class, 'save_checklist_financesorteruser']);
    Route::get('processing_fsuser', [App\Http\Controllers\EmployeeController::class, 'processing_fsuser']);

    Route::post('fs_approve', [App\Http\Controllers\EmployeeController::class, 'get_invoice_approve_fsuser']);
    Route::post('fs_reject', [App\Http\Controllers\EmployeeController::class, 'get_invoice_reject_fsuser']);
    Route::post('fm_reject', [App\Http\Controllers\EmployeeController::class, 'get_invoice_reject_fmuser']);
    Route::get('financesorter_pending_tickets', [App\Http\Controllers\HomeController::class, 'financesorter_pending_tickets']);

    Route::get('pending_financesorter', [App\Http\Controllers\EmployeeController::class, 'pending_financesorter']);
    Route::get('on_hold_list', [App\Http\Controllers\EmployeeController::class, 'on_hold_list']);
    Route::get('get_on_hold_list', [App\Http\Controllers\EmployeeController::class, 'get_on_hold_list']);
    Route::get('get_pending_financesorter', [App\Http\Controllers\EmployeeController::class, 'get_pending_financesorter']);


    //finace maker
    Route::get('finance_manager_bending',  [App\Http\Controllers\HomeController::class, 'financemanager_processing']);
    Route::get('processing_invoice_finance_manager', [App\Http\Controllers\EmployeeController::class, 'processing_invoice_finance_manager']);
    Route::post('fm_approve', [App\Http\Controllers\EmployeeController::class, 'get_invoice_approve_fmuser']);
    Route::post('fm_onhold', [App\Http\Controllers\EmployeeController::class, 'get_invoice_hold_fmuser']);
    Route::get('processing_fmuser', [App\Http\Controllers\EmployeeController::class, 'processing_fmuser']);
    Route::get('get_invoice_details_financemanager', [App\Http\Controllers\EmployeeController::class, 'get_invoice_details_financemanager']);
    Route::post('save_checklist_financemanageruser', [App\Http\Controllers\EmployeeController::class, 'save_checklist_financemanageruser']);
    Route::get('on_hold_tickets', [App\Http\Controllers\HomeController::class, 'on_hold_tickets']);
    Route::get('financemanager_pending_tickets', [App\Http\Controllers\HomeController::class, 'financemanager_pending_tickets']);
    Route::get('pending_financemanager', [App\Http\Controllers\EmployeeController::class, 'pending_financemanager']);

    //finance checker
    Route::get('processing_tickets_fcuser', [App\Http\Controllers\HomeController::class, 'fc_processing']);
    Route::get('financechecker_bending',  [App\Http\Controllers\HomeController::class, 'financechecker_processing']);
    Route::get('processing_invoice_finance_checker',  [App\Http\Controllers\EmployeeController::class, 'processing_invoice_finance_checker']);
    Route::get('processing_utr_tickets',  [App\Http\Controllers\EmployeeController::class, 'processing_utr_tickets']);
    Route::get('reopenticket',  [App\Http\Controllers\EmployeeController::class, 'reopenticket']);
    Route::post('utrpayments_save',  [App\Http\Controllers\EmployeeController::class, 'utrpayments_save']);
    Route::get('completed_utr_tickets',  [App\Http\Controllers\EmployeeController::class, 'completed_utr_tickets']);
    Route::get('utrcompeletedtickets',  [App\Http\Controllers\HomeController::class, 'utrcompeletedtickets']);
    Route::get('utrtickets',  [App\Http\Controllers\HomeController::class, 'utrtickets']);
    Route::get('get_invoice_details_financechecker',  [App\Http\Controllers\EmployeeController::class, 'get_invoice_details_financechecker']);
    Route::post('fc_approve', [App\Http\Controllers\EmployeeController::class, 'finance_checker_approve']);
    Route::get('qc_view', [App\Http\Controllers\EmployeeController::class, 'qc_view']);
    Route::post('save_checklist_financecheckeruser', [App\Http\Controllers\EmployeeController::class, 'save_checklist_financecheckeruser']);

    Route::get('qc_completed_ticket', [App\Http\Controllers\HomeController::class, 'qc_completed_ticket']);
    Route::post('qc_completed',  [App\Http\Controllers\EmployeeController::class, 'qc_completed']);
    Route::any('qccompleted_list',  [App\Http\Controllers\EmployeeController::class, 'qccompleted_list']);
    Route::post('qc_revertticket',  [App\Http\Controllers\EmployeeController::class, 'qc_revertticket']);

    Route::post('qc_overallclosed',  [App\Http\Controllers\EmployeeController::class, 'qc_overallclosed']);

    Route::get('misqc_processing/share_misqc_processing',  [App\Http\Controllers\HomeController::class, 'share_misqc_processing']);




    //quality checker
    Route::get('qualitychecker_bending',  [App\Http\Controllers\HomeController::class, 'qualitychecker_processing']);
    Route::get('processing_invoice_qualitychecker',  [App\Http\Controllers\EmployeeController::class, 'processing_invoice_qualitychecker']);
    Route::get('get_invoice_details_qualitychecker',  [App\Http\Controllers\EmployeeController::class, 'get_invoice_details_qualitychecker']);

    //notification
    Route::get('get_notification', [App\Http\Controllers\EmployeeController::class, 'get_notification']);
    Route::post('supportemail', [App\Http\Controllers\EmployeeController::class, 'supportemail']);
    Route::get('view_profile', [App\Http\Controllers\HomeController::class, 'view_profile']);

    //Dashboard table
    Route::any('get_invoice_dashboarduser', [App\Http\Controllers\EmployeeController::class, 'get_invoice_dashboarduser']);


    //Requestor
    Route::get('requestor_tickets', [App\Http\Controllers\HomeController::class, 'requestor_tickets']);
    Route::post('create_requestor_tickets', [App\Http\Controllers\EmployeeController::class, 'create_requestor_tickets']);
    Route::get('requestor_process_table', [App\Http\Controllers\EmployeeController::class, 'requestor_process_table']);
    Route::get('approval_requestor_tickets', [App\Http\Controllers\HomeController::class, 'approval_requestor_tickets']);
    Route::get('approval_requestor_process_table', [App\Http\Controllers\EmployeeController::class, 'approval_requestor_process_table']);
    Route::get('edit_reqform', [App\Http\Controllers\EmployeeController::class, 'edit_reqform']);
    Route::post('supervisor_approve', [App\Http\Controllers\EmployeeController::class, 'supervisor_approve']);

    //DivisionHead
    Route::get('divisionheadtickets', [App\Http\Controllers\HomeController::class, 'divisionheadtickets']);
    Route::get('dh_processtable', [App\Http\Controllers\EmployeeController::class, 'dh_processtable']);
    Route::post('dh_approve', [App\Http\Controllers\EmployeeController::class, 'dh_approve']);

    //Purchase-BM
    Route::get('purchasebmtickets', [App\Http\Controllers\HomeController::class, 'purchasebmtickets']);
    Route::get('purchasebmrocess_table', [App\Http\Controllers\EmployeeController::class, 'purchasebmrocess_table']);
    Route::post('pbm_approve', [App\Http\Controllers\EmployeeController::class, 'pbm_approve']);
    Route::post('edit_reqquote', [App\Http\Controllers\EmployeeController::class, 'edit_reqquote']);



    //Business Finance
    Route::get('businessfinancetickets', [App\Http\Controllers\HomeController::class, 'businessfinancetickets']);
    Route::get('bf_process_table', [App\Http\Controllers\EmployeeController::class, 'bf_process_table']);

    //poqc

    Route::get('poqctickets', [App\Http\Controllers\HomeController::class, 'poqctickets']);
    Route::get('poqc_processtable', [App\Http\Controllers\EmployeeController::class, 'poqc_processtable']);

    //Business Head-Requestor


    Route::get('bhrequestortickets', [App\Http\Controllers\HomeController::class, 'bhrequestortickets']);
    Route::get('overall_ticket', [App\Http\Controllers\HomeController::class, 'overall_ticket']);
    Route::get('bh_process_table', [App\Http\Controllers\EmployeeController::class, 'bh_process_table']);
    Route::get('overallajax', [App\Http\Controllers\EmployeeController::class, 'overallajax']);
    Route::post('bh_requestorapprove', [App\Http\Controllers\EmployeeController::class, 'bh_requestorapprove']);



    Route::post('rejectrequest', [App\Http\Controllers\EmployeeController::class, 'rejectrequest']);
    Route::post('dh_rejectrequest', [App\Http\Controllers\EmployeeController::class, 'dh_rejectrequest']);
    Route::post('pbm_rejectrequest', [App\Http\Controllers\EmployeeController::class, 'pbm_rejectrequest']);
    Route::post('poqc_rejectrequest', [App\Http\Controllers\EmployeeController::class, 'poqc_rejectrequest']);
    Route::post('dh1_rejectrequest', [App\Http\Controllers\EmployeeController::class, 'dh1_rejectrequest']);
    Route::post('pbm1_rejectrequest', [App\Http\Controllers\EmployeeController::class, 'pbm1_rejectrequest']);
    Route::post('bhrejectrequest', [App\Http\Controllers\EmployeeController::class, 'bhrejectrequest']);




    Route::post('bfreject', [App\Http\Controllers\EmployeeController::class, 'bfreject']);
    Route::post('bf_approve', [App\Http\Controllers\EmployeeController::class, 'bf_approve']);

    Route::get('dbupdate', [App\Http\Controllers\EmployeeController::class, 'dbupdate']);
    Route::view('dashboard', 'user.dashboard');
    Route::get('get_report_dataxlx', [App\Http\Controllers\EmployeeController::class, 'get_report_dataxlx']);
    Route::get('get_report_dataxlx_user', [App\Http\Controllers\EmployeeController::class, 'get_report_dataxlx_user']);
    Route::post('get_report_datefileterdataxlx_user', [App\Http\Controllers\EmployeeController::class, 'get_report_datefileterdataxlx_user']);


    Route::post('new_get_report_datefileterdataxlx_user', [App\Http\Controllers\EmployeeController::class, 'new_get_report_datefileterdataxlx_user']);
    Route::post('new_get_report_employee_claims', [App\Http\Controllers\EmployeeController::class, 'new_get_report_employee_claims']);
    Route::post('new_get_requestor_report_datefileterdataxlx_user', [App\Http\Controllers\EmployeeController::class, 'new_get_requestor_report_datefileterdataxlx_user']);
    Route::post('new_get_requestor_report_emp_claims_user', [App\Http\Controllers\EmployeeController::class, 'new_get_requestor_report_emp_claims_user']);


    Route::get('addchecklst', [App\Http\Controllers\EmployeeController::class, 'addchecklst']);
    Route::post('poqc_approve', [App\Http\Controllers\EmployeeController::class, 'poqc_approve']);

    Route::get('pendingticketscron', [App\Http\Controllers\EmployeeController::class, 'pendingticketscron']);
    Route::get('pendingticketsremaindercron', [App\Http\Controllers\EmployeeController::class, 'pendingticketsremaindercron']);
    Route::get('supervisorticketscron', [App\Http\Controllers\EmployeeController::class, 'supervisorticketscron']);


    Route::get('upload_mis', [App\Http\Controllers\EmployeeController::class, 'uploadmis']);
    Route::get('mis_replicate', [App\Http\Controllers\EmployeeController::class, 'mis_replicate']);
    Route::get('mis_truncate', [App\Http\Controllers\EmployeeController::class, 'mis_truncate']);

    // For Employee claims &
    Route::get('get_bmadditonaldoc',[App\Http\Controllers\EmployeeController::class, 'get_bmadditonaldoc']);
    Route::post('delete_bmadditonaldoc',[App\Http\Controllers\EmployeeController::class, 'delete_bmadditonaldoc']);

    Route::post('upload_bmadditonaldoc',[App\Http\Controllers\EmployeeController::class, 'upload_bmadditonaldoc']);


    Route::post('get_cost_center', [App\Http\Controllers\EmployeeController::class, 'get_cost_center']);
    Route::get('/send_emails_to_users', [App\Http\Controllers\EmployeeController::class, 'send_emails_to_users']);
    Route::get('/test-invoice-reminder', function() {
        \Artisan::call('invoice:reminder');
        return 'Invoice reminder emails sent! Check Mailtrap inbox and logs at storage/logs/laravel.log';
    });
    Route::get('/debug-invoice-mail', [App\Http\Controllers\TestMailController::class, 'testInvoiceReminder']);
    Route::get('/fc_ticketmovement', [App\Http\Controllers\EmployeeController::class, 'fc_ticketmovement']);
    Route::get('/QC_ticketcompleted', [App\Http\Controllers\EmployeeController::class, 'QC_ticketcompleted']);

    // Menu counts API
    Route::get('get_menu_counts', [App\Http\Controllers\HomeController::class, 'getMenuCounts']);

    // S3 file upload & access
    Route::post('s3/upload', [App\Http\Controllers\S3Controller::class, 'upload']);
    Route::get('s3/presigned-url', [App\Http\Controllers\S3Controller::class, 'presignedUrl']);
    Route::get('s3/download', [App\Http\Controllers\S3Controller::class, 'download']);
    Route::get('file-url', [App\Http\Controllers\S3Controller::class, 'fileUrl']);
});

