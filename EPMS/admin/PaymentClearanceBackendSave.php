<?php
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);
// print_r($_POST);die;
$loginId=$_SESSION['login_id'];
?>
<script>
    $("#btn_save").hide();
    $("#btn_sync").hide();
    $("#RemarkDiv").hide();
    $("#remark").val("");
    $("#StudentList").hide();
</script>
<?php
if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

$ShowStudListFunc='ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#TdCourse","",".body_overlay","Faculty")');
    if(PARAM_CONFIG_MODE=='MGM')
    {
        ?><script>
            setTimeout($("#sel_faculty").attr('onchange','ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#StudentList","",".body_overlay","StuDataBulk")'),1000);
        </script><?php
    }
}

if($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}

if($_REQUEST['spcl_value']=='Course1')
{
    $ArrBlank=["sel_college","sel_branch","EmId","sel_subject"];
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
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#TdBranch","",".body_overlay","Course2")');
    ?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?
}

if($_REQUEST['spcl_value']=='Course2')
{
    $ArrBlank=["sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#StudentList","",".body_overlay","StuData")');
}

if($_REQUEST['spcl_value']=='StuData' and $EmId!='')
{
    ?>
    <script>
        $("#btn_save").show();
        $("#btn_sync").show();
        $("#StudentList").show();
    </script>
    <?php
    include("PaymentClearanceBackendTbl.php");
}

if($_REQUEST['spcl_value']=='StuDataBulk' and $sel_faculty!='')
{
	$del_id=$_REQUEST['del_id'];
    ?>
    <script>
        $("#btn_sync").show();
        $("#StudentList").show();
    </script>
    <?php
    include("PaymentClearanceBackendTblBulk.php");

    if($Mode=='Backend')
    {
    ?>
    <script>
        $("#btn_save").show();
        $("#RemarkDiv").show();
    </script>
    <?php
    }
}

if($_REQUEST['spcl_value']=='SaveHallTkt')
{
	$ExmSrNo=GetExmSrNo($ExmId);
    foreach($AllStudData as $Key => $SingleStud)
    {
		if(in_array($SingleStud,$ApprovStud))
		{
            $ExamId = $AllEmId[$Key];
            if($Mode=='RollBackPayment'){
                $ValueEfPayStat='N';
            }else{
                $Mode="PaymentBypass";
                $ValueEfPayStat='S';
            }
			$SqlApprovHallTkt1="update ExamForms set EfHallTkt='0', EfPayStat='$ValueEfPayStat' where EfId='$SingleStud' limit 1";
			$ResApprovHallTkt1=fexecute($SqlApprovHallTkt1);

            $ArrForJson = array('Session' => $sel_session, 'Examination' => $ExmId, 'Faculty' => $sel_faculty, 'ExamId' => $ExamId, 'Query' => $SqlApprovHallTkt1, 'Remark' => $remark );
            $JsonData = json_encode($ArrForJson);
            // echo "<pre>"; print_r($JsonData); exit;
            change_log($loginId,$JsonData,$AllStudRgId[$Key],$Mode);
        }
    }
    ?>
    <script>
        $("#StudentList").show();
    </script>
    <?php
    if($ResApprovHallTkt1)
    {
	?>
		<script>
			ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#StudentList","",".body_overlay","StuData");
		</script>
	<?
        new_alert('fa fa-check', 'SUCCESS', 'Manual Payment Clearance Done Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
	?>
		<script>
			ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#StudentList","",".body_overlay","StuData");
		</script>
	<?
        new_alert('fa fa-warning', 'WARNING', 'Failed To Clear Payment Status...!', 'Red', 'close','','','');
        exit();
    }
}

if(PARAM_CONFIG_MODE!='MGM' or $Mode=='Backend')
{
    ?><script> $("#btn_sync").hide();</script><?php
}
?>