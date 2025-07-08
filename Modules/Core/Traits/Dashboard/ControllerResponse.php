<?php

namespace Modules\Core\Traits\Dashboard;

trait ControllerResponse
{
    protected function createdResponse($model , $data){

        return $this->responseJson($data);
    }

    protected function createError($model , $data){

        return $this->responseJson($data);
    }

    protected function updatedResponse($model , $data){

        return $this->responseJson($data);
    }

    protected function updateError($model , $data){

        return $this->responseJson($data);
    }
}
