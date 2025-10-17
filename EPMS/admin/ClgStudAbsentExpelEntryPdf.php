<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,65,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$child_es_id=GetChildEsId($EndOfSeq);
$SnName=GetSnName($sel_session);
$CgName = GetMasterName('Colleges',$sel_college);
$Faculty=GetMasterName('Faculty',$sel_faculty);
$Course = GetMasterName('Courses',$sel_course);
$Branch = GetMasterName('branch',$sel_branch);
$Exam = GetMasterName('Exams',$EmId);
$Subject = GetMasterName('ExamSub',$sel_subject);
$Part = get_val("SELECT EsName from ". TABLE_EXAMSUB ." where EsEmId='$EmId' AND EsStrId='$sel_branch' AND EsType='E' AND EsParent='$sel_subject' AND EsId='$SelPart' AND EntryStat='1' limit 1", "EsName");
$Head = get_val("SELECT EsName from ". TABLE_EXAMSUB ." where EsEmId='$EmId' AND EsStrId='$sel_branch' AND EsType='H'  AND EsParent='$SelPart' AND EntryStat='1' AND EsId='$SelHead' limit 1", "EsName");
// $Paper = 

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>'.$CgName.'</h4></td>
        </tr>
        <tr>
            <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Faculty :</b> '.$Faculty.'</td>
            <td width="30%" style="padding-top:10px;padding-bottom:10px;"><b>Program :</b> '.$Course.'</td>
            <td width="30%" style="padding-top:10px;padding-bottom:10px;"><b>Branch - Pattern :</b> '.$Branch.'</td>
        </tr>
        <tr>
            <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Exam :</b> '.$Exam.'</td>
            <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Subject :</b> '.$Subject.'</td>
            <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Part :</b> '.$Part.'</td>
            <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Head :</b> '.$Head.'</td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td style="font-size:12px; border:0px !important; text-align:left;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
	    <td style="font-size:12px; border:0px !important; text-align:right;"><b>Print Date :</b> '.$TimeStamp.'</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style type="text/css">
    table thead th {
        font-size:12px;
        padding:5px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:3px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
    <table border="1" width="100%" style="border-collapse: collapse;">
       <thead repeat_header="1">
            <tr>
                <th >Sr No.</th>
                <th >PRN No.</th>
                <th >Seat No.</th>
                <th style="text-align: left;">Candidate Name</th>
                <th style="text-align: left;">Status</th>
            </tr>
        </thead>
      	<tbody>
      		<?

      		$CodeStatus = "SELECT CdDesc FROM codes WHERE CdType='Exm_Atnd' AND CdCode IN('P','A','U') ORDER BY CdId";
      		$ResCodeStatus=fexecute($CodeStatus);
			while($GetCodeStatus=farray_fetch($ResCodeStatus))
			{
				extract($GetCodeStatus);
				$ArrStatus[] = $CdDesc;
			}
			// start array index from 1
			$ArrStatus=array_combine(range(1, count($ArrStatus)), $ArrStatus);

            print_r($ArrStatus);

      		$SqlStudentData="SELECT a.EfRgId, a.EfRollNo from ExamForms as a inner join CtStuWrkFlwElgMaster as b on a.EfRgId=b.RgNo and a.EfEmId=b.EmId and a.ExmId=b.ExmId where b.ElgStat=1 and a.EfEmId='$EmId' and a.ExmId='$ExmId' and a.EfCgId='$sel_college' and b.EmId='$EmId' and b.WrkFlwId='5' and b.ExmId='$ExmId' and b.Extra1 like '%|$sel_subject|%'";

      		$ResStudentData=fexecute($SqlStudentData);
			while($GetStudentData=farray_fetch($ResStudentData))
			{
			    extract($GetStudentData);
			    $Queryicrregnforms="SELECT concat(Name,' ',Father,' ',CfLastName) as FullName, CfIsProv from icrregnforms where RgNo='$EfRgId' and CfCoId='$sel_course' limit 1";
			    $ResQueryicrregnforms=fexecute($Queryicrregnforms);
			    $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
			    $StudName=$DataQueryicrregnforms['FullName'];
			    $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
			    $PROV_PRN_IDENTIFIER='';
			    
			    if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
			    {
			        $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
			    }
			    ?>
			    <tr>
			        <td style="text-align:center"><?php echo ++$Count;?></td>
			        <td style="text-align:center"><?php echo $PROV_PRN_IDENTIFIER.$EfRgId; ?></td>
			        <td style="text-align:center"><?php echo $EfRollNo; ?></td>
			        <td style="text-align:left"><?php echo $StudName; ?></td>
			        <td style="text-align:left;">
				        <?php 
					        $Status = get_val("SELECT status FROM stu_exam_attendance where exm_id='$ExmId' and em_id='$EmId' and is_active='1' and rg_no='$EfRgId' and child_es_id='$child_es_id'","status"); 
					        echo $ArrStatus[$Status];
				        ?>
			        </td>
			    </tr>
			    <?php
			}
      		if($Count==0){?>
      			<tr>
	                <td style="text-align:center;color:red" colspan="5">No Records Found...!</td>
	           </tr>
	        <? } ?>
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