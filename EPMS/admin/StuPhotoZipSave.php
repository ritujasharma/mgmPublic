<?php

function rmrf($dir) //////Function to Delete the Folder and Sub Folder
{
    foreach (glob($dir) as $file) {
        if (is_dir($file)) { 
            rmrf("$file/*");
            rmdir($file);
        } else {
            unlink($file);
        }
    }
}

extract($_POST);
$TodayDate = date('d-m-Y');
if ($DownloadImg == 'Download') 
{
    // folder path to which image to be copied.
    $pathToCopyPROF="../downloads/PROF";
    $pathToCopySIGN="../downloads/SIGN";

    // copy photo session wise with date
    $pathPROFCopied="../downloads/PROF/".$sel_session;
    $pathSIGNCopied="../downloads/SIGN/".$sel_session;

    // check if folder exists otherwise make directory
    if(!file_exists($pathToCopyPROF)){   mkdir($pathToCopyPROF, 0777, true);  }
    if(!file_exists($pathToCopySIGN)){   mkdir($pathToCopySIGN, 0777, true);  }
    if(!file_exists($pathSIGNCopied)){   mkdir($pathSIGNCopied, 0777, true);  }
    if(!file_exists($pathPROFCopied)){   mkdir($pathPROFCopied, 0777, true);  }

    // loop throught images to copy in directory
    foreach($StuPhoto AS $Index => $StuPhoto)
    {
        $StuSignature = $StuSign[$Index];

        $OriginalPhoto="../uploads/photo/".$StuPhoto;
        $OriginalSign="../uploads/sign/".$StuSignature;

        if(file_exists($OriginalPhoto))
        {
            $newPathProfile=$pathPROFCopied."/".$StuPhoto;
            copy($OriginalPhoto,$newPathProfile); 
        }
        if(file_exists($OriginalSign))
        {
            $newPathSign=$pathSIGNCopied."/".$StuSignature;
            copy($OriginalSign,$newPathSign);
        }
    }

    // Download zip of copied directory
   
    $ArrDir=array("PROF","SIGN");
    foreach ($ArrDir as $key => $value) 
    {
        $dir = '../downloads/';

        $zip_file ='image.zip';
        $rootPath = realpath($dir);// Get real path for our folder
        $zip = new ZipArchive();// Initialize archive object
        $zip->open($zip_file, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        // Create recursive directory iterator/** @var SplFileInfo[] $files */
        $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($rootPath),
        RecursiveIteratorIterator::LEAVES_ONLY
        );
       //print_r($files);
        foreach ($files as $name => $file)
        {// Skip directories (they would be added automatically)
            if (!$file->isDir())
            {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                // Add current file to archive
                $zip->addFile($filePath, $relativePath);
            }
        } // Zip archive will be created only after closing object
        $zip->close();

        if(file_exists($zip_file)) 
        {
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="'.basename($zip_file).'"');
            readfile($zip_file);
        }
     rmrf($zip_file); 
    }
    rmrf("../downloads");
}
?>