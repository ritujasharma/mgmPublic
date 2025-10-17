<?
session_start();
//phpinfo();
error_reporting(E_ALL);
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

    //if($_SESSION['CgId']==""){ $ClgCondi="";}else{ $ClgCondi=" and EfCgId='$sel_college'";}
    $sql="select EfRgId from ExamForms where SnNo='$sel_session' and ExmId='$ExmId' and EfCgId='$sel_college'  and EfStrId='$sel_branch' and EfEmId='$EmId'";
    $Condition="and EfStrId='$sel_branch' and EfEmId='$EmId'";
    if($EmId=='')
    {
        //query to fetch all the branches related to courses
        $SqlBranch="select CfBrId, CfCoId from branch where CfCoId='$sel_course'";
        $ResBranch=fexecute($SqlBranch);
        while($GetBranch=farray_fetch($ResBranch))
        {
            extract($GetBranch);
            $ArrTmpBrId2[]=$CfBrId;
            $ArrTmpCoId2[]=$CfCoId;
        }

        //query to fetch all the exams related to branchs & courses
        foreach($ArrTmpCoId2 as $Index3 => $TmpCoId2)
        {
            $TmpBrId2=$ArrTmpBrId2[$Index3];
            $SqlExams="select EmId from Exams where CfBrId='$TmpBrId2' and CfCoId='$TmpCoId2'";
            $ResExams=fexecute($SqlExams);
            while($GetExams=farray_fetch($ResExams))
            {
                extract($GetExams);
                $ArrTmpBrId3[]=$TmpBrId2;
                $ArrTmpCoId3[]=$TmpCoId2;
                $ArrTmpEmId3[]=$EmId;
            }
        }

        $Condition=" and EfEmId IN ( '" . implode($ArrTmpEmId3, "', '") . "' )";
    }

    $sql="select EfRgId from ExamForms where SnNo='$sel_session' and ExmId='$ExmId' and EfCgId='$sel_college' $Condition";
    $res=fexecute($sql);
    $count=mysqli_num_rows($res);
    $EmName=rand();
    if($count=='0'){ alert_fail("ZipPhoto.php", 'Student Not Found...!'); }
    while($row=farray_fetch($res))
    {
        $EfRgId=$row['EfRgId']; echo"<br>";
       
        $sqlicr="select ProfImg,SignImg from icrregnforms where RgNo='$EfRgId' and CfCoId='$sel_course' limit 1 ";
        $resicr=farray_fetch(fexecute($sqlicr));
        extract($resicr);
        $OldProfPath="../uploads/".$EfRgId."/".$ProfImg;
        $OldSignPath="../uploads/".$EfRgId."/".$SignImg;

        $pathImages="../images/Images"; 
        $pathPROF="../images/Images/PROF";
        $pathSIGN="../images/Images/SIGN";
        $pathPROF1="../images/Images/PROF/".$EmName;
        $pathSIGN1="../images/Images/SIGN/".$EmName;
        if(!file_exists($pathImages)){   mkdir($pathImages, 0777);  }
        if(!file_exists($pathPROF)){   mkdir($pathPROF, 0777);  }
        if(!file_exists($pathSIGN)){   mkdir($pathSIGN, 0777);  }
        if(!file_exists($pathSIGN1)){   mkdir($pathSIGN1, 0777);  }
        if(!file_exists($pathPROF1)){   mkdir($pathPROF1, 0777);  }
        if(file_exists($OldProfPath))
        {
            $newP=$pathPROF1."/".$ProfImg; copy($OldProfPath,$newP);
            RenameTheImage($newP,$pathPROF1,$EfRgId);
        }
        if(file_exists($OldSignPath))
        {
            $news=$pathSIGN1."/".$SignImg; copy($OldSignPath,$news);
        }
    }


    $ArrDir=array("PROF","SIGN");
    foreach ($ArrDir as $key => $value) 
    {
        $dir = '../images/Images'; //$zip_file =$value.'.zip';
        $zip_file ='image.zip';
        $rootPath = realpath($dir);// Get real path for our folder
        $zip = new ZipArchive();// Initialize archive object
        $zip->open($zip_file, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        // Create recursive directory iterator/** @var SplFileInfo[] $files */
        $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($rootPath),
        RecursiveIteratorIterator::LEAVES_ONLY
        );
        print_r($files);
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
    }rmrf("../images/Images");