<?php

namespace Parametriq;

use Parametriq\Parameter;

class InterfaceAPI
{
    public $sources;
    public $targets;

    function __construct()
    {
        $this->targets = [];
        $this->sources = [
            "get" => [],
            "post" => [],
            "header" => [],
            "url" => []
        ];
    }
    function createInterface($map = [])
    {
        $this->targets = $map;    
    }
    function validate()
    {
        $errors = [];

        foreach($this->targets as $id => $target)
        {
            // Check whether parameter is ours
            if(!$target instanceof Parameter)
            {
                $errors[] = [
                    "text"=>"Invalid parameter #{$id} in the API Interface"
                ];
                continue;
            }

            // Check whether value exist
            if($target->required && !isset($this->sources[$target->method][$target->name])) $errors[] = [
                "name"=>"{$target->method}:{$target->name}",
                "text"=>"This parameter is required"
            ];
            
            // Get value if exists or default if not
            $value = (isset($this->sources[$target->method][$target->name])) ? $this->sources[$target->method][$target->name] : $target->default;
            
            // Check whether this value satisfy validator
            if(!$target->validate($value)) $errors[] = [
                "name"=>"{$target->method}:{$target->name}",
                "text"=>"The value `{$value}` is invalid for this parameter"
            ];
        }

        return $errors;
    }
    function isValid()
    {
        return (count($this->validate()) == 0);
    }
}