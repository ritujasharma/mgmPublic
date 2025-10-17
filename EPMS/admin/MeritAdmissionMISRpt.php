<?php
ob_start();
require_once("../shared/shared_files.php");
require_once("numtoword.php");
$login_id=$_SESSION['login_id'];
$CgId=$_SESSION['CgId'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

if($_SESSION['CgId']!='') 
{
    $CgId=$_SESSION['CgId'];
}
else
{
	$CgId=$sel_college;
}

$CollegeName = get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
$CollegeCode = get_val("select CgCode from Colleges where CgId='$CgId' limit 1","CgCode");

$SnName=GetSnName($sel_session);

$View = $_REQUEST['A'];

if ($View=="PDF") 
{
	include('../MPDF/mpdf.php');
	$mpdf=new mPDF('win-1252','A4','','',10,10,42,10,10,10);
	$mpdf->SetDisplayMode('fullpage');
	$mpdf->setFooter("||Print Date: $TimeStamp");

	$header='
	<table  border="1" width="100%" style="border-collapse: collapse;">
	    <tbody>
	        <tr>
	            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
	            <td align="center" colspan="3">
	                <h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3>
	            </td>
	        </tr>
	    </tbody>
	</table>
	<table  border="1" width="100%" style="border-collapse: collapse;">
	    <tbody>
	        <tr>
	        	<td align="center" colspan="4">
	        		<h3>Merit Admission MIS Report</h3>
	                <h4>College Name : '.$CollegeName.'</h4>
	                <h4>Session : '.$SnName.'</h4>
	            </td>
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
	$mpdf->setFooter("||Print Date: $TimeStamp");
}
else
{
    header("Content-type: application/octet-stream");  
    header("Content-Disposition: attachment; filename=MeritAdmissionMIS_".$TimeStamp.".xls");  
    header("Pragma: no-cache");  
    header("Expires: 0");  
}
?>
<html>
<head>
    <style type="text/css">
    table thead th {
        font-size:10px;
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
<?php if ($View!="PDF"){?>
	<table>
	    <tr>
	        <td colspan="6"><h5><b>Institute: </b><? echo $CollegeCode." - ".$CollegeName;?></h5></td>
	    </tr>
	    <tr>
	        <td colspan="6"><h5><b>Academic Year : </b><? echo $SnName;?></h5></td>
	    </tr>
	</table>
<?php }?>
<?php
$MeritListSql = "SELECT distinct(MeritListNo) as MeritListNo from TempAllotMaster";
$MeritListRes = fexecute($MeritListSql);
while($GetMeritListRes = farray_fetch($MeritListRes))
{
    $MeritNo= $GetMeritListRes['MeritListNo'];
    ///$MeritListNo[$MeritNo] = $MeritNo;
    $MeritListNo[] = $MeritNo;
}
$TdCnt = 6+sizeof($MeritListNo);
?>
	<table class="table table-border" border="1" width="100%" style="border-collapse: collapse;">
    	<thead>
	        <tr>
		    	<th style="text-align: center">SrNo.</th>
                <th style="text-align: left">College Name</th>
                <th style="text-align: left">Course Name</th>
                <th style="text-align: center">Intake</th>
                <th style="text-align: center">In-House Admitted (Paid)</th>
                <?php 
                foreach ($MeritListNo as $key => $ListNo) {
                    if($ListNo=="3")
                    {
                        ?>
                    <th style="text-align: center">Spot Admission List</th>
                    <th style="text-align: center">Spot Admission Admitted (Paid)</th>
                    <th style="text-align: center">Vacancy After Spot Admission</th>
                    <?php
                    }
                    else
                    {
                        ?>
                    <th style="text-align: center">Merit List - <?php echo $ListNo ?> Allotment</th>
                    <th style="text-align: center">Merit List - <?php echo $ListNo ?> Admitted (Paid)</th>
                    <th style="text-align: center">Vacancy After Merit - <?php echo $ListNo ?> Admission</th>
                    <?php
                    }
                }?>
                <!-- <th style="text-align: center">Total Vacant</th> -->
		    </tr>
    	</thead>
        <tbody>
        	<?php
            $CollegeName = get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
            $CollegeCode = get_val("select CgCode from Colleges where CgId='$sel_college' limit 1","CgCode");

            if ($sel_course!="") 
            {
                $CourseCondi = " and CfCoId='$sel_course'";
            }

            $CourseSql="SELECT CfCoId, CoName from Courses where CfCoId!='0' and CfCoId in (SELECT CfCoId from cocolleges where CfCgId='$sel_college')  $CourseCondi and EntryStat='1' ORDER BY CoName REGEXP '^[A-Za-z]+$' ,CAST(CoName as SIGNED INTEGER) ,CAST(REPLACE(CoName,'-','')AS SIGNED INTEGER) ,CoName";
            $CourseRes = fexecute($CourseSql);
            $CourseNumRow = mysqli_num_rows($CourseRes);
            while($CourseRow = farray_fetch($CourseRes))
            {
                extract($CourseRow);

                $BranchSql = "SELECT CfBrId,branch_name FROM `branch` WHERE `CfCoId` = '$CfCoId' and IsActive='1' and EntryStat='1'";
                $BranchRes = fexecute($BranchSql);
                while($BranchRow = farray_fetch($BranchRes))
                {
                    unset($ArrOfMeritWiseAllotStud);
                    unset($ArrOfMeritWiseAdmitStud);
                    unset($ArrOfMeritWiseVacantStud);
                    $BrId = $BranchRow['CfBrId'];
                    $BranchName = $BranchRow['branch_name'];

                    $EmId = get_val("SELECT EmId From Exams where CfCoId='$CfCoId' and CfBrId ='$BrId' and EntryStat='1' limit 1","EmId");

                    $GetIntake = get_val("SELECT PrefAdmIntake FROM `AdmModePref` where PrefSnNo='$sel_session' and PrefAdmMode='$AdmModeType' and PrefAdmModeId='$AdmModeId' and PrefAdmCoId='$CfCoId' and PrefAdmBrId='$BrId' and PrefAdmCgId='$sel_college' and PrefAdmStat='1' and EntryStat='E' limit 1","PrefAdmIntake");
                   
                    $AllotMstCondi = "SELECT StuId from TempAllotMaster where CgId='$sel_college' and CoId='$CfCoId' and BrId='$BrId' ";

                    $InHouseCondi = "SELECT StuId from TabStuReservation where StuInHouse='1' and StuStat='1'";

                    unset($ArrOfPaidStud);
                    $PaidPaymentSql = "SELECT StuId from PaymentResponse join StuAdmPaymentDetails on StuId=StuAdmPayStuId and PaymentId=StuAdmPayResId where SnNo='$sel_session' and Module='AF' and EmId='$EmId' and PaymentStat='1' and StuAdmPaySnNo='$sel_session' and StuAdmPayModule='AF' and StuAdmPayCoId='$CfCoId' and StuAdmPayEmId='$EmId' and StuAdmPayCgId='$sel_college' and StuAdmPaidStat='1' and StuAdmPayStat='1'";
                    $PaidPaymentRes = fexecute($PaidPaymentSql);
                    while($PaidPaymentRow = farray_fetch($PaidPaymentRes))
                    {
                        $ArrOfPaidStud[]=$PaidPaymentRow['StuId'];
                    }
                    $ImplodeArrOfPaidStud = "'".implode("','", $ArrOfPaidStud)."'";
                    $PaidPaymentCondi = $ImplodeArrOfPaidStud;
                    
                    $InHouseAdmittedStud = get_val("SELECT count(StudPreStudId) as  StuCnt FROM `PreAdmStudPref` WHERE `StudPrefSnNo`='$sel_session' and `StudPrefAdmMode`='$AdmModeType' and `StudPrefAdmModeId`='$AdmModeId' and `StudPrefCoId` = '$CfCoId' and `StudPrefBrId` = '$BrId' and `StudPrefCgId` = '$sel_college' and StudPrefStat='1' and EntryStat='E' and StudPreStudId NOT IN ($AllotMstCondi) and StudPreStudId IN ($InHouseCondi) and StudPreStudId IN ($PaidPaymentCondi)","StuCnt");
                ?>
                    <tr>
                        <td align="center"><?php echo ++$SrNo;?></td>
                        <td><?php echo $CollegeName;?></td>
                        <td><?php echo $CoName;?></td>
                        <td align="center"><?php echo $GetIntake;?></td>
                        <td align="center"><?php echo $InHouseAdmittedStud;?></td>
                        <?php foreach ($MeritListNo as $key => $ListNo)
                        {   
                            $GetMeritWiseAllotStud = get_val("SELECT count(*) as cnt from TempAllotMaster where MeritListNo='$ListNo' and CgId='$sel_college' and CoId='$CfCoId' and BrId='$BrId'","cnt");
                            $ArrOfMeritWiseAllotStud[] = $GetMeritWiseAllotStud;
        
                            if($ListNo=='3'){
                                // $MeritCondi=" and StuId not in ( SELECT StuId from TempAllotMaster where MeritListNo in ('2','1') and CgId='$sel_college' and CoId='$CfCoId' and BrId='$BrId')";
                                $MeritCondi='';
                            }
                            elseif($ListNo=='2'){
                                 $MeritCondi="and StuId not in ( SELECT StuId from TempAllotMaster where  MeritListNo in ('3') and CgId='$sel_college' and CoId='$CfCoId' and BrId='$BrId')";
                            }
                             elseif($ListNo=='1'){
                                 $MeritCondi=" and StuId not in ( SELECT StuId from TempAllotMaster where  MeritListNo in ('3','2') and CgId='$sel_college' and CoId='$CfCoId' and BrId='$BrId')";
                            }

                            $GetMeritWiseAdmitStud = get_val("SELECT count(StudPreStudId) as  StuCnt FROM `PreAdmStudPref` WHERE `StudPrefSnNo`='$sel_session' and `StudPrefAdmMode`='$AdmModeType' and `StudPrefAdmModeId`='$AdmModeId' and `StudPrefCoId` = '$CfCoId' and `StudPrefBrId` = '$BrId' and `StudPrefCgId` = '$sel_college' and StudPrefStat='1' and EntryStat='E' and StudPreStudId IN (SELECT StuId from TempAllotMaster where MeritListNo='$ListNo' $MeritCondi and CgId='$sel_college' and CoId='$CfCoId' and BrId='$BrId') and StudPreStudId IN ($PaidPaymentCondi)","StuCnt");
                            $ArrOfMeritWiseAdmitStud[] = $GetMeritWiseAdmitStud;
                            //print_r($ArrOfMeritWiseAdmitStud);
                            $ColgCoWiseMeritAdmitCount = array_sum($ArrOfMeritWiseAdmitStud);
                            $ColgCoWiseAdmitCount = $InHouseAdmittedStud+$ColgCoWiseMeritAdmitCount;
                            $GetMeritWiseVacantStud = $GetIntake-$ColgCoWiseAdmitCount;
                            $ArrOfMeritWiseVacantStud[] = $GetMeritWiseVacantStud;
                            ?>
                                <td align="center"><?php echo $GetMeritWiseAllotStud;?></td>
                                <td align="center"><?php echo $GetMeritWiseAdmitStud;?></td>
                                <td align="center"><?php echo $GetMeritWiseVacantStud;?></td>
                            <?php
                        }
                        ?>
                    </tr>
                <?php
                    $TotalIntake = $TotalIntake+$GetIntake;
                    $TotalInHouseAdmittedStud = $TotalInHouseAdmittedStud+$InHouseAdmittedStud;

                    $AllArrOfMeritWiseAllotStud[] = $ArrOfMeritWiseAllotStud;
                    $AllArrOfMeritWiseAdmitStud[] = $ArrOfMeritWiseAdmitStud;
                    $AllArrOfMeritWiseVacantStud[] = $ArrOfMeritWiseVacantStud;
                }
            }
            if ($CourseNumRow!=0) 
            {
            ?>
                <tr>
                    <td align="center" colspan="3">Total</td>
                    <td align="center"><?php echo $TotalIntake;?></td>
                    <td align="center"><?php echo $TotalInHouseAdmittedStud;?></td>
                    <?
                    foreach($MeritListNo as $key => $ListNo)
                    {
                        $VerticalSumOfMeritWiseAllotStud = array_sum(array_column($AllArrOfMeritWiseAllotStud,$key));
                        $VerticalSumOfMeritWiseAdmitStud = array_sum(array_column($AllArrOfMeritWiseAdmitStud,$key));
                        $VerticalSumOfMeritWiseVacantStud = array_sum(array_column($AllArrOfMeritWiseVacantStud,$key));
                        ?>
                            <td style="text-align:center;vertical-align: middle;">
                                <?echo $VerticalSumOfMeritWiseAllotStud;?>
                            </td>
                            <td style="text-align:center;vertical-align: middle;">
                                <?echo $VerticalSumOfMeritWiseAdmitStud;?>
                            </td>
                            <td style="text-align:center;vertical-align: middle;">
                                <?echo $VerticalSumOfMeritWiseVacantStud;?>
                            </td>
                        <?
                    }
                    ?>
                </tr>
            <?
            }
            ?>
	    	<?php if ($CourseNumRow==0){?>
        		<tr>
                    <td style="text-align:center;color:red" colspan="<?php echo $TdCnt;?>">No Records Found...!</td>
                </tr>
	        <?php } ?>
        </tbody>
    </table>
</body>
</html>
<?
if ($View=="PDF") 
{
	$html=ob_get_contents();
	ob_end_clean();
	$mpdf->WriteHTML($html); 
	$mpdf->Output();
}	
?>