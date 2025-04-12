<?php

namespace App\Helper;

use Ausi\SlugGenerator\SlugGenerator;

class Helper
{
  static function is_requestFileExist(array $request): bool
  {
    if (isset($request["tmp_name"]) && !is_array($request["tmp_name"])) {
      if (is_uploaded_file($request['tmp_name'])) {
        $fileError = $request['error'];
        $fileSize = $request["size"];
    
        if ($fileError === 4) { return false; }

        if ($fileSize === 0) { return false; }
    
        if ($fileError === 0) { return true; }
      }
    } 
      
    return false;
    
  }
  
  static function generateSlug(string $request): string
  {
    $generator = new SlugGenerator();
    $result = $generator->generate($request); 
    return $result;
  }
  
}