<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/',[MainController::class, 'dashboard'])->name('dashboard');
Route::get('/login',[MainController::class, 'login'])->name('login');
Route::post('/login',[MainController::class, 'loginPerform'])->name('loginPerform');
Route::get('/logout',[MainController::class, 'logout'])->name('logout');

Route::get('/backup',[MainController::class, 'backup_daily'])->name('backup_daily');
Route::get('/bkp',[MainController::class, 'downloadDatabase'])->name('downloadDatabase');

Route::post('/csv/upload',[MainController::class, 'csv_upload'])->name('csv.upload');

/*Shipments Routes*/
Route::get('/shipments',[MainController::class, 'shipments'])->name('shipments');
Route::post('/shipments/master/filter',[MainController::class, 'master_filter'])->name('master_filter');
Route::get('/houses',[MainController::class, 'houses'])->name('houses');
Route::post('/shipments/house/filter',[MainController::class, 'house_filter'])->name('house_filter');
// Route::get('/conts',[MainController::class, 'conts'])->name('conts');


Route::get('/shipments/new',[MainController::class, 'shipments_new'])->name('shipments_new');
Route::post('/shipments/new',[MainController::class, 'shipments_insert'])->name('shipments_insert');
Route::get('/shipments/view/{id}',[MainController::class, 'shipments_view'])->name('shipments_view');
Route::post('/shipments/master/update',[MainController::class, 'master_update'])->name('master_update');
Route::get('/shipments/master/delete/{id}',[MainController::class, 'master_delete'])->name('master_delete');

Route::post('/shipments/house/new',[MainController::class, 'house_new'])->name('house_new');
Route::get('/shipments/house/delete/{id}/{return}',[MainController::class, 'house_delete'])->name('house_delete');

Route::post('/shipments/cont/new',[MainController::class, 'cont_new'])->name('cont_new');
Route::get('/shipments/cont/delete/{id}/{return}',[MainController::class, 'cont_delete'])->name('cont_delete');

Route::get('/house/view/{id}',[MainController::class, 'house_view'])->name('house_view');
Route::post('/house/update',[MainController::class, 'house_update'])->name('house_update');
Route::get('/house/view/cc/{hi}/{id}',[MainController::class, 'change_consignee'])->name('change_consignee');

Route::get('/inv/insert/{id}/{type}',[MainController::class, 'inv_new'])->name('inv_new');
Route::get('/inv/delete/{id}/{return}',[MainController::class, 'inv_delete'])->name('inv_delete');

Route::get('/cont/view/{id}',[MainController::class, 'cont_view'])->name('cont_view');
Route::post('/cont/update',[MainController::class, 'cont_update'])->name('cont_update');

Route::get('/inv/term/{id}',[MainController::class, 'inv_term'])->name('inv_term');
Route::post('/inv/roe/update',[MainController::class, 'roe_update'])->name('roe_update');
Route::post('/inv/item/new',[MainController::class, 'item_new'])->name('item_new');
Route::get('/inv/item/delete/{id}',[MainController::class, 'item_delete'])->name('item_delete');
Route::get('/inv/item/view/{id}',[MainController::class, 'item_view'])->name('item_view');
Route::post('/inv/item/update',[MainController::class, 'item_update'])->name('item_update');
Route::get('/inv/preview/{id}',[MainController::class, 'inv_preview'])->name('inv_preview');
Route::get('/inv/approve/{id}',[MainController::class, 'inv_approve'])->name('inv_approve');
Route::get('/inv/amend/{id}',[MainController::class, 'inv_amend'])->name('inv_amend');
Route::get('/inv/send/{id}',[MainController::class, 'inv_send'])->name('inv_send');

Route::post('/rcpt/new',[MainController::class, 'rcpt_new'])->name('rcpt_new');
Route::get('/rcpt/preview/{id}',[MainController::class, 'rcpt_preview'])->name('rcpt_preview');


Route::get('/anf/preview/{id}',[MainController::class, 'anf_preview'])->name('anf_preview');
Route::get('/anf/send/{id}',[MainController::class, 'anf_send'])->name('anf_send');

Route::get('/rel/preview/{id}',[MainController::class, 'rel_preview'])->name('rel_preview');
Route::get('/rel/clear/{id}',[MainController::class, 'rel_clear'])->name('rel_clear');
Route::get('/rel/approval/{id}',[MainController::class, 'rel_approval'])->name('rel_approval');

/*Helping Routes*/
Route::get('/get/client/address/{id}',[MainController::class, 'client_address'])->name('client_address');

/*Accounts Routes*/
Route::get('/accounts',[MainController::class, 'accounts'])->name('accounts');
Route::post('/accounts',[MainController::class, 'account_new'])->name('account_new');
Route::get('/account/view/{id}',[MainController::class, 'account_view'])->name('account_view');
Route::post('/account/update',[MainController::class, 'account_update'])->name('account_update');
Route::get('/account/ledger/{id}',[MainController::class, 'account_ledger'])->name('account_ledger');
Route::post('/account/ledger',[MainController::class, 'account_ledger_filter'])->name('account_ledger_filter');
Route::post('/account/ledger/preview',[MainController::class, 'account_ledger_preview'])->name('account_ledger_preview');
Route::get('/account/statement/{id}',[MainController::class, 'account_statement'])->name('account_statement');
Route::post('/account/statement',[MainController::class, 'account_statement_filter'])->name('account_statement_filter');
Route::post('/account/statement/preview',[MainController::class, 'account_statement_preview'])->name('account_statement_preview');

/*Finance Routes*/
Route::get('/finance',[MainController::class, 'finance'])->name('finance');

/*Reports Routes*/
Route::get('/reports',[MainController::class, 'reports'])->name('reports');
Route::get('/report/upcoming/preview/{id}',[MainController::class, 'report_upcoming_preview'])->name('report_upcoming_preview');
Route::get('/report/upcoming/send/{id}/{type?}',[MainController::class, 'report_upcoming_send'])->name('report_upcoming_send');
Route::get('/report/upcoming/sendall',[MainController::class, 'report_upcoming_sendall'])->name('report_upcoming_sendall');

/*Profile Routes*/
Route::get('/profile',[MainController::class, 'profile'])->name('profile');
Route::post('/profile/password',[MainController::class, 'updatePassword'])->name('updatePassword');