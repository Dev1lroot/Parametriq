<?php

namespace Parametriq;

class Parameter
{
    public $name;
    public $method;
    public $required;
    public $default;
    public $validator;

    function __construct($method = "get", $name = "test", $validator = "/^[A-Za-z0-9\_]*$/", $required = true, $default = "")
    {
        $this->name = $name;
        $this->method = $method;
        $this->required = $required;
        $this->validator = $validator;
        $this->default = $default;
    }
    function validate($input)
    {
        return preg_match($this->validator,$input);
    }
}