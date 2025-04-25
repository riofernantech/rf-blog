<?php

namespace App\Helper;

use App\Exception\ValidationException;

class ValidationHelper
{
  private $param;

  private function result()
  {
    return $this->param;
  }

  public function rules(string $field, mixed $param, array $rules): void
  {
    $this->param = $param;

    foreach ($rules as $key => $option) {

      if ($key == "required") {
        if (!$this->validateRequired($field, $option)) {
          break;
        } else {
          $this->validateValidParam($field);
        }
      }

      if ($key == "max") {
        $this->validateMax($field, $option);
      }

      if ($key == "min") {
        $this->validateMin($field, $option);
      }

      if ($key == "maxarray") {
        $this->validateMaxArray($field, $option);
      }

      if ($key == "minarray") {
        $this->validateMinArray($field, $option);
      }

      if ($key == "mustnum") {
        $this->validateMustNumeric($field, $option);
      }

      if ($key == "muststring") {
        $this->validateMustString($field, $option);
      }
      
      if ($key == "mustinclude") {
        $this->validateMustInclude($field, $option);
      }

      if ($key == "mustexclude") {
        $this->validateMustExclude($field, $option);
      }
      
      if ($key == "tojson") {
        $this->filterToJson($field, $option);
      }
      
      if ($key == "mustarray") {
        $this->validateMustArray($field, $option);
      }

      if ($key == "trim") {
        $this->validateTrim($field, $option);
      }
    }

    $this->result();
  }

  public function validateValidParam(string $field)
  {
    if (!is_string($this->param)) {
        throw new ValidationException("Parameter $field tidak valid");
    }
  }

  public function validateRequired(string $field, bool $option)
  {

    if (self::isNull($this->param) && !$option) {
       $this->param = null;
       return false;
    } 

    if (self::isNull($this->param) && $option) {
      throw new ValidationException("$field tidak boleh kosong");
    }

    return true;

  }

  public function validateMax(string $field, int $option)
  {
    if (!is_numeric($option)) {
      throw new \Exception("Option not valid");
    }

    if (strlen($this->param) > $option) {
      throw new ValidationException("$field maksimal $option karakter");
    }
  }

  public function validateMin(string $field, int $option)
  {
    if (!is_numeric($option)) {
      throw new \Exception("Params not valid", 1);
    }
    
    if (strlen($this->param) < $option) {
      throw new ValidationException("$field minimal $option karakter");
    }
  }
  
  public function validateMaxArray(string $field, int $option)
  {
    if (!is_numeric($option)) {
      throw new \Exception("Params not valid", 1);
    }

    if (!is_array($this->param)) {
      throw new \Exception("Params must array", 1);
    }

    if (count($this->param) > $option) {
      throw new ValidationException("Array $field maksimal $option item");
    }
  }

  public function validateMinArray(string $field, int $option)
  {
    if (!is_numeric($option)) {
      throw new \Exception("Params not valid", 1);
    }

    if (!is_array($this->param)) {
      throw new \Exception("Params must array", 1);
    }

    if (count($this->param) < $option) {
      throw new ValidationException("Array $field minimal $option item");
    }
  }

  public function validateMustNumeric(string $field, bool $option)
  {
    if ($option != true) {
      return;
    }

    if (!is_numeric($this->param) || intval($this->param) != $this->param) {
      throw new ValidationException("$field hanya boleh angka");
    }
  }

  public function validateMustString(string $field, bool $option)
  {
    if ($option != true) {
      return;
    }

    if (!is_string($this->param) || is_numeric($this->param)) {
      throw new ValidationException("$field harus berupa string");
    }
  }

  public function validateMustInclude(string $field, array $option)
  {
    $stringResult = "";
    foreach ($option as $key => $value) {
        $stringResult .= $value . ", ";
    }

    $stringResult = rtrim($stringResult, ", ");

    if (!in_array($this->param, $option)) {
      throw new ValidationException("$field hanya boleh $stringResult");
    }
  }

  public function validateMustExclude(string $field, array $option)
  {
    if (in_array($this->param, $option)) {
      throw new ValidationException("$field tidak boleh duplikat");
    }
  }

  public function validateMustArray(string $field, bool $option)
  {
    if ($option != true) {
      return;
    }

    if (!is_array($this->param)) {
      throw new ValidationException("$field harus berbentuk array");
    }
  }

  public function filterToJson(string $field, bool $option)
  {
    if ($option != true) {
      return;
    }

    $this->param = json_decode($this->param, true);
  }

  public function validateTrim(string $field, bool $option)
  {
    if ($option != true) {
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