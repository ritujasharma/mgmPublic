<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$loginId=$_SESSION['login_id'];

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("GraceMasterSave.php","#GraceMaster","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("GraceMasterSave.php","#GraceMaster","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("GraceMasterSave.php","#GraceMaster","#TdBranch","",".body_overlay","Course2")');
}



if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("GraceMasterSave.php","#GraceMaster","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("GraceMasterSave.php","#GraceMaster","#ShowData","",".body_overlay","ShowData")');
}

if($_REQUEST['spcl_value']=='ShowData')
{
    ?><script>$(".abc").hide();</script><?
    if($EmId!="")
    {
        ?><script>$(".abc").show();</script><?
        require("GraceMasterTbl.php");
    }
	
	//If Record Already Exsists (Edit Mode Setting)
	$SqlCtGraceMaster="select * from CtGraceMaster where ExmId='$ExmId' and CoId='$sel_course' and EmId='$EmId' order by GrId desc limit 1";
	$ResCtGraceMaster=fexecute($SqlCtGraceMaster);
	$DataCtGraceMaster=farray_fetch($ResCtGraceMaster);
	extract($DataCtGraceMaster);
	if($GrId!="")
	{
		$ValidArray=['GrSubCnt','GrLimit','GrOrdinance'];
		foreach($ValidArray as $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
		}
		
		$ArrStudType=array_filter(explode("|",$StudType));
		foreach($ArrStudType as $StudType)
		{
			?><script>$("#ArrStudType option[value='<? echo $StudType; ?>']").attr("selected", 1);</script><?
		}
		
		$ArrGrEsId=array_filter(explode("|",$GrEsId));
		$ArrGrEsType=array_filter(explode("|",$GrEsType));
		foreach($ArrGrEsId as $Key => $GrEsId)
		{
			$GrEsType=$ArrGrEsType[$Key];
			?><script>$("#GraceId<? echo $GrEsId."_".$GrEsType; ?>").prop("checked", true);</script><?
		}
	}
	else
	{
		$ValidArray=['GrSubCnt','GrLimit','GrOrdinance'];
		foreach($ValidArray as $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
		}
		?><script>$("#ArrStudType option:selected").removeAttr("selected");</script><?
		
		foreach($HeadIdArray as $SingleId)
        {
			?><script>$("#GraceId<? echo $SingleId; ?>").prop("checked", false);</script><?
		}
	}
}

if($_REQUEST['spcl_value']=='SaveGraceConfig')
{
	unset($ArrFinalHeadId);
    unset($ArrFinalEsType);
    unset($ArrFinalMarkType);
    unset($ArrFinalEsId);

    foreach($GraceId as $GKey => $SingleGraceId)
    {   
        unset($ArrAll);
        $ArrAll=explode("|",$SingleGraceId);
        $ArrFinalHeadId[]=$ArrAll[0];
        $ArrFinalEsType[]=$ArrAll[1];
        $ArrFinalMarkType[]=$ArrAll[2];
        $ArrFinalEsId[]=$ArrAll[3];
    }

    $GrEsId="|".implode("|",$ArrFinalHeadId)."|";
    $GrEsType="|".implode("|",$ArrFinalEsType)."|";
    $GrHeadType="|".implode("|",$ArrFinalMarkType)."|";
    $GrSubId="|".implode("|",$ArrFinalEsId)."|";
    $StudType="|".implode("|",$ArrStudType)."|";
	
	$ArrayOfEsIds=GetEsId($EmId,$Format);
	$FinalSwapEsId=explode("*",$FinalSwapEsId);
	$FinalSwapMarkType=explode("*",$FinalSwapMarkType);
	unset($ArrGrSwapEsId);
	unset($ArrGrSwapHeadType);
	foreach($ArrayOfEsIds as $EsKey => $EsValue)
	{
		if(in_array($EsValue,$ArrFinalEsId))
		{
			$ArrGrSwapEsId[]=$FinalSwapEsId[$EsKey];
			$ArrGrSwapHeadType[]=$FinalSwapMarkType[$EsKey];
		}
    }

    $CountArrayOfEsIds=sizeof($ArrayOfEsIds);
    $CountFinalSwapEsId=sizeof($FinalSwapEsId);
    if($CountFinalSwapEsId>$CountArrayOfEsIds)
    {
        for($i=$CountArrayOfEsIds;$i<$CountFinalSwapEsId;$i++)
        {
            $ArrGrSwapEsId[]=$FinalSwapEsId[$i];
            $ArrGrSwapHeadType[]=$FinalSwapMarkType[$i];
        }
    }

	$GrSwapEsId=implode("*",$ArrGrSwapEsId);
	$GrSwapHeadType=implode("*",$ArrGrSwapHeadType);
	
	//$ChkCtGraceMaster=get_val("select GrId from CtGraceMaster where ExmId='$ExmId' and CoId='$sel_course' and EmId='$EmId' and GrEsId='$GrEsId' and GrEsType='$GrEsType' and GrHeadType='$GrHeadType' and GrSubId='$GrSubId' and GrSubCnt='$GrSubCnt' and GrLimit='$GrLimit' and StudType='$StudType' limit 1","GrId");
	if($ChkCtGraceMaster=="" or 1==1)
	{
        $ExmSrNo=GetExmSrNo($ExmId);
		$InsCtGraceMaster="insert into CtGraceMaster (`ExmId`, `ExmSrNo`, `CoId`, `EmId`, `GrEsId`, `GrEsType`, `GrHeadType`, `GrSubId`, `GrSwapEsId`, `GrSwapHeadType`, `GrSubCnt`, `GrLimit`, `GrRule`, `GrOrdinance`, `StudType`, `EntryBy`, `EntryStat`, `EntryTime`) values ('$ExmId', '$ExmSrNo', '$sel_course', '$EmId', '$GrEsId', '$GrEsType', '$GrHeadType', '$GrSubId', '$GrSwapEsId', '$GrSwapHeadType', '$GrSubCnt', '$GrLimit', '$GrRule', '$GrOrdinance', '$StudType','$loginId','1','$CurrentTime')";
		$ResInsCtGraceMaster=fexecute($InsCtGraceMaster);
		
		if($ResInsCtGraceMaster)
		{
			new_alert('fa fa-check', 'SUCCESS', 'Grace Rule Saved Successfully...!', 'Green', 'close');
			exit();
		}
		else
		{
			new_alert('fa fa-warning', 'WARNING', 'Failed To Save Grace Rule...!', 'Red', 'close');
			exit();
		}
	}
	else
	{
		new_alert('fa fa-check', 'SUCCESS', 'Grace Rule Saved Successfully...!', 'Green', 'close');
		exit();
	}
}
?>