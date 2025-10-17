<?
session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","SubMasterId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course(" and CfFcId='$sel_faculty'","1","0","","form-control input-sm",$disabled,'ajax_combo3("SubjectOfferAssignSave.php","#SubjectOfferAssign","#TdBranch","",".body_overlay","Course2")','','','','1');
}
elseif($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch","EmId","SubMasterId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("SubjectOfferAssignSave.php","#SubjectOfferAssign","#TdExam","",".body_overlay","Branch")','','1');
}
elseif($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId","SubMasterId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("SubjectOfferAssignSave.php","#SubjectOfferAssign","#TdSubject","",".body_overlay","Exam")','','','','1');
}
elseif($_REQUEST['spcl_value']=='Exam')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["SubMasterId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $SqlEsOptions="select OpCode, OpGrpCode, OpGrpName, OpSpFlag from EsOptions where OpEmId='$EmId'";
    $ResEsOptions=fexecute($SqlEsOptions);
    while($GetEsOptions=farray_fetch($ResEsOptions))
    {
        extract($GetEsOptions);
        $ArrOfOpCode[]=$OpCode;
        $ArrOfOpGrpCode[]=$OpGrpCode;
        $ArrOfOpGrpName[]=$OpGrpName;
        $ArrOfOpSpFlag[]=$OpSpFlag;

        if($OpSpFlag=='NA' or $OpSpFlag=='')
        {
            $ArrOpSpecial[]="Not Applicable";
        }
        elseif($OpSpFlag!='NA' and $OpSpFlag!='')
        {
            $ArrOpSpecial[]=get_val("select SpecName from SpecializationMaster where EntryStat='1' and SpecBrId='$sel_branch' and SpecId='$OpSpFlag' limit 1","SpecName"); 
        }
    }

    foreach($ArrOfOpGrpCode as $Index1 => $SingleOpCode)
    {
        $EsOpCode="like '%|$ArrOfOpCode[$Index1]|%'";
        $SqlSubMaster1="select EsId, EsName, EsMaxMarks from ". TABLE_EXAMSUB . " where EsEmId='$EmId' and EsType ='S' and EsOpCode $EsOpCode and EntryStat='1'";
        $ResSubMaster1=fexecute($SqlSubMaster1);
        while($GetSubMaster1=farray_fetch($ResSubMaster1))
        {
            extract($GetSubMaster1);
            $ArrFrontSubMaster[]=$ArrOfOpGrpName[$Index1]." - ".$EsName;
            $ArrFrontBackMaster[]=$ArrOfOpCode[$Index1]."-".$EsId;
        }
    }
    ?>
    <label>Group - Subject</label><font color='red'><b> *</b></font>
    <select class="form-control input-sm" name="SubMasterId" id="SubMasterId" onchange='ajax_combo3("SubjectOfferAssignSave.php","#SubjectOfferAssign","#DivMustOffer","",".body_overlay","SubMustOffer")'>
        <option value="">Select</option>
        <?php 
        foreach($ArrFrontSubMaster as $Index2 => $SingleSubMaster)
        {
            ?><option value="<?php echo $ArrFrontBackMaster[$Index2]; ?>"><?php echo $SingleSubMaster; ?></option><?php
        }
        ?>
    </select>
    <?php
}
elseif($_REQUEST['spcl_value']=='SubMustOffer')
{
    ?><script>$("#DivMustOffer").show(); $("#DivCantOffer").show(); $(".abc").show(); ajax_combo3("SubjectOfferAssignSave.php","#SubjectOfferAssign","#DivCantOffer","",".body_overlay","SubCantOffer");</script><?php
    if($SubMasterId=='')
    {
        ?><script>$("#DivMustOffer").hide(); $("#DivCantOffer").hide();</script><?php
    }
    include("SubjectOfferAssignMust.php");
}
elseif($_REQUEST['spcl_value']=='SubCantOffer')
{
    ?><script>
    $(".abc").show(); 
    setTimeout(function(){ ajax_combo3("SubjectOfferAssignSave.php","#SubjectOfferAssign","#SaveMsg","",".body_overlay","EditMode"); }, 500);
    </script><?php
    include("SubjectOfferAssignCant.php");
}
elseif($_REQUEST['spcl_value']=='AssignSubjectComb')
{
    if(sizeof(array_intersect($ArrOfMustOffer,$ArrOfCantOffer))>0)
    {
        new_alert('fa fa-warning', 'WARNING', 'Must Choose & Cant Choose Subject Details Should Be Unique...!', 'Red', 'close','','','');
        exit();
    }

    $SqlUpdate="update ExamSubOffer set IsActive='0' where EmIdIf='$EmId' and EmIdThen='$EmId' and EsIdIf='$SubMasterId' and IsActive='1' limit 1";
    $ResUpdate=fexecute($SqlUpdate);

    if(sizeof($ArrOfMustOffer)>0)
    {
        $PipeEsIdMust="|".implode("|",$ArrOfMustOffer)."|";
    }
    
    if(sizeof($ArrOfCantOffer)>0)
    {
        $PipeEsIdCant="|".implode("|",$ArrOfCantOffer)."|";
    }

    if(sizeof($ArrOfMustOffer)>0 or sizeof($ArrOfCantOffer)>0)
    {
        $SqlInsert="insert into ExamSubOffer (`EmIdIf`, `EmIdThen`, `EsIdIf`, `EsIdMust`, `EsIdCant`, `IsActive`, `EntryBy`, `EntryTime`, `EntryStat`) VALUES ('$EmId', '$EmId', '$SubMasterId', '$PipeEsIdMust', '$PipeEsIdCant', '1', '$login_id', '$CurrentTime', 'E')";
        $ResInsert=fexecute($SqlInsert);
    }
    ?><script>ajax_combo3("SubjectOfferAssignSave.php","#SubjectOfferAssign","#DivMustOffer","",".body_overlay","SubMustOffer")</script><?php
    if($ResInsert)
    {
        new_alert('fa fa-check', 'Success', 'Subject Must / Cant Choose Configuration Details Saved Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    elseif(!$ResInsert and sizeof($ArrOfMustOffer)==0 and sizeof($ArrOfCantOffer)==0)
    {
        new_alert('fa fa-check', 'Success', 'Subject Must / Cant Choose Configuration Details Removed Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Save Subject Must / Cant Choose Configuration Details...!', 'Red', 'close','','','','');
        exit();
    }
}
elseif($_REQUEST['spcl_value']=='EditMode')
{
    $SqlEditMode="select EsIdMust, EsIdCant from ExamSubOffer where EmIdIf='$EmId' and EmIdThen='$EmId' and EsIdIf='$SubMasterId' and IsActive='1' limit 1";
    $ResEditMode=fexecute($SqlEditMode);
    while($GetEditMode=farray_fetch($ResEditMode))
    {
        extract($GetEditMode);
        $ArrEditModeEsIdMust=array_filter(explode("|",$EsIdMust));
        $ArrEditModeEsIdCant=array_filter(explode("|",$EsIdCant));

        foreach($ArrEditModeEsIdMust as $SingleEditModeEsIdMust)
        {
            ?><script>$("#ArrOfMustOffer_<? echo $SingleEditModeEsIdMust; ?>").prop("checked", true);</script><?php
            ?><script>$("#ArrOfCantOffer_<? echo $SingleEditModeEsIdMust; ?>").prop('disabled',true);</script><?php
            ?><script>$("#ArrOfCantOffer_<? echo $SingleEditModeEsIdMust; ?>").hide();</script><?php
        }

        foreach($ArrEditModeEsIdCant as $SingleEditModeEsIdCant)
        {
            ?><script>$("#ArrOfCantOffer_<? echo $SingleEditModeEsIdCant; ?>").prop("checked", true);</script><?php
            ?><script>$("#ArrOfMustOffer_<? echo $SingleEditModeEsIdCant; ?>").prop('disabled',true);</script><?php
            ?><script>$("#ArrOfMustOffer_<? echo $SingleEditModeEsIdCant; ?>").hide();</script><?php
        }
    }
}
elseif($_REQUEST['spcl_value']=='CantChooseDisable')
{
    $ValueOfSubject=$_REQUEST['del_id'];
    ?>
    <script>
        if($('#ArrOfCantOffer_<? echo $ValueOfSubject; ?>').is(":checked"))
        {
            $('#ArrOfMustOffer_<? echo $ValueOfSubject; ?>').prop('disabled',true);
            $('#ArrOfMustOffer_<? echo $ValueOfSubject; ?>').hide();
        }
        else
        {
            $('#ArrOfMustOffer_<? echo $ValueOfSubject; ?>').prop('disabled',false);
            $('#ArrOfMustOffer_<? echo $ValueOfSubject; ?>').show();
        }
    </script>
    <?php
}
elseif($_REQUEST['spcl_value']=='MustChooseDisable')
{
    $ValueOfSubject=$_REQUEST['del_id'];
    ?>
    <script>
        if($('#ArrOfMustOffer_<? echo $ValueOfSubject; ?>').is(":checked"))
        {
            $('#ArrOfCantOffer_<? echo $ValueOfSubject; ?>').prop('disabled',true);
            $('#ArrOfCantOffer_<? echo $ValueOfSubject; ?>').hide();
        }
        else
        {
            $('#ArrOfCantOffer_<? echo $ValueOfSubject; ?>').prop('disabled',false);
            $('#ArrOfCantOffer_<? echo $ValueOfSubject; ?>').show();
        }
    </script>
    <?php
}
?>