<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,45,15,10,10);
$mpdf->SetDisplayMode('fullpage');
//$mpdf->setFooter("||Print Date: $TimeStamp");
$SnName=get_val("select concat(SnName,' ',SnYear) as SnName from Sessions where SnNo='$sel_session' limit 1","SnName");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$colg_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1", "CgName");

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>'.$colg_name.'</h4><br><h4>SEAT ALLOCATION MATRIX</h4></td>
        </tr>
        <tr>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
			<td  style="padding-top:10px;padding-bottom:10px;"><b>Faculty :</b> '.$faculty_name.'</td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td style="font-size:12px; border:0px !important; text-align:center; padding-top:15px;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
    </tr>
</table>
';

$mpdf->SetHTMLFooter($footer);
?>
<!DOCTYPE html>
<html>
<head>
	<style type="text/css">
table thead tr {

}
table thead th {
	font-size:12px;
	padding:3px !important;
	padding-left:05px !important;
}
table tbody td {
	font-size:12px;
	padding:2px !important;
	padding-left:05px !important;
}
</style>
</head>
<body>
	<table>
		<tr>
			<td><font style="color:green;font-size: 20px;"> • </font><span style="padding-top: -10%;color:green;">Color Indidcates Total Seats</span></td>
			<td><font style="color:red;font-size: 20px;"> • </font><span style="padding-top: -10%;color:red;">Color Indidcates Vacant Seats</span></td>
		</tr>
	</table>

<?
$ChkMinority=get_val("select CgId from Colleges where CgId='$sel_college' and CfCgType like '%|6|%' limit 1","CgId");
$SqlQuotaDetails="select QuotaName, QuotaId, QuotaCode, QuotaPercent from CtAdmsnQuota where QuotaClgType='6'";
$ResQuotaDetails=fexecute($SqlQuotaDetails);
while($GetQuotaDetails=farray_fetch($ResQuotaDetails))
{
    extract($GetQuotaDetails);
    $ArrQuotaName[]=$QuotaName;
    $ArrQuotaIdss[]=$QuotaId;
    $ArrQuotaCode[]=$QuotaCode;
    $ArrQuotaPerc[]=$QuotaPercent;
}
$SqlQChildMaster="select distinct(CandidateCateId), CandidateCateName from CtAdmsnQuotaChild where EntryStat='1' and QuotaId IN ( '" . implode($ArrQuotaIdss, "', '") . "' ) order by QChildSrNo";
$ResQChildMaster=fexecute($SqlQChildMaster);
while($GetQChildMaster=farray_fetch($ResQChildMaster))
{
    extract($GetQChildMaster);
    $ArrOfCandidateCateIdss[]=$CandidateCateId;
    $ArrOfCandidateCateName[]=$CandidateCateName;
}
$SqlCoColleges="select CgCoBrKey, CfCoId, CfBrId, CfIntkLvl, Intake, CfLevelId from cocolleges where SnNo='$sel_session' and CfCgId='$sel_college' and CfCoId IN (select CfCoId from Courses where CfFCId='$sel_faculty')";
$ResCoColleges=fexecute($SqlCoColleges);
while($GetCoColleges=farray_fetch($ResCoColleges))
{
	extract($GetCoColleges);
    $CourseName=get_val("select CoName from Courses where CfCoId='$CfCoId' limit 1","CoName");
    $BranchName=get_val("select branch_name from branch where CfBrId='$CfBrId' limit 1","branch_name");
    $IntakeForMinority=$Intake;
    ?>
    <table width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="1" >
        <tr>
            <td><b>Course Name: </b><? echo $CourseName."  ".$BranchName; ?></td>
            <td><b>CAP Intake: </b><? echo $Intake; ?></td>
            <td><b>Institute Level Intake:</b> 0</td>
        </tr>
      </table>
	  <table width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="1" >
	    <thead>
	        <tr>
            <th>Quota Name</th>
            <?
            foreach($ArrOfCandidateCateName as $SingleCandidateCateName)
            {
            ?>
            <th style="text-align:center;"><? echo $SingleCandidateCateName; ?></th>
            <?
            }
            ?>
        </tr>
	    </thead>
	    <tbody>
	    	<?
    		foreach($ArrQuotaName as $QuotaIndex => $SingleQuotaName)
		    {
		        $QuotaAutoIds=$ArrQuotaIdss[$QuotaIndex];
		        ?>
		        <tr>
		            <td><? echo $SingleQuotaName; ?></td>
		            <?
		            foreach($ArrOfCandidateCateIdss as $ChildQuotaIndex => $SingleCandidateCateIdss)
		            {
		               $SqlIntake="select ApprvIntake, VacIntake from CtAdmsnSeatMaster where SnNo='$sel_session' and CgId='$sel_college' and CfCoId='$CfCoId' and CfBrId='$CfBrId' and QuotaId='$QuotaAutoIds' and QChildId='$SingleCandidateCateIdss' limit 1";
		                $ResIntake=fexecute($SqlIntake);
		                $GetIntake=farray_fetch($ResIntake);
		                extract($GetIntake);
		                if($VacIntake=='0'){$VacIntake="0";}
		            ?>
		            <td style="text-align:center;">
		            	<?echo "<span  style='color:green'>".$ApprvIntake."</span>&nbsp;|<span style='color:red'>"."&nbsp;".$VacIntake."</span>";?>
		            </td>
		            <?
		            }
		            ?>
		        </tr>
		        <?
		    }
	    	?>
	    </tbody>
	</table>
    <?
}
?>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>
