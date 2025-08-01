<?php

namespace App\Service;

use App\Helper\Helper;
use App\Helper\ImageHelper;
use App\Exception\ValidationException;

class TinymceImageService
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = $_ENV['BASE_URL'] ?? 'http://localhost:8000';
    }

    public function execute()
    {    
        try {
            $accepted_origins = array($this->baseUrl);
        
            if (isset($_SERVER['HTTP_ORIGIN'])) {
            // same-origin requests won't set an origin. If the origin is set, it must be valid.
                if (in_array($_SERVER['HTTP_ORIGIN'], $accepted_origins)) {
                    header('Access-Control-Allow-Origin: ' . $_SERVER['HTTP_ORIGIN']);
                } else {
                    header("HTTP/1.1 403 Origin Denied");
                    return;
                }
            }
            
            // Don't attempt to process the upload on an OPTIONS request
            if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
                header("Access-Control-Allow-Methods: POST, OPTIONS");
                return;
            }
            
            reset ($_FILES);
            $temp = current($_FILES);
            
            if (Helper::is_requestFileExist($temp)) {
                if (preg_match("/([^\w\s\d\-_~,;:\[\]\(\).])|([\.]{2,})/", $temp['name'])) {
                    header("HTTP/1.1 400 Invalid file name.");
                    return;
                }

                $result = ImageHelper::validationImage($temp);
                
                if (!$result['result']) {
                    header("HTTP/1.1 400 " . $result['message']);
                    return;
                }

                ImageHelper::uploadImage($temp, 'tinymce', $temp['name']);

                echo json_encode(["location" => $this->baseUrl . "/assets/image/tinymce/" . $temp['name']]);

            } else {
                // Notify editor that the upload failed
                header("HTTP/1.1 500 Server Error");
            }

        } catch (ValidationException $e) {
            throw $e;
        }
    }
}