<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
if($_GET['spcl_value']=='cts_session')
{
    $ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_subject','GrpCode','GrpName','EsMinMarks','EsMaxMarks','EsCredit'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc").hide();</script><?
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("SubGroupMasterSave.php","#GroupMaster","#td_faculty","",".body_overlay","cts_esession")');
}

if($_GET['spcl_value']=='cts_esession')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch','EmId','sel_subject','GrpCode','GrpName','EsMinMarks','EsMaxMarks','EsCredit'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc").hide();</script><?
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SubGroupMasterSave.php","#GroupMaster","#td_course","",".body_overlay","cts_faculty")');
}

if($_GET['spcl_value']=='cts_faculty')
{
    $ValidArray=['sel_course','sel_branch','EmId','sel_subject','GrpCode','GrpName','EsMinMarks','EsMaxMarks','EsCredit'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc").hide();</script><?
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("SubGroupMasterSave.php","#GroupMaster","#td_branch","",".body_overlay","cts_course")');
}

if($_GET['spcl_value']=='cts_course')
{
    $ValidArray=['sel_branch','EmId','sel_subject','GrpCode','GrpName','EsMinMarks','EsMaxMarks','EsCredit'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc").hide();</script><?
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("SubGroupMasterSave.php","#GroupMaster","#td_exam","",".body_overlay","cts_branch")');
}

if($_GET['spcl_value']=='cts_branch')
{
    $ValidArray=['EmId','sel_subject','GrpCode','GrpName','EsMinMarks','EsMaxMarks','EsCredit'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc")hide();</script><?
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("SubGroupMasterSave.php","#GroupMaster","#ShowTbl","",".body_overlay","ShowTbl")');
}



if($_GET['spcl_value']=='ShowTbl')
{
    $ValidArray=['EsMinMarks','EsMaxMarks','EsCredit'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    $GrpMaxId=get_val("select max(GrpCode) as MaxGrpId from CtGroupMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and StrId='$sel_branch'  and GrpLvl='M' limit 1","MaxGrpId");
    $GrpCode=++$GrpMaxId;
    $GrpName="Multi Group - ".$GrpMaxId;

    ?>
    <script>
    $("#GrpCode").val("<? echo $GrpCode;?>");
    $("#GrpName").val("<? echo $GrpName;?>");
    </script>
    <?
    include("SubGroupMasterTbl.php");
}

if($_GET['spcl_value']=='SaveGroup')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch','EmId','EsMinMarks','EsMaxMarks'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            include("SubGroupMasterTbl.php");
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }

    if(sizeof($HeadId)==0)
    {
        include("SubGroupMasterTbl.php");
        new_alert('fa fa-check', 'WARNING', 'Please Select Atleast One Head To Create New Group...!', 'Red', 'close','','','',$Element);
		exit();
    }

    if($EsMinMarks>$EsMaxMarks)
    {
        include("SubGroupMasterTbl.php");
        ?><script>$("#EsMinMarks").val("");</script><?
        new_alert('fa fa-check', 'WARNING', 'Passing Marks Should Always Be Less Than Total Marks...!', 'Red', 'close','','','','EsMinMarks');
		exit();
    }

    $SqlAllGrps="select Id from CtGroupMaster where  SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and StrId='$sel_branch' and GrpLvl='M'";
    $ResAllGrps=fexecute($SqlAllGrps);
    while($DataAllGrps=farray_fetch($ResAllGrps))
    {
        extract($DataAllGrps);
        $AllGrpsArr[]=$Id;
    }
    
    foreach($AllGrpsArr as $SingleGrpsId)
    {
        $SqlCountOfHeads=get_val("select count(HeadId) as GrpCnt from CtGroupDetails where GroupId='$SingleGrpsId'","GrpCnt");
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
                $ValidArray=['EmId','GrpCode','GrpName','EsMinMarks','EsMaxMarks','EsCredit'];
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
    $SqlGrpInsert="insert into CtGroupMaster (`GrpCode`, `GrpName`, `SnNo`, `ExmId`, `ExmSrNo`, `EmId`, `StrId`, `EsId`, `EsMinMarks`, `EsMaxMarks`, `GrpLvl`, `EsCredit`,`EntryBy`,`EntryTime`,`EntryStat`) values ('$GrpCode', '$GrpName', '$sel_session', '$ExmId', '$ExmSrNo', '$EmId', '$sel_branch', NULL, '$EsMinMarks', '$EsMaxMarks','M','$EsCredit','$login_id','$CurrentTime','1')";
    $ResGrpInsert=fexecute($SqlGrpInsert);

    $GetGroupId=get_val("select Id from CtGroupMaster where SnNo='$sel_session' and ExmId='$ExmId' and GrpCode='$GrpCode' and EmId='$EmId' and StrId='$sel_branch' and GrpLvl='M' and EntryStat='1' limit 1","Id");
    foreach($HeadId as $Single)
    {
        $SqlChilds="insert into CtGroupDetails (`GroupId`, `HeadId`,`EntryBy`,`EntryTime`,`EntryStat`) values ('$GetGroupId', '$Single','$login_id','$CurrentTime','1')";
        $ResChilds=fexecute($SqlChilds);
    }

    $ValidArray=['EmId','GrpCode','GrpName','EsMinMarks','EsMaxMarks','EsCredit'];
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
    $EsMaxMarks=get_val("select sum(EsMaxMarks) as MaxMarks from ExamSub where EntryStat='1' and EsId IN ( '" . implode($HeadId, "', '") . "' )","MaxMarks");
    ?><script>$("#EsMaxMarks").val("<? echo $EsMaxMarks;?>");</script><?
}

if($_GET['spcl_value']=='DeleteGroup')
{
    $DeleteId=$_GET['del_id'];

    $SqlDelGrpHeads="update CtGroupDetails set EntryStat='0' where GroupId IN (select Id from CtGroupMaster where Id>='$DeleteId' and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and StrId='$sel_branch' and GrpLvl='M')";
    $ResDelGrpHeads=fexecute($SqlDelGrpHeads);

    $SqlGrpDel="update CtGroupMaster set EntryStat='0' where Id>='$DeleteId' and SnNo='$sel_session' and ExmId='$ExmId' and  EmId='$EmId' and StrId='$sel_branch' and GrpLvl='M'";
    $ResGrpDel=fexecute($SqlGrpDel);

    $ValidArray=['EmId','GrpCode','GrpName','EsMinMarks','EsMaxMarks','EsCredit'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc")hide();</script><?

    if($SqlGrpDel and $ResDelGrpHeads)
    {
        new_alert('fa fa-success', 'SUCCESS', 'Group Details Deleted Successfully...!', 'Green', 'close');
		exit();
    }
    else {
        new_alert('fa fa-check', 'WARNING', 'Failed To Delete Group Details...!', 'Red', 'close');
		exit();
    }
}
?>