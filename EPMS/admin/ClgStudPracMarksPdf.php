<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,60,25,15,10);
$mpdf->SetDisplayMode('fullpage');
//$mpdf->setFooter("||Print Date: $TimeStamp");
// for showing external practical marks entry in convener login
$TId=$_SESSION['TId'];
if ($TId!='') 
{
    $CentId=get_val("select CntId from CtAssignRole where TeId='$TId' and Centre_type='PR' and AcptStat='Y' and Batch='1' order by id DESC limit 1","CntId");
}
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$ShId=GetShId($sel_session,$ExmId,$EmId);
$Batch_date=date("d-M-Y");
if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}

if ($CentId!="")  // for muhs
{
   $CgId=$CentId;
   $RoleId=get_val("select RoleId from CtAssignRole where TeId='$TId' and Centre_type='PR' and AcptStat='Y' and Batch='1' and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and EmId='$EmId' and EsId='$sel_subject' limit 1","RoleId");
}
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
$SubjectName="";
if($sel_subject!="")
{
    $EsName=get_val("select EsName from ExamSub where EsId='$sel_subject' limit 1","EsName");
    $SubjectName=$EsName;
}
$Batch_Name=implode(" ", $PrintBatch);

$SqlPracHeadDetails="select EsMaxMarks, EsPassMarks,EsName from ExamSub where EsId='$SelHead' and EntryStat='1'";
$ResPracHead=fexecute($SqlPracHeadDetails);
$PracHeadData=farray_fetch($ResPracHead);
$MaxMarksHead=$PracHeadData['EsMaxMarks'];
$MinMarksHead=$PracHeadData['EsPassMarks'];
$HeadName=$PracHeadData['EsName'];

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>MARKLIST FOR PRACTICAL</h4></td>
</tr>
<tr>
    <td width="20%" ><b>Academic Year: </b>'.$SnName.'</td>
    <td width="30%" ><b>Name Of Examination: </b>'.$ExmName.'</td>
    <td width="40%" ><b>Course: </b>'.$CoName.'</td>
    <td width="10%" ><b>Branch: </b>'.$BrName.'</td>
</tr>

<tr>
    <td colspan="2" ><b>Exam : </b>'.$EmName.'</td>
    <td colspan="2" ><b>Subject Name : </b>'.$SubjectName.'</td>
</tr>
<tr>
	<td colspan="2">Center:<h5>'.$CgName.'</h5></td>
	<td colspan="2">Marks: ('.$HeadName.' : Min : '.$MinMarksHead.' , Max :'.$MaxMarksHead.')</td>
</tr>
<tr>
	<td colspan="2" style="vertical-alligen:top;height:20px;line-height:10px;">Date:<h5>'.$Batch_date.'</h5></td>
	<td colspan="2">Batch: '.$Batch_Name.' </td>
</tr>
</tbody>
</table><br><br><br><br><br><br>
';
$mpdf->SetHTMLHeader($header);
$sqlTeacherSql="select FullName,MiddleName,LastName from  TeacherProfile where TId='$TId'";
$ResTeach=fexecute($sqlTeacherSql);
$FetchTeacherData=farray_fetch($ResTeach);
extract($FetchTeacherData);
$TeacherName=$FullName." ".$MiddleName." ".$LastName;
?>
<style type="text/css">
	#tdh {height: 20px;}
</style>

<?
$footer='
<table width="100%" style="border:0px !important;">
    <tr>
		<td>
			<td width="33.33%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
			<td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}
		</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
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
<?

