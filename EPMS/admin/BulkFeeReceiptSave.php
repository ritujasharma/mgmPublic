<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);

$ShowStudListFunc='ajax_combo3("BulkFeeReceiptSave.php","#BulkFeeReceipt","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("BulkFeeReceiptSave.php","#BulkFeeReceipt","#TdBranch","",".body_overlay","Course2")';   
}


if($_REQUEST['spcl_value']=='Session')
{
    ?><script>
        
        $("#btn_print").prop("disabled",true);
    </script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId","FeeFormType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("BulkFeeReceiptSave.php","#BulkFeeReceipt","#TdFaculty","",".body_overlay","ExamName")','','1');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>
        
        $("#btn_print").prop("disabled",true);
    </script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","FeeFormType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("BulkFeeReceiptSave.php","#BulkFeeReceipt","#TdCourse","",".body_overlay","Faculty")','','','','1');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>
        
        $("#btn_print").prop("disabled",true);
    </script><?
    $ArrBlank=["sel_course","sel_branch","EmId","FeeFormType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1');
}

if($_REQUEST['spcl_value']=='Course1')
{
    ?><script>
        
        $("#btn_print").prop("disabled",true);
    </script><?
    $ArrBlank=["sel_college","sel_branch","EmId","FeeFormType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	
	$SnSrNo=GetSnSrNo($sel_session);
    $GetRecentSnNo=get_val("select SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' order by id desc limit 1","SnNo");
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("BulkFeeReceiptSave.php","#BulkFeeReceipt","#TdBranch","",".body_overlay","Course2")','1');
    ?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?
}

if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>
        
        $("#btn_print").prop("disabled",true);
    </script><?
    $ArrBlank=["sel_branch","EmId","FeeFormType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,$CondCfBrId,'ajax_combo3("BulkFeeReceiptSave.php","#BulkFeeReceipt","#TdExam","",".body_overlay","Branch")','','1');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>
        $("#btn_print").prop("disabled",true);
    </script><?
    $ArrBlank=["EmId","FeeFormType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,"",'ajax_combo3("BulkFeeReceiptSave.php","#BulkFeeReceipt","#TbFeeFormType","",".body_overlay","Exam")','','','','1');
}

if($_REQUEST['spcl_value']=='Exam')
{ 
	?><script>
        $("#btn_print").prop("disabled",true);
        $("#DetailPdfbtn").removeAttr("disabled", "disabled");
    </script><?
    $ArrBlank=["FeeFormType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectCodes($condition,"1","form-control input-sm","FeeFormType",'ajax_combo3("BulkFeeReceiptSave.php","#BulkFeeReceipt", "#StudentList", "", ".body_overlay", "ShowStudList")',"1","Form Type","FormType","");
}

/*if($_REQUEST['spcl_value']=='FeeFormType')
{
    ?>
    <script>
        ajax_combo3("BulkFeeReceiptSave.php","#BulkFeeReceipt","#StudentList","",".body_overlay","ShowStudList");
    </script>
    <?
}*/

if($_REQUEST['spcl_value']=='ShowStudList'){
    include "BulkFeeReceiptTbl.php";
}

