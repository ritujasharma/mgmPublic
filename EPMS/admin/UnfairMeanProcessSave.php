<?
session_start();
require_once("../shared/shared_files.php");
$TeacherId=$_SESSION['TeacherId'];
$TId=$_SESSION['TId'];
// entry user
$loginId = $_SESSION['login_id'];
extract($_POST);

if ($_REQUEST['spcl_value'] == 'SaveDetails') {
	
	$RgNo = $_REQUEST['del_id'];

	$sel = "SELECT * from CtStuExamAttend where RgNo='$RgNo' and Remark='$ut_id'";
	$res = fexecute($sel);
	$Fetch = farray_fetch($res);
	extract($Fetch);

		$SnSrNo=GetSnSrNo($SnNo);
	    $ExmSrNo=GetExmSrNo($ExmId);

	$Insert = "INSERT into CtPunishProcess (`SnNo`,`SnSrNo`,`ExmId`,`ExmSrNo`,`EsId`,`PRN`,`Tid`,`UT_Id`,`punish_Id`,`teach_remark`,`EntryState`,`EntryUser`,`EntryTime`) VALUES ('$SnNo','$SnSrNo','$ExmId','$ExmSrNo','$EsId','$RgNo','$TId','$ut_id','$punish','$teach_remark','1','$loginId','$CurrentTime;')";
	$ResPunish = fexecute($Insert);
	    if($ResPunish)
    {
    ?>
	    <script type="text/javascript">
	    	$('#punish').val('');
	    	$('#btn_save').attr('disabled',true);
	    </script>
	<?

        new_alert('fa fa-check', 'SUCCESS', 'Details Saved Successfully...!', 'Green', 'close');
		exit();
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Details...!', 'Red', 'close');
		exit();
    }

}