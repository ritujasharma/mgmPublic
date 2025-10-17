<?php
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }
?><script>$(".abc").hide();</script><?php
?><script>$("#btn_print_atnd").hide();</script><?php
$ShowStudListFunc='ajax_combo3("AnsBarcodeListSave.php","#BarcodeAttend","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("AnsBarcodeListSave.php","#BarcodeAttend","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId","AnsChildEsId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
   
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AnsBarcodeListSave.php","#BarcodeAttend","#TdFaculty","",".body_overlay","ExamName")','','1');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","AnsChildEsId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AnsBarcodeListSave.php","#BarcodeAttend","#TdCourse","",".body_overlay","Faculty")','','','','1');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_branch","EmId","AnsChildEsId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
   
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1');
}

if($_REQUEST['spcl_value']=='Course1')
{
    $ArrBlank=["sel_college","sel_branch","EmId","AnsChildEsId"];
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
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("AnsBarcodeListSave.php","#BarcodeAttend","#TdBranch","",".body_overlay","Course2")','1');
}

if($_REQUEST['spcl_value']=='Course2')
{
    $ArrBlank=["sel_branch","EmId","AnsChildEsId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AnsBarcodeListSave.php","#BarcodeAttend","#TdExam","",".body_overlay","Branch")','','1');
}

if($_REQUEST['spcl_value']=='Branch')
{
    $ArrBlank=["EmId","AnsChildEsId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AnsBarcodeListSave.php","#BarcodeAttend","#TdSubject","",".body_overlay","Exam")','','','','1');
}

if($_REQUEST['spcl_value']=='Exam')
{
    $SqlExmSubExt="select EsId as ExtEsId from ExamSub where EsEmId=$EmId and EsThPr='EX' and EsType='E' and EntryStat=1";
    $ResExmSubExt=fexecute($SqlExmSubExt);
    while($GetExmSubExt=farray_fetch($ResExmSubExt))
    {
        extract($GetExmSubExt);
        $SqlExmSubTh="select EsId as ThEsId from ExamSub where EsEmId=$EmId and EsThPr='TH' and EsParent=$ExtEsId and EntryStat=1";
        $ResExmSubTh=fexecute($SqlExmSubTh);
        while($GetExmSubTh=farray_fetch($ResExmSubTh))
        {
            extract($GetExmSubTh);
            $ArrOfThEsId[]=$ThEsId;
        }
    }
    ?>
    <lable><b>Subject Details<font color='red'> *</font></b></label>
    <select name="AnsChildEsId" id="AnsChildEsId" class="form-control input-sm" onchange='ajax_combo3("AnsBarcodeListSave.php","#BarcodeAttend","#StudentMarksList","",".body_overlay","ShowStudList");' style="margin-top:5px;">
    <option value="">Select</option>
    <?php
    $SqlExamSubIsAns="select EsId, EsPSubId from ExamSub where EsEmId='$EmId' and CfEndOfSub='Y' and EntryStat='1'";
    $ResExamSubIsAns=fexecute($SqlExamSubIsAns);
    while($GetExamSubIsAns=farray_fetch($ResExamSubIsAns))
    {
        extract($GetExamSubIsAns);
        $SingleChildEsId=GetChildEsId($EsId);
        foreach($ArrOfThEsId as $SingleThEsId)
        {
            if(strpos($SingleChildEsId,"|".$SingleThEsId."|")!==false)
            {
                $SingleChildEsNm=GetMasterName('ExamSub',$EsPSubId)."|".implode("|",GetHeaderName($SingleChildEsId,'','1'));
                ?><option value="<?php echo $SingleChildEsId; ?>"><?php echo $SingleChildEsNm; ?></option><?php
            }
        }
    }
    ?>
    </select>
    <?php
}

if($_REQUEST['spcl_value']=='ShowStudList')
{
    ?>
    <script>
        $(".abc").show();
        $("#btn_print_atnd").show();
    </script>
    <?php
    include("AnsBarcodeListTbl.php");
}
?>