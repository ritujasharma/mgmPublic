<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,55,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$sturoleid=$_SESSION['sturoleid'];
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];
$SnName=get_val("select SnYear from Sessions where SnNo in (select SnNo from CtCetPrefMaster where StuUniqId='$StuUniqId')","SnYear");
$SqlIcr="select * from TabStuPersonal where StuUniqId='$StuUniqId' limit 1";
$ResIcr=fexecute($SqlIcr);
$DataIcr=farray_fetch($ResIcr);
extract($DataIcr);
$SnName=GetSnName($StuSnNo);
$CandidateName=strtoupper($StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng);
$StuGender=get_val("select CdDesc from codes where CdType='SX' and CdCode='$StuGender' limit 1","CdDesc");
$Date=date_create($StuBirthDate);
$StuBirthDate=date_format($Date,"d-m-Y");
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="4"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>Merit Based Admission Collge List</h4></td>
        </tr>
        <tr>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Candidate Name :</b> '.$CandidateName.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Gender :</b> '.$StuGender.'</td>
             <td  style="padding-top:10px;padding-bottom:10px;"><b>Date of Birth :</b> '.$StuBirthDate.'</td>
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
                <td width="3%" style="text-align:center"><b>No</b></td>
                <td><b>Course Name</b></td>
                <td><b>College Name</b></td>
                <td style="text-align:center;"><b>Merit No</b></td>
            	<td style="text-align:center;"><b>Allotted Status</b></td>
            	<td style="text-align:left;"><b>Approval Status</b></td>
            </tr>
        </thead>
        <tbody>
        	<?
        	$SqlFetchPref="select CfCOId, CfBrId, CgId,MeritNo,PrefApprStat from CtMeritPrefMaster where StuUniqId='$StuUniqId' and PrefStat='1'";
	        $ResFetchPref=fexecute($SqlFetchPref);
	        while($GetFetchPref=farray_fetch($ResFetchPref))
	        {
	            extract($GetFetchPref);
	            $CourseNames=get_val("select CoName from Courses where CfCoId='$CfCOId' limit 1","CoName");
	            $BranchNames=get_val("select branch_name from branch where CfBrId='$CfBrId' limit 1","branch_name");
	            $CollegNames=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
	            $PrefApprStatdis=get_val("select CdDesc from codes where CdCode='$PrefApprStat' and CdType='MeritAppr' limit 1","CdDesc");
	            ?>
	            <tr>
	            <td style="text-align:center;"><? echo ++$SrCounter; ?></td>
	            <td style="text-align:left;"><? echo $CourseNames." ".$BranchNames; ?></td>
	            <td style="text-align:left;"><? echo $CollegNames; ?></td>
	            <td style="text-align:center;"><? echo $MeritNo; ?></td>
           		<td style="text-align:center;"><?if($PrefApprStat!='N'){echo "<b>√</b>";}elseif($PrefApprStat=='N'){?><b>X</b><?}?>
           		</td>
            	<td style="text-align:left;"><? echo $PrefApprStatdis; ?></td>
	            </tr>
	            <?
	        }
        	?>
        </tbody>
    </table>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>