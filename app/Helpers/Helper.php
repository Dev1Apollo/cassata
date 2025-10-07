<?php

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;
use App\Models\EmailTemplate;
use App\Models\AppMaster;
use App\Models\Reference;
use App\Models\RatingDetail;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

function datatablesActions($params)
{
    $actions = "";
    if (isset($params['show'])) {
        $actions .= '<a title="View" href="' . $params['show'] . '"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-eye"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" /></svg></a>';
    }
    if (isset($params['showpopup'])) {
        $actions .= '<a title="View" href="javascript:void(0)" 
                                data-group-id="' . $params['showpopup'] . '" 
                                data-bs-toggle="modal"
                                data-bs-target="#groupShowModel"
                                class="open-modal groupShowModel">
            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-eye"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" /></svg></a>';
    }
    if (isset($params['edit'])) {
        $actions .= '<a title="Edit" href="' . $params['edit'] . '"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-edit">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                  <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                  <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                  <path d="M16 5l3 3" />
                </svg></a>';
    }
    if (isset($params['delete'])) {
        $actions .= '<span>
                    <form action="' . $params['delete'] . '" method="POST"  style="display:none;">
                <input type="hidden" name="_method" value="DELETE">
                <input type="hidden" name="_token" value="' . csrf_token() . '">
                <button title="Delete" type="submit" class="btn btn-sm btn-danger areYouSure">Delete</button>
                </form>
                <a href="javascript:;" class="deleteTableRow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M4 7l16 0" />
                      <path d="M10 11l0 6" />
                      <path d="M14 11l0 6" />
                      <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                      <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                    </svg>
                </a></span>
            ';
    }

    if (isset($params['tenants_login'])) {
        $actions .= '&nbsp;<a title="Login as Tenant" href="' . $params['tenants_login'] . '"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-forward">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M15 11l4 4l-4 4m4 -4h-11a4 4 0 0 1 0 -8h1" />
                </svg></a>';
    }
    if (isset($params['download_pdf'])) {
        $actions .= '&nbsp;<a title="Download" href="' . $params['download_pdf'] . '"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-download"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" /><path d="M7 11l5 5l5 -5" /><path d="M12 4l0 12" /></svg></a>';
    }
    if (isset($params['resend_tenant_verification_email'])) {
        $actions .= '&nbsp;<a title="Download" href="' . $params['resend_tenant_verification_email'] . '"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-mail">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                  <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                  <path d="M3 7l9 6l9 -6" />
                </svg></a>';
    }
    if (isset($params['users_change_password'])) {
        $actions .= '<a title="View" href="' . $params['users_change_password'] . '">
        <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-key"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16.555 3.843l3.602 3.602a2.877 2.877 0 0 1 0 4.069l-2.643 2.643a2.877 2.877 0 0 1 -4.069 0l-.301 -.301l-6.558 6.558a2 2 0 0 1 -1.239 .578l-.175 .008h-1.172a1 1 0 0 1 -.993 -.883l-.007 -.117v-1.172a2 2 0 0 1 .467 -1.284l.119 -.13l.414 -.414h2v-2h2v-2l2.144 -2.144l-.301 -.301a2.877 2.877 0 0 1 0 -4.069l2.643 -2.643a2.877 2.877 0 0 1 4.069 0z" /><path d="M15 9h.01" /></svg>
        </a>';
    }
    if (isset($params['hardware_info'])) {
        $actions .= '<span><a href="javascript:void(0)" 
                                data-hardware-id="' . $params['hardware_info'] . '" 
                                data-modal-type="users" 
                                class="open-modal">
                                <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-info-circle"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" /><path d="M12 9h.01" /><path d="M11 12h1v4h1" /></svg>
                            </a></span>';
    }
    if (isset($params['ticketReply'])) {
        $actions .= '<span><a href="javascript:void(0)" 
                                data-ticket-id="' . $params['ticketReply'] . '" 
                                data-bs-toggle="modal"
                                data-bs-target="#ticketReplyModel"
                                class="open-modal ticketReplyModel">
                                <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-message-reply"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 4a3 3 0 0 1 3 3v8a3 3 0 0 1 -3 3h-5l-5 3v-3h-2a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12z" /><path d="M11 8l-3 3l3 3" /><path d="M16 11h-8" /></svg>
                    </a></span>';
    }

    if (isset($params['ticketShow'])) {
        $actions .= '<span><a href="javascript:void(0)" 
                                data-ticket-id="' . $params['ticketShow'] . '" 
                                data-bs-toggle="modal"
                                data-bs-target="#ticketShowModel"
                                class="open-modal ticketShowModel">
                                <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-eye"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" /></svg>
                    </a></span>';
    }

    if (isset($params['addMore'])) {
        $actions .= '<span><a href="' . $params['addMore'] . '">
                    <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-plus"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                    </a></span>';
    }
    if (isset($params['report'])) {
        $actions .= '<span><a href="' . $params['report'] . '" title="Report">
                    <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-report"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h5.697" /><path d="M18 14v4h4" /><path d="M18 11v-4a2 2 0 0 0 -2 -2h-2" /><path d="M8 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" /><path d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M8 11h4" /><path d="M8 15h3" /></svg>
                    </a></span>';
    }

    if (isset($params['archive'])) {
        $actions .= '<span><a href="' . $params['archive'] . '" title="Archive" class="archive-document">
                    <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-file-zip"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M6 20.735a2 2 0 0 1 -1 -1.735v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2h-1" /><path d="M11 17a2 2 0 0 1 2 2v2a1 1 0 0 1 -1 1h-2a1 1 0 0 1 -1 -1v-2a2 2 0 0 1 2 -2z" /><path d="M11 5l-1 0" /><path d="M13 7l-1 0" /><path d="M11 9l-1 0" /><path d="M13 11l-1 0" /><path d="M11 13l-1 0" /><path d="M13 15l-1 0" /></svg>
                    </a></span>';
    }

    if (isset($params['unarchive'])) {
        $actions .= '<span><a href="' . $params['unarchive'] . '" title="Restore" class="unarchive-document">
                    <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-rotate"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M19.95 11a8 8 0 1 0 -.5 4m.5 5v-5h-5" /></svg>
                    </a></span>';
    }

    if (isset($params['retire'])) {
        $actions .= '<span><a href="' . $params['retire'] . '" title="Retire" class="retire-document">
                    <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-folder-pause"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M13 19h-8a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2h4l3 3h7a2 2 0 0 1 2 2v4" /><path d="M17 17v5" /><path d="M21 17v5" /></svg>
                    </a></span>';
    }


    if (isset($params['deleteNew'])) {
        $documentId = basename($params['deleteNew']); // Extract document ID from URL
        $actions .= '<span>
                    <a href="javascript:;" class="deleteTableRow" 
                       class="btn btn-sm btn-danger openDeleteModal"
                       data-id="' . $documentId . '"
                       data-url="' . $params['deleteNew'] . '"
                       title="Delete">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M4 7l16 0" />
                            <path d="M10 11l0 6" />
                            <path d="M14 11l0 6" />
                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                        </svg>
                    </a>
                </span>';
    }

    if (isset($params['review'])) {
        $actions .= '<span><a href="' . $params['review'] . '" title="Review Report" class="retire-document">
                    <svg  xmlns="http://www.w3.org/2000/svg" width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-report"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h5.697" /><path d="M18 14v4h4" /><path d="M18 11v-4a2 2 0 0 0 -2 -2h-2" /><path d="M8 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" /><path d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M8 11h4" /><path d="M8 15h3" /></svg>
                    </a></span>';
    }

    return $actions;
}

