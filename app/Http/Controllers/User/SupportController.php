<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;
use DataTables;
use App\Repositories\Support\SupportRepositoryInterface;
use App\Models\UserNotification;
use Illuminate\Support\Facades\DB;

class SupportController extends Controller
{
    public function __construct(SupportRepositoryInterface $support)
    {
        $this->support = $support;
    }

    public function technicalsupport(Request $request)
    {
        UserNotification::where(['table_name' => 'tickets', 'user_id' => auth()->user()->id, 'isSeen' => 0])->update(["isSeen" => 1]);
        if ($request->ajax()) {
            //$tickets = Ticket::select('tickets.*', 'menu_items.name')->with('logs')->where('type', 'technical')->join('menu_items', 'menu_items.id', '=', 'tickets.module');
            $tickets = Ticket::select('tickets.*', 'menu_items.name')->with(['logs', 'tenant'])->where('user_type', 'tenant')->join('menu_items', 'menu_items.id', '=', 'tickets.module');

            return DataTables::of($tickets)
                ->addIndexColumn()
                ->editColumn('created_at', function ($ticket) {
                    return formatDate($ticket->created_at);
                })
                ->addColumn('actions', function ($ticket) {
                    $user_permissions = user_permissions();
                    $actions = [];
                    if (in_array('account_support_edit', $user_permissions)) {
                        if ($ticket->status != 'Close' || $ticket->status != 'Resolved') {
                            $actions['ticketReply'] = route('user.support.ticketEdit', $ticket->id);
                        }
                    }
                    $actions['ticketShow'] = route('user.support.showTicketLog', $ticket->id);
                    return datatablesActions($actions);
                })
                ->filter(function ($query) use ($request) {
                    if (!empty($request->search['value'])) {
                        $search = strtolower($request->search['value']);
                        $query->whereRaw('LOWER(title) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(description) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(status) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(menu_items.name) LIKE ?', ["%{$search}%"]);
                    }
                })
                ->rawColumns(['actions'])
                //->make(true);
                ->toJson(); // Ensure proper JSON response
        }
        $title = __('Technical Support');
        return view('user.support.technical.index')->with(compact('title'));
    }

    public function accountsupport(Request $request)
    {
        if ($request->ajax()) {
            $tickets = Ticket::select('tickets.*', 'menu_items.name')->with('logs')->where('type', 'account')->join('menu_items', 'menu_items.id', '=', 'tickets.module');
            return DataTables::of($tickets)
                ->addIndexColumn()
                ->editColumn('tickets.created_at', function ($ticket) {
                    return formatDate($ticket->created_at);
                })
                ->addColumn('actions', function ($ticket) {
                    $user_permissions = user_permissions();
                    $actions = [];
                    if (in_array('account_support_edit', $user_permissions)) {
                        $actions['ticketReply'] = route('user.support.ticketEdit', $ticket->id);
                    }
                    $actions['ticketShow'] = route('user.support.showTicketLog', $ticket->id);
                    return datatablesActions($actions);
                })
                ->filter(function ($query) use ($request) {
                    if (!empty($request->search['value'])) {
                        $search = strtolower($request->search['value']);
                        $query->whereRaw('LOWER(title) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(description) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(status) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(menu_items.name) LIKE ?', ["%{$search}%"]);
                    }
                })
                ->rawColumns(['actions'])
                ->toJson(); // Ensure proper JSON response
        }
        $title = __('Account Support');
        return view('user.support.account.index')->with(compact('title'));
    }

