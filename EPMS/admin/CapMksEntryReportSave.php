<?php
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

$AnsExmBarcode=trim(substr($AnsExmBarcode,1));
if($_GET['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty", "sel_level", "sel_course", "sel_branch", "EmId", "AnsChildEsId", "Exminr"];
    foreach($ArrBlank as $Element) {?><script>$("#<?php echo $Element;?>").val("");$( "#res" ).empty();</script><?php } ?>
    <script>$( "#res" ).empty();</script><?php

    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("CapMksEntryReportSave.php","#CapMksEntryReport","#SaveMsg","",".body_overlay","ExamName")','','1');
}
elseif($_GET['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty", "sel_level", "sel_course", "sel_branch", "EmId", "AnsChildEsId", "Exminr"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }?>
    <script>$( "#res" ).empty();</script><?php
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course", "sel_branch", "EmId", "AnsChildEsId", "Exminr"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_course("and CfFcId='$sel_faculty'","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("CapMksEntryReportSave.php","#CapMksEntryReport","#TdBranch","",".body_overlay","Course")','','','','1');
}
elseif($_GET['spcl_value']=='Course')
{
    
    $ArrBlank=["sel_branch", "EmId", "AnsChildEsId", "Exminr"];
    foreach($ArrBlank as $Element){ ?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("CapMksEntryReportSave.php","#CapMksEntryReport","#TdExam","",".body_overlay","Branch")','','1');
}
elseif($_GET['spcl_value']=='Branch')
{
    $ArrBlank=["EmId", "AnsChildEsId", "Exminr"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("CapMksEntryReportSave.php","#CapMksEntryReport","#TdSubDetails","",".body_overlay","Exam")','','','','1'); 
}
elseif($_GET['spcl_value']=='Exam')
{   
    $ArrBlank=["AnsChildEsId", "Exminr"];
    foreach($ArrBlank as $Element) {?><script>$("#<?php echo $Element;?>").val("");$( "#res" ).empty();</script><?php } ?>
    <script>$( "#res" ).empty();</script>
    <lable><b>Subject Details<font color='red'> *</font></b></label>
    <select name="AnsChildEsId" id="AnsChildEsId" class="form-control input-sm" onchange='ajax_combo3("CapMksEntryReportSave.php","#CapMksEntryReport","#SaveMsg","",".body_overlay","Examiner");' style="margin-top:5px;">
        <option value="">Select</option>
        <?php
        $SqlExamSubIsAns="select EsId, EsPSubId from ExamSub where EsEmId='$EmId' and CfIsAns='1' and EntryStat='1'";
        $ResExamSubIsAns=fexecute($SqlExamSubIsAns);
        while($GetExamSubIsAns=farray_fetch($ResExamSubIsAns))
        {
            extract($GetExamSubIsAns);
            $SingleChildEsId=GetChildEsId($EsId);
            $SingleChildEsNm=GetMasterName('ExamSub',$EsPSubId)."|".implode("|",GetHeaderName($SingleChildEsId,'','1'));
            ?><option value="<?php echo $SingleChildEsId; ?>"><?php echo $SingleChildEsNm; ?></option><?php
        } 
        ?>
    </select>
    <?php
}
elseif($_REQUEST['spcl_value']=='Examiner')
{
    $ArrBlank=["Exminr"];
    foreach($ArrBlank as $Element) {?><script>$("#<?php echo $Element;?>").val("");$( "#res" ).empty();</script><?php } ?>
    <script>$( "#res" ).empty();</script><?php
}
elseif($_REQUEST['spcl_value']=='Examiner1')
{
    ?><script>$( "#res" ).empty();</script><?php
}
elseif($_REQUEST['spcl_value']=='AnsSheet1')
{
    include("CapMksEntryReportTbl.php");
}
?>