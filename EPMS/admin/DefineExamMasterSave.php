<style>
table thead tr {
    background-color:#d8d6d4;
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
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?
//session_start();
$ExmDefBy=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$ExmDefTime=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

$GetExamId=get_val("select ExmId from CtDefExam order by ExmSrNo desc limit 1","ExmId");
if($GetExamId=='')
{
	?><script type="text/javascript">$("#ExmId").prop("disabled",true);</script><?
}

if($_REQUEST['spcl_value']=='ShowDefExams')
{
	include("DefineExamMasterTbl.php");
	if($GetExamId=='')
	{
		$ValidArray=['ExmSeason','ExmPhase','ExmName','ExmStat','ExmPub','ExmId'];
		?><script type="text/javascript">$("#ExmId").prop("disabled",true);</script><?
	}
	$ValidArray=['ExmSeason','ExmPhase','ExmName','ExmStat','ExmPub'];
	foreach($ValidArray as $Element)
	{
		?><script>$("#<? echo $Element;?>").val("");</script><?
		?><script>$("#<? echo $Element;?>").attr("disabled",false);</script><?
	}
	exit();
}

if($_REQUEST['spcl_value']=='SaveDefExam')
{
	$GetExamId=get_val("select ExmId from CtDefExam where SnNo='$sel_session' and ExmStat='1' order by ExmSrNo desc limit 1","ExmId");
	if($GetExamId!='')
	{
		$ValidArray=['sel_session','ExmSeason','ExmPhase','ExmName','ExmStat','ExmPub','ExmId'];
		?><script type="text/javascript">$("#ExmId").prop("disabled",False);</script><?
	}
	else
	{
		$ValidArray=['sel_session','ExmSeason','ExmPhase','ExmName','ExmStat','ExmPub'];
		?><script type="text/javascript">$("#ExmId").prop("disabled",true);</script><?
	}
	
	foreach($ValidArray as $Element)
	{
		if($$Element=='')
		{
			include("DefineExamMasterTbl.php");
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
			exit();
		}
	}

	if(sizeof($ArrExmType)==0)
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One Exam Type...!', 'Red', 'close','','','','R');
		exit();
	}

	$ChkDuplicate=get_val("select ExmId from  ". TABLE_DEFINE_EXM ." where SnNo='$sel_session' and ExmSeason='$ExmSeason' and ExmPhase='$ExmPhase' limit 1","ExmId");
	if($ChkDuplicate!='')
	{
		$ValidArray=['ExmSeason','ExmPhase','ExmName','ExmStat','ExmPub','ExmId'];
		foreach($ValidArray as $Element)
		{
			?><script>$("#<? echo $Element;?>").val("");</script><?
		}
		include("DefineExamMasterTbl.php");
		new_alert('fa fa-warning', 'WARNING', 'Duplicate Exam Details Found...!', 'Red', 'close','','','',$Element);
		exit();
	}
	
	$AcadYear=get_val("select concat(SnName,' - ',SnYear) as AcdSession from Sessions where SnNo='$sel_session' limit 1","AcdSession");
	$SeasonName=get_val("select CdDesc from codes where CdCode='$ExmSeason' and CdType='SN' limit 1","CdDesc");
	$PhaseName=get_val("select CdDesc from codes where CdCode='$ExmPhase' and CdType='Phase' limit 1","CdDesc");
	$SnSrNo=GetSnSrNo($sel_session);

	if($BackendSession==1 or $sel_session<0){
		$SqlExaminationMaster="select ExmId as OldExmId from ".TABLE_DEFINE_EXM." where ExmId<0 order by ExmId desc limit 1";
		$ResExaminationMaster=fexecute($SqlExaminationMaster);
		$GetExaminationMaster=farray_fetch($ResExaminationMaster);
		extract($GetExaminationMaster);
		if($OldExmId!=''){
			$AutoExmId=$OldExmId+1;
			$ExmSrNo=$OldExmId+1;
		}else{
			$AutoExmId="-1000";
			$ExmSrNo="-1000";
		}
	}
	else{
		$ExmSrNo=GetExmSrNo($ExmId)+1;
		$AutoExmId="";
	}
	
	$ExmType="|".implode("|",$ArrExmType)."|";
	$ExmFullName=$SeasonName." ".$PhaseName." ".$ExmName;

	$SqlDefExam="insert into ". TABLE_DEFINE_EXM ." (`ExmId`, `ExmSrNo`, `SnNo`, `SnSrNo`, `ExmSeason`, `ExmPhase`, `ExmName`, `ExmFullName`, `ExmStat`, `ExmPub`, `ExmDefBy`, `ExmDefTime`, `ExmType`,`ExmShName`) values
	('$AutoExmId', '$ExmSrNo', '$sel_session', '$SnSrNo', '$ExmSeason', '$ExmPhase', '$ExmName', '$ExmFullName', '$ExmStat', '$ExmPub', '$ExmDefBy', '$ExmDefTime', '$ExmType','$ExmShName')";
	$ResDefExam=fexecute($SqlDefExam);

	include("DefineExamMasterTbl.php");
	
	$ValidArray=['ExmSeason','ExmPhase','ExmName','ExmStat','ExmPub','ExmId','ExmShName'];
	foreach($ValidArray as $Element)
	{
		?><script>$("#<? echo $Element;?>").val("");</script><?
	}
	?><script>ajax_combo3("DefineExamMasterSave.php","#DefineExamMaster","#PrvExm","",".body_overlay","PrvExm"); $('input:checkbox').prop('checked',false);</script><?
	
	if($ResDefExam)
	{
		new_alert('fa fa-check', 'SUCCESS', "Examination Details Saved Successfylly...!", 'Green', 'close', $location);
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', "Failed To Save Examination Details...!", 'Red', 'close', $location);
		exit();
	}
}

