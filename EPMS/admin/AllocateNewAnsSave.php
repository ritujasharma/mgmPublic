<?php
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

$AnsExmBarcode=trim(substr($AnsExmBarcode,1));
if($_GET['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty", "sel_level", "sel_course", "sel_branch", "EmId", "AnsChildEsId", "SwapSeatNo", "AnsExmBarcode"];
    foreach($ArrBlank as $Element) {?><script>$("#<?php echo $Element;?>").val("");$( "#res" ).empty();</script><?php } ?>
    <script>$( "#res" ).empty();</script><?php

    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AllocateNewAnsSave.php","#AllocateNewAns","#SaveMsg","",".body_overlay","ExamName")','','1');
}
elseif($_GET['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty", "sel_level", "sel_course", "sel_branch", "EmId", "AnsChildEsId", "SwapSeatNo", "AnsExmBarcode"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }?>
    <script>$( "#res" ).empty();</script><?php
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course", "sel_branch", "EmId", "AnsChildEsId", "SwapSeatNo", "AnsExmBarcode"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_course("and CfFcId='$sel_faculty'","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("AllocateNewAnsSave.php","#AllocateNewAns","#TdBranch","",".body_overlay","Course")','','','','1');
}
elseif($_GET['spcl_value']=='Course')
{
    
    $ArrBlank=["sel_branch", "EmId", "AnsChildEsId", "SwapSeatNo", "AnsExmBarcode"];
    foreach($ArrBlank as $Element){ ?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AllocateNewAnsSave.php","#AllocateNewAns","#TdExam","",".body_overlay","Branch")','','1');
}
elseif($_GET['spcl_value']=='Branch')
{
    $ArrBlank=["EmId", "AnsChildEsId", "SwapSeatNo", "AnsExmBarcode"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AllocateNewAnsSave.php","#AllocateNewAns","#TdSubDetails","",".body_overlay","Exam")','','','','1'); 
}
elseif($_GET['spcl_value']=='Exam')
{   
    $ArrBlank=["AnsChildEsId", "SwapSeatNo", "AnsExmBarcode"];
    foreach($ArrBlank as $Element) {?><script>$("#<?php echo $Element;?>").val("");$( "#res" ).empty();</script><?php } ?>
    <script>$( "#res" ).empty();</script>
    <lable><b>Subject Details<font color='red'> *</font></b></label>
    <select name="AnsChildEsId" id="AnsChildEsId" class="form-control input-sm" onchange='ajax_combo3("AllocateNewAnsSave.php","#AllocateNewAns","#SaveMsg","",".body_overlay","AnsSheet1");' style="margin-top:5px;">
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
elseif($_REQUEST['spcl_value']=='AnsSheet1')
{
    $ArrBlank=["SwapSeatNo", "AnsExmBarcode"];
    foreach($ArrBlank as $Element) {?><script>$("#<?php echo $Element;?>").val("");$( "#res" ).empty();</script><?php } ?>
    <script>$( "#res" ).empty();</script><?php
}
elseif($_REQUEST['spcl_value']=='SearchAns')
{
    ?>
    <script>
        $("#ShowData").show();
    </script>
    <?php
    $ArrOfHtmlEle=["sel_session","ExmId","sel_faculty", "sel_course", "sel_branch", "EmId", "AnsChildEsId", "SwapSeatNo", "AnsExmBarcode"];
    $ArrOfHtmlCap=['Academic Year','Examination','Faculty','Course','Branch','Exam','Subject Details','Seat No','Answersheet BNo.'];
    foreach($ArrOfHtmlEle as $Index1 => $SingleHtml)
    {
        if($$SingleHtml=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter '.$ArrOfHtmlCap[$Index1].'...!', 'Red', 'close','','','',$SingleHtml);
            exit();
        }
    }

    $CheckSeatNo=get_val("select EfRgId from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfRollNo='$SwapSeatNo' limit 1","EfRgId");
    if($CheckSeatNo=='')
    {
        new_alert('fa fa-check', 'WARNING', 'Please Select / Enter Valid Seat No...!', 'Red', 'close','','','',$SingleHtml);
        exit();
    }
    
    $CheckBNoInAnsData=get_val("select AnsId from AnsExmPrintMaster where ExmId='$ExmId' and AnsExmBarcode='$AnsExmBarcode' and AnsStat='1' limit 1","AnsId");
    if($CheckBNoInAnsData!='')
    {
        new_alert('fa fa-check', 'WARNING', 'Answersheet Is Already In Use...!', 'Red', 'close','','','',$SingleHtml);
        exit();
    }

    $SqlBufferDetails="select AnsBatchNo as AnsBNo, AnsBufId, AnsSerialNo as AnsSrNo, AnsUniqBarcode from AnsBufferMaster where AnsExmBarcode='$AnsExmBarcode' and AnsStat='1' and AnsUsed='0' limit 1";
    $ResBufferDetails=fexecute($SqlBufferDetails);
    $GetBufferDetails=farray_fetch($ResBufferDetails);
    extract($GetBufferDetails);

    if($AnsBufId=='')
    {
        new_alert('fa fa-check', 'WARNING', 'Entered Barcode Not Found In Buffer Data...!', 'Red', 'close','','','',$SingleHtml);
        exit();
    }

    include("AllocateNewAnsTbl.php");
    ?><script>$("#btn_search").prop('disabled',true); $("#btn_swap").prop('disabled',false);</script><?php
}
elseif($_REQUEST['spcl_value']=='AllocateAns')
{
    $ArrOfHtmlEle=["sel_session","ExmId","sel_faculty", "sel_course", "sel_branch", "EmId", "AnsChildEsId", "SwapSeatNo", "AnsExmBarcode"];
    $ArrOfHtmlCap=['Academic Year','Examination','Faculty','Course','Branch','Exam','Subject Details','Seat No','Answersheet BNo.'];
    foreach($ArrOfHtmlEle as $Index1 => $SingleHtml)
    {
        if($$SingleHtml=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter '.$ArrOfHtmlCap[$Index1].'...!', 'Red', 'close','','','',$SingleHtml);
            exit();
        }
    }

    if($HidAnsExmBarcode==$AnsExmBarcode and $HidAnsSrNo==$AnsSrNo and $HidAnsUniqBarcode==$AnsUniqBarcode and $HidAnsExmBarcode==$AnsExmBarcode)
    {
        $CheckData=get_val("select AnsId from AnsExmPrintMaster where ExmId='$ExmId' and EmId='$EmId' and ChildEsId='$AnsChildEsId' and EfRollNo='$SwapSeatNo' and CapCentId='0' limit 1","AnsId");
        if($CheckData!='')
        {
            $SqlUpdateBufffer="update AnsExmPrintMaster set AnsBNo='$HidAnsBNo', AnsSrNo='$HidAnsSrNo', AnsExmBarcode='$HidAnsExmBarcode', AnsUniqBarcode='$HidAnsUniqBarcode', AnsIsBuffer=AnsIsBuffer+1 where ExmId='$ExmId' and EmId='$EmId' and ChildEsId='$AnsChildEsId' and EfRollNo='$SwapSeatNo' and CapCentId='0' limit 1";
            $ResUpdateBuffer=fexecute($SqlUpdateBufffer);
            if($ResUpdateBuffer)
            {
                $UpdateStatusOfBuffer="update AnsBufferMaster set AnsUsed='1' where AnsUsed='0' and AnsStat='1' and AnsExmBarcode='$HidAnsExmBarcode' limit 1";
                $ResultStatusOfBuffer=fexecute($UpdateStatusOfBuffer);
            }
        }
        ?>
        <script>
            $("#ShowData").hide();
            $("#SwapSeatNo").val('');
            $("#AnsExmBarcode").val('');
            $("#btn_search").prop('disabled',false);
            $("#btn_swap").prop('disabled',true);
        </script>
        <?php
        if($ResUpdateBuffer and $ResultStatusOfBuffer)
        {
            new_alert('fa fa-check', 'Success', 'Answersheet Allocation Done Successfully...!', 'Green', 'close','','','');
            exit();
        }
        elseif($CheckData=='')
        {
            new_alert('fa fa-check', 'Success', 'Answersheet Record For This Seat No. Not Found In Answersheet Data. Kindly Check...!', 'Green', 'close','','','');
            exit();
        }
        else
        {
            new_alert('fa fa-check', 'Success', 'Answersheet Allocation Failed, Please Try Again...!', 'Green', 'close','','','');
            exit();
        }
    }
    else 
    {
        new_alert('fa fa-check', 'WARNING', 'Something Went Wrong, Please Try Again Refreshing The Page', 'Red', 'close','','','');
        exit();
    }
}
elseif($_REQUEST['spcl_value']=='Reset')
{
    ?>
    <script>
        $("#ShowData").show();
        $("#btn_search").prop('disabled',false);
        $("#btn_swap").prop('disabled',true);
        $("#ShowData").hide();
        $("#SwapSeatNo").val('');
        $("#AnsExmBarcode").val('');
    </script>
    <?php
}
?>