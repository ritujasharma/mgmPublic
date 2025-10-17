<?
ob_start();
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$UniqId=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
$TimeStamp=date('d-m-Y h:i:s A');

$sql = "select * from ".TABLE_ICRREGN." where uniq_id ='$UniqId' limit 1";
$res = fexecute($sql);
$row=farray_fetch($res);
extract($row);

$TcLcSql = "select * from ".TABLE_TCLCMASTER." where StuUniqId='$UniqId' and TcLcStat='1' limit 1";
$TcLcRes = fexecute($TcLcSql);
$TcLcRow=farray_fetch($TcLcRes);
extract($TcLcRow);

$CertiName = get_val("SELECT CdDesc FROM `codes` WHERE CdType='TcLc' and CdId='$TcLcId' limit 1","CdDesc");	
$SnName=get_val("select SnYear from `Sessions` where SnNo='$StuSnNo' limit 1","SnYear");;
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$StuFacId'","FcDesc");
$colg_name=get_val("select CgName from Colleges where CgId='$CgId' limit 1", "CgName");
$co_name=get_val("select CoName from Courses where CfCoId='$StuCoId' limit 1", "CoName");
$br_name=get_val("select branch_name from branch where CfBrId='$StuBrId' limit 1", "branch_name");

$StudentName = $Name." ".$Father." ".$CfLastName." ".$Mother;
$StuCaste=get_val("select CatCode from CtCatMaster where CatId='$Caste' limit 1","CatCode");
$StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId='$PhyHand' limit 1","PhyHandName");
if($StuPhyHand==''){$StuPhyHand="NA";}

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,60,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>'.$colg_name.'</h4><br><h4>'.$CertiName.'</h4></td>
        </tr>
        <tr>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Faculty :</b> '.$faculty_name.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Course :</b> '.$co_name.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Branch :</b> '.$br_name.'</td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);
$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
<tr>
	<td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
	<td width="33.33%" align="center" style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>
	<td width="33.33%" style="font-size:11px !important; border:0px !important;"></td>
</tr></table>';

$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style type="text/css">

    table thead td {
        font-size:12px;
        padding:10px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:10px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
    <table border="1" width="100%" style="border-collapse: collapse;">
      <!--  <thead repeat_header="1">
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
        </thead> -->
        <tbody>
        	<tr>
        		<td style="text-align:left"><b>Student Name</b></td>
        		<td><?echo $StudentName?></td>
        	</tr>
        	<tr>
	        	<td style="text-align:left"><b>Category</b></td>
	        	<td><?echo $StuCaste;?></td>
        	</tr>
        	<tr>
	        	<td style="text-align:left"><b>Birth Place</b></td>
	        	<td><?echo $BirthPlace;?></td>
        	</tr>
        	<tr>
	        	<td style="text-align:left"><b>Birth Date </b></td>
	        	<td>
				<?
					$BirthDate=date("d-m-Y", strtotime($BirthDate));
					echo $BirthDate;
				?>
				</td>
        	</tr>
        	<tr>
	        	<td style="text-align:left"><b>Admission Date</b></td>
				<td>
				<?
					$CfJoinDate=date("d-m-Y", strtotime($CfJoinDate));
					echo $CfJoinDate;
				?>
				</td>
        	</tr>
        	<tr>
	        	<td style="text-align:left"><b>Conduct</b></td>
	        	<td></td>
        	</tr>
        	<tr>
	        	<td style="text-align:left"><b>Leaving Date</b></td>
	        	<td></td>
        	</tr>
        	<tr>
	        	<td style="text-align:left"><b>Reason</b></td>
	        	<td><?echo $TcLcReason;?></td>
        	</tr>
        	<tr>
	        	<td style="text-align:left"><b>Remark</b></td>
	        	<td><?echo $TcLcRemark?></td>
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
