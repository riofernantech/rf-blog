<?php

namespace App\Helper;

use Ausi\SlugGenerator\SlugGenerator;

class Helper
{
  static function is_requestFileExist(?array $request): bool
  {
    //if (isset($request["tmp_name"]) && !is_array($request["tmp_name"])) {
    if (isset($request["tmp_name"]) && is_string($request["tmp_name"])) {
      if (is_uploaded_file($request['tmp_name'])) {
        $fileError = $request['error'] ?? null;
        $fileSize = $request["size"] ?? null;

        if ($fileError === UPLOAD_ERR_NO_FILE) { return false; }

        if ($fileSize === 0 || $fileSize === null) { return false; }

        if ($fileError === UPLOAD_ERR_OK) { return true; }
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