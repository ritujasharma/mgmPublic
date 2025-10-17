<?
$XLMode='True';
require_once("../shared/shared_files.php");
extract($_POST);
if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);

$CoName=GetMasterName("Courses",$sel_course);
$EmName=GetEmName($EmId);
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
$EsName=get_val("select EsName from ExamSub where EsId='$sel_subject' limit 1","EsName");

$delimiter = ",";
$file_name=$EmName."_".$CgId."_".$EsName."_".$CurrentTime;
$fp = fopen('php://memory', 'w');

// $Banner=array("Session", "Name Of Examination", "Faculty", "Course", "Branch", "Exam", "Subject");
// fputcsv($fp, $Banner, $delimiter);

// $SnName=GetSnName($sel_session);
// $ExmName=GetExmName($ExmId);
// $CoName=GetMasterName("Courses",$sel_course);
// $BrName=GetMasterName("branch",$sel_branch);
// $EmName=GetEmName($EmId);
// $EsName=get_val("select EsName from ExamSub where EsId='$sel_subject' limit 1","EsName");
// $SubjectName=$EsName;
// $CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");

// $Banner1=array($SnName, $ExmName, "Faculty", $CoName, $BrName, $EmName, $SubjectName);
// fputcsv($fp, $Banner1, $delimiter);

// $Banner2=array("", "", "");
// fputcsv($fp, $Banner2, $delimiter);

$CritLevel=get_val("select CritLevel from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' limit 1","CritLevel");

if($CritLevel=="2")
{
    $SubAssesVal=get_val("select AssesVal from CtAttendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EsId='$sel_subject' and AssesCrit='SUB' order by ExmSrNo desc limit 1","AssesVal");
    
    // For Generating Headers
    $lineData1 = array("No.", "PRN No.", "Candidate Name", "Average Attendance %");

    $GetAtndIdSub=GetInsStuAtndParentId($sel_session, $ExmId, $EmId, $sel_subject, "SUB", "1");
}
elseif($CritLevel=="3")
{
    $ThAssesVal=get_val("select AssesVal from CtAttendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EsId='$sel_subject' and AssesCrit='TH' order by ExmSrNo desc limit 1","AssesVal");
    $PrAssesVal=get_val("select AssesVal from CtAttendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EsId='$sel_subject' and AssesCrit='PR' order by ExmSrNo desc limit 1","AssesVal");
    
    // For Generating Headers
    $lineData1 = array("No", "PRN No.", "Candidate Name", "Theory Attendance %", "Practical Attendance %");

    $GetAtndIdTh=GetInsStuAtndParentId($sel_session, $ExmId, $EmId, $sel_subject, "TH", "1");
    $GetAtndIdPr=GetInsStuAtndParentId($sel_session, $ExmId, $EmId, $sel_subject, "PR", "1");
}

fputcsv($fp, $lineData1, $delimiter);

$condition=" where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and CgId='$CgId' and CfCoId='$sel_course' and CfBrId='$sel_branch' and EmId='$EmId' and AtndEsId like '%|$sel_subject|%'";
$sql="select AfId, FormNo, RgNo from ". TABLE_ADMFORMS ." $condition order by FormNo";
$res=fexecute($sql);
$count=0;
while($data=farray_fetch($res))
{
    extract($data);
    $StudentName=get_val("select concat(Name, ' ', Father, ' ', CfLastName) as Name from ". TABLE_ICRREGN ." where FormNo='$FormNo' limit 1","Name");
    if($CritLevel=="2")
    {
        $SubAtndFlag=get_val("select AtndFlag from CtStuAtndEntry where AtndId='$GetAtndIdSub' and AfId='$AfId' order by Id desc limit 1","AtndFlag");
        if($SubAtndFlag=="1")
        {
            $ShowRecord="False";
        }
        elseif($SubAtndFlag=="0")
        {
            $ShowRecord="True";
        }
        $SubAttend=get_val("select AtndPrcnt from CtStuAtndEntry where AtndId='$GetAtndIdSub' and AfId='$AfId' order by Id desc limit 1","AtndPrcnt");

        if($ShowRecord=="True")
        {
            $count=$count+1;
            $lineData = array($count, $RgNo, $StudentName, $SubAttend);
            fputcsv($fp, $lineData, $delimiter);
        }
    }
    elseif($CritLevel=="3")
    {
        $ThAtndFlag=get_val("select AtndFlag from CtStuAtndEntry where AtndId='$GetAtndIdTh' and AfId='$AfId' order by Id desc limit 1","AtndFlag");
        if($ThAtndFlag=="1")
        {
            $ShowRecord1="False";
        }
        elseif($ThAtndFlag=="0")
        {
            $ShowRecord1="True";
        }
        $ThAttend=get_val("select AtndPrcnt from CtStuAtndEntry where AtndId='$GetAtndIdTh' and AfId='$AfId' order by Id desc limit 1","AtndPrcnt");
        
        $PrAtndFlag=get_val("select AtndFlag from CtStuAtndEntry where AtndId='$GetAtndIdPr' and AfId='$AfId' order by Id desc limit 1","AtndFlag");
        if($PrAtndFlag=="1")
        {
            $ShowRecord2="False";
        } 
        elseif($PrAtndFlag=="0")
        {
            $ShowRecord2="True";
        }
        $PrAttend=get_val("select AtndPrcnt from CtStuAtndEntry where AtndId='$GetAtndIdPr' and AfId='$AfId' order by Id desc limit 1","AtndPrcnt");

        if($ShowRecord1=="True" or $ShowRecord2=="True")
        {
            $count=$count+1;
            $lineData = array($count, $RgNo, $StudentName, $ThAttend, $PrAttend);
            fputcsv($fp, $lineData, $delimiter);
        }
    }

    
}

//move back to beginning of file
fseek($fp, 0);
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename='.$file_name.'.csv');
header('Pragma: no-cache');
header('Expires: 0'); 

//output all remaining data on a file pointer
fpassthru($fp);
?>
