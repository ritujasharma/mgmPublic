<?ob_start();
require_once("../shared/shared_files.php");
extract($_POST);
include("numtoword.php");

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
    $SqlCtDefExam="select ExmSrNo from CtDefExam where ExmId='$ExmId' limit 1";
	$GetResSqlCtDefExam=farray_fetch(fexecute($SqlCtDefExam));
    extract($GetResSqlCtDefExam);
    
    $ExmSrNo=get_val("select ExmSrNo from CtDefExam where ExmId='$ExmId' limit 1","ExmSrNo");
    $MarkSheetId=get_val("select MarkSheetId from AssignMarkSheet where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EntryStat='1' and ExmId='$ExmId' limit 1","MarkSheetId");

    $MarkSheetOrient=get_val("select MarkSheetOrient from MarkSheetMaster where MarkSheetId='$MarkSheetId' and MarkSheetStat='1' limit 1","MarkSheetOrient");
	
    $PdfOrientation=get_val("select CdCode from codes where CdId='$MarkSheetOrient' and CdType='ORIEN' limit 1","CdCode");
    
    $ImplodeClgId="'".implode("','",$ArrCgId)."'";
    $CoName=GetMasterName("Courses",$sel_course);
    $DirectoryPath='../uploads/Marksheet/'.$CoName;
    mkdir($DirectoryPath, 0777, true);
   
    $SqlExmForm="select EfId, EfShId, EfRgId, EfRollNo, EfSemeResult,EfAction,ResProStat from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCgId in ($ImplodeClgId)  and EfStatus='E' and ResProStat='1'  ORDER BY EfRollNo";
    $ResExmForm=fexecute($SqlExmForm);
    $NumOfStudents=mysqli_num_rows($ResExmForm);
    if($NumOfStudents >0)
    {
        $results_per_page=100;
        $number_of_page = ceil ($NumOfStudents / $results_per_page);
        include('../MPDF/mpdf.php');
        for($Page=1;$Page<=$number_of_page;$Page++)
        {
            if($Page=='1')
            {
                $Start=0;
            }
            else 
            {
                $Start=$results_per_page+$Start;
            }
            $mpdf=new mPDF('win-1252',$PdfOrientation,'','',15,15,25,10,10,10,'L');
        
            $mpdf->SetDisplayMode('fullpage');
            $mpdf->useSubstitutions = false; 
            $mpdf->simpleTables = true;
            if(PARAM_CONFIG_MODE!="KKSU")
            {
                //$mpdf->setFooter("Result Date: $CurrentDate");
                $mpdf->setFooter("");
            }
            else
            {
            $mpdf->setFooter("");
            }
            $limit=$results_per_page;
            
            $Mode="Bulk";
            $SqlExmForm="select EfId, EfShId, EfRgId, EfRollNo, EfSemeResult,EfAction,ResProStat from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCgId in ($ImplodeClgId)  and EfStatus='E' and ResProStat='1' ORDER BY EfRollNo limit $Start ,$limit";//echo "  <br>";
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
            include 'ApprovMarkStatementBulk.php';
            $html=ob_get_contents();
            ob_end_clean();
            $mpdf->WriteHTML($html);
            $mpdf->Output($DirectoryPath.'/MarkSheet_Part_'.$Page.'.pdf','F');
        }

        $dir =$DirectoryPath;
        $zip_file =$CoName.'.zip';
       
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
        ob_end_clean();
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename='.basename($zip_file));
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($zip_file));
        readfile($zip_file);
    
        array_map('unlink', glob("$DirectoryPath/*.*"));
        
        rmdir($DirectoryPath);
    
        unlink($zip_file);
    }
    else
    {
       ?><script> alert("Marksheet Data Not Found...!");window.close();</script><?
    }