$BatchCondition="";
$CenterCondition="and a.CgId='$CgId'";
if ($TId!='' and $RoleId=='R10' or $RoleId=='R77') // changes done by swapnil 26/06/24
{
    $SqlBatchMaster="SELECT Batch FROM `CtScheduleBatch` WHERE SnNo='$sel_session' and FcId='$sel_faculty' and CoId='$sel_course' and EmId='$EmId'  and EsId='$sel_subject' and CentreId='$CgId' and TId='$TId' and ExmId='$ExmId' and EntryStat='1' and Date='$CurrentDate' "; 
   // for assigned batch for that teacher
    $ResBatchMaster=fexecute($SqlBatchMaster);unset($ArrBatch);
    while($DataBatchMaster=farray_fetch($ResBatchMaster))
    {
        extract($DataBatchMaster);
        $ArrBatch[]=$Batch;
    }
    $Batch_name='';
}
else
{
	$SqlBatchMaster="select Batch_name from BatchMaster where From_date='$CurrentDate' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Centre_id='$CgId' and EntryStat='1'";
    $ResBatchMaster=fexecute($SqlBatchMaster);
    while($DataBatchMaster=farray_fetch($ResBatchMaster))
    {
        extract($DataBatchMaster);
        $ArrBatch[]=$Batch_name;
    }
	if (empty($ArrBatch)) // 07/10/24 added below code for cross center student practical marks entry yogeeraj borge
	{
		$get_cgid_sql="select CenterId from CtAssign_student_pr where SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CgId='$CgId'";
		$res_get_cg_id = fexecute($get_cgid_sql);unset($array_of_get_cent_id);
		while($data_get_cg_id=farray_fetch($res_get_cg_id))
		{
			$array_of_get_cent_id[]=$data_get_cg_id['CenterId']; 
		}
		$SqlBatchMaster="select Batch_name from BatchMaster where From_date='$CurrentDate' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Centre_id in ( '" . implode($array_of_get_cent_id, "', '") . "' ) and EntryStat='1'";
		$ResBatchMaster=fexecute($SqlBatchMaster);unset($ArrBatch);
		while($DataBatchMaster=farray_fetch($ResBatchMaster))
		{
			extract($DataBatchMaster);
			$ArrBatch[]=$Batch_name;
		}
		$cent_condition = "and CentreId in ( '" . implode($array_of_get_cent_id, "', '") . "' )";
	}
	else{
		$cent_condition = "and CentreId='$CgId'";
	}
}
if (!empty($ArrBatch)) 
{
    $SqlCtAssignBatch="select Studid from CtAssignBatch where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' $cent_condition and Batch in ( '" . implode($ArrBatch, "', '") . "' )";
    $ResCtAssignBatch=fexecute($SqlCtAssignBatch);
}
unset($ArrBatchRgNo);
while($DataCtAssignBatch=farray_fetch($ResCtAssignBatch))
{
    extract($DataCtAssignBatch);
    $ArrBatchRgNo[]=$Studid;
}

$BatchCondition=" and b.RgNo in ( '" . implode($ArrBatchRgNo, "', '") . "' ) and b.CgId = '$CgId'";
$CenterCondition="";

if ($CentId!="") // for muhs
{
    $ClbCentId=get_val("select ClbCentId from PracticalTimeTable where CgId='$CgId' and EntryStat='1' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and EmId='$EmId' and SubId='$sel_subject' limit 1","ClbCentId");
    $ClubCenter=array_filter(explode("|", $ClbCentId));
    array_unshift($ClubCenter,$CgId);
    $CenterCondition="and b.CgId in ( '" . implode($ClubCenter, "', '") . "' )";
}