    public function ticketStore(Request $request)
    {
        $request->validate([
            'tcktImages' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // 2MB max size
        ], [
            'tcktImages.image' => 'The uploaded file must be an image.',
            'tcktImages.mimes' => 'Allowed image formats: jpeg, png, jpg, gif, svg.',
            'tcktImages.max' => 'The image size must not exceed 2MB.',
        ]);

        $support = $this->support->createOrUpdate($request);
        $message = __('Ticket has been generated successfully');
        \Session::flash('success', $message);
        if (auth()->user()->user_type == "super") {
            $result['url'] = url('/user/dashboard');
        } else {
            $result['url'] = url('/user/ticket/list');
        }
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function ticketEdit(Request $request, $id)
    {
        $ticket = $this->support->find($id);
        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Ticket not found.'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'module' => $ticket['name'],
                'type' => $ticket['type'],
                'title' => $ticket['title'],
                'description' => $ticket['description'],
                'status' => $ticket['status'],
                'id' => $ticket['id'],
            ]
        ]);
    }

    public function updateTicketLog(Request $request)
    {
        $support = $this->support->createOrUpdateTicketLog($request);
        $message = __('Ticket Details has been added successfully');
        \Session::flash('success', $message);
        if (auth()->user()->user_type == "super") {
            $result['url'] = url('/user/ticket/ticket-list');
        } else {
            $result['url'] = url('/user/ticket/list');
        }

        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function supportList(Request $request)
    {
        if ($request->ajax()) {
            $ticket = Ticket::select('tickets.*', 'menu_items.name')
                ->with(['logs', 'ticket_user']);
            if (auth()->user()->user_type == "tenant_user") {
                $ticket->where('user_type', 'user');
            } else {
                $ticket->where('user_type', 'tenant');
            }
            $tickets = $ticket->where('entry_by', auth()->user()->id)
                ->join('menu_items', 'menu_items.id', '=', 'tickets.module');


            return DataTables::of($tickets)
                ->addIndexColumn()
                ->editColumn('created_at', function ($ticket) {
                    return formatDate($ticket->created_at);
                })
                ->addColumn('actions', function ($ticket) {
                    $actions = [];
                    $actions['ticketReply'] = route('user.support.ticketEdit', $ticket->id);
                    $actions['ticketShow'] = route('user.support.showTicketLog', $ticket->id);
                    return datatablesActions($actions);
                })
                ->filter(function ($query) use ($request) {
                    if (!empty($request->search['value'])) {
                        $search = strtolower($request->search['value']);
                        $query->whereRaw('LOWER(title) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(type) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(status) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(description) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(menu_items.name) LIKE ?', ["%{$search}%"]);
                    }
                })
                ->rawColumns(['actions'])
                ->toJson();
        }
        $title = __('Support');
        return view('user.support.supportList.index')->with(compact('title'));
    }

    public function supportUsersTicketList(Request $request)
    {
        UserNotification::where(['table_name' => 'tickets', 'user_id' => auth()->user()->id, 'isSeen' => 0])->update(["isSeen" => 1]);
        if ($request->ajax()) {
            $tickets = Ticket::select('tickets.*', 'menu_items.name')
                ->with(['logs', 'ticket_user'])
                ->where('user_type', 'user')
                ->where('tenant_id', auth()->user()->tenant_id)
                ->join('menu_items', 'menu_items.id', '=', 'tickets.module');


            return DataTables::of($tickets)
                ->addIndexColumn()
                ->editColumn('created_at', function ($ticket) {
                    return formatDate($ticket->created_at);
                })
                ->addColumn('actions', function ($ticket) {
                    $actions = [];
                    $actions['ticketReply'] = route('user.support.ticketEdit', $ticket->id);
                    $actions['ticketShow'] = route('user.support.showTicketLog', $ticket->id);
                    return datatablesActions($actions);
                })
                ->filter(function ($query) use ($request) {
                    if (!empty($request->search['value'])) {
                        $search = strtolower($request->search['value']);
                        $query->whereRaw('LOWER(title) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(type) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(status) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(description) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(menu_items.name) LIKE ?', ["%{$search}%"]);
                    }
                })
                ->rawColumns(['actions'])
                ->toJson();
        }
        $title = __('Support');
        return view('user.support.supportUsersTicketList.index')->with(compact('title'));
    }

    public function showTicketLog(Request $request, $id)
    {
        $ticketHistory = $this->support->getTicketLog($id);
        if (!$ticketHistory) {
            return response()->json(['success' => false, 'message' => 'Ticket not found.'], 404);
        }

        $html = "";
        foreach ($ticketHistory as $history) {
            $html .= '<table class="table table-stripped table-bordered" id="Datatable">
                <tr>
                    <th>Module</th>
                    <td>' . $history['module_name'] . '</td>
                </tr>
                <tr>
                    <th>Title</th>
                    <td>' . $history['title'] . '</td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td>' . $history['description'] . '</td>
                </tr>';
            if (isset($history['file']) && $history['file'] != "") {
                $imagePath = asset($history['file']);
                $html .= '<tr>
                    <th>Image</th>
                    <td><img src="' . $imagePath . '" alt="Ticket Image" width="100" height="100"></td>
                </tr>';
            }
            $html .= '<tr>
                    <th>Status</th>
                    <td>' . $history['status'] . '</td>
                </tr>
            </table>';

            $logsHtml = "";
            foreach ($history['logs'] as $log) {
                if (auth()->user()->user_type == "super") {
                    if ($log['user_type'] == "super") {
                        $logsHtml .= '<div class="chat-item">
                            <div class="row align-items-end justify-content-end">
                                <div class="col col-lg-6">
                                    <div class="chat-bubble chat-bubble-me">
                                        <div class="chat-bubble-title">
                                            <div class="row">
                                                <div class="col chat-bubble-author">Support Team</div>
                                                <div class="col-auto chat-bubble-date">' . date('H:i', strtotime($log['created_at'])) . '</div>
                                            </div>
                                        </div>
                                        <div class="chat-bubble-body">
                                            <p>' . $log['reply'] . '</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>';
                    } else if ($log['user_type'] == "tenant_master") {
                        $logsHtml .= '<div class="chat-item">
                            <div class="row align-items-end">
                                <div class="col col-lg-6">
                                    <div class="chat-bubble chat-bubble-me">
                                        <div class="chat-bubble-title">
                                            <div class="row">
                                                <div class="col chat-bubble-author">' . $log['user']['name'] . '</div>
                                                <div class="col-auto chat-bubble-date">' . date('H:i', strtotime($log['created_at'])) . '</div>
                                            </div>
                                        </div>
                                        <div class="chat-bubble-body">
                                            <p>' . $log['reply'] . '</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>';
                    }
                } else if (auth()->user()->user_type == "tenant_master") {
                    if ($log['user_type'] == "tenant_user") {
                        $logsHtml .= '<div class="chat-item">
                            <div class="row align-items-end">
                                <div class="col col-lg-6">
                                    <div class="chat-bubble chat-bubble-me">
                                        <div class="chat-bubble-title">
                                            <div class="row">
                                                <div class="col chat-bubble-author">' . $log['user']['name'] . '</div>
                                                <div class="col-auto chat-bubble-date">' . date('H:i', strtotime($log['created_at'])) . '</div>
                                            </div>
                                        </div>
                                        <div class="chat-bubble-body">
                                            <p>' . $log['reply'] . '</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>';
                    } else if ($log['user_type'] == "tenant_master") {
                        $logsHtml .= '<div class="chat-item">
                            <div class="row align-items-end justify-content-end">
                                <div class="col col-lg-6">
                                    <div class="chat-bubble chat-bubble-me">
                                        <div class="chat-bubble-title">
                                            <div class="row">
                                                <div class="col chat-bubble-author">' . $log['user']['name'] . '</div>
                                                <div class="col-auto chat-bubble-date">' . date('H:i', strtotime($log['created_at'])) . '</div>
                                            </div>
                                        </div>
                                        <div class="chat-bubble-body">
                                            <p>' . $log['reply'] . '</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>';
                    } else {
                        $logsHtml .= '<div class="chat-item">
                            <div class="row align-items-end">
                                <div class="col col-lg-6">
                                    <div class="chat-bubble chat-bubble-me">
                                        <div class="chat-bubble-title">
                                            <div class="row">
                                                <div class="col chat-bubble-author">Support Team</div>
                                                <div class="col-auto chat-bubble-date">' . date('H:i', strtotime($log['created_at'])) . '</div>
                                            </div>
                                        </div>
                                        <div class="chat-bubble-body">
                                            <p>' . $log['reply'] . '</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>';
                    }
                } else if (auth()->user()->user_type == "tenant_user") {
                    if ($log['user_type'] == "tenant_master") {
                        $logsHtml .= '<div class="chat-item">
                            <div class="row align-items-end">
                                <div class="col col-lg-6">
                                    <div class="chat-bubble chat-bubble-me">
                                        <div class="chat-bubble-title">
                                            <div class="row">
                                                <div class="col chat-bubble-author">' . $log['user']['name'] . '</div>
                                                <div class="col-auto chat-bubble-date">' . date('H:i', strtotime($log['created_at'])) . '</div>
                                            </div>
                                        </div>
                                        <div class="chat-bubble-body">
                                            <p>' . $log['reply'] . '</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>';
                    }
                    if ($log['user_type'] == "tenant_user") {
                        $logsHtml .= '<div class="chat-item">
                            <div class="row align-items-end justify-content-end">
                                <div class="col col-lg-6">
                                    <div class="chat-bubble chat-bubble-me">
                                        <div class="chat-bubble-title">
                                            <div class="row">
                                                <div class="col chat-bubble-author">' . $log['user']['name'] . '</div>
                                                <div class="col-auto chat-bubble-date">' . date('H:i', strtotime($log['created_at'])) . '</div>
                                            </div>
                                        </div>
                                        <div class="chat-bubble-body">
                                            <p>' . $log['reply'] . '</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>';
                    }
                } else {

                    if ($log['user_type'] == "super") {
                        $logsHtml .= '<div class="chat-item">
                            <div class="row align-items-end">
                                <div class="col col-lg-6">
                                    <div class="chat-bubble chat-bubble-me">
                                        <div class="chat-bubble-title">
                                            <div class="row">
                                                <div class="col chat-bubble-author">Support Team</div>
                                                <div class="col-auto chat-bubble-date">' . date('H:i', strtotime($log['created_at'])) . '</div>
                                            </div>
                                        </div>
                                        <div class="chat-bubble-body">
                                            <p>' . $log['reply'] . '</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>';
                    } else {
                        $logsHtml .= '<div class="chat-item">
                            <div class="row align-items-end justify-content-end">
                                <div class="col col-lg-6">
                                    <div class="chat-bubble chat-bubble-me">
                                        <div class="chat-bubble-title">
                                            <div class="row">
                                                <div class="col chat-bubble-author">' . $log['user']['name'] . '</div>
                                                <div class="col-auto chat-bubble-date">' . date('H:i', strtotime($log['created_at'])) . '</div>
                                            </div>
                                        </div>
                                        <div class="chat-bubble-body">
                                            <p>' . $log['reply'] . '</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>';
                    }
                }
            }

            $html .= '
                <div class="card flex-fill">
                    <div class="row g-0 flex-fill">
                        <div class="col-12 col-lg-12 col-xl-12 d-flex flex-column">
                            <div class="card-body scrollable">
                                <div class="chat">
                                    <div class="chat-bubbles">
                                        ' . $logsHtml . '
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>';
        }
        //echo $html;
        return response()->json(['success' => true, 'html' => $html]);
    }

    public function generateTicketId()
    {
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
        return response()->json(['ticket_id' => $ticketId]);
    }
}
