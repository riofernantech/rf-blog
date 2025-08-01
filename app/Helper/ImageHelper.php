<?php

namespace App\Helper;

class ImageHelper
{
    static function validationImage(array $request, $allowEmpty = true): array
    {   
        $imageName = $request["name"];
        $imageSize = $request["size"];
        $imageError = $request["error"];
        $imageTmp = $request["tmp_name"];
        
        // jika image kosong dan tidak boleh kosong
        if (!$request && $imageError == 4 && !$allowEmpty) {
            return [
                "result" => false, 
                "message" => "Tidak ada gambar"
            ];
        }
        
        $imageValidFormat = ["png", "jpg", "jpeg", "gif", "PNG", "JPG", "JPEG", "GIF"];
        $imageFormat = explode(".", $imageName);
        $imageFormat = end($imageFormat);
    
        if (!in_array($imageFormat, $imageValidFormat)) {
            return [
                "result" => false, 
                "message" => "Format gambar tidak valid"
            ];
        }

        if ($imageSize > 5000000) {
            return [
                "result" => false, 
                "message" => "Ukuran gambar maksimal 5 MB"
            ];
        }
        
        return [
            "result" => true, 
            "message" => "Gambar valid"
        ];
    }

    static function generateImageName(?array $request): string
    {
        $imageName = "default.png";
        
        if (!empty($request["name"]) && !empty($request["tmp_name"]) || $request === null) {
            $imageName = $request["name"];
            $imageTemp = $request["tmp_name"];
            
            // generate new name
            $imageFormat = explode(".", $imageName);
            $imageFormat = end($imageFormat);
            $imageName = uniqid();
            $imageName .= ".";
            $imageName = $imageName . $imageFormat;

            return $imageName;
        }
        
        return $imageName;
    }

    static function uploadImage(array $file, string $path, string $imageName): void
    {
        $image = $file['tmp_name'];

        move_uploaded_file($image, "./assets/image/" .$path . "/" . $imageName);
    }

    static function deleteImage(array $request): void
    {
        if ($request["name"] != "default.png") {
            $path = __DIR__ . "/../../public/assets/image/" . $request["path"] . "/" . $request["name"];
            if (file_exists($path)) {
                unlink($path);
            } 
        }
    }
}
