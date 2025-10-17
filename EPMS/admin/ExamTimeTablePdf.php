<?
ob_start();
require_once("../shared/shared_files.php");
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,45,15,5,6);
$mpdf->SetDisplayMode('fullpage');
?>
<style>
    table >tr >td
    {
        border:1px solid!important;
        width: 100%
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
       
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
      
    }
</style>
<?
	$SessionName=get_val("SELECT concat(SnYear) as SnName FROM `Sessions` where SnNo='$sel_session' limit 1","SnName");	
	$FcDesc=get_val("SELECT FcDesc FROM Faculty where CfFacId='$sel_faculty' and EntryStat='1' limit 1","FcDesc");	
	$CoName=get_val("SELECT CoName FROM Courses where CfCoId='$sel_course' and EntryStat='1' limit 1","CoName");
	$ExmFullName=get_val("select ExmFullName from CtDefExam where SnNo='$sel_session' and ExmStat='1' and ExmId='$ExmId' limit 1","ExmFullName");	
	if($_SESSION['co_lvl']!='')
	{
		$CondCoLvl=" and CfLevelId  in ( '" . implode($co_lvl, "', '") . "' )";
	}
	unset($ArrCfCoId);
	unset($ArrExamId);
	unset($ArrCoName);
	unset($ArrExamName);
	if(!empty($sel_faculty) and empty($sel_course) and empty($sel_branch) and empty($EmId))
	{
		$SqlCourses="select CfCoId,CoName from Courses where CfFcId='$sel_faculty' $CondCoLvl and IsExamDept='1' and EntryStat='1' and CoStat='1' ORDER BY CoName REGEXP '^[A-Za-z]+$' ,CAST(CoName as SIGNED INTEGER) ,CAST(REPLACE(CoName,'-','')AS SIGNED INTEGER) ,CoName";
		$ResSqlCourses=fexecute($SqlCourses);
    	while($DataCourses=farray_fetch($ResSqlCourses))
    	{
    		extract($DataCourses);
    		$ArrCfCoId[]=$CfCoId;
    		$ArrCoName[]=$CoName;
    		$sqlExams="select EmId,EmName,CfBrId from Exams where CfCoId='$CfCoId' and EntryStat='1'";
    		$RessqlExams=fexecute($sqlExams);
    		unset($ArrEmId);
    		unset($ArrEmName);
	    	while($DataExams=farray_fetch($RessqlExams))
	    	{
	    		$ArrEmId[]=$DataExams['EmId'];
	    		$ArrEmName[]=$DataExams['EmName'];
	    	}
	    	$ArrExamId[]=$ArrEmId;
	    	$ArrExamName[]=$ArrEmName;
    	}
	}
	elseif(!empty($sel_faculty) and !empty($sel_course) and empty($EmId))
	{
		$CoName=get_val("SELECT CoName FROM `Courses` where CfCoId='$sel_course' and EntryStat='1' limit 1","CoName");
		$ArrCoName[]=$CoName;
		$ArrCfCoId[]=$sel_course;

		if(empty($sel_branch) and empty($EmId))
		{
			$sqlExams="select EmId,EmName from Exams where CfCoId='$sel_course' and EntryStat='1'";
		}
		elseif(!empty($sel_branch) and empty($EmId))
		{
			$sqlExams="select EmId,EmName from Exams where CfCoId='$sel_course' and EntryStat='1' and CfBrId='$sel_branch' ";
		}
		$RessqlExams=fexecute($sqlExams);
		unset($ArrEmId);
		unset($ArrEmName);
    	while($DataExams=farray_fetch($RessqlExams))
    	{
    		$ArrEmId[]=$DataExams['EmId'];
    		$ArrEmName[]=$DataExams['EmName'];
    	}
    	$ArrExamId[]=$ArrEmId;
    	$ArrExamName[]=$ArrEmName;
	}
	else
	{
		$CoName=get_val("SELECT CoName FROM `Courses` where CfCoId='$sel_course' and EntryStat='1' limit 1","CoName");
		$EmName[]=get_val("SELECT EmName FROM `Exams` where CfCoId='$sel_course' and EntryStat='1' and EmId='$EmId' limit 1","EmName");
		$ArrCoName[]=$CoName;
		$ArrCfCoId[]=$sel_course;
		$ArrEmId[]=$EmId;
		$ArrExamId[]=$ArrEmId;
		$ArrExamName[]=$EmName;
		
	}
//$header=file_get_contents("../shared/pdf_header.php");

	$header=$header.'
	<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" />
            </td>
            <td align="center" colspan="3">
				<h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2>
				  <font>'.UNIVERSITY_ADDRESS.'</font>
			</td>
        </tr>
    </tbody>
	</table>
	
';

	date_default_timezone_set("Asia/Kolkata"); 
	$date=date("d-m-y h:i:s A");
	$footer = '<table width="100%"  style="border:0px !important;">
        <tr>
            <td width="33%" style="border:0px !important;"></td>
            <td width="33%" style="text-align: center; border:0px !important;">Page {PAGENO}/{nbpg}</td>
            <td width="33%" style="text-align: right; border:0px !important;">Print Date:'.$date.'</td>
        </tr>
    </table>';
   $mpdf->SetHTMLHeader($header);
	$mpdf->SetHTMLHeader($header);
	$mpdf->SetHTMLFooter($footer);
