<?php

namespace App\App;

class View
{
  
    //public static function pagination(int $totalPages)
    
    private string $baseUrl = "localhost:8000";

    public static function render(string $view, $model = [])
    {
        require __DIR__ . '/../View/' . $view . '.php';
    }

    public static function redirect(string $url)
    {
        header("Location: $url");
        if (getenv("mode") != "test") {
            exit();
        }
    }
    
    public static function renderJson($model, $code)
    {
      $arr = [
        'code' => $code,
        'data' => $model
      ];
      header('Content-Type: application/json');
      header("Access-Control-Allow-Origin: *"); 
      header("Access-Control-Allow-Methods: PUT, GET, POST, DELETE, OPTIONS");
      echo json_encode($arr);
    }
    
    public static function http_request($url){
      // persiapkan curl
      $ch = curl_init();
      // set url
      curl_setopt($ch, CURLOPT_URL, $url); 
      // return the transfer as a string 
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
      // $output contains the output string
      $output = curl_exec($ch); 
      // tutup curl 
      curl_close($ch); 
      // mengembalikan hasil curl 
      return $output;
    }
    
    //$profile = http_request("https://api.github.com/users/petanikode"); // ubah string JSON menjadi array $profile = json_decode($profile, TRUE);

}