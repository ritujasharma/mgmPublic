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
$SnName=GetSnName($sel_session);
$EntName=get_val("select EntName from `CtEntranceExm` where FacId='$sel_faculty'","EntName");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$colg_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1", "CgName");
$co_name=get_val("select CoName from Courses where CfCoId='$sel_course' limit 1", "CoName");
$District=get_val("select DsName from Districts where CfDsId='$District' limit 1", "DsName");
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="4"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>'.$colg_name.'</h4><br><h4>CET Attendance Sheet</h4></td>
        </tr>
        <tr>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Faculty :</b> '.$faculty_name.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Name Of Examination :</b> '.$EntName.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>District :</b> '.$District.'</td>
           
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
<!DOCTYPE html>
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
	            <td style="text-align:left"><b>Student Name</b></td>
	            <td style="text-align:center"><b>Seat No.</b></td>
	            <td style="text-align:center"><b>Gender</b></td>
	            <td style="text-align:center"><b>Category</b></td>
	            <td style="text-align:center"><b>Specially Abled</b></td>
	            <td style="text-align:center"><b>Date of Birth</b></td>
	            <td style="text-align:center"><b>Attendance</b></td>
	            <td style="text-align:center"><b>Remarks</b></td>
            </tr>
        </thead>
        <tbody>
        	<?
	        $SqlStudList="select a.StuCetId,a.StuId, a.StuRollNo, a.StuExmCent, a.StuUniqId,a.StuAttendStat,a.StuAttendRmk, b.StuFirstNameEng, b.StuMidNameEng, b.StuLastNameEng, b.StuGender, b.StuBirthDate from CtCetStuRequest as a inner join TabStuPersonal as b where b.StuSnNo='$sel_session' and a.EntId='$EntId' and a.StuId=b.StuId and a.StuExmCent='$sel_college' order by a.StuPrefLocation";
	    	 $ResStudList=fexecute($SqlStudList);
	    	 $Count=0;
	    	 while($GetStudList=farray_fetch($ResStudList))
	    	 {
	    	 	$GetMarks="NA";
	    	 	extract($GetStudList);

	    	 	$StudentName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
	    	 	$GetMarks=get_val("select StuMarks from CtCetStuMarksMaster where SnNo='$sel_session' and EntId='$EntId' and StuId='$StuId' and StuRollNo='$StuRollNo' order by MarksId desc limit 1","StuMarks");
	    	 	$StuCaste=get_val("select CatCode from CtCatMaster where CatId in (select StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId')","CatCode");
	    	 	$StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId in (select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId')","PhyHandName");
	                 if( $StuPhyHand==''){$StuPhyHand="NA";}
	            $GetStudAtt=get_val("select CdDesc from codes where CdId='$StuAttendStat' and CdType='Exm_Atnd'","CdDesc");

	            $ArrStuCetId[]=$StuCetId;
    	 		$ArrStuAttendStat[]=$StuAttendStat;
	            ?>
	            <tr>
	            	<td style="text-align:center"><? echo ++$Count; ?></td>
	            	<td style="text-align:left"><? echo $StudentName; ?></td>
	            	<td style="text-align:center"><? echo $StuRollNo; ?></td>
	            	<td style="text-align:center"><? echo $StuGender; ?></td>
	            	<td style="text-align:center"><? echo $AdmCate; ?></td>
	            	<td style="text-align:center"><? echo $StuPhyHand; ?></td>
	            	<td style="text-align:center"><? echo date("d-m-Y", strtotime($StuBirthDate)); ?></td>
	            	<td style="text-align:center"><? echo $GetStudAtt; ?></td>
	            	<td style="text-align:center"><? echo $StuAttendRmk; ?></td>
	            </tr>
	             <input type="hidden" name="ArrStuCetId[]" id="ArrStuCetId[]" value="<? echo $StuCetId; ?>">
	            <?
	        }
	        if($Count==0)
	        {
		      ?><tr>
		         <td style="text-align:center;color:red" colspan="11">No Records Found...!</td>
		       </tr><?
	        }        
	        ?>
        </tbody>
		</table>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML(($html)); 
$mpdf->Output();
?>