if($_REQUEST['spcl_value']=='DeleteExams')
{
	$del_id=$_REQUEST['del_id'];
	$SqlDelExams="delete from ". TABLE_DEFINE_EXM." where ExmId='$del_id' limit 1";
	$ResDelExams=fexecute($SqlDelExams);
	
	$ValidArray=['ExmSeason','ExmPhase','ExmName','ExmStat','ExmPub','ExmId','ExmShName'];
	foreach($ValidArray as $Element)
	{
		?><script>$("#<? echo $Element;?>").val("");</script><?
		?><script>$("#<? echo $Element;?>").attr("disabled",false);</script><?
	}
	
	?>
	<script>
	$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("DefineExamMasterSave.php","#DefineExamMaster","#DefExmDisplay","",".body_overlay","SaveDefExam","<? echo $del_id;?>");');
	ajax_combo3("DefineExamMasterSave.php","#DefineExamMaster","#PrvExm","",".body_overlay","PrvExm");
	$('input:checkbox').prop('checked',false);
	</script><?
	
	include("DefineExamMasterTbl.php");
	if($ResDelExams)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Examination Details Deleted Successfully...!', 'Green', 'close', $location);
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', "Failed To Delete Examination Details...!", 'Red', 'close', $location);
		exit();
	}
	
}

if($_REQUEST['spcl_value']=='EditExams')
{
	$del_id=$_REQUEST['del_id'];
	$SqlEditExams="select * from CtDefExam where ExmId='$del_id' limit 1";
	$ResEditExams=fexecute($SqlEditExams);
	$RowEditExams=farray_fetch($ResEditExams);
	extract($RowEditExams);
	$ExmSrNo--;
	$ExmId=GetExmId($ExmSrNo);
	$ValidArray=['ExmSeason','ExmPhase','ExmName','ExmStat','ExmPub','ExmShName'];
	foreach($ValidArray as $Element)
	{
		?><script>$("#<? echo $Element;?>").val("<? echo $$Element;?>");</script><?
	}
	
	if($ExmId=="")
	{

		?><script>$("#ExmId").val("");$("#ExmId").attr("disabled",true);</script><?
	}
	else
	{
		?><script>ajax_combo3("DefineExamMasterSave.php","#DefineExamMaster","#PrvExm","",".body_overlay","PrvExm","","#ExmId","<?echo $ExmId;?>","1");</script><?
	}

	?><script>$('input:checkbox').prop('checked',false);</script><?
	$ArrExmType=array_filter(explode("|",$ExmType));
	foreach($ArrExmType as $SingleExmType)
	{
		?><script> $("#<? echo $SingleExmType;?>").prop('checked',true); </script><?
	}

	$ValidArray=['ExmSeason','ExmPhase'];
	foreach($ValidArray as $Element)
	{
		?><script>$("#<? echo $Element;?>").attr("disabled",true);</script><?
	}
	?>
	<script>
	$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("DefineExamMasterSave.php","#DefineExamMaster","#DefExmDisplay","",".body_overlay","UpdateDefExmas","<? echo $del_id;?>");');
	</script><?
	include("DefineExamMasterTbl.php");
	exit();
}

