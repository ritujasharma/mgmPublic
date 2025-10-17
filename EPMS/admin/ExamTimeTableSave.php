<?php
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }
?>
<script>$("#Entpdf").hide();</script>
<?
if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExamTimeTableSave.php","#ExamTimeTable","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ExamTimeTableSave.php","#ExamTimeTable","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    ?><script>$("#Entpdf").show();</script><?
    $ArrBlank=["sel_course","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ExamTimeTableSave.php","#ExamTimeTable","#TdBranch","",".body_overlay","Course")');
}

if($_REQUEST['spcl_value']=='Course')
{
    ?><script>$(".abc").hide();</script><?
    ?><script>$("#Entpdf").show();</script><?
    $ArrBlank=["sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ExamTimeTableSave.php","#ExamTimeTable","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    ?><script>$("#Entpdf").show();</script><?
    $ArrBlank=["EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ExamTimeTableSave.php","#ExamTimeTable","#SubjectList","",".body_overlay","ShowSubjectList")');
}

if($_REQUEST['spcl_value']=='ShowSubjectList')
{
    ?><script>$(".abc").hide();</script><?
    if($EmId!="")
    {
        ?><script>$(".abc").show();</script><?
        ?><script>$("#Entpdf").show();</script><?
    }
    require("ExamTimeTableTbl.php");
}

if($_REQUEST['spcl_value']=='ShowDays')
{
    $del_id=$_REQUEST['del_id'];
    echo date("l",strtotime($del_id));
}
if($_REQUEST['spcl_value']=='SaveTimeTable')
{
    $ValidArray=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }
	
    foreach($ArrEsId as $Index => $SEsId)
    {
        $PEsId=$ArrPprEsId[$Index];
        $Date="D_".$SEsId."_".$PEsId;
        $FrmTime="FrmTime_".$SEsId."_".$PEsId;
        $ToTime="ToTime_".$SEsId."_".$PEsId;
		
        if($$Date=="" or $$FrmTime=="" or $$ToTime=="")
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Fill All The Fields...!', 'Red', 'close');
		    exit();
        }
    }

    
    unset($ArrSerialNoVal);
    unset($ArrUniqueSrNo);
    foreach($ArrEsId as $Index => $SEsId)
    {
        $PEsId=$ArrPprEsId[$Index];
        $ChkSerialNo="SerialNo_".$SEsId."_".$PEsId;
        $ArrSerialNoVal[]=$$ChkSerialNo;
    }
    $ArrUniqueSrNo=array_unique($ArrSerialNoVal);
    if(sizeof($ArrSerialNoVal)!=sizeof($ArrUniqueSrNo) and EXM_TIME_TBL=="IS_EXM_LVL")
    {
        new_alert('fa fa-warning', 'WARNING', 'Duplicate Serial No Found...!', 'Red', 'close'); exit();
    }

    foreach($ArrEsId as $Index => $SEsId)
    {
        $PEsId=$ArrPprEsId[$Index];
        $ChildEsId=GetChildEsId($PEsId);
        $ChkTimeMaster=get_val("select ExmTimeId from CtExmTimeMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$SEsId'  and ChildEsId='$ChildEsId' limit 1","ExmTimeId");
       
        $Date="D_".$SEsId."_".$PEsId;
        $SerialNo="SerialNo_".$SEsId."_".$PEsId;
        $oldSerialNo="OldSerialNo_".$SEsId."_".$PEsId;
        $OldDate="OldD_".$SEsId."_".$PEsId;
        $FrmTime="FrmTime_".$SEsId."_".$PEsId;
        $OldFrmTime="OldFrmTime_".$SEsId."_".$PEsId;
        $ToTime="ToTime_".$SEsId."_".$PEsId;
        $OldToTime="OldToTime_".$SEsId."_".$PEsId;
        
        $DateF=$$Date;
        $SerialNoVal=$$SerialNo;
        $oldSerialNoVal=$$oldSerialNo;
        $OldDateF=$$OldDate;
        $FrmTimeF=$$FrmTime;
        $OldFrmTimeF=$$OldFrmTime;
        $ToTimeF=$$ToTime;
        $OldToTimeF=$$OldToTime;

        if($ChkTimeMaster=="")
        {
            $InsCtExmTimeMaster="insert into CtExmTimeMaster (`SnNo`, `ExmId`, `EmId`, `EsId`, `ChildEsId`, `ExmDate`, `ExmFrmTime`, `ExmToTime`, `EntryFlag`, `EntryUser`, `EntryTime`,`EsSrNo`) values ('$sel_session', '$ExmId', '$EmId', '$SEsId', '$ChildEsId', '$DateF', '$FrmTimeF', '$ToTimeF', 'E', '$login_id', '$CurrentTime','$SerialNoVal')";
            $ResCtExmTimeMaster=fexecute($InsCtExmTimeMaster);
        }
        else
        {
            if($DateF!=$OldDateF or $FrmTimeF!=$OldFrmTimeF or $ToTimeF!=$OldToTimeF or $oldSerialNoVal!=$SerialNoVal)
            {
               $UpdCtExmTimeMaster="update CtExmTimeMaster set ExmDate='$DateF', ExmFrmTime='$FrmTimeF', ExmToTime='$ToTimeF',EsSrNo='$SerialNoVal' where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$SEsId' and ChildEsId='$ChildEsId' limit 1";
                $ResUpdCtExmTimeMaster=fexecute($UpdCtExmTimeMaster);
            }
            else 
            {
                ++$DuplicateCounter;
            }
        }
    }
    
    ?><script>
        ajax_combo3("ExamTimeTableSave.php","#ExamTimeTable","#SubjectList","",".body_overlay","ShowSubjectList");
    </script><?

    if($ResCtExmTimeMaster or $ResUpdCtExmTimeMaster)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Exam Timetable Details Saved Successfully...!', 'Green', 'close');
		exit();
    }
    elseif($DuplicateCounter==sizeof($ArrEsId))
    {
        new_alert('fa fa-warning', 'WARNING', 'Exam Time Table Details Already Exists...!', 'Red', 'close');
		exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Exam Timetable Details...!', 'Red', 'close');
		exit();
    }
}
?>