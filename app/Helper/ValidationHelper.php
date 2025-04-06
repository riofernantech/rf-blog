<?php

namespace App\Helper;

use App\Exception\ValidationException;

class ValidationHelper
{
  private $param;

  public function result()
  {
    return $this->param;
  }

  public function rules(string $field, $param, $rules)
  {
    $this->param = $param;

    foreach ($rules as $key => $value) {

      if ($key == "notnull") {
        if (!$this->validateNotNull($field, $value)) {
          break;
        } else {
          $this->validateValidParam($field);
        }
      }

      if ($key == "max") {
        $this->validateMax($field, $value);
      }

      if ($key == "min") {
        $this->validateMin($field, $value);
      }

      if ($key == "maxarray") {
        $this->validateMaxArray($field, $value);
      }

      if ($key == "minarray") {
        $this->validateMinArray($field, $value);
      }

      if ($key == "mustnum") {
        $this->validateMustNumeric($field, $value);
      }

      if ($key == "muststring") {
        $this->validateMustString($field, $value);
      }
      
      if ($key == "mustinclude") {
        $this->validateMustInclude($field, $value);
      }

      if ($key == "mustexclude") {
        $this->validateMustExclude($field, $value);
      }
      
      if ($key == "tojson") {
        $this->filterToJson($field, $value);
      }
      
      if ($key == "mustarray") {
        $this->validateMustArray($field, $value);
      }

      if ($key == "trim") {
        $this->validateTrim($field, $value);
      }
    }
  }

  public function validateValidParam($field)
  {
    if (!is_string($this->param)) {
        throw new ValidationException("Parameter $field tidak valid");
    }
  }

  public function validateNotNull($field, $rule)
  {

    if (self::isNull($this->param) && !$rule) {
       $this->param = null;
       return false;
    } 

    if (self::isNull($this->param) && $rule) {
      throw new ValidationException("$field tidak boleh kosong");
    }

    return true;

  }

  public function validateMax($field, $rule)
  {
    if (!is_numeric($rule)) {
      throw new \Exception("Params not valid", 1);
    }

    if (strlen($this->param) > $rule) {
      throw new ValidationException("$field maksimal $rule karakter");
    }
  }

  public function validateMin($field, $rule)
  {
    if (!is_numeric($rule)) {
      throw new \Exception("Params not valid", 1);
    }
    
    if (strlen($this->param) < $rule) {
      throw new ValidationException("$field minimal $rule karakter");
    }
  }
  
  public function validateMaxArray($field, $rule)
  {
    if (!is_numeric($rule)) {
      throw new \Exception("Params not valid", 1);
    }

    if (!is_array($this->param)) {
      throw new \Exception("Params must array", 1);
    }

    if (count($this->param) > $rule) {
      throw new ValidationException("Array $field maksimal $rule item");
    }
  }

  public function validateMinArray($field, $rule)
  {
    if (!is_numeric($rule)) {
      throw new \Exception("Params not valid", 1);
    }

    if (!is_array($this->param)) {
      throw new \Exception("Params must array", 1);
    }

    if (count($this->param) < $rule) {
      throw new ValidationException("Array $field minimal $rule item");
    }
  }

  public function validateMustNumeric($field, $rule)
  {
    if ($rule != true) {
      return;
    }

    if (!is_numeric($this->param) || intval($this->param) != $this->param) {
      throw new ValidationException("$field hanya boleh angka");
    }
  }

  public function validateMustString($field, $rule)
  {
    if ($rule != true) {
      return;
    }

    if (!is_string($this->param) || is_numeric($this->param)) {
      throw new ValidationException("$field harus berupa string");
    }
  }

  public function validateMustInclude($field, array $rule)
  {
    $stringResult = "";
    foreach ($rule as $key => $value) {
        $stringResult .= $value . ", ";
    }

    $stringResult = rtrim($stringResult, ", ");

    if (!in_array($this->param, $rule)) {
      throw new ValidationException("$field hanya boleh $stringResult");
    }
  }

  public function validateMustExclude($field, array $rule)
  {
    if (in_array($this->param, $rule)) {
      throw new ValidationException("$field tidak boleh duplikat");
    }
  }

  public function validateMustArray($field, $rule)
  {
    if ($rule != true) {
      return;
    }

    if (!is_array($this->param)) {
      throw new ValidationException("$field harus berbentuk array");
    }
  }

  public function filterToJson($field, $rule)
  {
    if ($rule != true) {
      return;
    }

    $this->param = json_decode($this->param, true);
  }

  public function validateTrim($field, $rule)
  {
    if ($rule != true) {
      return;
    }

    if (trim($this->param) === '') {
        throw new ValidationException("$field tidak boleh hanya berisi spasi");
    }
  }

  private function isNull($value): bool
  {
    if ($value == null || $value == "") {
       return true;
    } 

    if (is_string($value) && trim($value) == "") {
      return true;
    }
    
    return false;
  }

  
}