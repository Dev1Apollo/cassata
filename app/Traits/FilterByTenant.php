<?php

namespace App\Traits;

use App\Notification;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Models\Document;

trait FilterByTenant
{
	protected static function bootFilterByTenant()
	{
		if (!app()->runningInConsole()) {
			if (auth()->check()) {
				$currentUrl = Route::getFacadeRoot()->current()->uri();

				$tenant_id = auth()->user()->tenant_id;
				if (((new self)->getTable()) == 'menu_items') {
					if (auth()->user()->user_type == "super") {
						$menus_for = ['all', 'super'];
					} else if (auth()->user()->user_type == "vendor") {
						$menus_for = ['vendor'];
					} else {
						$menus_for = ['all', 'tenant'];
					}
					static::addGlobalScope('menu_items.menu_for', function (Builder $builder) use ($menus_for) {
						$builder->wherein('menu_items.menu_for', $menus_for);
					});
				} else if (((new self)->getTable()) == 'roles') {
					if (auth()->user()->user_type != "super") {
						static::addGlobalScope('roles.tenant_id', function (Builder $builder) use ($tenant_id) {
							$builder->where('roles.tenant_id', $tenant_id);
						});
					}
				} else if (((new self)->getTable()) == 'groups') {
					if (auth()->user()->user_type != "super") {
						static::addGlobalScope('groups.tenant_id', function (Builder $builder) use ($tenant_id) {
							$builder->where('groups.tenant_id', $tenant_id);
						});
					}
				} else if (((new self)->getTable()) == 'departments') {
					if (auth()->user()->user_type != "super") {
						static::addGlobalScope('departments.tenant_id', function (Builder $builder) use ($tenant_id) {
							$builder->where('departments.tenant_id', $tenant_id);
						});
					}
				} else if (((new self)->getTable()) == 'threats') {
					if (auth()->user()->user_type != "super") {
						static::addGlobalScope('threats.tenant_id', function (Builder $builder) use ($tenant_id) {
							$builder->where('threats.tenant_id', $tenant_id);
						});
					}
				} else if (((new self)->getTable()) == 'bias') {
					if (auth()->user()->user_type != "super") {
						static::addGlobalScope('bias.tenant_id', function (Builder $builder) use ($tenant_id) {
							$builder->where('bias.tenant_id', $tenant_id);
						});
					}
				} else if (((new self)->getTable()) == 'threat_definations') {
					if (auth()->user()->user_type != "super") {
						static::addGlobalScope('threat_definations.tenant_id', function (Builder $builder) use ($tenant_id) {
							$builder->where('threat_definations.tenant_id', $tenant_id);
						});
					}
				} else if (((new self)->getTable()) == 'risk_registers') {
					if (auth()->user()->user_type != "super") {
						static::addGlobalScope('risk_registers.tenant_id', function (Builder $builder) use ($tenant_id) {
							$builder->where('risk_registers.tenant_id', $tenant_id);
						});
					}
				} else if (((new self)->getTable()) == 'documents') {
					if (auth()->user()->user_type != "super") {
						$data = $_REQUEST;
						if (isset($data['creation_type'])) {
							//while creating the document
						} else {
							$pubslishedIds = Document::getDocuments('published');
							$nonPubslishedIds = Document::getDocuments('non-published');
							$docIds = array_merge($pubslishedIds, $nonPubslishedIds);
							static::addGlobalScope('documents.tenant_id', function (Builder $builder) use ($tenant_id, $currentUrl, $docIds) {
								$builder->where('documents.tenant_id', $tenant_id)->where('is_archive', 0);
								$review_uris = array('user/documents/review');
								if (in_array($currentUrl, $review_uris)) {
								} else {
									$builder->whereIn('documents.id', $docIds);
								}
							});
						}
					}
				} else if (((new self)->getTable()) == 'users') {
					$not_allow_uris = array('user/tenants/{tenant}/login', 'user/tenants/{tenant}/edit', 'user/tenants/{tenant}');
					if (!in_array($currentUrl, $not_allow_uris)) {
						static::addGlobalScope('users.tenant_id', function (Builder $builder) use ($tenant_id) {
							$builder->where('users.tenant_id', $tenant_id);
						});
					}
				} else if (((new self)->getTable()) == 'iso_soas') {
					if (auth()->user()->user_type != "super") {
						static::addGlobalScope('iso_soas.tenant_id', function (Builder $builder) use ($tenant_id) {
							$builder->where('iso_soas.tenant_id', $tenant_id);
						});
					}
				} else if (((new self)->getTable()) == 'iso_mrrs') {
					if (auth()->user()->user_type != "super") {
						static::addGlobalScope('iso_mrrs.tenant_id', function (Builder $builder) use ($tenant_id) {
							$builder->where('iso_mrrs.tenant_id', $tenant_id);
						});
					}
				} else if (((new self)->getTable()) == 'internal_audit_reports') {
					if (auth()->user()->user_type != "super") {
						static::addGlobalScope('internal_audit_reports.tenant_id', function (Builder $builder) use ($tenant_id) {
							$builder->where('internal_audit_reports.tenant_id', $tenant_id);
						});
					}
				} else if (((new self)->getTable()) == 'ropas') {
					if (auth()->user()->user_type != "super") {
						static::addGlobalScope('ropas.tenant_id', function (Builder $builder) use ($tenant_id) {
							$builder->where('ropas.tenant_id', $tenant_id);
						});
					}
				} else if (((new self)->getTable()) == 'dsars') {
					if (auth()->user()->user_type != "super") {
						static::addGlobalScope('dsars.tenant_id', function (Builder $builder) use ($tenant_id) {
							$builder->where('dsars.tenant_id', $tenant_id);
						});
					}
				} else if (((new self)->getTable()) == 'pbds') {
					if (auth()->user()->user_type != "super") {
						static::addGlobalScope('pbds.tenant_id', function (Builder $builder) use ($tenant_id) {
							$builder->where('pbds.tenant_id', $tenant_id);
						});
					}
				} else if (((new self)->getTable()) == 'pbd_users') {
					if (auth()->user()->user_type != "super") {
						static::addGlobalScope('pbd_users.tenant_id', function (Builder $builder) use ($tenant_id) {
							$builder->where('pbd_users.tenant_id', $tenant_id);
						});
					}
				}
			}
		}
	}
}
