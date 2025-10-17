<?
ob_start();
require_once("../shared/shared_files.php");
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',5,5,50,25,15,10);
$mpdf->SetDisplayMode('fullpage');

$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);

// echo "<pre>";
// print_r($_POST);
// echo "</pre>";
$header='
    <table border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td align="center" width="15%"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
                <td align="center" ><h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2><br>
                </td>
            </tr>
            <tr> <td colspan="2" align="center" style="padding-top:10px !important;padding-bottom:10px !important;"> 
            	<h3>Merit Based Admission Student Count </h3></td></tr>   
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
<html>
<head>
<style type="text/css">
    table thead th {
        font-size:10px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody tr td {
        font-size:10px;
        padding : 5px !important;
        padding-left:05px !important;
    }
    .alignData{
    	text-align: center;
    }
</style>
</head>
<body>
	<table  border="1" width="100%" style="border-collapse: collapse;font-size:10px !important;" >
	    <thead>
	        <tr>
	        	<?
	            $Heading = array("Sr No.","Course Name","College Name","Count (Eligible to admit)","Count (Paid Student)","Count(Admitted)");
	            foreach($Heading as $Index =>$Titles)
	            {
	                ?><th class="alignData"> <span title="<? echo $Heading[$Index];?> "><? echo $Titles;?></span></th><?
	            }
	            $colspan = count($Heading);
	            ?>
	        </tr>
	    </thead>
	    <tbody>
			<?
			$count=0;
			$AdmPreference="SELECT PrefAdmCoId,PrefAdmBrId,PrefAdmCgId FROM `AdmModePref` where PrefAdmMode='2' and PrefAdmModeId='$AdmModeId' and PrefSnNo='$sel_session' and PrefAdmCgId!='2' and PrefAdmStat='1' and EntryStat='E'";
			$ResAdmPref=fexecute($AdmPreference);
			while($GetAdmPref=farray_fetch($ResAdmPref))
	        {
	            extract($GetAdmPref);
				$CourseName=get_val("SELECT CoName from Courses where CfCoId='$PrefAdmCoId' limit 1","CoName");
	            $CollegeName=get_val("SELECT CgName from Colleges where CgId='$PrefAdmCgId' limit 1","CgName");

	            $EmId=get_val("SELECT EmId FROM `Exams` where CfBrId='$PrefAdmBrId' and CfCoId='$PrefAdmCoId' and EntryStat='1' and EmSrNo='1' limit 1","EmId");

	            $Payment="SELECT StuId from PaymentResponse as PR join StuAdmPaymentDetails as PD on PD.StuAdmPayStuId=PR.StuId WHERE PaymentStat='1' and PR.Module='AF' and PD.StuAdmPaySnNo='$sel_session' and StuAdmPayEmId='$EmId' and StuAdmPayCgId='$PrefAdmCgId' and PR.SnNo='$sel_session' and EmId='$EmId' and StuAdmPayStat='1' and StuAdmPaidStat='1'";
	            $ResPayment=fexecute($Payment); 
	            unset($ArrPaidStud);
	            while($GetPayment=farray_fetch($ResPayment))
	            {
	                extract($GetPayment);
	                $ArrPaidStud[]=$StuId;
	            }
	           
	            $SqlForCount="SELECT StuPrefAllotStat ,StudReqStuId FROM `PreAdmStudRequest` as Req join PreAdmStudPref as Prf join TabStuQualification as Qli join CtCourseLevel as l on Prf.StudPreStudId=Req.StudReqStuId and Prf.StudPrefUniqId=Req.StudReqUniqId and Req.StudReqAdmMode=Prf.StudPrefAdmMode and Req.StudReqAdmModeId=Prf.StudPrefAdmModeId and Req.StudReqUniqId=Qli.StuUniqId and Req.StudReqStuId=Qli.StuId and Qli.StuQualLvl=l.LevelId WHERE Req.StudReqSnNo='$sel_session' and Prf.StudPrefSnNo='$sel_session' and Req.StudReqStat='1' and StudPrefStat='1' and Req.StudReqAdmMode='2' and Qli.StuStat='1'  and StudReqAdmModeId='$AdmModeId' and StuQualClg='$PrefAdmCgId' and StudPrefCgId='$PrefAdmCgId' and StudPrefBrId='$PrefAdmBrId' and StudPrefCoId='$PrefAdmCoId'";
	            $ResSqlForCount=fexecute($SqlForCount);
	            $RejectedCount=0; $AdmittedCount=0;$EligibleToAdmCount=0;$PaidStuCount=0;
	            while($DataForCount=farray_fetch($ResSqlForCount))
	            {
	                extract($DataForCount);
	                if($StuPrefAllotStat=='1') {   $AdmittedCount++; }
	                elseif($StuPrefAllotStat=='3') {   $RejectedCount++; }
	                elseif($StuPrefAllotStat=='4') {   $EligibleToAdmCount++; }
	                if(in_array($StudReqStuId,$ArrPaidStud) and $StuPrefAllotStat=='4')
	                {
	                    $PaidStuCount++;
	                }
	            }
	            $EligibleToAdmit=$EligibleToAdmCount+$AdmittedCount;
	            $Paid=$PaidStuCount+$AdmittedCount;
	            $Admitted=$AdmittedCount;
				?>
				<tr>
					<td class="alignData"><?= ++$count;?></td>
					<td><?= $CourseName;?></td>
					<td><?= $CollegeName;?></td>
					<td class="alignData"><?= $EligibleToAdmit;?></td>
					<td class="alignData"><?= $Paid;?></td>
					<td class="alignData"><?= $Admitted;?></td>
				</tr>
	            
				<?
	            $TotalAppli[]=$EligibleToAdmit;
	            $TotalPaid[]=$Paid;
	            $TotalAdmitted[]=$Admitted;
	        }
			?>
			<tr>
				<th colspan="3" class="alignData"  style="height: 30px;">Total Application</th>
				<th class="alignData" style="height: 30px;"><?= array_sum($TotalAppli); ?></th>
				<th class="alignData" style="height: 30px;"><?=array_sum($TotalPaid); ?></th>
				<th class="alignData" style="height: 30px;"><?= array_sum($TotalAdmitted); ?></th>
			</tr>
		</tbody>
	</table>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;

?>