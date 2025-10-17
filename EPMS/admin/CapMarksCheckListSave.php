<?php
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }
?>
<script>$("#BtnPrint1").hide();</script>
<script>$("#BtnPrint2").hide();</script>
<script>$("#BtnPrint3").hide();</script>
<script>$("#BtnPrint4").hide();</script>
<script>$("#BtnPrint5").hide();</script>
<?php
if($_GET['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty", "sel_level", "sel_course", "sel_branch", "EmId", "AnsChildEsId", "sel_subject"];
    foreach($ArrBlank as $Element) {?><script>$("#<?php echo $Element;?>").val("");</script><?php }

    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("CapMarksCheckListSave.php","#CapMarksChecklistRpt","#SaveMsg","",".body_overlay","ExamName")','','1');
}
elseif($_GET['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty", "sel_level", "sel_course", "sel_branch", "EmId", "AnsChildEsId", "sel_subject"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course", "sel_branch", "EmId", "AnsChildEsId", "sel_subject"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_course("and CfFcId='$sel_faculty'","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("CapMarksCheckListSave.php","#CapMarksChecklistRpt","#TdBranch","",".body_overlay","Course")','','','','1');
}
elseif($_GET['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch", "EmId", "AnsChildEsId", "sel_subject"];
    foreach($ArrBlank as $Element){ ?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("CapMarksCheckListSave.php","#CapMarksChecklistRpt","#TdExam","",".body_overlay","Branch")','','1');
}
elseif($_GET['spcl_value']=='Branch')
{
    $ArrBlank=["EmId", "AnsChildEsId", "sel_subject"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("CapMarksCheckListSave.php","#CapMarksChecklistRpt","#CheckListResp","",".body_overlay","Exam")','','','','1'); 
}
elseif($_GET['spcl_value']=='Exam')
{
    $ArrBlank=["sel_subject"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    if($EmId!='')
    {
        ?>
        <script>
            $("#BtnPrint1").show();
            $("#BtnPrint2").show();
            $("#BtnPrint3").show();
            $("#BtnPrint5").show();
            ajax_combo3("CapMarksCheckListSave.php","#CapMarksChecklistRpt","#TdSubject","",".body_overlay","Subject");
        </script>
        <?php
    }
}
elseif($_GET['spcl_value']=='Subject')
{
    $ArrBlank=["sel_subject"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    if($EmId!='')
    {
        ?>
        <script>
            $("#BtnPrint1").show();
            $("#BtnPrint2").show();
            $("#BtnPrint3").show();
            $("#BtnPrint5").show();
        </script>
        <?php
        select_subject("1","","","form-control input-sm",$disabled,"",'ajax_combo3("CapMarksCheckListSave.php","#CapMarksChecklistRpt","#CheckListResp","",".body_overlay","SubjectWiseCheckList")');
    }
}
elseif($_GET['spcl_value']=='SubjectWiseCheckList' and $EmId!='')
{
    ?>
    <script>
        $("#BtnPrint1").show();
        $("#BtnPrint2").show();
        $("#BtnPrint3").show();
        $("#BtnPrint5").show();
    </script>
    <?php

    if($sel_subject!='')
    {
        ?><script> $("#BtnPrint4").show(); </script><?php
    }
}
?>