$SqlStudent="select a.EfRollNo, a.EfRgId from ExamForms as a inner join CtStuWrkFlwElgMaster as b on a.EfRgId=b.RgNo and a.EfEmId=b.EmId and a.ExmId=b.ExmId where b.ElgStat=1 and b.ExmId='$ExmId' and a.EfEmId='$EmId' and b.EmId='$EmId' and a.EfAprEsId like '%|$sel_subject|%' and b.AfId!=0 and b.Extra1 like '%|$sel_subject|%' and b.WrkFlwId='5' $BatchCondition $CenterCondition order by a.EfRollNo ASC";
$ResStudent=fexecute($SqlStudent);
while($GetStudent=farray_fetch($ResStudent))
{
	extract($GetStudent);
	$ArrOfRgNo[]=$EfRgId;
	$ArrOfRollNo[]=$EfRollNo;
}
$post_sub_seq = "|".$sel_subject."|".$SelPart."|".$SelHead."|";
$EndOfSeqChildEsId=GetChildEsId($EndOfSeq);
$ArrOfEndOfSeqChildEsId=explode('|',$EndOfSeqChildEsId);
$EsIdOfOralOrPract=$ArrOfEndOfSeqChildEsId[3];
// added below code for endof subject at head level  - 16-07-2024  Yogeeraj
$SqlChildEsId="select EsType as HeadTypeH,CfEndOfSub as EndofSubH from ExamSub where EsEmId='$EmId' and EsId='$EsIdOfOralOrPract' and EntryStat='1'";
$ResSqlChildEsId=fexecute($SqlChildEsId);
while($GetChildEsIdH=farray_fetch($ResSqlChildEsId))
{
	extract($GetChildEsIdH);
}
if ($HeadTypeH=='H' and $EndofSubH=='Y') {
	$SqlChild1="select EsId as SubIdChild1, EsName as SubNameChild1, CfEndOfSub as EndOfSeqChild1, EsMaxMarks as EsMaxMarksChild1, EsPassMarks as EsPassMarksChild1 from ExamSub where EsEmId='$EmId' and EsPSubId='$sel_subject' and EntryStat='1'";
}else{
	//code to get all the childs of oral or pactical where marks entry is done
	$SqlChild1="select EsId as SubIdChild1, EsName as SubNameChild1, CfEndOfSub as EndOfSeqChild1, EsMaxMarks as EsMaxMarksChild1, EsPassMarks as EsPassMarksChild1 from ExamSub where EsEmId='$EmId' and EsPSubId='$sel_subject' and EsParent='$EsIdOfOralOrPract' and EntryStat='1'";
}
$ResChild1=fexecute($SqlChild1);
while($GetChild1=farray_fetch($ResChild1))
{
	extract($GetChild1);
	unset($ArrOfSectionName);unset($ArrOfSectionId);unset($ArrOfEsSectionMaxMarks);unset($ArrOfEsSectionPassMarks);unset($ArrOfEsSectionChildEsId);
	if($EndOfSeqChild1=='Y')
	{
		$ArrOfSectionName[]=$SubNameChild1;
		$ArrOfSectionId[]=$SubIdChild1;
		$ArrOfEsSectionMaxMarks[]=$EsMaxMarksChild1;
		$ArrOfEsSectionPassMarks[]=$EsPassMarksChild1;
		$ArrOfEsSectionChildEsId[]=GetChildEsId($SubIdChild1);
		
		// if ($post_sub_seq == GetChildEsId($SubIdChild1)) {
		// 	$ArrOfEsSectionChildEsIdfortest[]=GetChildEsId($SubIdChild1);

		// }
	}
	else
	{
		$SqlChild2="select EsId as SubIdChild2, EsName as SubNameChild2, CfEndOfSub as EndOfSeqChild2, EsMaxMarks as EsMaxMarksChild2, EsPassMarks as EsPassMarksChild2 from ExamSub where EsEmId='$EmId' and EsPSubId='$sel_subject' and EsParent='$SubIdChild1' and EntryStat='1'";
		$ResChild2=fexecute($SqlChild2);
		while($GetChild2=farray_fetch($ResChild2))
		{
			extract($GetChild2);
			if($EndOfSeqChild2=='Y')
			{
				$ArrOfSectionName[]=$SubNameChild2;
				$ArrOfSectionId[]=$SubIdChild2;
				$ArrOfEsSectionMaxMarks[]=$EsMaxMarksChild2;
				$ArrOfEsSectionPassMarks[]=$EsPassMarksChild2;
				$ArrOfEsSectionChildEsId[]=GetChildEsId($SubIdChild2);
			}
			else
			{
				$SqlChild3="select EsId as SubIdChild3, EsName as SubNameChild3, CfEndOfSub as EndOfSeqChild3, EsMaxMarks as EsMaxMarksChild3, EsPassMarks as EsPassMarksChild3 from ExamSub where EsEmId='$EmId' and EsPSubId='$sel_subject' and EsParent='$SubIdChild2' and EntryStat='1'";
				$ResChild3=fexecute($SqlChild3);
				while($GetChild3=farray_fetch($ResChild3))
				{
					extract($GetChild3);
					if($EndOfSeqChild3=='Y')
					{
						$ArrOfSectionName[]=$SubNameChild3;
						$ArrOfSectionId[]=$SubIdChild3;
						$ArrOfEsSectionMaxMarks[]=$EsMaxMarksChild3;
						$ArrOfEsSectionPassMarks[]=$EsPassMarksChild3;
						$ArrOfEsSectionChildEsId[]=GetChildEsId($SubIdChild3);
					}
				}
			}
		}
	}
}

$SqlFetchMarks="select ObtMarks, Grace, SGrace, ChildEsId, RgNo from CtStuMarksMaster where ExmId='$ExmId' and EmId='$EmId' and ChildEsId IN ( '" . implode($ArrOfEsSectionChildEsId, "', '") . "' ) and RgNo IN ( '" . implode($ArrOfRgNo, "', '") . "' ) and EntryFlag='E' order by MarksId desc"; //, 
$ResFetchMarks=fexecute($SqlFetchMarks);
while($GetFetchMarks=farray_fetch($ResFetchMarks))
{
	extract($GetFetchMarks);
	$ArrOfChildEsId[]=$ChildEsId;
	$ArrOfGrace[]=$Grace;
	$ArrOfMarksRgNo[]=$RgNo;
	$ArrOfSetting[]=$RgNo."-".$ChildEsId;
	$ArrOfObtMarks[]=$ObtMarks;
}

