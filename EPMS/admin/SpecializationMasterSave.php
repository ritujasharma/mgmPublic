<?php
require_once("../shared/shared_files.php");
extract($_POST);
$loginId=$_SESSION['login_id'];

if($_GET['spcl_value']=='ShowCourse')
{
    ?><script>$("#abc").hide();</script><?
    $ValidArray=['sel_course','sel_branch','SepcialCode','SepcialName'];
    foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }

    select_course("","1","","","form-control input-sm","",'ajax_combo3("SpecializationMasterSave.php","#SpecializationMaster","#td_branch","",".body_overlay","ShowBranch")',$label,$name,$value,'1',$IsAcad,$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,$IsLabel,$selectAllActive,$multicheckbox);
}
elseif($_GET['spcl_value']=='ShowBranch')
{
    ?><script>$("#abc").hide();</script><?
    $ValidArray=['sel_branch','EmSrNo','EmCode','EmName','EmTotSub','EmMaxTot','EmPassPC','EmColg','EmLatEntry','CfIntrnShpExam','EmMinCr','EmMaxCr','CfIsReval', 'CfIsImprov', 'CfTotLvl', 'EmDistincPC','EmFirstClsPC','EmHighSecClsPC','EmSecClsPC','EmVal','EmValDev','EmDivFirstAtt','EmDivFirstMrk','RevalEsCount','RevalThreshold'];
    foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    
    select_branch("1","","","form-control input-sm","","",'ajax_combo3("SpecializationMasterSave.php","#SpecializationMaster","#ShowSpecializationTbl","",".body_overlay","ShowTbl")',$label,'1',$IsLabel,$name);
}
elseif($_GET['spcl_value']=='ShowTbl')
{
    ?><script>ajax_combo3("SpecializationMasterSave.php","#SpecializationMaster","#ShowSpecializationTbl","",".body_overlay","SpecializationTbl");</script><?php
}
elseif($_GET['spcl_value']=='SaveSpecialization' and $SpecId=='')
{
    ?><script>$("#abc").hide();</script><?
    $ValidArray=['sel_faculty','sel_course','sel_branch','SpecCode','SpecName'];
    foreach($ValidArray as $HtmlEle)
	{
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'All <font style="color:red;">*</font> Marked Fields Are Compulsory...!', 'Red', 'close','','','','');
            exit();
        }
    }

    $CheckDuplicate=get_val("select SpecId from SpecializationMaster where SpecBrId='$sel_branch' and SpecCode='$SpecCode' and EntryStat='1' limit 1","SpecId");
    if($CheckDuplicate!='')
    {
        new_alert('fa fa-warning', 'WARNING', 'Specialization Code Should Be Unique...!', 'Red', 'close','','','',$HtmlEle);
        exit();
    }

    $SqlSpecializationMaster="insert into `SpecializationMaster` (`SpecId`, `SpecCoId`, `SpecBrId`, `SpecCode`, `SpecName`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('', '$sel_course', '$sel_branch', '$SpecCode', '$SpecName', '1', '$login_id', '$CurrentTime')";
    $ResSpecializationMaster=fexecute($SqlSpecializationMaster);
    ?><script>ajax_combo3("SpecializationMasterSave.php","#SpecializationMaster","#ShowSpecializationTbl","",".body_overlay","SpecializationTbl");</script><?php

    $ValidArray=['SpecId','SpecCode','SpecName'];
    foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    
    if($ResSpecializationMaster)
    {
        new_alert('fa fa-success', 'Success', 'Specialization Details Saved Succsessfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Save Specialization Details...!', 'Red', 'close','','','',$HtmlEle);
        exit();
    }
}
elseif($_GET['spcl_value']=='SpecializationTbl')
{
    ?><script>$("#abc").show();</script><?
    include("SpecializationMasterTbl.php");
}
elseif($_GET['spcl_value']=='EditSpec')
{
    ?><script>$("#SpecCode").attr('readonly',true);</script><?
    $del_id=$_REQUEST['del_id'];
    $SqlSpecializationTbl="select SpecId, SpecCode, SpecName from SpecializationMaster where SpecCoId='$sel_course' and SpecBrId='$sel_branch' and EntryStat='1' and SpecId='$del_id' order by SpecId"; 
    $ResSpecializationTbl=fexecute($SqlSpecializationTbl);
    $GetSpecializationTbl=farray_fetch($ResSpecializationTbl);
    extract($GetSpecializationTbl);
    $ValidArray=['SpecId','SpecCode','SpecName'];
    foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
	}
}
elseif($_GET['spcl_value']=='SaveSpecialization' and $SpecId!='')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch','SpecId','SpecCode','SpecName'];
    foreach($ValidArray as $HtmlEle)
	{
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'All <font style="color:red;">*</font> Marked Fields Are Compulsory...!', 'Red', 'close','','','','');
            exit();
        }
    }
    
    $SqlSpecializationMaster="update `SpecializationMaster` set SpecName='$SpecName' where SpecId='$SpecId' limit 1";
    $ResSpecializationMaster=fexecute($SqlSpecializationMaster);

    ?><script>ajax_combo3("SpecializationMasterSave.php","#SpecializationMaster","#ShowSpecializationTbl","",".body_overlay","SpecializationTbl");</script><?php

    $ValidArray=['SpecId','SpecCode','SpecName'];
    foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    ?><script>$("#SpecCode").attr('readonly',false);</script><?
    if($ResSpecializationMaster)
    {
        new_alert('fa fa-success', 'Success', 'Specialization Details Updated Succsessfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Specialization Details...!', 'Red', 'close','','','',$HtmlEle);
        exit();
    }
}
elseif($_GET['spcl_value']=='DeleteSpec')
{
    ?><script>$("#SpecCode").attr('readonly',false);</script><?
    $del_id=$_REQUEST['del_id'];
    $CheckDependency[]=ReferentialIntegrity("EsOptions","OpEmId","OpSpFlag","$del_id","1","");
	if(!in_array('True',$CheckDependency))
	{
		$SqlSpecializationMaster="update `SpecializationMaster` set EntryStat='0' where SpecId='$del_id' limit 1";
        $ResSpecializationMaster=fexecute($SqlSpecializationMaster);
    }
    
    $ValidArray=['SpecId','SpecCode','SpecName'];
    foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }

    ?><script>ajax_combo3("SpecializationMasterSave.php","#SpecializationMaster","#ShowSpecializationTbl","",".body_overlay","SpecializationTbl");</script><?php

    if($ResSpecializationMaster)
    {
        new_alert('fa fa-success', 'Success', 'Specialization Details Deleted Succsessfully...!', 'Green', 'close','','','','');
        exit();
    }
    elseif(in_array('True',$CheckDependency))
    {
        new_alert('fa fa-warning', 'WARNING', 'Referential Integrity : Unable To Delete Specialization Master Record...!', 'Red', 'close');
        die();
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Specialization Details...!', 'Red', 'close','','','',$HtmlEle);
        exit();
    }
}
?>