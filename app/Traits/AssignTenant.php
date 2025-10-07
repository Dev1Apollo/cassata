<?php

namespace App\Traits;

trait AssignTenant
{
    public static function bootAssignTenant(){
        if(auth()->check() && auth()->user()->user_type !="super"){
            // creating tenant_id when model is created
            static::creating(function ($model) {
                if (!$model->isDirty('tenant_id')) {
                    $model->tenant_id = auth()->user()->tenant_id;
                }
            });
        }
    }
}