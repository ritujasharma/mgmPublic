<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,50,25,15,10);
$mpdf->SetDisplayMode('fullpage');


$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$ShId=GetShId($sel_session,$ExmId,$EmId);
if($_SESSION['CgId']==""){
    $CgId=$sel_college;  
}
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
//$CenterName=get_val("select CgName from Colleges where CgId='$sel_center' limit 1","CgName");
$CollegeSql="select CfPinCod,DsName,CfAdd1,CfAdd2,CgName,TnCode,TnName from Colleges where CgId='$sel_center'";
$ResCollege=fexecute($CollegeSql);
$CollData=farray_fetch($ResCollege);
extract($CollData);
$CenterName=$CgName;
$SubjectName="";
if($sel_subject!="")
{
    $EsName=get_val("select EsName from ExamSub where EsId='$sel_subject' limit 1","EsName");
    $SubjectName=$EsName;
}

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="2"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3>
    '.UNIVERSITY_ADDRESS.'<br>
    </td>
</tr>
<tr>
    <td colspan="3" align="center" ><h4>Paper Wise Attendance Sheet and Junior Supervisor Report For </h4> '.$CoName.' '.$ExmName.' '.$BrName.' '.$SnName.'
    	<p><b>Town Code</b> : '.$TnName.' ( '.$TnCode.' )</p>
    	<p><b>Exam Centr</b> : '.$CenterName.' </p>
    	<p><b>Address </b> : '.$CfAdd1.' '.$CfAdd2.' </p>
    	<p><b>Taluka </b> : '.$TnName.' <b>District</b> : '.$DsName.' , <b>Pin</b> : '.$CfPinCod.' </p>
    </td>
</tr>
<tr>
    <td colspan="2"><b>Paper : </b>'.$SubjectName.'</td>
    <td><b>Total Count Of Student : </b></td>
</tr>
</tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
        
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>

<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();

?>