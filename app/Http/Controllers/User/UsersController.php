<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Users\UsersRepositoryInterface;
use App\Models\User;
use DataTables;
use App\Http\Requests\User\Users\StoreUserRequest;
use App\Http\Requests\User\Users\UpdateUserRequest;
use App\Http\Requests\User\Users\UserImportRequest;
use Redirect;
use App\Jobs\User\SendWelcomeUserEmail;
use App\Repositories\Tenants\TenantRepositoryInterface;
use App\Repositories\Departments\DepartmentRepositoryInterface;
use Illuminate\Support\Facades\Bus;
use App\Helpers\ConfigMailHelper;
use App\Http\Requests\User\Users\UpdateProfileRequest;
use App\Http\Requests\User\Users\UpdatePasswordRequest;
use App\Http\Requests\User\Users\UpdateUserPasswordRequest;
use App\Models\PasswordHistory;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Csv;


class UsersController extends Controller
{

    public function __construct(UsersRepositoryInterface $users, TenantRepositoryInterface $tenant, DepartmentRepositoryInterface $department)
    {
        $this->users = $users;
        $this->tenant = $tenant;
        $this->department = $department;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        if ($request->ajax()) {
            // $users = User::join('departments', 'departments.id', '=', 'users.department_id')
            //     ->select('users.*', 'departments.name as department_name')
            //     ->with('roles');
            $users = User::with(['roles', 'groups']) // Use 'groups' relationship
            ->join('departments', 'departments.id', '=', 'users.department_id')
            ->select('users.*', 'departments.name as department_name');
            if (auth()->user()->user_type != "tenant_master") {
                $users = $users->where('user_type', 'tenant_user');
            }
            return DataTables::of($users)
                ->addIndexColumn()
                ->editColumn('created_at', function ($user) {
                    return formatDate($user->created_at);
                })
                ->editColumn('name', function ($user) {
                    if ($user->user_type == "tenant_master") {
                        return  $user->name . "<br> <small style='color:green'>(You)</small>";
                    } else {
                        return  $user->name;
                    }
                })
                ->editColumn('status', function ($user) {
                    if ($user->status == 0) {
                        return  '<div class="badges-list"><span class="badge bg-red text-red-fg">Inactive</span></div>';
                    } else {
                        return  '<div class="badges-list"><span class="badge bg-teal text-teal-fg">Active</span></div>';
                    }
                })
                ->addColumn('actions', function ($user) {
                    $user_permissions = user_permissions();
                    $actions = array();
                    if (auth()->user()->id != $user->id) {
                        if (in_array('users_edit', $user_permissions)) {
                            $actions['edit'] = route('user.users.edit', $user->id);
                        }
                        if (in_array('users_delete', $user_permissions)) {
                            $actions['delete'] = route('user.users.destroy', $user->id);
                        }
                    }
                    // if (in_array('users_delete', $user_permissions)) {
                    //$actions['users_change_password'] = route('user.userChangePassword', $user->id);
                    // }
                    $actionValues = datatablesActions($actions);
                    return $actionValues;
                })
                ->addColumn('group_name', function ($user) {
                    return $user->groups->pluck('name')->implode(', ');
                })
                ->filterColumn('user_roles', function ($query, $keyword) {
                    $query->whereHas('roles', function ($query) use ($keyword) {
                        $query->where('name', 'like', '%' . $keyword . '%');
                    });
                })
                ->filterColumn('group_name', function ($query, $keyword) {
                    $query->whereHas('user_groups.group', function ($query) use ($keyword) {
                        $query->where('name', 'like', '%' . $keyword . '%');
                    });
                })
                ->addColumn('user_roles', function ($user) {
                    $roles = "";
                    $roles = '<div class="badges-list">';
                    foreach ($user->roles as $role) {
                        $roles .= '<span class="badge bg-azure text-azure-fg">' . $role->nice_name . '</span>';
                    }
                    $roles .= '</div>';
                    return $roles;
                })
                ->rawColumns(['actions', 'user_roles', 'name', 'status','group_name'])
                ->make(true);
        }
        $title = __('Users');
        return view('user.users.index')->with(compact('title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $refId = $this->users->generateUserId();
        $departments = $this->department->all();
        $title = __('Create User');
        return view('user.users.create')->with(compact('title', 'departments', 'refId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $tenant_id = auth()->user()->tenant_id;
        $tenant = $this->tenant->find($tenant_id);
        if (!$tenant) {
            $message = __('Tenant not found');
            \Session::flash('error', $message);
            $result['url'] = url('/user/users');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        }
        $users = $this->users->all();
        if ($tenant['user_count'] >= count($users)) {
            $message = __('You have reached the maximum number of users allowed.');
            \Session::flash('info', $message);
            $result['url'] = url('/user/users');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        }
        $request->request->add(['user_type' => 'tenant_user']);
        $user = $this->users->createOrUpdate($request);
        $user = toArray($user);
        $tenant = $this->tenant->find($tenant_id);
        $template = emailTemplate('Send Welcome User Email');
        $mail_settings = ConfigMailHelper::getMailConfig();
        SendWelcomeUserEmail::dispatch($user, $tenant, $template, $mail_settings)->onConnection('sync');
        $message = __('User has been created successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/users');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $departments = $this->department->all();
        $user = $this->users->find($id);
        // echo "<pre>"; print_r($role); die;
        $title = __('Edit User');
        return view('user.users.edit')->with(compact('title', 'user', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, string $id)
    {
        //
        $this->users->createOrUpdate($request, $id);
        $message = __('User has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/users');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $this->users->destroy($id);
        $message = __('User has been deleted successfully');
        \Session::flash('success', $message);
        return redirect::to('/user/users');
    }

    /**
     * Import users from csv format
     */
    public function import(Request $request)
    {
        $data = $request->all();
        $batch = array();
        if (isset($data['batch'])) {
            $batchId = $data['batch'];
            $batch = Bus::findBatch($batchId);
            //echo "<pre>"; print_r(json_decode(json_encode($batch),true)); die;
        }
        $title = __('Import Users');
        return view('user.users.import')->with(compact('title', 'batch'));
    }

    public function importData(UserImportRequest $request)
    {
        $data = file(request()->file);
        $batchid = $this->users->import($data);
        $message = __('Your import file has been processed successfully at background it will take few minutes to process');
        \Session::flash('success', $message);
        $result['url'] = url('/user/import');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function settings(Request $request)
    {
        $title = __('Account Settings');
        return view('user.users.setting')->with(compact('title'));
    }

    public function updateprofile(UpdateProfileRequest $request)
    {
        $this->users->updateProfile($request);
        $message = __('User Profile has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/profile-settings');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function changePassword(UpdatePasswordRequest $request)
    {
        $previousPasswords = PasswordHistory::where('user_id', auth()->user()->id)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->pluck('password');

        if (!$previousPasswords->isEmpty()) {
            foreach ($previousPasswords as $oldPassword) {
                if (Hash::check($request->password, $oldPassword)) {
                    $message = __('You cannot reuse your last 3 passwords.');
                    \Session::flash('error', $message);
                    $result['url'] = url('/user/profile-settings');
                    return response()->json(ajaxSuccessResponse($message, $result), 200);
                }
            }
        }

        $this->users->updatePassword($request);

        PasswordHistory::create([
            'user_id' => auth()->user()->id,
            'password' => \Hash::make($request->password), // Save hashed password
        ]);

        // PasswordHistory::where('user_id', auth()->user()->id)
        //     ->orderBy('created_at', 'desc')
        //     ->skip(3)
        //     ->take(PHP_INT_MAX)
        //     ->delete();
        $deleteIds = PasswordHistory::where('user_id', auth()->user()->id)
            ->orderBy('created_at', 'desc')
            ->skip(3) // Skip the latest 3 records
            ->take(PHP_INT_MAX) // Ensure selection of all remaining records
            ->pluck('id'); // Get IDs of records to delete

        // Ensure IDs exist before deleting
        if ($deleteIds->isNotEmpty()) {
            PasswordHistory::whereIn('id', $deleteIds)->delete();
        }

        \Auth::logout();
        $message = __('User Password has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/login');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function userChangePassword(Request $request, $id)
    {
        $user = $this->users->find($id);
        $title = __('User Change Password');
        return view('user.users.userChangePassword')->with(compact('title', 'user'));
    }


    public function userUpdatePassword(UpdateUserPasswordRequest $request)
    {
        $this->users->userUpdatePassword($request);
        $message = __('Profile photo uploaded successfully!');
        \Session::flash('success', $message);
        $result['url'] = url('/user/profile-settings');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function userDashboard(Request $request)
    {
        $title = __('User Management');
        $users_summary = $this->users->usersSummary();
        $data = $request->all();
        $year = "";
        if (isset($data['year']) && is_numeric($data['year']) && $data['year'] <= date('Y')) {
            if ($data['year'] >= 2024) {
                $year = $data['year'];
            }
        }
        return view('user.users.dashboard')->with(compact('title', 'users_summary', 'year'));
    }

    public function updateProfilePhoto(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,jpg,png,gif|max:2048', // 2 MB
        ]);
        $this->users->userUpdateProfilePhoto($request);
        $message = __('User Password has been updated successfully');
        \Session::flash('success', $message);
        $result['url'] = url('/user/users');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function userUpdateProfilePhoto(Request $request)
    {
        $this->users->userUpdateProfilePhoto($request);
        $message = __('User Password has been updated successfully');
        \Session::flash('success', $message);

        $result['url'] = url('/user/profile-settings');

        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }


    public function showFiles(Request $request)
    {
        // Validate user has permission to view this file
        if (!auth()->check()) {
            abort(403);
        }

        $filePath = $request->query('path');
        $fullPath = storage_path('app/' . $filePath);

        if (!file_exists($fullPath)) {
            abort(404);
        }

        // Additional permission checks here
        // Example: Check if user belongs to tenant that owns the file

        // return response()->file($fullPath, [
        //     'Content-Disposition' => 'inline',
        //     'Content-Type' => mime_content_type($fullPath),
        // ]);
        return response()->file($fullPath, [
            'Content-Disposition' => 'inline',
            'Content-Type' => mime_content_type($fullPath),
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
        ]);
    }

    public function totalUsersList(Request $request)
    {
        $year = $request->input('year', '');
        $users = $this->users->getTotalUsersList($year);
        //dd($users);
        return view('user.users.list-popup', [
            'users' => $users,
            'title' => 'Total Users List'
        ]);
    }

    public function activeUsersList(Request $request)
    {
        $year = $request->input('year', '');
        $users = $this->users->getActiveUsersList($year);
        return view('user.users.list-popup', [
            'users' => $users,
            'title' => 'Active Users List'
        ]);
    }

    public function inactiveUsersList(Request $request)
    {
        $year = $request->input('year', '');
        $users = $this->users->getInactiveUsersList($year);
        return view('user.users.list-popup', [
            'users' => $users,
            'title' => 'Inactive Users List'
        ]);
    }

    public function departmentList(Request $request){
        $year = $request->input('year', '');
        $departments = $this->users->getdepartmentList($year);
        return view('user.users.list-department-popup', [
            'departments' => $departments,
            'title' => 'Department List'
        ]);
    }

    public function user_export(){
        $users = User::join('departments', 'departments.id', '=', 'users.department_id')
        ->select('users.*', 'departments.name as department_name')
        ->with(['roles', 'groups']);

    if (auth()->user()->user_type != "tenant_master") {
        $users = $users->where('user_type', 'tenant_user');
    }

    $users = $users->get();

    // Create new Spreadsheet
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Set headers
    $sheet->setCellValue('A1', 'ID');
    $sheet->setCellValue('B1', 'Employee ID');
    $sheet->setCellValue('C1', 'Name');
    $sheet->setCellValue('D1', 'Username');
    $sheet->setCellValue('E1', 'Email');
    $sheet->setCellValue('F1', 'Department');
    $sheet->setCellValue('G1', 'Groups');
    $sheet->setCellValue('H1', 'Roles');
    $sheet->setCellValue('I1', 'Status');
    $sheet->setCellValue('J1', 'Created At');

    // Populate data
    $row = 2;
    $iCounter = 1;
    foreach ($users as $user) {
        $sheet->setCellValue('A'.$row, $iCounter);
        $sheet->setCellValue('B'.$row, $user->emp_id);
        $sheet->setCellValue('C'.$row, $user->name);
        $sheet->setCellValue('D'.$row, $user->username);
        $sheet->setCellValue('E'.$row, $user->email);
        $sheet->setCellValue('F'.$row, $user->department_name);
        $sheet->setCellValue('G'.$row, $user->groups->pluck('name')->implode(', '));
        $sheet->setCellValue('H'.$row, $user->roles->pluck('nice_name')->implode(', '));
        $sheet->setCellValue('I'.$row, $user->status ? 'Active' : 'Inactive');
        $sheet->setCellValue('J'.$row, $user->created_at->format('Y-m-d H:i:s'));
        $row++;
        $iCounter++;
    }

    // Create CSV writer
    $writer = new Csv($spreadsheet);
    $writer->setDelimiter(',');
    $writer->setEnclosure('"');
    $writer->setLineEnding("\r\n");
    $writer->setSheetIndex(0);

    // Set headers for download
    $filename = 'users_'.date('Y-m-d').'.csv';
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="'.$filename.'"');
    header('Cache-Control: max-age=0');

    // Output the file
    $writer->save('php://output');
    exit;
    }
}