function user_permissions()
{
    $user_permissions = auth()->user()->getAllPermissions()->toArray();
    $user_permissions = array_column($user_permissions, 'name');
    return $user_permissions;
}

function emailTemplate($name)
{
    $email_template = EmailTemplate::where('name', $name)->first()->toArray();
    return $email_template;
}

function toArray($array)
{
    return json_decode(json_encode($array), true);
}

function formatDate($date)
{
    return date('d/m/Y', strtotime($date));
}

function formatDateTime($date)
{
    return date('d/m/Y h:i a', strtotime($date));
}

function categories($type)
{
    $categories = DB::table('categories')->where('type', $type)->get();
    $categories = toArray($categories);
    return $categories;
}

function permissions()
{
    $permissions = Permission::whereNotin('name', ['tenants_view', 'tenants_create', 'tenants_delete', 'tenants_edit', 'tenants_login'])->orderBy('name', 'asc')->get()->toArray();
    return $permissions;
}

function masters($type)
{
    $masters = AppMaster::where('type', $type)->get()->toArray();
    return $masters;
}

function tenant_roles($id = null)
{
    //$users = User::with('roles')->where('tenant_id', auth()->user()->tenant_id)->get();
    if ($id) {
        $users = User::with('roles')->whereNotIn('id', [$id])->where('tenant_id', auth()->user()->tenant_id)->get();
    } else {
        $users = User::with('roles')->where('tenant_id', auth()->user()->tenant_id)->get();
    }
    $hasSuperUser = $users->contains(function ($user) {
        return $user->roles->contains(function ($role) {
            return in_array(strtolower($role->nice_name), ['super user', 'super_user', 'superuser']);
        });
    });

    if ($hasSuperUser) {
        $roles = Role::where('status', 1)->where('role_type', 'user')->whereNotIn('nice_name', ['Super User', 'Super_User', 'super user', 'SuperUser', 'superUser', 'superuser', 'super_user'])->get()->toArray();
    } else {
        $roles = Role::where('status', 1)->where('role_type', 'user')->get()->toArray();
    }
    //dd($hasSuperUser);
    //$roles = Role::where('status', 1)->where('role_type', 'user')->get()->toArray();
    // dd($roles);
    usort($roles, function ($a, $b) {
        return strcmp($a['name'], $b['name']);
    });
    return $roles;
}

