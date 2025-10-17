<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,50,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$mode= $_REQUEST['mode'];
$SnName=GetSnName($sel_session);
$EntName=get_val("select EntName from `CtEntranceExm` where FacId='$sel_faculty'","EntName");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$colg_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1", "CgName");
$co_name=get_val("select CoName from Courses where CfCoId='$sel_course' limit 1", "CoName");
$br_name=get_val("select branch_name from branch where CfBrId='$sel_branch' limit 1", "branch_name");
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
    $colg_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1", "CgName");
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="4"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>'.$colg_name.'</h4><br><h4>CET Allotment Approval</h4></td>
        </tr>
        <tr>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Faculty :</b> '.$faculty_name.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Course :</b> '.$co_name.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Branch :</b> '.$br_name.'</td>
           
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Print Date :</b> '.$TimeStamp.'</td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style type="text/css">
    table thead tr {
        
    }
    table thead td {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
    <table border="1" width="100%" style="border-collapse: collapse;">
       <thead repeat_header="1">
            <tr>
	            <td style="text-align:center"><b>No.</b></td>
	            <td style="text-align:center"><b>Roll No.</b></td>
	            <td style="text-align:left"><b>Student Name</b></td>
	            <td style="text-align:left"><b>Mother Name</b></td>
	            <td style="text-align:center"><b>Gender</b></td>
	            <td style="text-align:center"><b>Date of Birth</b></td>
	            <td style="text-align:center"><b>Quota Name</b></td>
	            <td style="text-align:center"><b>Category</b></td>
	            <td style="text-align:center"><b>Status</b></td>
            </tr>
        </thead>
        <tbody>
        	<?
        		 $SqlCetAllotApprov="select * from CtCetAllotMaster where CgId='$sel_college' and CfCoId='$sel_course' and CfBrId='$sel_branch' and AllotStat='A' and AssignSeat='X'";
				$ResCetAllotApprov=fexecute($SqlCetAllotApprov);
				while($GetCetAllotApprov=farray_fetch($ResCetAllotApprov))
				{
				    extract($GetCetAllotApprov);
				    $QuotaName=get_val("select QuotaName from CtAdmsnQuota where QuotaId='$AllotQuotaId' limit 1","QuotaName");
				    $AdmCate=get_val("select CandidateCateName from CtAdmsnQuotaChild where QuotaId='$AllotQuotaId' and CandidateCateId='$AllotQChildId' limit 1","CandidateCateName");
				    $SqlPersDet="select * from TabStuPersonal where StuUniqId='$StuUniqId' and StuId='$StuId' limit 1";
				    $ResPersDet=fexecute($SqlPersDet);
				    $GetPersDet=farray_fetch($ResPersDet);
				    extract($GetPersDet);
				    $ArrayOfJoinStat[]=$JoinStat;
				    $ArrayOfAllotIds[]=$AllotId;
				    $AllotName=get_val("select CdDesc from codes where AutoId in (select AllotId from CtCetAllotMaster  where AllotId='$AutoId')","CdDesc");
				    $JoinStatDis=get_val("SELECT CdDesc FROM `codes` WHERE `CdType` = 'JOINSTAT' and CdId='$JoinStat' limit 1","CdDesc");
		        	?>
		        	<tr>
		        		<td style="text-align:center"><? echo ++$Count; ?></td>
				        <td style="text-align:center"><? echo $StuRollNo; ?></td>
				        <td style="text-align:left"><? echo $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng; ?></td>
				        <td style="text-align:left"><? echo $StuMothNameEng; ?></td>
				        <td style="text-align:center"><? echo $StuGender; ?></td>
				        <td style="text-align:center"><? echo date("d-m-Y", strtotime($StuBirthDate)); ?></td>
				        <td style="text-align:center"><? echo $QuotaName; ?></td>
				        <td style="text-align:center"><? echo $AdmCate; ?></td>
				        <td style="text-align:center"><? echo $JoinStatDis; ?></td>
		        	</tr>
		        	<?
		        } ?>
        </tbody>
    </table>
</body>
</html>
<?

$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html)); 
$mpdf->Output();
?>