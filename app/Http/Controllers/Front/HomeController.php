<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Home\DemoRequest;
use App\Models\RequestDemo;
class HomeController extends Controller
{
    //
    public function requestDemo(DemoRequest $request){
        $data = $request->all();
        $request_demo = new RequestDemo;
        $request_demo->requester_name = $data['requester_name']; 
        $request_demo->organization_name = $data['organization_name']; 
        $request_demo->email = $data['email']; 
        $request_demo->comments = $data['comments']; 
        $request_demo->save();
        $message = "Your information has been submitted successfully. We will get back to you soon";
        $result['url'] = url('/');
        return response()->json(ajaxSuccessResponse($message,$result),200);
    }
}
