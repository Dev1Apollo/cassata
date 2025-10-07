<?php

namespace App\Repositories\Support;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class DmfsRepository.
 */

use App\Models\PdplGuide;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Ticket;
use App\Models\TicketLog;
use App\Helpers\ConfigMailHelper;
use App\Jobs\Support\SendAdminEmail;
use App\Jobs\Support\SendUserEmail;
use App\Models\User;
use App\Models\ActivityLog;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Storage;
use App\Helpers\StorageMedia;

class SupportRepository implements SupportRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */
    public function find($id)
    {
        $ticket = Ticket::select('tickets.*', 'menu_items.name')
            ->where('tickets.id', $id)
            ->join('menu_items', 'menu_items.id', '=', 'tickets.module')
            ->first();
        if ($ticket) {
            $ticket = $ticket->toArray();
        }
        return $ticket;
    }

    public function all($type)
    {
        $tickets = Ticket::with('logs')->where('type', $type)->get()->toArray();
        return $tickets;
    }

    public function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        if ($id) {
            $ticket = Ticket::find($id);
        } else {
            $tenant = DB::table('tenants')->where('id', auth()->user()->tenant_id)->first();
            $lastRecord = DB::table('tickets')->where(["tenant_id" => auth()->user()->tenant_id])->orderby('id', 'DESC')->first();

            if ($lastRecord) {
                if ($lastRecord->ticket_id != "") {
                    $extractNumber = explode('_', $lastRecord->ticket_id);
                    $number = ltrim($extractNumber[3], '0');
                    $number = $number + 1;
                    $ticketId = str_pad($number, 4, "0", STR_PAD_LEFT);
                } else {
                    $ticketId = "0001";
                }
            } else {
                $ticketId = "0001";
            }

            $ticketId = $tenant->short_name . "_TKT_" . date('Y') . '_' . $ticketId;
            $ticket = new Ticket;
            $ticket->ticket_id = $ticketId;
        }
        $ticket->type = $data['type'];
        $ticket->priority = $data['priority'];
        $ticket->expected_time = $data['expected_time'];
        $ticket->module = $data['module'];
        $ticket->title = $data['title'];
        $ticket->description = $data['description'];
        if (auth()->user()->user_type == "tenant_user") {
            $ticket->user_type = "user";
        } else {
            $ticket->user_type = "tenant";
        }
        $ticket->status = 'Open';
        $ticket->tenant_id = auth()->user()->tenant_id;
        $ticket->entry_by = auth()->user()->id;
        if ($request->hasFile('file')) {
            /*$folder = 'tenants/' . auth()->user()->tenant_id . '/Internal/supports/';
            if (!Storage::exists($folder)) {
                Storage::makeDirectory($folder);
            }
            $resp = StorageMedia::upload($request->file('file'), $folder);
            $history_details['file'] = $folder . $resp['filename'];*/
            $root = $_SERVER['DOCUMENT_ROOT'] . "/";
            $file = $request->file('file'); // Get the single uploaded file
            $name = time() . rand(1, 50) . '.' . $file->extension();
            $destinationpath = $root . 'tenants/' . auth()->user()->tenant_id . '/Internal/supports/';
            if (!file_exists($destinationpath)) {
                mkdir($destinationpath, 0755, true);
            }
            $file->move($destinationpath, $name);
            $ticket->file = 'tenants/' . auth()->user()->tenant_id . '/Internal/supports/' . $name;
        }
        $ticket->save();

        $dataNew = array(
            "tableName" => "tickets",
            "tableAutoId" => $ticket->id,
            "tableMainField" => "Support Management",
            "action" => "Ticket Create",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);

        /*$template = emailTemplate('Ticket Genaration Email');
        $mail_settings = ConfigMailHelper::getMailConfig();
        $email_data['ticket_id'] = $ticket->id;
        $email_data['user_name'] = auth()->user()->name;
        SendUserEmail::dispatch($email_data, $template, $mail_settings)->onConnection('sync');*/

        if (auth()->user()->user_type == "tenant_user") {
            $review_url = route('user.support.supportuserticketlist');
            $user = User::withoutGlobalScopes()->where('tenant_id', auth()->user()->tenant_id)->where('user_type', 'tenant_master')->first();
        } else {
            $review_url = route('user.support.technicalsupport');
            $user = User::withoutGlobalScopes()->where('id', 1)->first();
        }
        $notify['user_id'] = $user->id;
        $notify['document_id'] = $ticket->id;
        $notify['table_name'] = 'tickets';
        $notify['notification_text'] = auth()->user()->name . " has raised a ticket regarding ['" . $data['title'] . "']. Please review and take necessary action.";
        $notify['redirect_uri'] = $review_url;
        $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
        UserNotification::create($notify);

        return $ticket;
    }

    public function createOrUpdateTicketLog($request)
    {
        $data = $request->all();
        if ($data['iTicketId']) {

            $ticket = Ticket::find($data['iTicketId']);
            $ticket->status = $data['status'];
            if ($data['status'] == "Close") {
                if ($ticket->file != "") {
                    $imgPath = $_SERVER['DOCUMENT_ROOT'] . $ticket->file;
                    if (file_exists($imgPath)) {
                        unlink($imgPath); // Delete the file
                    }
                }
                $ticket->file = NULL;
            }
            $ticket->save();

            $dataNew = array(
                "tableName" => "tickets",
                "tableAutoId" => $ticket->id,
                "tableMainField" => "Support Management",
                "action" => "Ticket Update",
                "tenant_id" => $ticket->tenant_id,
                "actionBy" => auth()->user()->id
            );
            ActivityLog::createOrUpdate($dataNew);
        }

        $ticketLog = new TicketLog;
        $ticketLog->ticket_id = $data['iTicketId'] ?? 0;
        $ticketLog->user_type = auth()->user()->user_type;
        $ticketLog->reply = $data['reply'] ?? "";
        $ticketLog->entry_by = auth()->user()->id;
        $ticketLog->save();

        $dataNew = array(
            "tableName" => "ticket_logs",
            "tableAutoId" => $ticketLog->id,
            "tableMainField" => "Support Management",
            "action" => "Ticket Logs Create",
            "tenant_id" => $ticket->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($dataNew);

        //if (auth()->user()->user_type == "super") {
        /*$template = emailTemplate('Ticket Response Email');
            $mail_settings = ConfigMailHelper::getMailConfig();
            $email_data['ticket_id'] = $data['iTicketId'];
            $user = User::withoutGlobalScopes()->where('id', $ticket->entry_by)->first();
            if ($user) {
                $email_data['user_name'] = $user->name;
                $email_data['user_email'] = $user->email;
            } else {
                $email_data['user_name'] = auth()->user()->name;
                $email_data['user_email'] = auth()->user()->email;
            }
            SendAdminEmail::dispatch($email_data, $template, $mail_settings)->onConnection('sync');*/

        $review_url = route('user.support.supportlist');
        $user = User::withoutGlobalScopes()->where('id', $ticket->entry_by)->first();

        $notify['user_id'] = $user->id;
        $notify['document_id'] = $ticket->id;
        $notify['table_name'] = 'tickets';
        $notify['notification_text'] = auth()->user()->name . " has responsed to a ticket regarding ['" . $ticket->title . "'].";
        $notify['redirect_uri'] = $review_url;
        $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
        UserNotification::create($notify);
        //}


        return $ticketLog;
    }

    public function getTicketLog($id)
    {
        $tickets = Ticket::with([
            'logs.user' => function ($query) {
                $query->withoutGlobalScopes(); // Remove global scopes from user model
            }
        ]) // Eager load logs
            ->leftJoin('menu_items', 'menu_items.id', '=', 'tickets.module') // Use LEFT JOIN to avoid missing records
            ->where('tickets.id', $id)
            ->select('tickets.*', 'menu_items.name as module_name') // Fetch only needed columns
            ->get()->toArray();
        return $tickets;
    }
}
