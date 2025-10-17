<script>$("#BtnSave").hide();</script>
<?php
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $sel_college=$CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

$ShowStudListFunc='ajax_combo3("StuDegreeCertiSave.php","#BarcodeAttend","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("StuDegreeCertiSave.php","#BarcodeAttend","#TdBranch","",".body_overlay","Course2")';
}
elseif($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
   
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StuDegreeCertiSave.php","#BarcodeAttend","#TdFaculty","",".body_overlay","ExamName")','','1');
    exit();
}
elseif($_REQUEST['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty","sel_course","sel_branch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StuDegreeCertiSave.php","#BarcodeAttend","#TdCourse","",".body_overlay","Faculty")','','','','1');
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_branch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
   
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1');
}
elseif($_REQUEST['spcl_value']=='Course1')
{
    $ArrBlank=["sel_college","sel_branch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("StuDegreeCertiSave.php","#BarcodeAttend","#TdBranch","",".body_overlay","Course2")','1');
}
elseif($_REQUEST['spcl_value']=='Course2')
{
    $ArrBlank=["sel_branch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("StuDegreeCertiSave.php","#BarcodeAttend","#StudentList","",".body_overlay","StudentList")','','1');
}
elseif($_REQUEST['spcl_value']=='StudentList' and $sel_branch!='')
{
    ?><script>$("#BtnSave").show();</script><?php
    include("StuDegreeCertiTbl.php");
}
elseif($_REQUEST['spcl_value']=='SaveApproval' and $sel_branch!='')
{
    ?><script>$("#BtnSave").show();</script><?php
    $InsertCounter=0;
    foreach($HidAllRgNo as $HidIndex => $SingleRgNo)
    {
        $SingleRoll=$HidAllRoll[$HidIndex];
        $SingleEfId=$HidAllEfId[$HidIndex];
        $SingleAfId=$HidAllAfId[$HidIndex];
        $SingleForm=$HidAllForm[$HidIndex];
        $SingleDetails=$HidAllDetails[$HidIndex];
        $SingleAutoId=$HidAllAutoId[$HidIndex];

        if(in_array($SingleRgNo,$ApprovDegCert))
        {
            $EntryStatus=1;
            $EntryFlag='S';
            $CertNo=$SingleAfId;
        }
        else{
            $EntryStatus=0;
            $EntryFlag='N';
            $CertNo='';
        }
        
        if($SingleAutoId=='')
        {
            $ArrayOfData=array(
                "FormNo"=>$SingleForm,
                "AfId"=>$SingleAfId,
                "EfId"=>$SingleEfId,
                "PublishDate"=>$CurrentDate,
                "CertNo"=>$CertNo,
                "CTime"=>$CurrentTime,
                "UTime"=>$CurrentTime,
                "CBy"=>$login_id,
                "UBy"=>$login_id
                );
    
            $CertInfo=json_encode($ArrayOfData);
            if($InsertCounter==0)
            {
                $SqlInsert="INSERT IGNORE INTO `CertForms`(`Id`, `CertId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `RgNo`, `CertInfo`, `EntryStatus`, `EntryFlag`) values ('', '$CertId', '$sel_session', '$ExmId', '$EmId', '$sel_college', '$SingleRgNo', '$CertInfo', '$EntryStatus', '$EntryFlag')";
            }
            else{
                $SqlInsert=$SqlInsert.", ('', '$CertId', '$sel_session', '$ExmId', '$EmId', '$sel_college', '$SingleRgNo', '$CertInfo', '$EntryStatus', '$EntryFlag')";
            }
            $InsertCounter++;
        }
        else{
            $SingleDetails=json_decode($SingleDetails,true);
            $SingleDetails['UTime']=$CurrentTime;
            $SingleDetails['UBy']=$login_id;
            $SingleDetails['CertNo']=$SingleAfId;
            $CertInfo=json_encode($SingleDetails);
            $SqlUpdCertInfo="update CertForms set EntryStatus=$EntryStatus, EntryFlag='$EntryFlag', CertInfo='$CertInfo' where Id=$SingleAutoId limit 1";
            $ResUpdCertInfo=fexecute($SqlUpdCertInfo);
        }
        
    }

    $ResInsert=fexecute($SqlInsert);
    ?><script>ajax_combo3("StuDegreeCertiSave.php","#BarcodeAttend","#StudentList","",".body_overlay","StudentList")</script><?php
    if($ResInsert or $ResUpdCertInfo)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Degree Certificate Apprval Saved Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Degree Certificate Apprval Failed...!', 'Red', 'close','','','');
        exit();
    }
}
?>