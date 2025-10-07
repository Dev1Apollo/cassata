<?php

namespace App\Repositories\Departments;

use JasonGuru\LaravelMakeRepository\Repository\BaseRepository;
//use Your Model

/**
 * Class DepartmentRepository.
 */

use App\Models\Department;
use App\Models\DepartmentProcess;
use App\Models\ActivityLog;

class DepartmentRepository implements DepartmentRepositoryInterface
{
    /**
     * @return string
     *  Return the model
     */
    public function find($id)
    {
        return Department::with('processes')->find($id)->toArray();
    }

    public function all()
    {
        return Department::where('status', '1')->orderBy('name', 'asc')->get()->toArray();
    }

    public function createOrUpdate($request, $id = null)
    {
        $data = $request->all();
        
        $action = "";
        if ($id) {
            $department = Department::find($id);
            $action = "Department Update";
        } else {
            $department = new Department;
            $action = "Department Create";
        }
        $department->name = $data['name'];
        if (!empty($data['hod'])) {
            $department->hod = $data['hod'];
        }

        $department->status = 0;
        if (isset($data['status'])) {
            $department->status = 1;
        }
        $department->save();

        if(!empty($data['processes'])){
            DepartmentProcess::where("department_id",$department->id)->delete();
            foreach($data['processes'] as $processes){
                $process = new DepartmentProcess;
                $process->process_name = $processes['name'];
                $process->process_owner = $processes['owner'];
                
                $process->w_one = $processes['legal'];
                $process->w_two = $processes['operations'];
                $process->w_three = $processes['financial'];
                $process->w_four = $processes['reputational'];
                $process->w_five = $processes['healthsafety'];
                $process->w_six = $processes['sustainability'];
                $process->w_seven	 = $processes['rto'];
                $process->w_eight = $processes['rpo'];

                $process_risk_score = $processes['legal'] + $processes['operations'] + $processes['financial'] + $processes['reputational'] + $processes['healthsafety'] + $processes['sustainability'] + $processes['rto'] + $processes['rpo'];
                $process->process_risk_score = $process_risk_score;

                $process->department_id = $department->id;
                $process->tenant_id = auth()->user()->tenant_id;
                $process->entry_by = auth()->user()->id;
                $process->save();
            }
        }
        // DepartmentProcess

        $data = array(
            "tableName" => "departments",
            "tableAutoId" => $department->id,
            "tableMainField" => "User Management",
            "action" => $action,
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($data);
        return $department;
    }

    public function destroy($id)
    {
        Department::where('id', $id)->delete();
        DepartmentProcess::where("department_id",$id)->delete();
        $data = array(
            "tableName" => "departments",
            "tableAutoId" => $id,
            "tableMainField" => "User Management",
            "action" => "Department Delete",
            "tenant_id" => auth()->user()->tenant_id,
            "actionBy" => auth()->user()->id
        );
        ActivityLog::createOrUpdate($data);
    }
}