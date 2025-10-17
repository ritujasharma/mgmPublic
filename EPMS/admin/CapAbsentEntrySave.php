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
    $ArrBlank=["ExmId","sel_faculty", "sel_level", "sel_course", "sel_branch", "EmId", "AnsChildEsId", "EfRollNo"];
    foreach($ArrBlank as $Element) {?><script>$("#<?php echo $Element;?>").val("");</script><?php }

    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("CapAbsentEntrySave.php","#CapAbsentEntry","#SaveMsg","",".body_overlay","ExamName")','','1');
}
elseif($_GET['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty", "sel_level", "sel_course", "sel_branch", "EmId", "AnsChildEsId", "EfRollNo"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course", "sel_branch", "EmId", "AnsChildEsId", "EfRollNo"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_course("and CfFcId='$sel_faculty'","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("CapAbsentEntrySave.php","#CapAbsentEntry","#TdBranch","",".body_overlay","Course")','','','','1');
}
elseif($_GET['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch", "EmId", "AnsChildEsId", "EfRollNo"];
    foreach($ArrBlank as $Element){ ?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("CapAbsentEntrySave.php","#CapAbsentEntry","#TdExam","",".body_overlay","Branch")','','1');
}
elseif($_GET['spcl_value']=='Branch')
{
    $ArrBlank=["EmId", "AnsChildEsId", "EfRollNo"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("CapAbsentEntrySave.php","#CapAbsentEntry","#TdSubDetails","",".body_overlay","Exam")','','','','1'); 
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
    
    $ArrBlank=["AnsChildEsId", "EfRollNo"];
    foreach($ArrBlank as $Element) {?><script>$("#<?php echo $Element;?>").val("");</script><?php } ?>
    <lable><b>Subject Details<font color='red'> *</font></b></label>
    <select name="AnsChildEsId" id="AnsChildEsId" class="form-control input-sm" onchange='ajax_combo3("CapAbsentEntrySave.php","#CapAbsentEntry","#AbsenteeReport","",".body_overlay","SeatNo");' style="margin-top:5px;">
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
elseif($_REQUEST['spcl_value']=='SeatNo')
{
    ?>
    <script>$("#BtnPrint").show();</script>
    <script>$("#BtnNE").show();</script>
    <?php
    $ArrBlank=["EfRollNo"];
    foreach($ArrBlank as $Element) {?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    if($AnsChildEsId!='')
    {
        include("CapAbsentEntryTbl.php");
    }
}
elseif($_REQUEST['spcl_value']=='SearchSeatNo')
{
    ?>
    <script>$("#BtnPrint").show();</script>
    <script>$("#BtnNE").show();</script>
    <?php
    $SqlExamForms="select EfId, EfAprEsId, EfResult, EfRgId, EfCgId, AfId from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfRollNo='$EfRollNo' limit 1";
    $ResExamForms=fexecute($SqlExamForms);
    $GetExamForms=farray_fetch($ResExamForms);
    extract($GetExamForms);
    $ArrOfAnsChildEsId=array_filter(explode("|",$AnsChildEsId));
    $sel_subject=$ArrOfAnsChildEsId[1];
	
	$CheckNotElgSub=get_val("select ElgId from CtStuWrkFlwElgMaster where ElgStat=1 and  ExmId=$ExmId and EmId=$EmId and WrkFlwId=5 and Extra1 like '%|$sel_subject|%' limit 1","ElgId");
	
    if($EfId=='')
    {
        new_alert('fa fa-check', 'WARNING', 'Please Enter Valid Roll No...!', 'Red', 'close','','','','EfRollNo','EfRollNo');
        exit();
    }
    elseif(strpos($EfAprEsId,$sel_subject)==false or $CheckNotElgSub=='')
    {
        new_alert('fa fa-check', 'WARNING', 'Please Select Valid Subject Details...!', 'Red', 'close','','','','EfRollNo','EfRollNo');
        exit();
    }
    else
    {
		//code to check whether marks are already entered or not?
        $GetMarks=get_val("select ObtMarks from CtStuMarksMaster where ExmId='$ExmId' and EmId='$EmId' and RgNo='$EfRgId' and ChildEsId='$AnsChildEsId' and EntryFlag='E' limit 1","ObtMarks");
        if($GetMarks!='')
        {   
            new_alert('fa fa-check', 'WARNING', 'Entry For This Combination Is Alreday Available...!', 'Red', 'close','','','','EfRollNo','EfRollNo');
            exit();
        }
        else 
        {
            $IpsAddress=$_SESSION['IpsAddress'];
            $EndOfSeq=end($ArrOfAnsChildEsId);
            $Marks=-11.11;
            $PassFailStat0;

            $SqlExamSub="select EsPassMarks, EsMaxMarks from ExamSub where EsId='$EndOfSeq' limit 1";
            $ResExamSub=fexecute($SqlExamSub);
            $GetExamSub=farray_fetch($ResExamSub);
            extract($GetExamSub);

            $ExmSrNo=GetExmSrNo($ExmId);
            $SnSrNo=GetSnSrNo($sel_session);
            $GroupMasters=GroupDetails($sel_session,$ExmId,$ExmSrNo,$EmId);
            $ArrayOfSubIntExtId=SubjectIntExtId($EmId,'E');
            $ChildSeq="CAP_AB";

            //Function To Insert Student Marks...
            $ResInsCtStuMarkEntry=InsertMarks($sel_session, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $sel_subject, $AnsChildEsId, $ChildSeq, $EfCgId, $EfRgId, $AfId, $EfId, $Marks, $EsPassMarks, $EsMaxMarks, $Grace, $PassFailStat, $login_id, $CurrentTime, $ThfMarks, $IsReval, 'Y', 'N', $IpsAddress, $MacAddress);
                    
            MarksCalculation($sel_session,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$sel_subject,$EndOfSeq,$AnsChildEsId,$EfRgId,$AfId,$EfId,$EfCgId,$CurrentTime,'',$GroupMasters,'I',$ArrayOfSubIntExtId);
            ?><script>ajax_combo3("CapAbsentEntrySave.php","#CapAbsentEntry","#AbsenteeReport","",".body_overlay","SeatNo");</script><?php
            new_alert('fa fa-check', 'SUCCESS', 'Absent Entry Done Successfully...!', 'Green', 'close','','','','EfRollNo','EfRollNo');
            exit();
        }
    }
}
?>