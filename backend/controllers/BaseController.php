<?php

class BaseController {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    protected function validate($data, $rules) {
        $validator = new Validator($data);
        
        foreach ($rules as $rule => $params) {
            if (method_exists($validator, $rule)) {
                if (is_array($params)) {
                    call_user_func_array([$validator, $rule], $params);
                } else {
                    $validator->$rule($params);
                }
            }
        }

        if ($validator->fails()) {
            Response::error('Validation failed', 422, $validator->errors());
        }
    }

    protected function getRequestData() {
        return getRequestData();
    }
}
