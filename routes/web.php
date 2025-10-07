<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Exports\TechnicalReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\PermissionRegistrar;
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

/*Route::get('/', function () {
    return view('welcome');
}); =IZ?K*3,X3lH */ 
 

Route::get('/clear-cache', function () {
	Artisan::call('cache:clear');
	Artisan::call('view:clear');
	Artisan::call('route:clear');
	Artisan::call('config:clear');
	Artisan::call('cache:forget spatie.permission.cache'); // Add this line
	//Artisan::call('storage:link');
	return 'Cache is cleared';
});
Route::get('/reset-permission-cache', function () {
	app()[PermissionRegistrar::class]->forgetCachedPermissions();

	return 'Permission cache reset successfully.';
});

Route::get('/session-refresh', function () {
	Session::put('last_activity', now());
	return response()->json(['status' => 'session refreshed']);
})->name('session.refresh');

// Route::get('/', function () {
// 	return view('home.v1.home');
// });
Route::get('/', function () {
	return redirect('/login');
});
Route::post('/request-demo', [App\Http\Controllers\Front\HomeController::class, 'requestDemo'])->name('requestDemo');
Route::get('/testing/schedule-cron', [App\Http\Controllers\Testing\TestingController::class, 'scheduleCron']);
Auth::routes();

