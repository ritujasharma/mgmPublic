<?php
session_start();
$LoginId=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$CurrentTime=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$AnsExmBarcode=trim(substr($AnsExmBarcode,1));
?>
<script>$("#BtnPrint").hide();</script>
<script>$("#BtnNE").hide();</script>
<?php
if($_GET['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty", "sel_level", "sel_course", "sel_branch", "EmId", "AnsChildEsId", "Exminr"];
    foreach($ArrBlank as $Element) {?><script>$("#<?php echo $Element;?>").val("");</script><?php }

    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("OaeAssignAnswersheetSave.php","#AssignAnswersheet","#SaveMsg","",".body_overlay","ExamName")','','1');
}
elseif($_GET['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty", "sel_level", "sel_course", "sel_branch", "EmId", "AnsChildEsId", "Exminr"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course", "sel_branch", "EmId", "AnsChildEsId", "Exminr"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_course("and CfFcId='$sel_faculty'","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("OaeAssignAnswersheetSave.php","#AssignAnswersheet","#TdBranch","",".body_overlay","Course")','','','','1');
}
elseif($_GET['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch", "EmId", "AnsChildEsId", "Exminr"];
    foreach($ArrBlank as $Element){ ?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("OaeAssignAnswersheetSave.php","#AssignAnswersheet","#TdExam","",".body_overlay","Branch")','','1');
}
elseif($_GET['spcl_value']=='Branch')
{
    $ArrBlank=["EmId", "AnsChildEsId", "Exminr"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("OaeAssignAnswersheetSave.php","#AssignAnswersheet","#TdSubDetails","",".body_overlay","Exam")','','','','1'); 
}
elseif($_GET['spcl_value']=='FLushExaminer')
{
    $ArrBlank=["Exminr"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
}
elseif($_GET['spcl_value']=='Exam')
{   
    if($EmId!='')
    {
        ?>
        <script>$("#BtnPrint").show();</script>
        <script>$("#BtnNE").show();</script>
        <?php
    }
    
    $ArrBlank=["AnsChildEsId", "Exminr"];
    foreach($ArrBlank as $Element) {?><script>$("#<?php echo $Element;?>").val("");</script><?php } ?>
    <lable><b>Subject Details<font color='red'> *</font></b></label>
    <select name="AnsChildEsId" id="AnsChildEsId" class="form-control input-sm" style="margin-top:5px;" onchange='ajax_combo3("OaeAssignAnswersheetSave.php","#AssignAnswersheet","#SaveMsg","",".body_overlay","FLushExaminer")'>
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
elseif($_GET['spcl_value']=='ShowExaminerData' or $_GET['spcl_value']=='ShowTeachers'){
    ?>
    <script>ajax_combo3("OaeAssignAnswersheetSave.php","#AssignAnswersheet","#ShowAnsSheetData","",".body_overlay","ShowExaminers");</script>
    <?php
    include("OaeAssignAnswersheetTeacherList.php");
}
elseif($_GET['spcl_value']=='AssignExaminer')
{
    $ArrOfHtml=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','AnsChildEsId','Exminr'];
    foreach($ArrOfHtml as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			exit();
		}
	}

    if(sizeof($ArrOfExaminers)==0){
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One Examiner...!', 'Red', 'close','','','',$HtmlEle);
		exit();
    }

    $ArrOfAnsChildEsId=array_unique(array_filter(explode('|',$AnsChildEsId)));
    $IndexOfEndEsId=sizeof($ArrOfAnsChildEsId);
    $EsId=$ArrOfAnsChildEsId[1];
    $EndEsId=$ArrOfAnsChildEsId[$IndexOfEndEsId];

    foreach($ArrOfExaminers as $SingleExaminer){
        $SqlInsert="insert into  `OeAsgnSb` (`SnNo`, `ExmId`, `EmId`, `EsId`, `EndEsId`, `Paper`, `Section`, `TchrId`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$sel_session', '$ExmId', '$EmId', '$EsId', '$EndEsId', '0', '0', '$SingleExaminer', '1', '$LoginId', '$CurrentTime')";
        $ResInsert=fexecute($SqlInsert);
    }
    ?>
    <script>ajax_combo3("OaeAssignAnswersheetSave.php","#AssignAnswersheet","#ShowAnsSheetData","",".body_overlay","ShowExaminers");</script>
    <?php
    new_alert('fa fa-success', 'Success', 'Examiner Assignement Done Successfully...!', 'Green', 'close','','','','');
    exit();
}
elseif($_GET['spcl_value']=='ShowExaminers')
{
    include("OaeAssignAnswersheetSaveExmnrList.php");
}
?>