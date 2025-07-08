<?php

namespace Modules\Apps\Http\Controllers\Api;


use Illuminate\Routing\Controller;

class ApiController extends Controller
{
    public function response($result = [], $message = 'Successfully', $isPaginate = false)
    {
        $response = [
            'status'    => 1,
            'message'   => $message,
        ];

        if($isPaginate){
            return $response;
        }

        $response['data'] =  $result;

        return response()->json($response, 200);
    }

    public function paginateResponse($data,$recourse, $message = 'Successfully')
    {
        return $recourse::collection($data)->additional(
            $this->response(isPaginate: true, message: $message)
        );
    }

    public function error($error, $errorMessages = [], $code = 422)
    {
        $response = [
            'status'  => 0,
            'message' => $error,
            "errors" => $errorMessages,
        ];

        return response()->json($response, $code);
    }

    public function errorResponse($message, $attributes = [], $code = 422)
    {
        $response = [
            'status'  => 0,
            'message' => $message
        ];

        $response = [...$response,...$attributes];

        return response()->json($response, $code);
    }

    public function invalidData($error, $errorMessages = [], $code = 422)
    {
        $response = [
            'status' => 0,
            'message' => 'The given data was invalid.',
            'errors' => $error,
        ];

        if (!empty($errorMessages)) {
            $response['data'] = $errorMessages;
        }

        return response()->json($response, $code);
    }

}