if (PARAM_CONFIG_MODE=='BATU') { $SeatNoTitle = 'Unique no.'; }
else{ $SeatNoTitle = 'Roll no.'; }
?>
<br><br>
<table border="1" width="100%" style="border-collapse: collapse;">
	<thead>
	<tr>
			<th>Sr No.</th>
			<!-- <th>Rg No.</th> -->
			<th width="16%"><?php echo $SeatNoTitle; ?></th>
			<?
			foreach($ArrOfSectionId as $Index2 => $SingleSectionId)
			{
			?>
			<th style="text-align: center;"><? echo $ArrOfSectionName[$Index2]; ?></th>
			<?
			}
			?>
			<th><?echo $HeadName;?> (Total)</th>
	</tr>
	<tr>

    	<th colspan="2"  style="text-align: left;">Max Marks  ==></th>
    	<?
			foreach ($ArrOfEsSectionMaxMarks as $EsMaxkey => $SingleMaxMark) 
			{
				?><th><? echo $SingleMaxMark; ?></th><?
			}
    	?>
    	<th><?echo array_sum($ArrOfEsSectionMaxMarks); ?></th>
    </tr>
</thead>
<tbody>
<?
foreach($ArrOfRgNo as $Index1 => $SingleRgNo)
{
?>
		<tr>
			<td><? echo ++$AutoSrNo; ?></td>
			<!-- <td><? echo $SingleRgNo; ?></td> -->
			<td style="line-height:20px;"><? echo $ArrOfRollNo[$Index1]; ?></td>
			<?unset($ArrOfToTal);
			foreach($ArrOfSectionId as $Index3 => $SingleSectionId)
			{

				$CheckForChildEsId=$SingleRgNo."-".$ArrOfEsSectionChildEsId[$Index3];
				if(in_array($CheckForChildEsId,$ArrOfSetting))
				{
					$SettingIndex=array_search($CheckForChildEsId,$ArrOfSetting);
					$ShoMarks=$ArrOfObtMarks[$SettingIndex];
					if($ShoMarks=='-11' or $ShoMarks=='-11.11')
					{
						$ShoMarks='AB';
					}
					if($ShoMarks=='-12')
					{
						$ShoMarks='NA';
					}
					
				}
				else
				{
					$ShoMarks='No Entry';
				}
				$ArrOfToTal[]=$ShoMarks;
			?>
			<td style="text-align: center;"><? echo $ShoMarks; ?></td>
			<?
			}
			?>
		<td style="text-align: center;line-height:20px;"><? echo array_sum($ArrOfToTal); ?></td>
	</tr>
<?
}
?>
</tbody>
</table>
<P style="font-size: 13px;">Note : All Examiners should jointly conduct practical examination for each student.<br>
Verified above entries from Answerbooks and we hereby certify that the marks entered against each Seat Number are found correct.
</P>
<table border="1" width="100%" style="border-collapse: collapse;"> 
	<tr>
		<td style="font-size: 12px;line-height:40px;"  width="40%"><b>NAME OF EXAMINER</b> </td>
		<td style="font-size: 12px;" width="30%" ><b>COLLEGE</b></td>
		<td style="font-size: 12px;" width="30%"><b>SIGNATURE WITH DATE</b></td>
	</tr>
	<tr>
	
	<td style="font-size: 12px;"><? echo $TeacherName;?></td>	
	<td style="font-size: 12px;"><? //echo $CgName; ?></td>	
	<td style="font-size: 12px;line-height:40px;">(Convenor)</td>	
	</tr>
	<tr>
		
		<td id="tdh"></td>
		<td id="tdh"></td>
		<td id="tdh"><br><br><br><br></td>
	</tr>
	<tr>
		
		<td id="tdh"></td>
		<td id="tdh"></td>
		<td id="tdh"><br><br><br><br></td>
	</tr>
	<tr>
		
		<td id="tdh"></td>
		<td id="tdh"></td>
		<td id="tdh"><br><br><br><br></td>
	</tr>
	<tr>
		
		<td id="tdh"></td>
		<td id="tdh"></td>
		<td id="tdh"><br><br><br><br></td>
	</tr>
	<tr>
		
		<td id="tdh"></td>
		<td id="tdh"></td>
		<td id="tdh"><br><br><br><br></td>
	</tr>
	
</table>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>