if($_REQUEST['spcl_value']=='PrvExm')
{
	//echo "select ExmId, ExmFullName from  CtDefExam order by ExmSrNo desc limit 1";
	select_exm_def($refresh,$required,$size,$m_bootstrap_css,$disabled,'',$onclick,'Previous Examination');
}

if($_REQUEST['spcl_value']=='UpdateDefExmas')
{
	$ValidArray=['ExmName','ExmStat','ExmPub'];
	foreach($ValidArray as $Element)
	{
		if($$Element=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
			include("DefineExamMasterTbl.php");
			exit();
		}
	}
	
	if(sizeof($ArrExmType)==0)
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One Exam Type...!', 'Red', 'close','','','','R');
		exit();
	}
	
	if(in_array('RM',$ArrExmType) and sizeof($ArrExmType) > 1)
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Select Valid Examination Type ...!', 'Red', 'close','','','','R');
		exit();
	}
	if(in_array('C',$ArrExmType) and sizeof($ArrExmType) > 1)
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Select Valid Examination Type ...!', 'Red', 'close','','','','R');
		exit();
	}
	
	$del_id=$_REQUEST['del_id'];
	$SqlEditExams="select ExmSeason, ExmPhase from CtDefExam where ExmId='$del_id' limit 1";
	$ResEditExams=fexecute($SqlEditExams);
	$RowEditExams=farray_fetch($ResEditExams);
	extract($RowEditExams);
	
	$AcadYear=get_val("select concat(SnName,' - ',SnYear) as AcdSession from Sessions where SnNo='$sel_session' limit 1","AcdSession");
	$SeasonName=get_val("select CdDesc from codes where CdCode='$ExmSeason' and CdType='SN' limit 1","CdDesc");
	$PhaseName=get_val("select CdDesc from codes where CdCode='$ExmPhase' and CdType='Phase' limit 1","CdDesc");
	$ExmFullName=$SeasonName." ".$PhaseName." ".$ExmName;

	$ExmType="|".implode("|",$ArrExmType)."|";
	$ExmFullName=$SeasonName." ".$PhaseName." ".$ExmName;

	$SqlUpdateExams="update ". TABLE_DEFINE_EXM ."  set ExmName='$ExmName', ExmType='$ExmType', ExmStat='$ExmStat', ExmPub='$ExmPub', ExmFullName='$ExmFullName', ExmDefBy='$ExmDefBy',ExmShName='$ExmShName' where ExmId='$del_id' limit 1";
	$ResUpdateExams=fexecute($SqlUpdateExams);
	
	$ValidArray=['ExmSeason','ExmPhase','ExmName','ExmStat','ExmPub','ExmId','ExmShName'];
	foreach($ValidArray as $Element)
	{
		?><script>$("#<? echo $Element;?>").val("");</script><?
		?><script>$("#<? echo $Element;?>").attr("disabled",false);</script><?
	}
	
	?>
	<script>
	$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("DefineExamMasterSave.php","#DefineExamMaster","#DefExmDisplay","",".body_overlay","SaveDefExam","<? echo $del_id;?>");');
	$('input:checkbox').prop('checked',false);
	</script><?
	
	include("DefineExamMasterTbl.php");
	if($ResUpdateExams)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Examination Details Updated Successfully...!', 'Green', 'close', $location);
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', "Failed To Update Examination Details...!", 'Red', 'close', $location);
		exit();
	}
}
?>