<?
$SqlCent="select CgId,No_of_students,CenterId from CtAssign_student_th where SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EntryStat='1'";
$Res=fexecute($SqlCent);unset($ArrCenterId);unset($ArrNoOfStudent);
while ($Data=farray_fetch($Res)) 
{
	extract($Data);
	$ArrNoOfStudent[]=$No_of_students;
	$ArrCenterId[]=$CenterId;
	$ArrCgId[]=$CgId;
}
$GetSnSrNo=GetSnSrNo($sel_session);
$SubjectName="select EsId,EsName,EsCode from ". TABLE_EXAMSUB . " where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='0' and EsThPr='S' and CfIsExam='1' and EntryStat='1' and EsPSubId IN (select EsId from ExamSub where EsType='S' and EsEmId='$EmId' and EntryStat='1')";
$SqlExamSub1="select EsId, EsPSubId, EsType from ExamSub where EsEmId='$EmId' and CfIsExam='1' and EntryStat='1' and EsPSubId IN (select EsId from ExamSub where EsType='S' and EsEmId='$EmId' and EntryStat='1')";
$ResSubj=fexecute($SqlExamSub1);unset($ArrEsName);unset($ArrEsCode);unset($EsPSubId);
while($SubData=farray_fetch($ResSubj))
{
	extract($SubData);
	$EsPSubName="";
    if($EsType=='S' and $EsPSubId==0)
    {
        $EsPSubId=$EsId;
    }
    elseif($EsType!='S')
    {
        //$EsPSubName=get_val("select EsName from ExamSub where EsId='$EsPSubId' limit 1","EsName");
        //$EsPSubName=$EsPSubName." - ";
    }
	$ArrEsId[]=$EsId;
	$ArrChildEsId[]=$ChildEsId=GetChildEsId($EsId);
    $CaptionArray=GetHeaderName($ChildEsId,'0','1');
    $ArrEsName[]=$EsPSubName."".implode(" - ",$CaptionArray);
	$ArrPSubEsId[]=$EsPSubId;
}

$SqlCtExmTimeMaster="select ExmDate,ExmFrmTime,ExmToTime from CtExmTimeMaster where ExmId='$ExmId' and EmId='$EmId' and SnNo='$m_sel_session' order by EsId ASC "; // and EsId in ( '" . implode($Extra1, "', '") . "' )
$ResCtExmTimeMaster=fexecute($SqlCtExmTimeMaster);unset($ArrExmDate);unset($ArrExmFrmTime);unset($ArrExmToTime);
while($DateTimeData=farray_fetch($ResCtExmTimeMaster))
{
	extract($DateTimeData);

	$ArrExmDate[]=$ExmDate;
	$ArrExmFrmTime[]=$ExmFrmTime;
	$ArrExmToTime[]=$ExmToTime;
}
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$EmName=GetEmName($EmId);
?>
<div class="container-fluid abc">
	<div class="col-md-12">
		<div class="row">			
			<table  id="myTable" class="table table-hover" style="margin-bottom:0px;width: 100%;">
				<header>
					<b><? echo $EmName."  ".$ExmName." <br>"." (DAILY - PASTING) SUBJECTWISE VENUEWISE FOR ".$CoName; ?></b>
				</header><br>

				<thead>
				<?
					$count=0;
					foreach ($ArrCenterId as $key => $value) 
					{
						$CenterName=get_val("select concat(CgCode,' ',CgName) as CollegeName from Colleges where CgId='$value' limit 1","CollegeName");
				?>
				<tr>
					<th colspan="2"> From &nbsp;&nbsp;&nbsp;&nbsp; To </th>
					
					<th colspan=""> Total Count </th>
					<!-- <th style="text-align: left;" colspan="2">Venue</th> -->
					<th></th>
				</tr>
				</thead>
					
				<tr>
					<td><b>Center  : </b><? echo $CenterName; ?></td>
				</tr>
				<tbody>
					<?
					
						$count++;
						$ExamSub="select RgNo from CtAdmsnForm where EmId='$EmId' and CgId='$ArrCgId[$key]' and PassFailStat='0' and SnSrNo<='$GetSnSrNo'";
						$ResExamSub=fexecute($ExamSub);unset($ArrId);
						while ($DataExamSub=farray_fetch($ResExamSub)) 
						{
							$ArrId[]=$DataExamSub['RgNo'];
						}
						$tot=$ArrNoOfStudent[$key];
					?>
					
					<?
						foreach ($ArrPSubEsId as $Eskey => $SingleEsId) 
						{
							$EfRgIdUp="select EfRollNo from  ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfRgId in ( '" . implode($ArrId, "', '") . "' ) and EfCent='$value' and EfAprEsId like '%|$SingleEsId|%' and EfPayStat='E' order by EfRollNo ASC";//and EfAprEsId like '%|$sel_subject|%' and EfPayStat='E'	
						
							$ResUp=fexecute($EfRgIdUp);unset($ArrEfRollNo);
							$TotalCount=fnum_rows($ResUp);
							while($DataRoll=farray_fetch($ResUp))
							{
								extract($DataRoll);
								$ArrEfRollNo[]=$EfRollNo;
							}
						$GetSubCode=get_val("select EsCode from ExamSub where EsId='$SingleEsId'  limit 1","EsCode");
					?>
					<tr>
						<td>Subject : &nbsp;&nbsp;&nbsp;&nbsp;<? echo $ArrEsName[$Eskey]; ?></td>
						<td colspan="2">PAPER_CODE : &nbsp;&nbsp;&nbsp;&nbsp;<? echo $GetSubCode; ?> </td>
					</tr>
					<? 
						
					?>
					<tr>
						<td>Date : <?
							if ($ArrExmDate[$Eskey]!='') 
							{
								echo date("d/m/Y", strtotime($ArrExmDate[$Eskey]));
							}else{echo "";}
							 ?></td>
						<td colspan="2">Time : <?
							if ($ArrExmFrmTime[$Eskey]!='' and $ArrExmToTime[$Eskey]!='') 
							{
							 	echo $ArrExmFrmTime[$Eskey]." To ".$ArrExmToTime[$Eskey];
							}else{echo "";}
							?>	
						</td>
					</tr>
					<tr>
						<td><? echo $ArrEfRollNo[0]."- &nbsp;&nbsp;&nbsp;&nbsp;".end($ArrEfRollNo); ?> </td>
						<td></td>
						<td align="left"><? echo $TotalCount; ?> </td>
					</tr>	
				<?	}
				}if($count==0){?>
					<tr>
						<td colspan="3" style="color: red;text-align: center;"><p>No Record Found..!</p></td>
					</tr>
					<? }?>		
				</tbody>
			</table>
		</div>
	</div>
</div>