/* 
	<table width="100%"  style="border:1px !important;" cellpadding=3 cellspacing=3>

	<tr>
		<td style="text-align:center;font-weight:bold;font-size:20px !important;" colspan="2"> Exam Time Table</td>
	</tr>
	
	<tr>
		<td style="border:1px !important;font-weight:bold" colspan="2"> Name Of Examination : &nbsp;'. $SessionName. ' ' .$ExmFullName .'</td>
	</tr>
</table> */
$PageBrk=0;
	foreach ($ArrCoName as $key => $CouName) 
	{ 

		if(!empty($ArrExamId[$key]))
		{
			foreach ($ArrExamId[$key] as $key1 => $EmId) 
			{
			    $count=0;
			    $SqlCtExmTimeMaster="select ExmDate, ExmFrmTime, ExmToTime,EsId,ChildEsId from CtExmTimeMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EntryFlag='E' and EsId in (select EsPSubId from ExamSub where EsEmId='$EmId' and CfIsExam='1' and EntryStat='1' and EsPSubId IN (select EsId from ExamSub where EsType='S' and EsEmId='$EmId' and EntryStat='1')) order by EsSrNo asc ";
				$ResCtExmTimeMaster=fexecute($SqlCtExmTimeMaster);
				$CountCtExmTimeMaster=mysqli_num_rows($ResCtExmTimeMaster);
				if($CountCtExmTimeMaster != 0)
				{
					$PageBrk++;
					if($PageBrk!='1'){ ?><pagebreak></pagebreak><?}
					 $Brname=get_val("select branch_name from branch where CfCoId='$ArrCfCoId[$key]' limit 1","branch_name");
					?>
					<table width="100%"  border=1 style="border-collapse: collapse;">
						<thead>
							<tr>
								<th align="left">Academic Year : <?echo $SessionName;?></th>
								<th align="left">Name Of Examination : <?echo $ExmFullName;?></th>
							</tr>
							<tr>
								<th align="left">Faculty: <?echo $FcDesc;?></th>
								<th align="left">Course: <?echo $CouName;?></th>
							</tr>
							<tr>
							<th align="left">Branch: <?echo $Brname;?></th>
							<th align="left">Exam: <?echo $ArrExamName[$key][$key1];?></th>
							</tr>
						</thead>
					</table>
					<table width="100%" border=1 style=" border-collapse: collapse;margin-top: 25px;">
					<thead>
						<tr>
							<th style="text-align:center" width="5%">Sr No.</th>
							<th align="left">Subject Code</th>
							<th  align="left">Subject</th>
							<th style="text-align:center">Date</th>
							<th style="text-align:center">Day</th>
							<th style="text-align:center">Start Time</th>
							<th style="text-align:center">End Time</th>
							<th width='11%' style="vertical-align:middle;">Duration in Hrs</th>
						</tr>
					</thead>
					<tbody><?
					while($DataCtExmTimeMaster=farray_fetch($ResCtExmTimeMaster))
					{
						extract($DataCtExmTimeMaster);	        	
						$abc=GetHeaderName($ChildEsId,'0','1');
						$SubCode=get_val("SELECT EsCode FROM `ExamSub` where EsId='$EsId' limit 1","EsCode");
						unset($abc[1]);
						$arr2 = array_values($abc); 
						$EsPSubName=implode(" - ",$arr2);?>
						<tr>
							<td style="text-align:center; vertical-align:middle;"><?echo ++$count;?></td>
							<td style="vertical-align:middle;"><?echo $SubCode;?></td>
							<td style="vertical-align:middle;"><?echo $EsPSubName;?></td>
							<td style="text-align:center"><?echo date("d-m-Y", strtotime($ExmDate));?></td>
							<td style="text-align:center"><?echo date("l",strtotime($ExmDate));?></td>
							<td style="text-align:center"> <?echo $ExmFrmTime; ?> </td>
							<td style="text-align:center">  <?echo $ExmToTime;?> </td>
							 <?	
								$diff = (strtotime($ExmToTime) - strtotime($ExmFrmTime));
								$total = $diff/60;
							?>
							<td style="vertical-align:middle;">  <? echo sprintf("%02dh %02dm", floor($total/60), $total%60);?> </td>
						</tr><?
					}?>
					<tr>
						<td colspan="4" style="border-bottom-style: none"> </td>
						<td colspan="3" align="center" style="font-size:15px;border-bottom-style: none">Approved / Not Approved To Publish</td>
					</tr>	
					<tr>
						<td colspan="4" style="border-top-style: none"> </td>
						<td colspan="3" align="center" style="height: 120px;vertical-align:bottom;font-size:15px;border-top-style: none;">
						<span style="height: 120px;vertical-align:bottom;font-size:15px;">Authorized Signature</span>
					</td>
					</tr>
				</tbody>
				</table><br><?

				}
				
		       
			}//exam for end 
		}
	}//Coarr end 

$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
error_reporting(E_ALL);
$mpdf->Output(); 
exit;