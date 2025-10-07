<?php

namespace App\Helpers;
use Config;
class ConfigMailHelper {

	public static function getMailConfig(){
		$config = array();
		if(auth()->user()->user_type !="super"){
	        $smtp_details = auth()->user()->tenant;
	        if(!empty($smtp_details->mail_username)){
	            $config = array(
	                'mailers' => array(
	                    'smtp' => array(
	                        'transport' =>$smtp_details->mail_driver,
	                        'driver' =>$smtp_details->mail_driver,
	                        'url' =>'',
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
	                    'name'  => $smtp_details->tenant_name
	                )
	            );
	            return $config;
	        }
	    }
    }
}