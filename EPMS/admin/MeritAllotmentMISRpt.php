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
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$EmName=GetEmName($EmId);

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
	        		<h3>Merit Allotment MIS Report</h3>
	                <h4>College Name : '.$CollegeName.'</h4>
	                <h4>Session : '.$SnName.'<br>
	                Course : '.$CoName.'( '.$BrName.' )'.'</h4>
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
    header("Content-Disposition: attachment; filename=MeritAllotmentMIS_".$TimeStamp.".xls");  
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
	    <tr>
	        <td colspan="6"><h5><b>Course : </b><? echo $CoName.'( '.$BrName.' )';?></h5></td>
	    </tr>
	</table>
<?php }?>
	<table class="table table-border" border="1" width="100%" style="border-collapse: collapse;">
    	<thead>
	        <tr>
	        	<th style="text-align: center">SrNo.</th>
	        	<th style="text-align: center">Merit List No</th>
	        	<th style="text-align: center">Alloted Category</th>
	        	<th style="text-align: center">Allotment</th>
	        	<th style="text-align: center">Paid</th>
	        	<th style="text-align: center">Vacant</th>
	        </tr>
    	</thead>
        <tbody>
        <?php
    	$GetEmId = get_val("SELECT EmId From Exams where CfCoId='$sel_course' and CfBrId ='$sel_branch' and EntryStat='1' limit 1","EmId");
    	if ($MeritListNo!="") 
    	{
    		$MeritListCondi = " and MeritListNo='$MeritListNo'";
    	}
    	$MeritAllomentSql = "SELECT distinct(AllotmentCategory) as  AllotmentCategory from TempAllotMaster where CoId='$sel_course' and BrId='$sel_branch' and CgId='$sel_college' $MeritListCondi";
    	$ResMeritAlloment=fexecute($MeritAllomentSql);
    	$StuCount=mysqli_num_rows($ResMeritAlloment);
    	if ($StuCount>0) 
        {
        	while($GetResMeritAlloment = farray_fetch($ResMeritAlloment))
            {
            	extract($GetResMeritAlloment);
            	$GetCateWiseCount = get_val("SELECT count(*) as Cnt from TempAllotMaster where CoId='$sel_course' and BrId='$sel_branch' and CgId='$sel_college' and AllotmentCategory='$AllotmentCategory' $MeritListCondi","Cnt");

                if ($MeritListNo=="1") 
                {
                    $OtherMeritListCondi = " and TempAllot.StuId not in ( SELECT StuId from TempAllotMaster where  MeritListNo in ('3','2') and CgId='$sel_college' and CoId='$sel_course' and BrId='$sel_branch')";
                }
                elseif ($MeritListNo=="2") 
                {
                    $OtherMeritListCondi = " and TempAllot.StuId not in ( SELECT StuId from TempAllotMaster where  MeritListNo in ('3') and CgId='$sel_college' and CoId='$sel_course' and BrId='$sel_branch')";
                }
                elseif ($MeritListNo=="3") 
                {
                    $OtherMeritListCondi = "";
                }


                $GetCateWisePaidCount = get_val("SELECT count(*) as PaidCnt from TempAllotMaster as TempAllot join PaymentResponse as PayRes ON TempAllot.StuId=PayRes.StuId  join StuAdmPaymentDetails as PayDet ON TempAllot.StuId=PayDet.StuAdmPayStuId and TempAllot.CoId=PayDet.StuAdmPayCoId and TempAllot.CgId=PayDet.StuAdmPayCgId and PayRes.PaymentId=PayDet.StuAdmPayResId where CoId='$sel_course' and BrId='$sel_branch' and CgId='$sel_college'  and Module='AF' and PaymentStat='1' and StuAdmPayModule='AF' and StuAdmPaySnNo='$sel_session' and StuAdmPayCoId='$sel_course' and StuAdmPayEmId='$GetEmId' and StuAdmPayCgId='$sel_college' and StuAdmPaidStat='1' and StuAdmPayStat='1' $MeritListCondi $OtherMeritListCondi and AllotmentCategory='$AllotmentCategory' ","PaidCnt");
            
            	/*$GetCateWisePaidCount = get_val("SELECT count(*) as PaidCnt from TempAllotMaster as TempAllot join PaymentResponse as PayRes ON TempAllot.StuId=PayRes.StuId  join StuAdmPaymentDetails as PayDet ON TempAllot.StuId=PayDet.StuAdmPayStuId where CoId='$sel_course' and BrId='$sel_branch' and CgId='$sel_college'  and AllotmentCategory='$AllotmentCategory' and Module='AF' and PaymentStat='1' and StuAdmPayModule='AF' and StuAdmPaySnNo='$sel_session' and StuAdmPayCoId='$sel_course' and StuAdmPayEmId='$GetEmId' and StuAdmPayCgId='$sel_college' and StuAdmPaidStat='1' and StuAdmPayStat='1' $MeritListCondi","PaidCnt");*/
            	$VacantCount = $GetCateWiseCount-$GetCateWisePaidCount;
        	?>
        		<tr>
        			<td align="center"><?php echo ++$RowCnt;?></td>
        			<td align="center">
        				<?php 
        				if ($MeritListNo!="") 
        				{
        					echo $MeritListNo;
        				}
        				else
        				{
        					echo"-";
        				}
        				?>	
        			</td>
        			<td align="center"><?php echo $AllotmentCategory?></td>
        			<td align="center"><?php echo $GetCateWiseCount;?></td>
        			<td align="center"><?php echo $GetCateWisePaidCount;?></td>
        			<td align="center"><?php echo $VacantCount;?></td>
        		</tr>
        	<?php
        		$TotalCateWiseCount = $TotalCateWiseCount + $GetCateWiseCount;
        		$TotalCateWisePaidCount = $TotalCateWisePaidCount + $GetCateWisePaidCount;
        		$TotalVacantCount = $TotalVacantCount + $VacantCount;
        	}
        	?>
        	<tr>
        		<td colspan="3" align="left"><b>Total</b></td>
        		<td align="center"><b><?php echo $TotalCateWiseCount;?></b></td>
        		<td align="center"><b><?php echo $TotalCateWisePaidCount;?></b></td>
        		<td align="center"><b><?php echo $TotalVacantCount;?></b></td>
        	</tr>
        	<?php
        }
        if ($StuCount==0) 
            {
        	?> <tr>
                    <td style="text-align:center;color:red" colspan="14">No Records Found...!</td>
                </tr>
        	<?
            }
        ?>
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