function ajaxSuccessResponse($message, $data = NULL)
{
    $success = [
        'status'       => true,
        'code'          => 200,
        'message'       => $message,
        'data'          => $data
    ];
    return $success;
}

function exceptionError($message, $code = 422)
{
    $error = [
        'status'       => false,
        'code'          => $code,
        'message'       => $message,
    ];
    return $error;
}

function throwError($message, $code = 422)
{
    $message = $message->getMessage() . " Line No. " . $message->getLine() . " File:-" . $message->getFile();
    $error = [
        'status'       => false,
        'code'          => $code,
        'message'       => $message,
    ];
    return $error;
}

function uuid()
{
    return (string) Str::uuid();
}

function verifySmtpConnection($settings)
{
    if ($settings['mail_port'] == "587" || $settings['mail_port'] == "2525") {
        $settings['mail_encryption'] = "tls";
    } else {
        $settings['mail_encryption'] = "ssl";
    }
    $smtp_details = json_decode(json_encode($settings));
    $config = array(
        'mailers' => array(
            'smtp' => array(
                'transport' => 'smtp',
                'driver' => 'smtp',
                'url' => '',
                'host'       => $smtp_details->mail_host,
                'port'       => $smtp_details->mail_port,
                'encryption' =>  $smtp_details->mail_encryption,
                'username'   => $smtp_details->mail_username,
                'password'   => $smtp_details->mail_password,
                'auth_mode'  => null,
                'verify_peer' => false,
            )
        ),
        'from' => array(
            'address' => $smtp_details->mail_from_address,
            'name'  => 'Test SMTP'
        )
    );
    Config::set('mail.mailers.smtp', $config['mailers']['smtp']);
    Config::set('mail.from', $config['from']);
    $messageData = [
        'body'  => 'Test SMTP CONNECTION'
    ];
    Mail::send('emails.email', $messageData, function ($message) {
        $message->to('testing@yopmail.com')->subject('TEST SMTP CONNECTION');
    });
}

function threatOptions()
{
    return array('N/A', 'Yes', 'No');
}

function searchInArray($array, $key1, $key2, $value1, $value2)
{
    foreach ($array as $arr) {
        if ($arr[$key1] == $value1 && $arr[$key2] == $value2) {
            return $arr['option'];
        }
    }
    return '';
}

function ratingsMaster($ratingkey)
{
    $details = RatingDetail::where('key', $ratingkey)->get();
    $details = toArray($details);
    return $details;
}

function references()
{
    $references = Reference::with('subReferences')->where('parent_id', NULL)->orderby('name', 'ASC')->get();
    $references = toArray($references);
    return $references;
}

function threatIdGenerator($year, $name, $index)
{
    $pos = strpos($name, " ");
    if (isset($name[$pos + 1])) {
        $short_code = $name[0] . $name[$pos + 1];
    } else {
        $short_code = $name[0];
    }
    $number  = str_pad($index, 4, "0", STR_PAD_LEFT);
    $riskid = "T-" . $short_code . $year . '-' . $number;
    return $riskid;
}

/*function str_acronym($str, $max = 12, $acronym = '')
{
    if (strlen($str) <= $max) return $str;

    $words = explode(' ', $str);

    foreach ($words as $word) {
        $acronym .= strtoupper(substr($word, 0, 1));
    }

    return $acronym;
}*/
// function str_acronym($str, $max = 12, $acronym = '')
// {
//     if (strlen($str) <= $max) return $str;

//     $words = preg_split('/\s+/', $str); // Split by any whitespace
//     $skip_words = ['&', 'and', 'of', 'the']; // Words to skip

//     foreach ($words as $word) {
//         $word = trim($word);
//         if (empty($word)) continue;

//         // Skip certain words (like "&", "and", etc.)
//         if (in_array(strtolower($word), $skip_words)) continue;

//         $acronym .= strtoupper(substr($word, 0, 1));

//         // Early exit if we already have 2 letters (for menus)
//         if (strlen($acronym) >= 2) break;
//     }

//     return $acronym;
// }

function str_acronym($str, $max = 12, $acronym = '', $maxLetters = 3)
{
    if (strlen($str) <= $max) return $str;

    $words = preg_split('/\s+/', $str);
    $skip_words = ['&', 'and', 'of', 'the'];

    foreach ($words as $word) {
        $word = trim($word);
        if (empty($word)) continue;
        if (in_array(strtolower($word), $skip_words)) continue;

        $acronym .= strtoupper(substr($word, 0, 1));

        if (strlen($acronym) >= $maxLetters) break;
    }

    return $acronym;
}