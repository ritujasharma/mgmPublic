<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$Date=date('d-m-Y');
$PrevDate=date('d-m-Y',strtotime("-1 days"));
$SkipExcel = 1;

$NumOfStudents=1000;
if($NumOfStudents >0)
{
    $results_per_page=50;
    $number_of_page = ceil ($NumOfStudents / $results_per_page);
    include('../MPDF/mpdf.php');
    for($Page=1;$Page<=$number_of_page;$Page++)
    {
        ob_start();
        if($Page=='1')
        {
            $Start=0;
        }
        else 
        {
            $Start=$results_per_page+$Start;
        }
        $mpdf=new mPDF('win-1252','L','','',15,15,25,10,10,10,'L');
    
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->useSubstitutions = false;  
        $mpdf->simpleTables = true;
        $mpdf->setFooter("");

        $limit=$results_per_page;

       	$RandomNum = rand(11111, 99999);

        $DirectoryPath='../uploads/Marksheet/MM';
        $ZipDirectoryPath='../uploads/Marksheet/Zip/'.$Date;
        $PrevZipDirectoryPath='../uploads/Marksheet/Zip/';
        
        if (!file_exists($DirectoryPath)) { mkdir($DirectoryPath, 0777, true); } 
        if (!file_exists($ZipDirectoryPath)) { mkdir($ZipDirectoryPath, 0777, true); }

        include 'exceltest.php';
       
        $html=ob_get_contents();
        ob_end_clean();
        $mpdf->WriteHTML($html);
        $blankpage = $mpdf->page + 1;
		$mpdf->DeletePages($blankpage);
        $mpdf->Output($DirectoryPath.'/MarkSheet_Part_'.$Page.'.pdf','F');
        unset($html);
    }
  	
    $dir =$DirectoryPath;echo "<br>";
    $zip_file =$ZipDirectoryPath.'/'.$Page.'_'.$RandomNum.'MM'.'.zip';
   
    $rootPath = realpath($dir);// Get real path for our folder
    $zip = new ZipArchive();// Initialize archive object
    $zip->open($zip_file, ZipArchive::CREATE | ZipArchive::OVERWRITE);

    // Create recursive directory iterator
    /** @var SplFileInfo[] $files */
    $files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($rootPath),
    RecursiveIteratorIterator::LEAVES_ONLY
    );
    foreach ($files as $name => $file)
    {
        if (!$file->isDir())
        {
            $filePath = $file->getRealPath();
            $relativePath = substr($filePath, strlen($rootPath) + 1);

            $zip->addFile($filePath, $relativePath);
        }
    }
    $zip->close();
   
    header('location:'.$zip_file.'');

    array_map('unlink', glob("$DirectoryPath/*.*"));
    rmdir($DirectoryPath);
    $ArrOfPrevDir = scandir($PrevZipDirectoryPath, 1);
      
    foreach($ArrOfPrevDir as $PrevDir)
    {
        if($PrevDir!=$Date and $PrevDir!='.' and $PrevDir!='..')
        {
            echo $PrevZipDirectoryPath='../uploads/Marksheet/Zip/'.$PrevDir;
            array_map('unlink', glob("$PrevZipDirectoryPath/*.*"));
            rmdir($PrevZipDirectoryPath);
        }
    }
}