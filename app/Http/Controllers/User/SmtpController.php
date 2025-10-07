<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Smtp\UpdateSmtpRequest;
use App\Repositories\Tenants\TenantRepositoryInterface;
use App\Models\Tenant;
use App\Models\ActivityLog;

class SmtpController extends Controller
{
	//
	public function __construct(TenantRepositoryInterface $tenant)
	{
		$this->tenant = $tenant;
	}

	public function settings()
	{
		//echo "<pre>"; print_r(\Config::get('mail')); die;
		$tenant = $this->tenant->find(auth()->user()->tenant_id);
		$title = __('SMTP Settings');
		return view('user.smtp.settings')->with(compact('title', 'tenant'));
	}

	public function update(UpdateSmtpRequest $request)
	{
		try {
			$data = $request->all();
			verifySmtpConnection($data);
			$smtp_settings = Tenant::find(auth()->user()->tenant_id);
			$smtp_settings->mail_driver = "smtp";
			$smtp_settings->mail_host = $data['mail_host'];
			$smtp_settings->mail_port = $data['mail_port'];
			if ($data['mail_port'] == "587" || $data['mail_port'] == "2525") {
				$smtp_settings->mail_encryption = "tls";
			} else {
				$smtp_settings->mail_encryption = "ssl";
			}
			$smtp_settings->mail_username = $data['mail_username'];
			$smtp_settings->mail_password = $data['mail_password'];
			$smtp_settings->mail_from_address = $data['mail_from_address'];
			$smtp_settings->save();

			$dataNew = array(
				"tableName" => "tenants",
				"tableAutoId" => $smtp_settings->id,
				"tableMainField" => "User Management",
				"action" => "Tenant SMTP Update",
				"tenant_id" => auth()->user()->tenant_id,
				"actionBy" => auth()->user()->id
			);
			ActivityLog::createOrUpdate($dataNew);

			$message = __('SMTP Settings has been updated successfully');
			\Session::flash('success', $message);
			$result['url'] = url('user/smtp-settings');
			return response()->json(ajaxSuccessResponse($message, $result), 200);
		} catch (\Exception $e) {
			return exceptionError($e->getMessage());
		}
	}
}
