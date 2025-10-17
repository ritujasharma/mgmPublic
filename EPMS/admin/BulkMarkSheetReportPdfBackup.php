<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once("../shared/shared_files.php");
extract($_POST);
include("numtoword.php");
$Date=date('d-m-Y');
$PrevDate=date('d-m-Y',strtotime("-1 days"));

if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
{
    $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
}
elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
{
    $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
}
    $SqlClg="select  CgId from  ". TABLE_COLLEGE . " "  . $condition . " and EntryStat='1'";
    $Result=fexecute($SqlClg);
    while($GetClg=farray_fetch($Result))
    {
        extract($GetClg);
        $ArrCgId[]=$CgId;
    }
    $SqlCtDefExam="SELECT ExmSrNo from CtDefExam where ExmId='$ExmId' limit 1";
	$GetResSqlCtDefExam=farray_fetch(fexecute($SqlCtDefExam));
    extract($GetResSqlCtDefExam);
    
    $ExmSrNo=get_val("SELECT ExmSrNo from CtDefExam where ExmId='$ExmId' limit 1","ExmSrNo");
    $MarkSheetId=get_val("SELECT MarkSheetId from AssignMarkSheet where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EntryStat='1' and ExmId='$ExmId' limit 1","MarkSheetId");

    $MarkSheetOrient=get_val("SELECT MarkSheetOrient from MarkSheetMaster where MarkSheetId='$MarkSheetId' and MarkSheetStat='1' limit 1","MarkSheetOrient");
	
    $PdfOrientation=get_val("SELECT CdCode from codes where CdId='$MarkSheetOrient' and CdType='ORIEN' limit 1","CdCode");
    
    $ImplodeClgId="'".implode("','",$ArrCgId)."'";
    $ZipConame=$CoCodeForZip=get_val("SELECT CoCode from Courses where CfCoId='$sel_course' limit 1","CoCode");
   
    $SqlExmForm="SELECT EfId, EfShId, EfRgId, EfRollNo, EfSemeResult,EfAction,ResProStat from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCgId in ($ImplodeClgId)  and EfStatus='E' and ResProStat='1'  ORDER BY EfRollNo";
    $ResExmForm=fexecute($SqlExmForm);
    $NumOfStudents=mysqli_num_rows($ResExmForm);
    if($NumOfStudents > 0)
    {
        $results_per_page=50;
        $number_of_page = ceil ($NumOfStudents / $results_per_page);
        include('../MPDF/mpdf.php');
        
        for($Page=1;$Page<=$number_of_page;$Page++)
        {
            // ob_start();
            $Mode="Bulk";
            if($Page=='1'){ $Start=0; }
            else{ $Start=$results_per_page+$Start; }

            $mpdf=new mPDF('win-1252',$PdfOrientation,'','',15,15,25,10,10,10,'L');
            $mpdf->SetDisplayMode('fullpage');
            $mpdf->useSubstitutions = false; 
            $mpdf->simpleTables = true;

            $limit=$results_per_page;
            
            $SqlExmForm="SELECT EfId, EfShId, EfRgId, EfRollNo, EfSemeResult,EfAction,ResProStat,EfEmSrNo from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCgId in ($ImplodeClgId)  and EfStatus='E' and ResProStat='1' ORDER BY EfRollNo limit $Start ,$limit";//echo "  <br>";
            $ResExmForm=fexecute($SqlExmForm);
           
            $count=0;
            unset($AllStudData);
            unset($AllStudRgId);
            while($DataExmForm=farray_fetch($ResExmForm))
            {
                extract($DataExmForm);
                $AllStudData[]=$EfId;
                $AllStudRgId[]=$EfRgId;
            }

            $DirectoryPath='../uploads/Marksheet/'.$EfEmSrNo.$ExmId.$CoCodeForZip;
            $ZipDirectoryPath='../uploads/Marksheet/Zip/'.$Date;
            
            if (!file_exists($DirectoryPath)) { mkdir($DirectoryPath, 0777, true); }
            if (!file_exists($ZipDirectoryPath)) { mkdir($ZipDirectoryPath, 0777, true); }
            include 'ApprovMarkStatementBulk.php';
            // $SkipExcel = 1;
            // include 'exceltest.php';
           
            $html=ob_get_contents();
            ob_end_clean();
            $mpdf->WriteHTML(utf8_encode($html)); //flush
            $mpdf->Output($DirectoryPath.'/MarkSheet_Part_'.$Page.'.pdf','F');
            unset($html);
        }
        
        $PrevZipDirectoryPath='../uploads/Marksheet/Zip/';

        $dir = $DirectoryPath;
        $zip_file = $ZipDirectoryPath.'/'.$EfEmSrNo.$ExmId.$ZipConame.'.zip';
       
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
        //ob_end_clean();
       
        header('location:'.$zip_file.'');
    
        array_map('unlink', glob("$DirectoryPath/*.*"));
        rmdir($DirectoryPath);
        $ArrOfPrevDir = scandir($PrevZipDirectoryPath, 1);
          
        foreach($ArrOfPrevDir as $PrevDir)
        {
            if($PrevDir!=$Date and $PrevDir!='.' and $PrevDir!='..')
            {
                $PrevZipDirectoryPath='../uploads/Marksheet/Zip/'.$PrevDir;
                array_map('unlink', glob("$PrevZipDirectoryPath/*.*"));
                rmdir($PrevZipDirectoryPath);
            }
        }
    }
    else
    {
       ?><script> alert("Marksheet Data Not Found...!");window.close();</script><?
    }