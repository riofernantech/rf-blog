<?php

namespace App\Helper;

use Ausi\SlugGenerator\SlugGenerator;

class Helper
{
  static function imageUploadValidation($request, $allowEmpty = TRUE)
  {   
      $imageName = $request["name"] ;
      $imageSize = $request["size"] ;
      $imageError = $request["error"] ;
      $imageTemp = $request["tmp_name"] ;
      
      // jika image kosong dan tidak boleh kosong
      if (!$request && $imageError == 4 && !$allowEmpty) {
        return [
         "result" => FALSE, 
         "message" => "Tidak ada gambar"
        ];
      }
      
      $imageValidFormat = ["png", "jpg", "jpeg", "gif"];
      $imageFormat = explode(".", $imageName);
      $imageFormat = end($imageFormat);
  
      if (!in_array($imageFormat, $imageValidFormat)) {
        return [
          "result" => FALSE, 
          "message" => "Format gambar tidak valid"
        ];
      }

      if ($imageSize > 5000000) {
        return [
          "result" => FALSE, 
          "message" => "Ukuran gambar maksimal 5 MB"
        ];
      }
      
      return [
        "result" => TRUE, 
        "message" => "Gambar valid"
      ];
  }
  
  static function generateImageName($request, $path)
  {
    // jika gambar kosong
    $imageName = "default.png";
    // jika gambar ada
    if (!empty($request["name"]) && !empty($request["tmp_name"])) {
      $imageName = $request["name"];
      $imageTemp = $request["tmp_name"];
      
      // generate new name
      $imageFormat = explode(".", $imageName);
      $imageFormat = end($imageFormat);
      $imageName = uniqid();
      $imageName .= ".";
      $imageName = $imageName . $imageFormat;
      
      // pindah file ke folder
      move_uploaded_file($imageTemp, "./assets/image/" .$path . "/" . $imageName);
      // return nama baru
      return $imageName;
    }
    
    return $imageName;
  }
  
  static function is_requestImageExist($request)
  {
    if (isset($request["tmp_name"]) && !is_array($request["tmp_name"])) {
      if (is_uploaded_file($request['tmp_name'])) {
        $fileError = $request['error'];
        $fileSize = $request["size"];
    
        if ($fileError == 4) {
          return false;
        }
        if ($fileSize === 0) { 
          return false;
        }
    
        if ($fileError == 0) {
          return true;
        }
      }
        
    } else {
      return false;
    }
    
  }
  
  static function deleteImage(array $request)
  {
    if ($request["name"] != "default.png") {
      $path = __DIR__ . "/../../public/assets/image/" . $request["path"] . "/" . $request["name"];
      if (file_exists($path)) {
        unlink($path);
      } 
    }
  }
  
  static function generateSlug($request)
  {
    $generator = new SlugGenerator();
    $result = $generator->generate($request); 
    return $result;
  }
  
}