/*Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');*/
Route::namespace('App\Http\Controllers\User')->middleware(['remove.public'])->group(function () {
	Route::match(['get', 'post'], 'login', ['as' => 'login', 'uses' => 'GateController@login']);
	Route::post('/signin', 'GateController@signin')->name('user.signin');
	Route::get('/forgot-password', 'GateController@forgotPassword')->name('user.forgotPassword');
	Route::post('/send-reset-password-link', 'GateController@sendResetPasswordLink')->name('user.sendResetPasswordLink');
	Route::get('/verify-account/{user}', 'GateController@verifyAccount')->name('user.verifyaccount');
	Route::get('/reset-password/{user}', 'GateController@resetPassword')->name('user.resetPassword');
	Route::post('/reset-password-update', 'GateController@resetPasswordUpdate')->name('user.resetPasswordUpdate');
	Route::post('/two-step-verification', 'GateController@twoStepVerification')->name('user.two_step_verification');
	Route::post('/account-verification', 'GateController@accountVerification')->name('user.account_verification');
	Route::prefix('/user')->group(function () {
		Route::group(['as' => 'user.'], function () {
			Route::get('/logout', 'GateController@logout')->name('logout');
			Route::group(['middleware' => ['auth', 'preventBackHistory', 'verifyPermission']], function () {

				/*Route::get('media/view', function () {
					if (isset($_GET['filename'])) {
						$filepth = $_GET['filename'];
						$path = storage_path('app/' . $filepth);
						if (!File::exists($path)) {
							abort(404);
						}
						$file = File::get($path);
						$type = File::mimeType($path);
						$response = Response::make($file, 200);
						$response->header("Content-Type", $type);
						return $response;
					} else {
						abort(404);
					}
				});*/
				Route::get('media/temp-public', function () {
					if (!request()->hasValidSignature()) {
						abort(403, 'Expired or invalid link');
					}

					$filename = request('filename');
					$path = storage_path('app/' . $filename);

					if (!file_exists($path)) {
						abort(404);
					}

					return response()->file($path, [
						'Content-Type' => mime_content_type($path),
						'Content-Disposition' => 'inline',
						'X-Frame-Options' => 'ALLOW-FROM https://docs.google.com'
					]);
				})->name('media.temp-public');

				// Authenticated document access
				Route::middleware(['auth'])->get('media/view', function () {
					$filename = request('filename');
					$path = storage_path('app/' . $filename);

					// Security checks
					if (str_contains($filename, '..') || !str_starts_with($filename, 'tenants/')) {
						abort(403, 'Invalid file path');
					}

					if (!file_exists($path)) {
						abort(404);
					}

					// Create signed URL
					$signedUrl = URL::temporarySignedRoute(
						'user.media.temp-public', // Must match the first route's name exactly
						now()->addMinutes(5),
						['filename' => $filename]
					);

					// For Office Online Viewer
					//$officeViewerUrl = 'https://view.officeapps.live.com/op/embed.aspx?src=' . urlencode($signedUrl);
					$officeViewerUrl = 'https://docs.google.com/gview?url=' . $signedUrl;

					return redirect()->away($officeViewerUrl);
				})->name('media.view');

				Route::get('/profile-settings', 'UsersController@settings')->name('settings');
				Route::post('/profile-photo', 'UsersController@updateProfilePhoto')->name('updateProfilePhoto');
				Route::post('/updateprofile', 'UsersController@updateprofile')->name('updateprofile');
				Route::post('/profile-change-password', 'UsersController@changePassword')->name('changePassword');
				Route::get('/user-change-password/{id}', 'UsersController@userChangePassword')->name('userChangePassword');
				Route::post('/user-update-password', 'UsersController@userUpdatePassword')->name('userUpdatePassword');
				Route::post('/user-update-profile-photo', 'UsersController@userUpdateProfilePhoto')->name('userUpdateProfilePhoto');


				Route::get('/dashboard', 'DashboardController@dashboard')->name('dashboard');
				Route::post('/tenant/{id}/{type}', 'DashboardController@fetchData');

				Route::resource('tenants', 'TenantController');
				Route::get('tenants/{tenant}/login', 'TenantController@tenantLogin')->name('tenants.login');
				Route::get('tenants/{tenant}/resend-verification-email', 'TenantController@resendVerificationEmail')->name('tenants.resendVerificationEmail');
				Route::get('tenants/change-password/{id}', 'TenantController@tenantChangePassword')->name('tenants.tenantChangePassword');
				Route::post('tenants/Update-password', 'TenantController@tenantUpdatePassword')->name('tenants.tenantUpdatePassword');
				Route::get('/tenant-modules', 'TenantController@tenantModules')->name('tenants.modules');


				Route::resource('roles', 'RolesController');

				Route::get('import', 'UsersController@import')->name('users.import');
				Route::get('/users/dashboard', 'UsersController@userDashboard')->name('users.dashboard');
				Route::post('import-data', 'UsersController@importData')->name('users.import_data');
				Route::get('user_export', 'UsersController@user_export')->name('users.user_export');
				
				Route::resource('users', 'UsersController');
				Route::get('smtp-settings', 'SmtpController@settings')->name('smtp.settings');
				Route::post('update-smtp-settings', 'SmtpController@update')->name('smtp.update');

				Route::post('departments/update/user/department', 'Departments\DepartmentController@updateUserDepartment')->name('departments.update.users.department');
				Route::resource('departments', 'Departments\DepartmentController');
				Route::resource('groups', 'Groups\GroupController');
				Route::get('documents/upload/', 'Documents\DocumentController@upload')->name('documents.upload');
				Route::get('documents/upload/vapt', 'Documents\DocumentController@vaptupload')->name('documents.uploadvapt');
				Route::get('documents/dashboard', 'Documents\DocumentController@documentsDashboard')->name('documents.dashboard');

				Route::get('documents/review', 'Documents\DocumentController@review')->name('documents.review');
				Route::get('documents/review/document/{id}', 'Documents\DocumentController@documentReview')->name('documents.review.document');
				Route::post('documents/document/update-stage/{id}', 'Documents\DocumentController@updateDocumentStage')->name('documents.document.update_stage');
				Route::resource('documents', 'Documents\DocumentController');
				Route::get('documents/showDocuement/{id}', 'Documents\DocumentController@showDocument')->name('documents.showDocument');
				Route::get('documents/archive/{id}', 'Documents\DocumentController@archiveDocument')->name('documents.archiveDocument');
				Route::get('documents/retire/{id}', 'Documents\DocumentController@retireDocument')->name('documents.retireDocument');
				Route::get('documents/archive-list/list', 'Documents\DocumentController@archiveDocumentList')->name('documents.archiveDocumentList');
				Route::get('documents/un-archive/{id}', 'Documents\DocumentController@unArchiveDocument')->name('documents.unArchiveDocument');
				Route::get('documents/{id}/openDocument/', 'Documents\DocumentController@openDocument')->name('documents.openDocument');

				Route::get('threat/profiles', 'Risk\ThreatProfileController@index')->name('threat.profile');
				Route::post('threat/profile/update', 'Risk\ThreatProfileController@update')->name('threat.profile.update');

				Route::get('business-impact-assessment', 'Risk\BusinessImpactAssessmentController@index')->name('bia.index');
				Route::post('business-impact-assessment', 'Risk\BusinessImpactAssessmentController@update')->name('bia.update');

				Route::get('threat/defination', 'Risk\ThreatDefinationController@index')->name('threat.defination');
				Route::post('threat/defination/update', 'Risk\ThreatDefinationController@update')->name('threat.defination.update');

				Route::get('risk/matrix', 'Risk\RiskMatrixController@index')->name('risk.matrix');

				Route::get('risk/dashboard', 'Risk\RiskRegisterController@riskDashboard')->name('risk.dashboard');
				Route::get('risk/register', 'Risk\RiskRegisterController@index')->name('risk.register');
				Route::get('risk/register/create/{year?}', 'Risk\RiskRegisterController@create')->name('risk.register.create');
				Route::post('risk/register/store', 'Risk\RiskRegisterController@store')->name('risk.register.store');
				Route::get('risk/register/edit/{risk}', 'Risk\RiskRegisterController@edit')->name('risk.register.edit');
				Route::post('risk/register/update', 'Risk\RiskRegisterController@update')->name('risk.register.update');

				Route::get('risk/tprm', 'Risk\ThirPartyRiskManagementController@index')->name('tprm.index');
				Route::get('risk/tprm/create', 'Risk\ThirPartyRiskManagementController@create')->name('tprm.create');
				Route::post('risk/tprm/store', 'Risk\ThirPartyRiskManagementController@store')->name('tprm.store');
				Route::get('risk/tprm/show/{id?}', 'Risk\ThirPartyRiskManagementController@show')->name('tprm.show');

				Route::get('risk/tprm/vendor/list', 'Risk\ThirPartyRiskManagementController@VendorList')->name('tprm.VendorList');
				Route::get('risk/tprm/vendor/create', 'Risk\ThirPartyRiskManagementController@createVendor')->name('tprm.creatVendore');
				Route::post('risk/tprm/vendor/store', 'Risk\ThirPartyRiskManagementController@storeVendor')->name('tprm.storeVendore');
				Route::get('risk/tprm/vendor/edit/{id?}', 'Risk\ThirPartyRiskManagementController@editVendor')->name('tprm.editVendore');
				Route::post('risk/tprm/vendor/update', 'Risk\ThirPartyRiskManagementController@updateVendore')->name('tprm.updateVendore');
				Route::get('risk/tprm/vendor/get-subcategories/{vendorCategoryId?}', 'Risk\ThirPartyRiskManagementController@getVendorSubCategory')->name('tprm.getVendorSubCategory');
				Route::get('risk/tprm/vendor/show/{id?}', 'Risk\ThirPartyRiskManagementController@showVendor')->name('tprm.showVendore');
				Route::get('risk/tprm/vendor/vendorQuestionnaires', 'Risk\ThirPartyRiskManagementController@vendorQuestionnaires')->name('tprm.vendorQuestionnaires');
				Route::post('risk/tprm/vendor/vendorQuestionnairesSubmission', 'Risk\ThirPartyRiskManagementController@vendorQuestionnairesSubmission')->name('tprm.vendorQuestionnairesSubmission');

				Route::get('risk/tprm/tpra/diligence', 'Risk\ThirPartyRiskManagementController@diligence')->name('tprm.diligence');
				Route::get('risk/tprm/tpra/showQuestionnaire/{id?}', 'Risk\ThirPartyRiskManagementController@showQuestionnaire')->name('tprm.showQuestionnaire');

				Route::get('risk/tprm/tpra/decision', 'Risk\ThirPartyRiskManagementController@decision')->name('tprm.decision');
				Route::get('risk/tprm/tpra/monitoring', 'Risk\ThirPartyRiskManagementController@monitoring')->name('tprm.monitoring');
				Route::get('risk/tprm/tpra/showDecision/{id?}', 'Risk\ThirPartyRiskManagementController@showDecision')->name('tprm.showDecision');

				Route::get('risk/tprm/change/BIA/{id?}', 'Risk\TPRAChangeController@bia_list')->name('tprm.bia_list');
				Route::get('risk/tprm/change/BIA/create/{tpra_id?}', 'Risk\TPRAChangeController@changeRequestBIACreate')->name('tprm.changeRequestBIACreate');
				Route::post('risk/tprm/change/BIA/store', 'Risk\TPRAChangeController@changeRequestBIAStore')->name('tprm.changeRequestBIAStore');
				Route::get('risk/tprm/change/Task/{tpra_id?}/{BIA_id?}', 'Risk\TPRAChangeController@changeRequestTaskList')->name('tprm.changeRequestTaskList');
				Route::get('risk/tprm/change/Task/create/{tpra_id?}/{BIA_id?}', 'Risk\TPRAChangeController@changeRequestTaskCreate')->name('tprm.changeRequestTaskCreate');
				Route::post('risk/tprm/change/Task/store', 'Risk\TPRAChangeController@changeRequestTaskStore')->name('tprm.changeRequestTaskStore');
				Route::get('risk/tprm/change/Task/edit/{tpra_id?}/{id?}', 'Risk\TPRAChangeController@changeRequestTaskEdit')->name('tprm.changeRequestTaskEdit');
				Route::post('risk/tprm/change/Task/update', 'Risk\TPRAChangeController@changeRequestTaskUpdate')->name('tprm.changeRequestTaskUpdate');

				Route::get('risk/tprm/change/BIA/BIA-edit/{id?}', 'Risk\TPRAChangeController@changeRequestBIAEdit')->name('tprm.changeRequestBIAEdit');
				Route::post('risk/tprm/change/BIA/update', 'Risk\TPRAChangeController@changeRequestBIAUpdate')->name('tprm.changeRequestBIAUpdate');
				Route::get('risk/tprm/change/BIA/BIA-show/{id?}', 'Risk\TPRAChangeController@changeRequestBIAShow')->name('tprm.changeRequestBIAShow');
				Route::delete('risk/tprm/change/BIA/BIA-delete/{id?}', 'Risk\TPRAChangeController@changeRequestBIADelete')->name('tprm.changeRequestBIADelete');
				Route::delete('risk/tprm/change/Task/delete/{id?}', 'Risk\TPRAChangeController@changeRequestTaskDelete')->name('tprm.changeRequestTaskDelete');

				//ISO 27001 SOA
				
				Route::get('iso27001/soa', 'IsoServices\Iso27001\SoaController@index')->name('iso27001.soa');
				Route::post('iso27001/soa/update', 'IsoServices\Iso27001\SoaController@update')->name('iso27001.soa.update');

				Route::get('iso27001/mrr', 'IsoServices\Iso27001\MrrController@index')->name('iso27001.mrr');
				Route::get('iso27001/mrr/show/{id}', 'IsoServices\Iso27001\MrrController@show')->name('iso27001.mrr.show');

				Route::get('iso27001/mrr/create', 'IsoServices\Iso27001\MrrController@create')->name('iso27001.mrr.create');
				Route::get('iso27001/mrr/circular_create', 'IsoServices\Iso27001\MrrController@circular_create')->name('iso27001.mrr.circular_create');
				Route::post('iso27001/mrr/store', 'IsoServices\Iso27001\MrrController@store')->name('iso27001.mrr.store');
				Route::post('iso27001/mrr/circular_store', 'IsoServices\Iso27001\MrrController@circular_store')->name('iso27001.mrr.circular_store');
				Route::get('iso27001/mrr/circular_edit/{id?}', 'IsoServices\Iso27001\MrrController@circular_edit')->name('iso27001.mrr.circular_edit');
				Route::post('iso27001/mrr/circular_update/{id?}', 'IsoServices\Iso27001\MrrController@circular_update')->name('iso27001.mrr.circular_update');


				Route::get('iso27001/internalaudit', 'IsoServices\Iso27001\InternalAuditController@index')->name('iso27001.internalaudit');
				Route::get('iso27001/internalaudit/create', 'IsoServices\Iso27001\InternalAuditController@create')->name('iso27001.internalaudit.create');
				Route::post('iso27001/internalaudit/store', 'IsoServices\Iso27001\InternalAuditController@store')->name('iso27001.internalaudit.store');
				Route::get('iso27001/internalaudit/{internalaudit}/edit', 'IsoServices\Iso27001\InternalAuditController@edit')->name('iso27001.internalaudit.edit');
				Route::post('iso27001/internalaudit/update/{id}', 'IsoServices\Iso27001\InternalAuditController@update')->name('iso27001.internalaudit.update');
				
				Route::get('iso27001/internalaudit/{internalaudit}/pdf', 'IsoServices\Iso27001\InternalAuditController@pdf')->name('iso27001.internalaudit.pdf');

				Route::get('iso27701/internalaudit', 'IsoServices\Iso27701\InternalAuditController@index')->name('iso27701.internalaudit');
				Route::get('iso27701/internalaudit/create', 'IsoServices\Iso27701\InternalAuditController@create')->name('iso27701.internalaudit.create');
				Route::get('iso27701/internalaudit/{internalaudit}/edit', 'IsoServices\Iso27701\InternalAuditController@edit')->name('iso27701.internalaudit.edit');
				Route::post('iso27701/internalaudit/update/{id}', 'IsoServices\Iso27701\InternalAuditController@update')->name('iso27701.internalaudit.update');


				Route::post('iso27701/internalaudit/store', 'IsoServices\Iso27701\InternalAuditController@store')->name('iso27701.internalaudit.store');

				Route::get('iso27701/internalaudit/{internalaudit}/pdf', 'IsoServices\Iso27701\InternalAuditController@pdf')->name('iso27701.internalaudit.pdf');
				Route::get('internalaudit/review/internalaudit/{id}', 'IsoServices\Iso27001\InternalAuditController@internalauditReview')->name('internalaudits.review.internalaudit');
				Route::get('internalaudit/{internalaudit}/show', 'IsoServices\Iso27001\InternalAuditController@show')->name('internalaudits.review.show');
				Route::get('internalaudit/review', 'IsoServices\Iso27001\InternalAuditController@review')->name('internalaudits.review');
				
				Route::post('internal-audit/update-stage', 'IsoServices\Iso27001\InternalAuditController@updateAuditReportStage')->name('internalaudits.internalaudit.update_stage');


				Route::post('sign-iso-mrr', 'IsoServices\Iso27001\MrrController@signIsoMrr');


				Route::get('/management-circular', 'IsoServices\Iso27001\MrrController@showManagementCircular')->name('management.circular');

				//ISO 27701 SOA

				Route::get('iso27701/soa', 'IsoServices\Iso27701\SoaController@index')->name('iso27701.soa');
				Route::post('iso27701/soa/update', 'IsoServices\Iso27701\SoaController@update')->name('iso27701.soa.update');

				Route::get('iso27701/mrr', 'IsoServices\Iso27701\MrrController@index')->name('iso27701.mrr');
				Route::get('iso27701/mrr/show/{id}', 'IsoServices\Iso27701\MrrController@show')->name('iso27701.mrr.show');

				Route::get('iso27701/mrr/create', 'IsoServices\Iso27701\MrrController@create')->name('iso27701.mrr.create');
				Route::post('Iso27701/mrr/store', 'IsoServices\Iso27701\MrrController@store')->name('iso27701.mrr.store');

				Route::get('iso27701/mrr/circular_create', 'IsoServices\Iso27701\MrrController@circular_create')->name('iso27701.mrr.circular_create');
				Route::post('iso27701/mrr/circular_store', 'IsoServices\Iso27701\MrrController@circular_store')->name('iso27701.mrr.circular_store');
				Route::get('iso27701/mrr/circular_edit/{id?}', 'IsoServices\Iso27701\MrrController@circular_edit')->name('iso27701.mrr.circular_edit');
				Route::post('iso27701/mrr/circular_update/{id?}', 'IsoServices\Iso27701\MrrController@circular_update')->name('iso27701.mrr.circular_update');

				//ISO 22301 SOA

				Route::get('iso22301/soa', 'IsoServices\Iso22301\SoaController@index')->name('iso22301.soa');
				Route::post('iso22301/soa/update', 'IsoServices\Iso22301\SoaController@update')->name('iso22301.soa.update');

				Route::get('iso22301/mrr', 'IsoServices\Iso22301\MrrController@index')->name('iso22301.mrr');

				Route::get('iso22301/mrr/show/{id}', 'IsoServices\Iso22301\MrrController@show')->name('iso22301.mrr.show');

				Route::get('iso22301/mrr/create', 'IsoServices\Iso22301\MrrController@create')->name('iso22301.mrr.create');
				Route::post('iso22301/mrr/store', 'IsoServices\Iso22301\MrrController@store')->name('iso22301.mrr.store');


				Route::get('iso22301/internalaudit', 'IsoServices\Iso22301\InternalAuditController@index')->name('iso22301.internalaudit');
				Route::get('iso22301/internalaudit/create', 'IsoServices\Iso22301\InternalAuditController@create')->name('iso22301.internalaudit.create');
				Route::post('iso22301/internalaudit/store', 'IsoServices\Iso22301\InternalAuditController@store')->name('iso22301.internalaudit.store');
				Route::get('iso22301/internalaudit/{internalaudit}/edit', 'IsoServices\Iso22301\InternalAuditController@edit')->name('iso22301.internalaudit.edit');
				Route::post('iso22301/internalaudit/update/{id}', 'IsoServices\Iso22301\InternalAuditController@update')->name('iso22301.internalaudit.update');

				Route::get('iso22301/internalaudit/{internalaudit}/pdf', 'IsoServices\Iso22301\InternalAuditController@pdf')->name('iso22301.internalaudit.pdf');

				Route::get('iso22301/mrr/circular_create', 'IsoServices\Iso22301\MrrController@circular_create')->name('iso22301.mrr.circular_create');
				Route::post('iso22301/mrr/circular_store', 'IsoServices\Iso22301\MrrController@circular_store')->name('iso22301.mrr.circular_store');
				Route::get('iso22301/mrr/circular_edit/{id?}', 'IsoServices\Iso22301\MrrController@circular_edit')->name('iso22301.mrr.circular_edit');
				Route::post('iso22301/mrr/circular_update/{id?}', 'IsoServices\Iso22301\MrrController@circular_update')->name('iso22301.mrr.circular_update');
				//Framework

				Route::get('privacy-services/framework/dpdp', 'PrivacyServices\Framework\DpdpController@index')->name('framework.dpdp');
				Route::get('privacy-services/framework/pdp', 'PrivacyServices\Framework\PdpController@index')->name('framework.pdp');
				Route::get('privacy-services/framework/dpdp/self-assessment', 'PrivacyServices\Framework\DpdpController@Selfassessment')->name('framework.dpdp.selfassessment');
                Route::get('privacy-services/framework/dpdp/program-tracker', 'PrivacyServices\Framework\DpdpController@ProgramTracker')->name('framework.dpdp.programtracker');

				// Data Management
				Route::get('privacy-services/data-management/inventory', 'PrivacyServices\DataManagement\InventoryController@index')->name('data_management.inventory');
				Route::get('privacy-services/data-management/classification', 'PrivacyServices\DataManagement\ClassificationController@index')->name('data_management.classification');
				Route::get('privacy-services/data-management/data-dictionary', 'PrivacyServices\DataManagement\DataDictionaryController@index')->name('data_management.datadictionary');

				// Risk Assessment
				Route::get('privacy-services/risk-assessment/dpia', 'PrivacyServices\RiskAssessment\DpiaController@index')->name('risk_assessment.dpia');
				// dpia
				Route::get('privacy-services/risk-assessment/dpia2', 'PrivacyServices\RiskAssessment\DpiaController@index2')->name('risk_assessment.dpia2');
				Route::get('privacy-services/risk-assessment/dpia2/create', 'PrivacyServices\RiskAssessment\DpiaController@create')->name('risk_assessment.dpia2.create');
				Route::post('privacy-services/risk-assessment/dpia2/store', 'PrivacyServices\RiskAssessment\DpiaController@store')->name('risk_assessment.dpia2.store');
				Route::get('privacy-services/risk-assessment/dpia2/{dpia}/edit', 'PrivacyServices\RiskAssessment\DpiaController@edit')->name('risk_assessment.dpia2.edit');
				Route::post('privacy-services/risk-assessment/dpia2/update/{id}', 'PrivacyServices\RiskAssessment\DpiaController@updateData')->name('risk_assessment.dpia2.update');
				Route::get('/get-notes-history/{questionId}/{dpia}', 'PrivacyServices\RiskAssessment\DpiaController@getNotesHistory')->name('get-dpia-notes');

				Route::get('privacy-services/risk-assessment/dpia2/{dpia}/', 'PrivacyServices\RiskAssessment\DpiaController@edit')->name('risk_assessment.dpia2.edit');

				Route::post('privacy-services/risk-assessment/dpia/update', 'PrivacyServices\RiskAssessment\DpiaController@update')->name('risk_assessment.dpia.update');
				Route::get('privacy-services/risk-assessment/tra', 'PrivacyServices\RiskAssessment\TraController@index')->name('risk_assessment.tra');

				// Store TIA records
				Route::post('privacy-services/risk-assessment/tra', 'PrivacyServices\RiskAssessment\TraController@store')->name('risk_assessment.tra.store');

				Route::get('privacy-services/risk-assessment/raa', 'PrivacyServices\RiskAssessment\RaaController@index')->name('risk_assessment.raa');
				Route::get('privacy-services/risk-assessment/tia', 'PrivacyServices\RiskAssessment\TiaController@index')->name('risk_assessment.tia');
				Route::get('privacy-services/risk-assessment/tia/create', 'PrivacyServices\RiskAssessment\TiaController@create')->name('risk_assessment.tia.create');
				Route::any('privacy-services/risk-assessment/tia/update/{id?}', 'PrivacyServices\RiskAssessment\TiaController@update')->name('risk_assessment.tia.update');
				Route::get('privacy-services/risk-assessment/tia/edit/{id}', 'PrivacyServices\RiskAssessment\TiaController@edit')->name('risk_assessment.tia.edit');


				Route::get('privacy-services/risk-assessment/pbd', 'PrivacyServices\RiskAssessment\PbdController@index')->name('risk_assessment.pbd');
				Route::get('privacy-services/risk-assessment/pbd/create', 'PrivacyServices\RiskAssessment\PbdController@create')->name('risk_assessment.pbd.create');

				Route::post('privacy-services/risk-assessment/pbd/store', 'PrivacyServices\RiskAssessment\PbdController@store')->name('risk_assessment.pbd.store');

				Route::get('privacy-services/compliance/pbd/{pbd}/edit', 'PrivacyServices\RiskAssessment\PbdController@edit')->name('risk_assessment.pbd.edit');
				Route::post('privacy-services/risk-assessment/pbd/update/{id}', 'PrivacyServices\RiskAssessment\PbdController@update')->name('risk_assessment.pbd.update');

				//Compliance
				Route::get('privacy-services/compliance/internalaudit', 'PrivacyServices\Compliance\InternalAuditController@index')->name('privacyservices.compliance.internalaudit');
				Route::get('privacy-services/compliance/internalaudit/create', 'PrivacyServices\Compliance\InternalAuditController@create')->name('privacyservices.compliance.internalaudit.create');
				Route::post('privacy-services/compliance/internalaudit/store', 'PrivacyServices\Compliance\InternalAuditController@store')->name('privacyservices.compliance.internalaudit.store');
				Route::get('privacy-services/compliance/internalaudit/{internalaudit}/edit', 'PrivacyServices\Compliance\InternalAuditController@edit')->name('privacyservices.compliance.internalaudit.edit');
				Route::post('privacy-services/compliance/internalaudit/update/{id}', 'PrivacyServices\Compliance\InternalAuditController@update')->name('privacyservices.compliance.internalaudit.update');

				Route::get('privacy-services/compliance/internalaudit/{internalaudit}/pdf', 'PrivacyServices\Compliance\InternalAuditController@pdf')->name('privacyservices.compliance.internalaudit.pdf');


				Route::get('privacy-services/compliance/ropa', 'PrivacyServices\Compliance\RopaController@index')->name('privacy_services.compliance.ropa');
				Route::get('privacy-services/compliance/ropa/create', 'PrivacyServices\Compliance\RopaController@create')->name('privacy_services.compliance.ropa.create');
				Route::post('privacy-services/compliance/ropa/update/{id?}', 'PrivacyServices\Compliance\RopaController@update')->name('privacy_services.compliance.ropa.update');
				Route::get('privacy-services/compliance/ropa/edit/{id}', 'PrivacyServices\Compliance\RopaController@edit')->name('privacy_services.compliance.ropa.edit');

				Route::get('privacy-services/compliance/processing', 'PrivacyServices\Compliance\RopaController@processing')->name('privacy_services.compliance.ropa_processing');
				Route::get('privacy-services/compliance/template/{id}', 'PrivacyServices\Compliance\RopaController@template')->name('privacy_services.compliance.ropa_template');
				Route::get('privacy-services/compliance/get-processes/{departmentId}', 'PrivacyServices\Compliance\RopaController@getProcessesByDepartment')->name('privacy_services.compliance.getProcessesByDepartment');
				Route::post('privacy-services/compliance/get-subCategories', 'PrivacyServices\Compliance\RopaController@getSubCategories')->name('privacy_services.compliance.getSubCategories');
				Route::post('privacy-services/compliance/ropa/template/updateTemplate', 'PrivacyServices\Compliance\RopaController@updateTemplate')->name('privacy_services.compliance.ropa.updateTemplate');

				Route::get('privacy-services/compliance/consent', 'PrivacyServices\Compliance\ConsentController@index')->name('compliance.consent');
				Route::get('privacy-services/compliance/dsar/website-dsar', 'PrivacyServices\Compliance\Dsar\WebsiteDsarController@index')->name('compliance.dsar.website_dsar');
				Route::get('privacy-services/compliance/dsar/email-dsar', 'PrivacyServices\Compliance\Dsar\EmailDsarController@index')->name('compliance.dsar.email_dsar');
				Route::get('privacy-services/compliance/breach', 'PrivacyServices\Compliance\BreachController@index')->name('compliance.breach');



				/*Route::get('privacy-services/compliance/dsar', 'PrivacyServices\Compliance\DsarController@index')->name('compliance.dsar');*/
				//Privacy Services->compliance->dsar
				Route::get('privacy-services/compliance/dsar', 'PrivacyServices\Compliance\DsarController@index')->name('privacy_services.compliance.dsar.index');
				Route::get('privacy-services/compliance/dsar/create', 'PrivacyServices\Compliance\DsarController@create')->name('privacy_services.compliance.dsar.create');
				Route::post('privacy-services/compliance/dsar/store', 'PrivacyServices\Compliance\DsarController@store')->name('privacy_services.compliance.dsar.store');
				Route::get('privacy-services/compliance/dsar/{dsar}/edit', 'PrivacyServices\Compliance\DsarController@edit')->name('privacy_services.compliance.dsar.edit');
				Route::post('privacy-services/compliance/dsar/update/{id}', 'PrivacyServices\Compliance\DsarController@update')->name('privacy_services.compliance.dsar.update');

				//Framework Management 
				//soa
				Route::get('framework-management/iso27001/soa', 'FrameworkManage\IsoServices\Iso27001\SoaController@index')->name('framework.management.iso27001.soa');
				Route::post('framework-management/iso27001/soa/update', 'FrameworkManage\IsoServices\Iso27001\SoaController@update')->name('framework.management.iso27001.soa.update');

				// mrr
				Route::get('framework-management/iso27001/mrr', 'FrameworkManage\IsoServices\Iso27001\MrrController@index')->name('framework.management.iso27001.mrr');
				Route::get('framework-management/iso27001/mrr/show/{id}', 'FrameworkManage\IsoServices\Iso27001\MrrController@show')->name('framework.management.iso27001.mrr.show');
				Route::get('framework-management/iso27001/mrr/create', 'FrameworkManage\IsoServices\Iso27001\MrrController@create')->name('framework.management.iso27001.mrr.create');
				Route::post('framework-management/iso27001/mrr/store', 'FrameworkManage\IsoServices\Iso27001\MrrController@store')->name('framework.management.iso27001.mrr.store');

				// internal audit
				Route::get('framework-management/iso27001/internalaudit', 'FrameworkManage\IsoServices\Iso27001\InternalAuditController@index')->name('framework.management.iso27001.internalaudit');
				Route::get('framework-management/iso27001/internalaudit/create', 'FrameworkManage\IsoServices\Iso27001\InternalAuditController@create')->name('framework.management.iso27001.internalaudit.create');
				Route::post('framework-management/iso27001/internalaudit/store', 'FrameworkManage\IsoServices\Iso27001\InternalAuditController@store')->name('framework.management.iso27001.internalaudit.store');
				Route::get('framework-management/iso27001/internalaudit/{internalaudit}/edit', 'FrameworkManage\IsoServices\Iso27001\InternalAuditController@edit')->name('framework.management.iso27001.internalaudit.edit');
				Route::post('framework-management/iso27001/internalaudit/update/{id}', 'FrameworkManage\IsoServices\Iso27001\InternalAuditController@update')->name('framework.management.iso27001.internalaudit.update');

				Route::get('framework-management/iso27001/internalaudit/{internalaudit}/pdf', 'FrameworkManage\IsoServices\Iso27001\InternalAuditController@pdf')->name('framework.management.iso27001.internalaudit.pdf');


				// DGL Section

				//Framework Management 
				//soa
				Route::get('framework-management/dgl/iso27001/soa', 'FrameworkManage\dgl\IsoServices\Iso27001\SoaController@index')->name('framework.management.dgl.iso27001.soa');
				Route::post('framework-management/iso27001/soa/update', 'FrameworkManage\dgl\IsoServices\Iso27001\SoaController@update')->name('framework.management.iso27001.soa.update');

				// mrr
				Route::get('framework-management/dgl/iso27001/mrr', 'FrameworkManage\dgl\IsoServices\Iso27001\MrrController@index')->name('framework.management.dgl.iso27001.mrr');
				Route::get('framework-management/dgl/iso27001/mrr/show/{id}', 'FrameworkManage\dgl\IsoServices\Iso27001\MrrController@show')->name('framework.management.dgl.iso27001.mrr.show');
				Route::get('framework-management/dgl/iso27001/mrr/create', 'FrameworkManage\dgl\IsoServices\Iso27001\MrrController@create')->name('framework.management.dgl.iso27001.mrr.create');
				Route::post('framework-management/dgl/iso27001/mrr/store', 'FrameworkManage\dgl\IsoServices\Iso27001\MrrController@store')->name('framework.management.dgl.iso27001.mrr.store');

				// internal audit
				Route::get('framework-management/dgl/iso27001/internalaudit', 'FrameworkManage\dgl\IsoServices\Iso27001\InternalAuditController@index')->name('framework.management.dgl.iso27001.internalaudit');
				Route::get('framework-management/dgl/iso27001/internalaudit/create', 'FrameworkManage\dgl\IsoServices\Iso27001\InternalAuditController@create')->name('framework.management.dgl.iso27001.internalaudit.create');
				Route::post('framework-management/dgl/iso27001/internalaudit/store', 'FrameworkManage\dgl\IsoServices\Iso27001\InternalAuditController@store')->name('framework.management.dgl.iso27001.internalaudit.store');
				Route::get('framework-management/dgl/iso27001/internalaudit/{internalaudit}/edit', 'FrameworkManage\dgl\IsoServices\Iso27001\InternalAuditController@edit')->name('framework.management.dgl.iso27001.internalaudit.edit');
				Route::post('framework-management/dgl/iso27001/internalaudit/update/{id}', 'FrameworkManage\dgl\IsoServices\Iso27001\InternalAuditController@update')->name('framework.management.dgl.iso27001.internalaudit.update');

				Route::get('framework-management/dgl/iso27001/internalaudit/{internalaudit}/pdf', 'FrameworkManage\dgl\IsoServices\Iso27001\InternalAuditController@pdf')->name('framework.management.dgl.iso27001.internalaudit.pdf');

				// dpdp section 

				//soa
				Route::get('framework-management/dpindia/iso27001/soa', 'FrameworkManage\dpindia\IsoServices\Iso27001\SoaController@index')->name('framework.management.dpindia.iso27001.soa');
				Route::post('framework-management/dpindia/iso27001/soa/update', 'FrameworkManage\dpindia\IsoServices\Iso27001\SoaController@update')->name('framework.management.iso27001.soa.update');

				// mrr
				Route::get('framework-management/dpindia/iso27001/mrr', 'FrameworkManage\dpindia\IsoServices\Iso27001\MrrController@index')->name('framework.management.dpindia.iso27001.mrr');
				Route::get('framework-management/dpindia/iso27001/mrr/show/{id}', 'FrameworkManage\dpindia\IsoServices\Iso27001\MrrController@show')->name('framework.management.dpindia.iso27001.mrr.show');
				Route::get('framework-management/dpindia/iso27001/mrr/create', 'FrameworkManage\dpindia\IsoServices\Iso27001\MrrController@create')->name('framework.management.dpindia.iso27001.mrr.create');
				Route::post('framework-management/dpindia/iso27001/mrr/store', 'FrameworkManage\dpindia\IsoServices\Iso27001\MrrController@store')->name('framework.management.dpindia.iso27001.mrr.store');

				// internal audit
				Route::get('framework-management/dpindia/iso27001/internalaudit', 'FrameworkManage\dpindia\IsoServices\Iso27001\InternalAuditController@index')->name('framework.management.dpindia.iso27001.internalaudit');
				Route::get('framework-management/dpindia/iso27001/internalaudit/create', 'FrameworkManage\dpindia\IsoServices\Iso27001\InternalAuditController@create')->name('framework.management.dpindia.iso27001.internalaudit.create');
				Route::post('framework-management/dpindia/iso27001/internalaudit/store', 'FrameworkManage\dpindia\IsoServices\Iso27001\InternalAuditController@store')->name('framework.management.dpindia.iso27001.internalaudit.store');
				Route::get('framework-management/dpindia/iso27001/internalaudit/{internalaudit}/edit', 'FrameworkManage\dpindia\IsoServices\Iso27001\InternalAuditController@edit')->name('framework.management.dpindia.iso27001.internalaudit.edit');
				Route::post('framework-management/dpindia/iso27001/internalaudit/update/{id}', 'FrameworkManage\dpindia\IsoServices\Iso27001\InternalAuditController@update')->name('framework.management.dpindia.iso27001.internalaudit.update');

				Route::get('framework-management/dpindia/iso27001/internalaudit/{internalaudit}/pdf', 'FrameworkManage\dpindia\IsoServices\Iso27001\InternalAuditController@pdf')->name('framework.management.dpindia.iso27001.internalaudit.pdf');


				// Hippa Section Start 

				//soa
				Route::get('framework-management/hipusa/iso27001/soa', 'FrameworkManage\hipusa\IsoServices\Iso27001\SoaController@index')->name('framework.management.hipusa.iso27001.soa');
				Route::post('framework-management/hipusa/iso27001/soa/update', 'FrameworkManage\hipusa\IsoServices\Iso27001\SoaController@update')->name('framework.management.iso27001.soa.update');

				// mrr
				Route::get('framework-management/hipusa/iso27001/mrr', 'FrameworkManage\hipusa\IsoServices\Iso27001\MrrController@index')->name('framework.management.hipusa.iso27001.mrr');
				Route::get('framework-management/hipusa/iso27001/mrr/show/{id}', 'FrameworkManage\hipusa\IsoServices\Iso27001\MrrController@show')->name('framework.management.hipusa.iso27001.mrr.show');
				Route::get('framework-management/hipusa/iso27001/mrr/create', 'FrameworkManage\hipusa\IsoServices\Iso27001\MrrController@create')->name('framework.management.hipusa.iso27001.mrr.create');
				Route::post('framework-management/hipusa/iso27001/mrr/store', 'FrameworkManage\hipusa\IsoServices\Iso27001\MrrController@store')->name('framework.management.hipusa.iso27001.mrr.store');

				// internal audit
				Route::get('framework-management/hipusa/iso27001/internalaudit', 'FrameworkManage\hipusa\IsoServices\Iso27001\InternalAuditController@index')->name('framework.management.hipusa.iso27001.internalaudit');
				Route::get('framework-management/hipusa/iso27001/internalaudit/create', 'FrameworkManage\hipusa\IsoServices\Iso27001\InternalAuditController@create')->name('framework.management.hipusa.iso27001.internalaudit.create');
				Route::post('framework-management/hipusa/iso27001/internalaudit/store', 'FrameworkManage\hipusa\IsoServices\Iso27001\InternalAuditController@store')->name('framework.management.hipusa.iso27001.internalaudit.store');
				Route::get('framework-management/hipusa/iso27001/internalaudit/{internalaudit}/edit', 'FrameworkManage\hipusa\IsoServices\Iso27001\InternalAuditController@edit')->name('framework.management.hipusa.iso27001.internalaudit.edit');
				Route::post('framework-management/hipusa/iso27001/internalaudit/update/{id}', 'FrameworkManage\hipusa\IsoServices\Iso27001\InternalAuditController@update')->name('framework.management.hipusa.iso27001.internalaudit.update');

				Route::get('framework-management/hipusa/iso27001/internalaudit/{internalaudit}/pdf', 'FrameworkManage\hipusa\IsoServices\Iso27001\InternalAuditController@pdf')->name('framework.management.hipusa.iso27001.internalaudit.pdf');






				// pdpl Section Start 
				Route::get('ksa-compliance/pdpl', 'KSA_compliance\pdpl\PdplController@index')->name('ksa_compliance.pdpl.index');
				Route::get('ksa-compliance/pdpl/system-evaluation', 'KSA_compliance\pdpl\PdplController@system_evaluation')->name('ksa_compliance.pdpl.system_evaluation');
				Route::post('ksa-compliance/pdpl/system-evaluation-store', 'KSA_compliance\pdpl\PdplController@system_evaluation_store')->name('ksa_compliance.pdpl.system_evaluation_store');

                Route::get('ksa-compliance/pdpl/ndmo', 'KSA_compliance\pdpl\PdplController@NDMOcompliance')->name('ksa_compliance.pdpl.NDMO');
                Route::get('ksa-compliance/pdpl/self-assessment', 'KSA_compliance\pdpl\PdplController@Selfassessment')->name('ksa_compliance.pdpl.Selfassessment');

				Route::get('ksa-compliance/pdpl/evaluation-regulation', 'KSA_compliance\pdpl\PdplController@evaluation_regulation')->name('ksa_compliance.pdpl.evaluation_regulation');
				Route::get('ksa-compliance/nca-ecc', 'KSA_compliance\nca_ecc\NcaEccController@index')->name('ksa_compliance.nca_ecc.nca_ecc_index');

				//soa
				Route::get('framework-management/pdpl/iso27001/soa', 'FrameworkManage\pdpl\IsoServices\Iso27001\SoaController@index')->name('framework.management.pdpl.iso27001.soa');
				Route::post('framework-management/pdpl/iso27001/soa/update', 'FrameworkManage\pdpl\IsoServices\Iso27001\SoaController@update')->name('framework.management.iso27001.soa.update');

				// mrr
				Route::get('framework-management/pdpl/iso27001/mrr', 'FrameworkManage\pdpl\IsoServices\Iso27001\MrrController@index')->name('framework.management.pdpl.iso27001.mrr');
				Route::get('framework-management/pdpl/iso27001/mrr/show/{id}', 'FrameworkManage\pdpl\IsoServices\Iso27001\MrrController@show')->name('framework.management.pdpl.iso27001.mrr.show');
				Route::get('framework-management/pdpl/iso27001/mrr/create', 'FrameworkManage\pdpl\IsoServices\Iso27001\MrrController@create')->name('framework.management.pdpl.iso27001.mrr.create');
				Route::post('framework-management/pdpl/iso27001/mrr/store', 'FrameworkManage\pdpl\IsoServices\Iso27001\MrrController@store')->name('framework.management.pdpl.iso27001.mrr.store');

				// internal audit
				Route::get('framework-management/pdpl/iso27001/internalaudit', 'FrameworkManage\pdpl\IsoServices\Iso27001\InternalAuditController@index')->name('framework.management.pdpl.iso27001.internalaudit');
				Route::get('framework-management/pdpl/iso27001/internalaudit/create', 'FrameworkManage\pdpl\IsoServices\Iso27001\InternalAuditController@create')->name('framework.management.pdpl.iso27001.internalaudit.create');
				Route::post('framework-management/pdpl/iso27001/internalaudit/store', 'FrameworkManage\pdpl\IsoServices\Iso27001\InternalAuditController@store')->name('framework.management.pdpl.iso27001.internalaudit.store');
				Route::get('framework-management/pdpl/iso27001/internalaudit/{internalaudit}/edit', 'FrameworkManage\pdpl\IsoServices\Iso27001\InternalAuditController@edit')->name('framework.management.pdpl.iso27001.internalaudit.edit');
				Route::post('framework-management/pdpl/iso27001/internalaudit/update/{id}', 'FrameworkManage\pdpl\IsoServices\Iso27001\InternalAuditController@update')->name('framework.management.pdpl.iso27001.internalaudit.update');

				Route::get('framework-management/pdpl/iso27001/internalaudit/{internalaudit}/pdf', 'FrameworkManage\pdpl\IsoServices\Iso27001\InternalAuditController@pdf')->name('framework.management.pdpl.iso27001.internalaudit.pdf');

				// internal audit
				Route::get('ksa-compliance/dmf', 'KSA_compliance\dmf\DmfController@index')->name('ksa_compliance.dmf');
				Route::get('ksa-compliance/dmf/specification/{id}', 'KSA_compliance\dmf\DmfController@specification')->name('ksa_compliance.specification');
				Route::get('ksa-compliance/dmf/specification/create/{id}/{year?}', 'KSA_compliance\dmf\DmfController@create')->name('ksa_compliance.create');
				Route::post('ksa-compliance/dmf/specification/store', 'KSA_compliance\dmf\DmfController@store')->name('ksa_compliance.store');

				Route::get('ksa-compliance/csf', 'KSA_compliance\csf\CsfController@index')->name('ksa_compliance.csf');
				Route::get('ksa-compliance/csf/specification/{id}', 'KSA_compliance\csf\CsfController@specification')->name('ksa_compliance.csf.specification');
				Route::get('ksa-compliance/csf/specification/create/{id}/{year?}', 'KSA_compliance\csf\CsfController@create')->name('ksa_compliance.csf.create');
				Route::post('ksa-compliance/csf/specification/store', 'KSA_compliance\csf\CsfController@store')->name('ksa_compliance.csf.store');

				Route::resource('package_masters', 'PackageMasterController');

				Route::get('indian-compliance/dia', 'IndianCompliance\DiaController@index')->name('indian_compliance.dia.index');
				Route::get('indian-compliance/idrai', 'IndianCompliance\IdraiMandatesController@index')->name('indian_compliance.idrai.index');
				Route::get('indian-compliance/rbi', 'IndianCompliance\RbiMandatesController@index')->name('indian_compliance.rbi.index');


				Route::get('indian-compliance/sebi-cs', 'IndianCompliance\SebiCsFrameworkController@index')->name('indian_compliance.sebiCs.index');
				Route::get('indian-compliance/sebi-cs/basic', 'IndianCompliance\SebiCsFrameworkController@basic')->name('indian_compliance.sebiCs.basic');
				Route::post('indian-compliance/sebi-cs/basic/store', 'IndianCompliance\SebiCsFrameworkController@basic_store')->name('indian_compliance.sebiCs.basic_store');

				Route::get('indian-compliance/sebi-cs/general', 'IndianCompliance\SebiCsFrameworkController@general')->name('indian_compliance.sebiCs.general');
				Route::post('indian-compliance/sebi-cs/general/store', 'IndianCompliance\SebiCsFrameworkController@generalstore')->name('indian_compliance.sebiCs.generalstore');
				Route::get('indian-compliance/sebi-cs/standard', 'IndianCompliance\SebiCsFrameworkController@standard')->name('indian_compliance.sebiCs.standard');
				Route::get('indian-compliance/sebi-cs/guideline', 'IndianCompliance\SebiCsFrameworkController@guideline')->name('indian_compliance.sebiCs.guideline');
				Route::post('indian-compliance/sebi-cs/guideline/store', 'IndianCompliance\SebiCsFrameworkController@guidelineStore')->name('indian_compliance.sebiCs.guidelineStore');
				Route::get('indian-compliance/sebi-cs/compliance/formats', 'IndianCompliance\SebiCsFrameworkController@compliance_formats')->name('indian_compliance.sebiCs.compliance_formats');
				Route::post('indian-compliance/sebi-cs/compliance/link/report', 'IndianCompliance\SebiCsFrameworkController@compliance_link_report')->name('indian_compliance.sebiCs.compliance_link_report');
				Route::get('indian-compliance/sebi-cs/annexures', 'IndianCompliance\SebiCsFrameworkController@annexures')->name('indian_compliance.sebiCs.annexures');


				Route::get('indian-compliance/sebi-cs/CyberResilienceGoal/{id?}', 'IndianCompliance\SebiCsFrameworkController@cyberResilienceGoal')->name('indian_compliance.sebiCs.cyberResilienceGoal');
				Route::get('indian-compliance/sebi-cs/CyberResilienceGoal/CybersecurityFunction/{id?}/{pid?}', 'IndianCompliance\SebiCsFrameworkController@cybersecurityFunction')->name('indian_compliance.sebiCs.cybersecurityFunction');
				Route::get('indian-compliance/sebi-cs/CyberResilienceGoal/CybersecurityFunction/create/{id?}/{pid?}', 'IndianCompliance\SebiCsFrameworkController@create')->name('indian_compliance.sebiCs.create');
				Route::post('indian-compliance/sebi-cs/CyberResilienceGoal/CybersecurityFunction/store', 'IndianCompliance\SebiCsFrameworkController@store')->name('indian_compliance.sebiCs.store');


				Route::get('indian-compliance/trai', 'IndianCompliance\TraiMandatesController@index')->name('indian_compliance.trai.index');

				Route::get('indian-compliance/technical', 'IndianCompliance\Vapt\TechnicalController@index')->name('indian_compliance.technical.index');
				Route::get('indian-compliance/technical/download', 'IndianCompliance\Vapt\TechnicalController@downloadReport')->name('indian_compliance.technical.downloadReport');
				Route::get('indian-compliance/technical/show', 'IndianCompliance\Vapt\TechnicalController@reportShow')->name('indian_compliance.technical.reportShow');
				Route::get('indian-compliance/technical/finding/report/show', 'IndianCompliance\Vapt\TechnicalController@findingreportShow')->name('indian_compliance.technical.findingreportShow');
				Route::get('indian-compliance/technical/finding/report/download', 'IndianCompliance\Vapt\TechnicalController@downloadfindingReport')->name('indian_compliance.technical.downloadfindingReport');
				Route::get('indian-compliance/technical/asset/class/impact/report/show', 'IndianCompliance\Vapt\TechnicalController@asset_class_impact_reportShow')->name('indian_compliance.technical.asset_class_impact_reportShow');
				Route::get('indian-compliance/technical/asset/class/impact/report/download', 'IndianCompliance\Vapt\TechnicalController@downloadAssetClassImpactReport')->name('indian_compliance.technical.downloadAssetClassImpactReport');
				Route::get('indian-compliance/technical/BIA/report/show', 'IndianCompliance\Vapt\TechnicalController@biareportShow')->name('indian_compliance.technical.biareportShow');
				Route::get('indian-compliance/technical/BIA/report/download', 'IndianCompliance\Vapt\TechnicalController@downloadBIAReport')->name('indian_compliance.technical.downloadBIAReport');

				Route::get('indian-compliance/technical/vapt/dashboard', 'IndianCompliance\Vapt\TechnicalController@vapt_dashboard')->name('indian_compliance.technical.vapt_dashboard');
				Route::get('indian-compliance/technical/create', 'IndianCompliance\Vapt\TechnicalController@create')->name('indian_compliance.technical.create');
				Route::post('indian-compliance/technical/store', 'IndianCompliance\Vapt\TechnicalController@store')->name('indian_compliance.technical.store');
				Route::get('indian-compliance/technical/edit/{id?}', 'IndianCompliance\Vapt\TechnicalController@edit')->name('indian_compliance.technical.edit');
				Route::post('indian-compliance/technical/update', 'IndianCompliance\Vapt\TechnicalController@update')->name('indian_compliance.technical.update');

				Route::get('indian-compliance/technical-details/create/{id?}', 'IndianCompliance\Vapt\TechnicalController@detailCreate')->name('indian_compliance.technical.detailCreate');

				Route::get('indian-compliance/technical/finding/list/{id?}', 'IndianCompliance\Vapt\TechnicalController@findingList')->name('indian_compliance.technical.findingList');
				Route::get('indian-compliance/technical/finding/create/{id?}', 'IndianCompliance\Vapt\TechnicalController@findingCreate')->name('indian_compliance.technical.findingCreate');
				Route::post('indian-compliance/technical/finding/Store', 'IndianCompliance\Vapt\TechnicalController@findingStore')->name('indian_compliance.technical.findingStore');
				Route::get('indian-compliance/technical/finding/Edit/{id?}', 'IndianCompliance\Vapt\TechnicalController@findingEdit')->name('indian_compliance.technical.findingEdit');
				Route::post('indian-compliance/technical/finding/FindingUpdate', 'IndianCompliance\Vapt\TechnicalController@findingUpdate')->name('indian_compliance.technical.findingUpdate');
				Route::get('indian-compliance/technical/finding/show/{id?}', 'IndianCompliance\Vapt\TechnicalController@findingshow')->name('indian_compliance.technical.findingshow');

				Route::get('indian-compliance/technical/asset-class-impact/list/{id?}', 'IndianCompliance\Vapt\TechnicalController@assetClassImpactList')->name('indian_compliance.technical.assetClassImpactList');
				Route::get('indian-compliance/technical/assetClassImpact/create/{id?}', 'IndianCompliance\Vapt\TechnicalController@assetClassImpactCreate')->name('indian_compliance.technical.assetClassImpactCreate');
				Route::post('indian-compliance/technical/assetClassImpact/assetClassImpactStore', 'IndianCompliance\Vapt\TechnicalController@assetClassImpactStore')->name('indian_compliance.technical.assetClassImpactStore');
				Route::get('indian-compliance/technical/assetClassImpact/Edit/{id?}', 'IndianCompliance\Vapt\TechnicalController@assetClassImpactEdit')->name('indian_compliance.technical.assetClassImpactEdit');
				Route::post('indian-compliance/technical/assetClassImpact/assetClassImpactUpdate', 'IndianCompliance\Vapt\TechnicalController@assetClassImpactUpdate')->name('indian_compliance.technical.assetClassImpactUpdate');

				Route::get('indian-compliance/technical/vapt/bia/list/{id?}', 'IndianCompliance\Vapt\TechnicalController@biaList')->name('indian_compliance.technical.biaList');
				Route::get('indian-compliance/technical/vapt/bia/create', 'IndianCompliance\Vapt\TechnicalController@biaCreate')->name('indian_compliance.technical.biaCreate');
				Route::post('indian-compliance/technical/vapt/bia/Store', 'IndianCompliance\Vapt\TechnicalController@biaStore')->name('indian_compliance.technical.biaStore');

				Route::get('indian-compliance/technical/vapt/report/{id?}', 'IndianCompliance\Vapt\TechnicalController@vapt_report')->name('indian_compliance.technical.report.vapt_report');
				Route::get('indian-compliance/technical/vapt/finding-report', 'IndianCompliance\Vapt\TechnicalController@vapt_finding_report')->name('indian_compliance.technical.report.vapt_finding_report');

				Route::get('indian-compliance/non-technical', 'IndianCompliance\Vapt\NonTechnicalController@index')->name('indian_compliance.nontechnical.index');
				// 

				Route::get('process-management/im/record-incident', 'ProcessManagement\IncidentManagementController@index')->name('process_management.im.index');
				Route::get('process-management/im/record-incident/create/{id?}', 'ProcessManagement\IncidentManagementController@create')->name('process_management.im.create');
				Route::post('process-management/im/record-incident/store', 'ProcessManagement\IncidentManagementController@store')->name('process_management.im.store');
				Route::get('process-management/im/record-incident/Classification_and_Triage/{id?}', 'ProcessManagement\IncidentManagementController@createClassificationTriage')->name('process_management.im.createClassificationTriage');
				Route::get('process-management/im/record-incident/Response_and_Containment/{id?}', 'ProcessManagement\IncidentManagementController@createResponseContainment')->name('process_management.im.createResponseContainment');
				Route::get('process-management/im/record-incident/Notification_and_Communication/{id?}', 'ProcessManagement\IncidentManagementController@createNotificationCommunication')->name('process_management.im.createNotificationCommunication');

				Route::get('process-management/im/record-incident/Resolution_and_Recovery/{id?}', 'ProcessManagement\IncidentManagementController@createResolutionRecovery')->name('process_management.im.createResolutionRecovery');
				Route::get('process-management/im/record-incident/Post-Incident_Analysis_and_Improvement/{id?}', 'ProcessManagement\IncidentManagementController@createPostIncidentAnalysisImprovement')->name('process_management.im.createPostIncidentAnalysisImprovement');
				Route::get('process-management/im/record-incident/Closure/{id?}', 'ProcessManagement\IncidentManagementController@createClosure')->name('process_management.im.createClosure');
				Route::get('process-management/im/record-incident/edit/{id?}', 'ProcessManagement\IncidentManagementController@edit')->name('process_management.im.edit');

				Route::get('process-management/im/high-level-process', 'ProcessManagement\IncidentManagementController@highlevelprocess')->name('process_management.im.highlevelprocess');
				Route::post('process-management/im/high-level-process/store', 'ProcessManagement\IncidentManagementController@highlevelprocessStore')->name('process_management.im.highlevelprocessStore');
				
				
				Route::get('qatar-compliance/qdb', 'QatarCompliance\QdbController@index')->name('qatar_compliance.qdb.index');
				Route::get('qatar-compliance/qdb/FSR', 'QatarCompliance\QdbController@FundamentalSecurityRequirement')->name('qatar_compliance.qdb.FundamentalSecurityRequirement');
				Route::post('qatar-compliance/qdb/FSR/store', 'QatarCompliance\QdbController@FundamentalSecurityRequirementStore')->name('qatar_compliance.qdb.FundamentalSecurityRequirementStore');
				
				Route::get('process-management/arm', 'ProcessManagement\AccessReviewManagementController@index')->name('process_management.arm.index');
				Route::get('process-management/bm', 'ProcessManagement\BreachManagementController@index')->name('process_management.bm.index');
				Route::get('process-management/cm', 'ProcessManagement\ChangeManagementController@index')->name('process_management.cm.index');
				Route::post('process-management/cm/standard-change-store', 'ProcessManagement\ChangeManagementController@standardChangeStore')->name('process_management.cm.standardChangeStore');
				Route::post('process-management/cm/{id}/update-status', 'ProcessManagement\ChangeManagementController@updateStatus')->name('process_management.cm.changeRequestUpdateStatus');
				Route::get('process-management/cm/{id}/details', 'ProcessManagement\ChangeManagementController@changeTrackerShow')->name('process_management.cm.changeTrackerShow');

				Route::get('process-management/cm/change-request', 'ProcessManagement\ChangeManagementController@changeRequestIndex')->name('process_management.cm.changeRequestIndex');
				Route::get('process-management/cm/change-request/create', 'ProcessManagement\ChangeManagementController@changeRequestCreate')->name('process_management.cm.changeRequestCreate');
				Route::post('process-management/cm/change-request/store', 'ProcessManagement\ChangeManagementController@changeRequestStore')->name('process_management.cm.changeRequestStore');
				Route::get('process-management/cm/change-request/edit/{id?}', 'ProcessManagement\ChangeManagementController@changeRequestEdit')->name('process_management.cm.changeRequestEdit');
				Route::post('process-management/cm/change-request/update', 'ProcessManagement\ChangeManagementController@changeRequestUpdate')->name('process_management.cm.changeRequestUpdate');
				Route::get('process-management/cm/change-request/show/{id?}', 'ProcessManagement\ChangeManagementController@changeRequestShow')->name('process_management.cm.changeRequestShow');
				Route::post('process-management/cm/change-request/UpdateStage/{id?}', 'ProcessManagement\ChangeManagementController@changeRequestUpdateStage')->name('process_management.cm.changeRequestUpdateStage');
				Route::get('process-management/cm/change-request/BIA/{id?}', 'ProcessManagement\ChangeManagementController@bia_list')->name('process_management.cm.bia_list');
				Route::get('process-management/cm/change-request/BIA/create/{change_request_id?}', 'ProcessManagement\ChangeManagementController@changeRequestBIACreate')->name('process_management.cm.changeRequestBIACreate');
				Route::post('process-management/cm/change-request/BIA/store', 'ProcessManagement\ChangeManagementController@changeRequestBIAStore')->name('process_management.cm.changeRequestBIAStore');
				Route::get('process-management/cm/change-request/Task/{change_request_id?}/{BIA_id?}', 'ProcessManagement\ChangeManagementController@changeRequestTaskList')->name('process_management.cm.changeRequestTaskList');
				Route::get('process-management/cm/change-request/Task/create/{change_request_id?}/{BIA_id?}', 'ProcessManagement\ChangeManagementController@changeRequestTaskCreate')->name('process_management.cm.changeRequestTaskCreate');
				Route::post('process-management/cm/change-request/Task/store', 'ProcessManagement\ChangeManagementController@changeRequestTaskStore')->name('process_management.cm.changeRequestTaskStore');
				Route::get('process-management/cm/change-request/Task/edit/{change_request_id?}/{id?}', 'ProcessManagement\ChangeManagementController@changeRequestTaskEdit')->name('process_management.cm.changeRequestTaskEdit');
				Route::post('process-management/cm/change-request/Task/update', 'ProcessManagement\ChangeManagementController@changeRequestTaskUpdate')->name('process_management.cm.changeRequestTaskUpdate');

				Route::get('process-management/cm/change-request/BIA/BIA-edit/{id?}', 'ProcessManagement\ChangeManagementController@changeRequestBIAEdit')->name('process_management.cm.changeRequestBIAEdit');
				Route::post('process-management/cm/change-request/BIA/update', 'ProcessManagement\ChangeManagementController@changeRequestBIAUpdate')->name('process_management.cm.changeRequestBIAUpdate');
				Route::get('process-management/cm/change-request/BIA/BIA-show/{id?}', 'ProcessManagement\ChangeManagementController@changeRequestBIAShow')->name('process_management.cm.changeRequestBIAShow');
				Route::delete('process-management/cm/change-request/BIA/BIA-delete/{id?}', 'ProcessManagement\ChangeManagementController@changeRequestBIADelete')->name('process_management.cm.changeRequestBIADelete');
				Route::delete('process-management/cm/change-request/Task/delete/{id?}', 'ProcessManagement\ChangeManagementController@changeRequestTaskDelete')->name('process_management.cm.changeRequestTaskDelete');


				Route::get('process-management/cnc', 'ProcessManagement\CommitteeAndCouncilsController@index')->name('process_management.cnc.index');
				Route::get('process-management/charter', 'ProcessManagement\CommitteeAndCouncilsController@indexCharter')->name('process_management.cnc.indexCharter');
				Route::get('process-management/council', 'ProcessManagement\CommitteeAndCouncilsController@indexCouncil')->name('process_management.cnc.indexCouncil');

				Route::get('process-management/charters/review', 'ProcessManagement\CharterController@review')->name('charters.review');
				Route::get('process-management/charters/review/charter/{id}', 'ProcessManagement\CharterController@charterReview')->name('charters.review.charter');
				Route::post('process-management/charters/update-stage/{id}', 'ProcessManagement\CharterController@updateCharterStage')->name('charters.charter.update_stage');
				Route::resource('process-management/charters', 'ProcessManagement\CharterController');

				Route::get('process-management/am/export', 'ProcessManagement\AssetManagementController@exportToExcel')->name('am.asset_export');
				Route::get('process-management/am/import', 'ProcessManagement\AssetManagementController@importToExcel')->name('am.asset_import');
				Route::post('process-management/am/import', 'ProcessManagement\AssetManagementController@uploadAssetsExcel')->name('am.uploadAssetsExcel');
				Route::resource('process-management/am', 'ProcessManagement\AssetManagementController');

				Route::get('process-management/am/hardware/export', 'ProcessManagement\AssetManagement\HardwareController@exportToExcel')->name('hardware.hardware_export');
				Route::resource('process-management/am/hardware', 'ProcessManagement\AssetManagement\HardwareController');
				Route::get('process-management/am/software/export', 'ProcessManagement\AssetManagement\SoftwareController@exportToExcel')->name('software.software_export');
				Route::resource('process-management/am/software', 'ProcessManagement\AssetManagement\SoftwareController');


				Route::get('iso27001/dashboard', 'IsoServices\Iso27001\DashboardController@dashboard')->name('iso27001.dashboard');
				Route::get('iso27001/dashboard/form/{id?}', 'IsoServices\Iso27001\DashboardController@dashboardform')->name('iso27001.dashboardform');
				Route::post('iso27001/dashboard/form/store', 'IsoServices\Iso27001\DashboardController@dashboardformstore')->name('iso27001.dashboard.formstore');
				Route::get('iso27001/dashboard/form-policy/{id?}/{did?}', 'IsoServices\Iso27001\DashboardController@dashboardformPolicy')->name('iso27001.dashboardformpolicy');
				Route::post('iso27001/dashboard/form-policy/store', 'IsoServices\Iso27001\DashboardController@dashboardformpolicystore')->name('iso27001.dashboard.formpolicystore');
				Route::get('iso27001/dashboard/form-Procedures/{id?}/{did?}', 'IsoServices\Iso27001\DashboardController@dashboardformProcedures')->name('iso27001.dashboardformProcedures');
				Route::post('iso27001/dashboard/form-Procedures/store', 'IsoServices\Iso27001\DashboardController@dashboardformProceduresstore')->name('iso27001.dashboardform.ProceduresStore');
				Route::get('iso27001/dashboard/form-Other-Document/{id?}/{did?}', 'IsoServices\Iso27001\DashboardController@dashboardformOtherDocument')->name('iso27001.dashboardformOtherDocument');
				Route::post('iso27001/dashboard/form-Other-Document/store', 'IsoServices\Iso27001\DashboardController@dashboardformOtherDocumentstore')->name('iso27001.dashboardform.OtherDocumentstore');


				Route::get('iso22301/dashboard', 'IsoServices\Iso22301\DashboardController@dashboard')->name('iso22301.dashboard');
				Route::get('iso22301/dashboard/form/{id?}', 'IsoServices\Iso22301\DashboardController@dashboardform')->name('iso22301.dashboardform');
				Route::post('iso22301/dashboard/form/store', 'IsoServices\Iso22301\DashboardController@dashboardformstore')->name('iso22301.dashboard.formstore');
				Route::get('iso22301/dashboard/form-policy/{id?}/{did?}', 'IsoServices\Iso22301\DashboardController@dashboardformPolicy')->name('iso22301.dashboardformpolicy');
				Route::post('iso22301/dashboard/form-policy/store', 'IsoServices\Iso22301\DashboardController@dashboardformpolicystore')->name('iso22301.dashboard.formpolicystore');
				Route::get('iso22301/dashboard/form-Procedures/{id?}/{did?}', 'IsoServices\Iso22301\DashboardController@dashboardformProcedures')->name('iso22301.dashboardformProcedures');
				Route::post('iso22301/dashboard/form-Procedures/store', 'IsoServices\Iso22301\DashboardController@dashboardformProceduresstore')->name('iso22301.dashboardform.ProceduresStore');
				Route::get('iso22301/dashboard/form-Other-Document/{id?}/{did?}', 'IsoServices\Iso22301\DashboardController@dashboardformOtherDocument')->name('iso22301.dashboardformOtherDocument');
				Route::post('iso22301/dashboard/form-Other-Document/store', 'IsoServices\Iso22301\DashboardController@dashboardformOtherDocumentstore')->name('iso22301.dashboardform.OtherDocumentstore');

				Route::get('iso27701/dashboard', 'IsoServices\Iso27701\DashboardController@dashboard')->name('iso27701.dashboard');
				Route::get('iso27701/dashboard/form/{id?}', 'IsoServices\Iso27701\DashboardController@dashboardform')->name('iso27701.dashboardform');
				Route::post('iso27701/dashboard/form/store', 'IsoServices\Iso27701\DashboardController@dashboardformstore')->name('iso27701.dashboard.formstore');
				Route::get('iso27701/dashboard/form-policy/{id?}/{did?}', 'IsoServices\Iso27701\DashboardController@dashboardformPolicy')->name('iso27701.dashboardformpolicy');
				Route::post('iso27701/dashboard/form-policy/store', 'IsoServices\Iso27701\DashboardController@dashboardformpolicystore')->name('iso27701.dashboard.formpolicystore');
				Route::get('iso27701/dashboard/form-Procedures/{id?}/{did?}', 'IsoServices\Iso27701\DashboardController@dashboardformProcedures')->name('iso27701.dashboardformProcedures');
				Route::post('iso27701/dashboard/form-Procedures/store', 'IsoServices\Iso27701\DashboardController@dashboardformProceduresstore')->name('iso27701.dashboardform.ProceduresStore');
				Route::get('iso27701/dashboard/form-Other-Document/{id?}/{did?}', 'IsoServices\Iso27701\DashboardController@dashboardformOtherDocument')->name('iso27701.dashboardformOtherDocument');
				Route::post('iso27701/dashboard/form-Other-Document/store', 'IsoServices\Iso27701\DashboardController@dashboardformOtherDocumentstore')->name('iso27701.dashboardform.OtherDocumentstore');

				Route::get('/iso27001/dashboard/control-category/{category}/{year?}', 'IsoServices\Iso27001\DashboardController@getControlCategoryDetails')->name('iso27001.controlCategoryDetails');
				Route::get('/iso22301/dashboard/control-category/{category}/{year?}', 'IsoServices\Iso22301\DashboardController@getControlCategoryDetails')->name('iso22301.controlCategoryDetails');
				Route::get('/iso27701/dashboard/control-category/{year?}', 'IsoServices\Iso27701\DashboardController@getControlCategoryDetails')->name('iso27701.controlCategoryDetails');

				Route::get('total-list', 'UsersController@totalUsersList')->name('total-list');
				Route::get('active-list', 'UsersController@activeUsersList')->name('active-list');
				Route::get('inactive-list', 'UsersController@inactiveUsersList')->name('inactive-list');
				Route::get('departments-list', 'UsersController@departmentList')->name('departments.list');

				Route::get('document-total-list', 'Documents\DocumentController@totalDocumentList')->name('documents.totalDocumentList');
				Route::get('document-approved-list', 'Documents\DocumentController@totalApprovedDocumentList')->name('documents.totalApprovedDocumentList');
				Route::get('document-approved-pending-list', 'Documents\DocumentController@totalApprovedPendingDocumentList')->name('documents.totalApprovedPendingDocumentList');
				

				Route::get('ticket/ticket-list', 'SupportController@technicalsupport')->name('support.technicalsupport');
				Route::get('ticket/account-support', 'SupportController@accountsupport')->name('support.accountsupport');

				Route::get('ticket/list', 'SupportController@supportList')->name('support.supportlist');

				Route::get('ticket/user-tikect-list', 'SupportController@supportUsersTicketList')->name('support.supportuserticketlist');

				Route::post('ticket/store', 'SupportController@ticketStore')->name('support.ticketstore');
				Route::get('ticket/edit/{id?}', 'SupportController@ticketEdit')->name('support.ticketEdit');
				Route::post('ticket/update/ticket_log', 'SupportController@updateTicketLog')->name('support.updateTicketLog');
				Route::get('ticket/generate-ticket-id', 'SupportController@generateTicketId')->name('support.generateTicketId');

				Route::get('ticket/ticket_log/{id?}', 'SupportController@showTicketLog')->name('support.showTicketLog');

				Route::get('hierarchy/index', 'HierarchyController@index')->name('hierarchy.index');

				Route::resource('risk/questionnaires', 'Risk\Questionnaire\QuestionnaireController');
				
				//BCM    
                Route::get('process-management/bcm', 'ProcessManagement\BusinessContinuityManagementController@index')->name('process_management.bcm.index');
                Route::get('process-management/bcm/business-continuity-plan', 'ProcessManagement\BusinessContinuityManagementController@businesscontinuityplan')->name('process_management.bcm.businesscontinuityplan.index');
                Route::get('process-management/bcm/disaster-recovery-strategy', 'ProcessManagement\BusinessContinuityManagementController@DisasterRecoveryStrategy')->name('process_management.bcm.DisasterRecoveryStrategy.index');
                Route::get('process-management/bcm/call-tree', 'ProcessManagement\BusinessContinuityManagementController@CallTree')->name('process_management.bcm.CallTree.index');
                Route::get('process-management/bcm/strategy-testing', 'ProcessManagement\BusinessContinuityManagementController@StrategyTesting')->name('process_management.bcm.StrategyTesting.index');
 
                //qnb  
                Route::get('qatar-compliance/qdb/nia-standard', 'QatarCompliance\NIAStandardController@index')->name('qatar_compliance.qdb.NIA');
                Route::get('qatar-compliance/qdb/ndc-policy', 'QatarCompliance\NDCPolicyController@index')->name('qatar_compliance.qdb.NDC');
                Route::get('qatar-compliance/qdb/ai-guidelines', 'QatarCompliance\AIGuidelinesController@index')->name('qatar_compliance.qdb.AI');
			});
		});
	});
});
