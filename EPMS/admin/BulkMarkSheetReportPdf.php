<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once("../shared/shared_files.php");
include("numtoword.php");
$Date=date('d-m-Y');
$PrevDate=date('d-m-Y',strtotime("-1 days"));

extract($_POST); 
$GetEmId = base64_decode($_GET['EmId']);

// echo "<pre>"; print_r($_GET); print_r($_POST);
if (!empty($GetEmId)) 
{
    $GetMasterDetail = $_POST['GetMS_'.$GetEmId];
    $ExpMastDet = array_filter( explode('|', $GetMasterDetail) );
    // print_r($ExpMastDet);
    $sel_course = $ExpMastDet[1]; // CourseId
    $sel_branch = $ExpMastDet[2]; // BranchId
    $EmId = $ExpMastDet[3]; // ExamId
    $ZipBrName = GetMasterName('branch', $sel_branch);
    $ZipEmName = GetMasterName('Exams', $EmId);
}
$ExamFormCondi = ''; 
if (!empty($EmId)) { $ExamFormCondi .= " and EfEmId = '$EmId'"; }

$CollegeCondi = '';
if (!empty($sel_college)) 
{
    if (sizeof(explode('|', $sel_college)) > 1) 
    { 
        $sel_college = array_filter(explode('|', $sel_college));
        $CollegeCondi = " and CgId IN ( '" . implode($sel_college, "', '") . "' )";
    }
    else
    {
        $CollegeCondi = "and CgId In ( ".$sel_college." )";
    }
}
else
{
    $AssColgCon = "and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
}

$condition = '';
if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
{
    $condition=" and CfFcId='$sel_faculty' $AssColgCon";
}
elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
{
    $condition=" and CfFcId like '%|$sel_faculty|%' $AssColgCon";
}

    $SqlClg="select  CgId from ". TABLE_COLLEGE . " WHERE EntryStat='1' $condition $CollegeCondi";
    $Result=fexecute($SqlClg);
    while($GetClg=farray_fetch($Result))
    {
        extract($GetClg);
        $ArrCgId[]=$CgId;
    }
    // echo "<pre>"; print_r($ArrCgId);  exit;
    $SqlCtDefExam="SELECT ExmSrNo from CtDefExam where ExmId='$ExmId' limit 1";
	$GetResSqlCtDefExam=farray_fetch(fexecute($SqlCtDefExam));
    extract($GetResSqlCtDefExam);
    
    $ExmSrNo=get_val("SELECT ExmSrNo from CtDefExam where ExmId='$ExmId' limit 1","ExmSrNo");
    $MarkSheetId=get_val("SELECT MarkSheetId from AssignMarkSheet where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EntryStat='1' and ExmId='$ExmId' limit 1","MarkSheetId");

    $MarkSheetOrient=get_val("SELECT MarkSheetOrient from MarkSheetMaster where MarkSheetId='$MarkSheetId' and MarkSheetStat='1' limit 1","MarkSheetOrient");
	
    $PdfOrientation=get_val("SELECT CdCode from codes where CdId='$MarkSheetOrient' and CdType='ORIEN' limit 1","CdCode");
    
    $ImplodeClgId="'".implode("','",$ArrCgId)."'";
    $ZipConame=$CoCodeForZip=get_val("SELECT CONCAT(CfCoId,'_',CoCode) AS CoCode from Courses where CfCoId='$sel_course' limit 1","CoCode");
   
    $SqlExmForm="SELECT EfId, EfShId, EfRgId, EfRollNo, EfSemeResult,EfAction,ResProStat from ExamForms where ExmId='$ExmId' and EfCgId in ($ImplodeClgId)  and EfStatus='E' and ResProStat='1' $ExamFormCondi ORDER BY EfRollNo";
    // $SqlExmForm="SELECT EfId, EfShId, EfRgId, EfRollNo, EfSemeResult,EfAction,ResProStat from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCgId in ($ImplodeClgId)  and EfStatus='E' and ResProStat='1'  ORDER BY EfRollNo";
    $ResExmForm=fexecute($SqlExmForm);
    $NumOfStudents=mysqli_num_rows($ResExmForm);
    if($NumOfStudents > 0)
    {
        $results_per_page=300;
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
            
            $SqlExmForm="SELECT EfId, EfShId, EfRgId, EfRollNo, EfSemeResult,EfAction,ResProStat,EfEmSrNo from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCgId in ($ImplodeClgId)  and EfStatus='E' and ResProStat='1' ORDER BY EfRgId limit $Start ,$limit";//echo "  <br>";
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

            $MsFolderName = $EfEmSrNo.$ExmId.$ZipBrName."_".$ZipEmName."_D:".$Date;
            $DirectoryPath='../uploads/Marksheet/'.$MsFolderName;
            $ZipDirectoryPath='../uploads/Marksheet/Zip/'.$Date;
            
            if (!file_exists($DirectoryPath)) { mkdir($DirectoryPath, 0777, true); }
            if (!file_exists($ZipDirectoryPath)) { mkdir($ZipDirectoryPath, 0777, true); }
            include 'ApprovMarkStatementBulk.php';
            // $SkipExcel = 1;
            // include 'exceltest.php';
           
            $html=ob_get_contents();
            ob_end_clean();
            $mpdf->WriteHTML(utf8_encode($html)); //flush
            $blankpage = $mpdf->page + 1;
            $mpdf->DeletePages($blankpage);
            $mpdf->Output($DirectoryPath.'/MarkSheet_Part_'.$Page.'.pdf','F');
            unset($html);
        }
        
        $PrevZipDirectoryPath='../uploads/Marksheet/Zip/';

        $dir = $DirectoryPath;
        $zip_file = $ZipDirectoryPath.'/'.$MsFolderName.'.zip';
       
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