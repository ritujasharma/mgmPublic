<?
require_once("../shared/shared_files.php");
extract($_POST);
$loginId=$_SESSION['login_id'];

if($_GET['spcl_value']=='cts_session')
{
    $ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_subject','GrpCode','GrpName','EsMinMarks','EsMaxMarks','EsCredit'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc").hide();</script><?
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("GroupMasterSave.php","#GroupMaster","#td_faculty","",".body_overlay","cts_esession")');
}

if($_GET['spcl_value']=='cts_esession')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch','EmId','sel_subject','GrpCode','GrpName','EsMinMarks','EsMaxMarks','EsCredit'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc").hide();</script><?
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("GroupMasterSave.php","#GroupMaster","#td_course","",".body_overlay","cts_faculty")');
}

if($_GET['spcl_value']=='cts_faculty')
{
    $ValidArray=['sel_course','sel_branch','EmId','sel_subject','GrpCode','GrpName','EsMinMarks','EsMaxMarks','EsCredit'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc").hide();</script><?
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("GroupMasterSave.php","#GroupMaster","#td_branch","",".body_overlay","cts_course")');
}

if($_GET['spcl_value']=='cts_course')
{
    $ValidArray=['sel_branch','EmId','sel_subject','GrpCode','GrpName','EsMinMarks','EsMaxMarks','EsCredit'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc").hide();</script><?
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("GroupMasterSave.php","#GroupMaster","#td_exam","",".body_overlay","cts_branch")');
}

if($_GET['spcl_value']=='cts_branch')
{
    $ValidArray=['EmId','sel_subject','GrpCode','GrpName','EsMinMarks','EsMaxMarks','EsCredit'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc")hide();</script><?
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("GroupMasterSave.php","#GroupMaster","#td_sub","",".body_overlay","cts_exams")');
}

if($_GET['spcl_value']=='cts_exams')
{
    $ValidArray=['sel_subject','GrpCode','GrpName','EsMinMarks','EsMaxMarks','EsCredit'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc").hide();</script><?
    select_subject("1","0",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("GroupMasterSave.php","#GroupMaster","#ShowTbl","",".body_overlay","ShowTbl")');
}

if($_GET['spcl_value']=='ShowTbl')
{
    $ValidArray=['EsMinMarks','EsMaxMarks','EsCredit'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    $GrpMaxId=get_val("select max(GrpCode) as MaxGrpId from CtGroupMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and StrId='$sel_branch' and EsId='$sel_subject' and GrpLvl='S' limit 1","MaxGrpId");
    $GrpCode=++$GrpMaxId;
    $GrpName="Group - ".$GrpMaxId;

    ?>
    <script>
    $("#GrpCode").val("<? echo $GrpCode;?>");
    $("#GrpName").val("<? echo $GrpName;?>");
    </script>
    <?
    include("GroupMasterTbl.php");
}

if($_GET['spcl_value']=='SaveGroup' and $GroupId=='')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch','EmId','sel_subject','EsMinMarks','EsMaxMarks'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            include("GroupMasterTbl.php");
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }

    if(sizeof($HeadId)==0)
    {
        include("GroupMasterTbl.php");
        new_alert('fa fa-check', 'WARNING', 'Please Select Atleast One Head To Create New Group...!', 'Red', 'close','','','',$Element);
		exit();
    }

    if($EsMinMarks>$EsMaxMarks)
    {
        include("GroupMasterTbl.php");
        ?><script>$("#EsMinMarks").val("");</script><?
        new_alert('fa fa-check', 'WARNING', 'Passing Marks Should Always Be Less Than Total Marks...!', 'Red', 'close','','','','EsMinMarks');
		exit();
    }

    $SqlAllGrps="select Id from CtGroupMaster where  SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and StrId='$sel_branch' and EsId='$sel_subject' and GrpLvl='S' and EntrStat='1'";
    $ResAllGrps=fexecute($SqlAllGrps);
    while($DataAllGrps=farray_fetch($ResAllGrps))
    {
        extract($DataAllGrps);
        $AllGrpsArr[]=$Id;
    }
    
    foreach($AllGrpsArr as $SingleGrpsId)
    {
        $SqlCountOfHeads=get_val("select count(HeadId) as GrpCnt from CtGroupDetails where GroupId='$SingleGrpsId' and EntrStat='1'","GrpCnt");
        if($SqlCountOfHeads==sizeof($HeadId))
        {
            $SqlAllHeads="select HeadId from CtGroupDetails where GroupId='$SingleGrpsId'";
            $ResAllHeads=fexecute($SqlAllHeads);
            unset($AllHeadIds);
            while($DataAllHeads=farray_fetch($ResAllHeads))
            {
                $AllHeadIds[]=$DataAllHeads['HeadId'];
            }

            
            $result=array_intersect($AllHeadIds,$HeadId);
           
            if(sizeof($result)==sizeof($HeadId))
            {
                $ValidArray=['sel_subject','GrpCode','GrpName','EsMinMarks','EsMaxMarks','EsCredit'];
                foreach($ValidArray as $Element)
                {
                    ?><script>$("#<?echo $Element;?>").val("");</script><?
                }
                ?><script>$("#abc")hide();</script><?
                new_alert('fa fa-check', 'WARNING', 'Group Already Exists...!', 'Red', 'close','','','');
		        exit();
            }
        }
    }
    $ExmSrNo=GetExmSrNo($ExmId);
    $SqlGrpInsert="insert into CtGroupMaster (`GrpCode`, `GrpName`, `SnNo`, `ExmId`, `ExmSrNo`, `EmId`, `StrId`, `EsId`, `EsMinMarks`, `EsMaxMarks`, `GrpLvl`, `EsCredit`, `EntryBy`, `EntryStat`, `EntryTime`) values ('$GrpCode', '$GrpName', '$sel_session', '$ExmId', '$ExmSrNo', '$EmId', '$sel_branch', '$sel_subject', '$EsMinMarks', '$EsMaxMarks', 'S', '$EsCredit','$loginId','1','$CurrentTime')";
    $ResGrpInsert=fexecute($SqlGrpInsert);

    $GetGroupId=get_val("select Id from CtGroupMaster where SnNo='$sel_session' and ExmId='$ExmId' and GrpCode='$GrpCode' and EmId='$EmId' and StrId='$sel_branch' and EsId='$sel_subject' and GrpLvl='S' limit 1","Id");
    foreach($HeadId as $Single)
    {
        $SqlChilds="insert into CtGroupDetails (`GroupId`, `HeadId`, `EntryBy`, `EntryStat`, `EntryTime`) values ('$GetGroupId', '$Single','$loginId','1','$CurrentTime')";
        $ResChilds=fexecute($SqlChilds);
    }

    $ValidArray=['sel_subject','GrpCode','GrpName','EsMinMarks','EsMaxMarks','EsCredit'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc")hide();</script><?

    if($ResGrpInsert)
    {
        new_alert('fa fa-success', 'SUCCESS', 'Group Created Successfully...!', 'Green', 'close');
		exit();
    }
    else {
        new_alert('fa fa-check', 'WARNING', 'Failed To Create Group...!', 'Red', 'close');
		exit();
    }
}

if($_GET['spcl_value']=='CalculateMarks')
{
    $EsMaxMarks=get_val("select sum(EsMaxMarks) as MaxMarks from ExamSub where EsId IN ( '" . implode($HeadId, "', '") . "' )","MaxMarks");
    ?><script>$("#EsMaxMarks").val("<? echo $EsMaxMarks;?>");</script><?
}

if($_GET['spcl_value']=='UpdateGroup')
{
    $DeleteId=$_GET['del_id'];
    $ArrOfReadonly=['GrpName','EsMinMarks'];
    foreach($ArrOfReadonly as $SingleHtmlEle)
    {
        ?><script>$('#<?php echo $SingleHtmlEle; ?>').prop('disabled',true);</script><?php
    }

    ?><script>$('#GroupId').val('<?php echo $DeleteId; ?>');</script><?php

    $SqlGroupEdit="select GrpName, EsMinMarks, EsMaxMarks, EsCredit from CtGroupMaster where Id='$DeleteId' limit 1";
    $ResGroupEdit=fexecute($SqlGroupEdit);
    $GetGroupEdit=farray_fetch($ResGroupEdit);
    extract($GetGroupEdit);
    $ArrOfReadonly=['GrpName','EsMinMarks','EsMaxMarks','EsCredit'];
    foreach($ArrOfReadonly as $SingleHtmlEle)
    {
        ?><script>$('#<?php echo $SingleHtmlEle; ?>').val('<?php echo $$SingleHtmlEle; ?>');</script><?php
    }
}

if($_GET['spcl_value']=='SaveGroup' and $GroupId!='')
{
    $SqlUpdateGroup="update CtGroupMaster set EsCredit='$EsCredit' where Id='$GroupId' limit 1";
    $ResUpdateGroup=fexecute($SqlUpdateGroup);

    $ArrOfReadonly=['sel_subject','GroupId','GrpName','EsMinMarks','EsMaxMarks','EsCredit'];
    foreach($ArrOfReadonly as $SingleHtmlEle)
    {
        ?><script>$('#<?php echo $SingleHtmlEle; ?>').val('');</script><?php
    }

    $ArrOfReadonly=['GrpName','EsMinMarks'];
    foreach($ArrOfReadonly as $SingleHtmlEle)
    {
        ?><script>$('#<?php echo $SingleHtmlEle; ?>').prop('disabled',false);</script><?php
    }

    if($ResUpdateGroup)
    {
        new_alert('fa fa-success', 'SUCCESS', 'Group Details Updated Successfully...!', 'Green', 'close');
        ?><script>$('#sel_subject').val('<?php echo $sel_subject; ?>');ajax_combo3("GroupMasterSave.php","#GroupMaster","#ShowTbl","",".body_overlay","ShowTbl");</script><?php
		exit();
    }
    else {
        new_alert('fa fa-check', 'WARNING', 'Failed To Update Group...!', 'Red', 'close');
        ?><script>$('#sel_subject').val('<?php echo $sel_subject; ?>');ajax_combo3("GroupMasterSave.php","#GroupMaster","#ShowTbl","",".body_overlay","ShowTbl");</script><?php
		exit();
    }
}

if($_GET['spcl_value']=='DeleteGroup')
{
    $DeleteId=$_GET['del_id'];
	
	$GetEntry=get_val("select MarksId from CtStuMarksMaster where ChildSeq='$DeleteId' and ChildEsId='G' and EsId='-11' limit 1","MarksId");
	
	if($GetEntry!='' and $Mode!='Backend')
	{
		new_alert('fa fa-check', 'WARNING', 'Referential Integrity : Unable To Delete Group Details...!', 'Red', 'close');
		exit();
	}
	
	$SqlDelGrpHeads="update " . CtGroupDetails . " set EntryStat='0' where GroupId IN (select Id from CtGroupMaster where Id>='$DeleteId' and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and StrId='$sel_branch' and EsId='$sel_subject' and GrpLvl='S')";
    $ResDelGrpHeads=fexecute($SqlDelGrpHeads);

	$SqlGrpDel="update " . CtGroupMaster . " set EntryStat='0' where Id>='$DeleteId' and SnNo='$sel_session' and ExmId='$ExmId' and  EmId='$EmId' and StrId='$sel_branch' and EsId='$sel_subject' and GrpLvl='S'";
    $ResGrpDel=fexecute($SqlGrpDel);

    $ValidArray=['sel_subject','GrpCode','GrpName','EsMinMarks','EsMaxMarks','EsCredit'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc")hide();</script><?
    
    if($SqlGrpDel and $ResDelGrpHeads)
    {
        change_log($loginId,$SqlGrpDel,$EmId,'SubGrpMasterDelete');
        new_alert('fa fa-success', 'SUCCESS', 'Group Details Deleted Successfully...!', 'Green', 'close');
		exit();
    }
    else {
        new_alert('fa fa-check', 'WARNING', 'Failed To Delete Group Details...!', 'Red', 'close');
		exit();
    }
}
?>