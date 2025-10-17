<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
if($_GET['spcl_value']=='BtnSearch')
{
    $ValidArray=["TxnNo"];
    foreach($ValidArray as $Element)
    {
    	if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Enter Students Transaction No...!', 'Red', 'close','','','',$Element);
            exit();
        }
	}

	if ($TxnNo!="") 
    {

    	$IsExistTxnNo = get_val("SELECT PaymentTxnNo FROM `PaymentResponse` where PaymentTxnNo='$TxnNo' limit 1","PaymentTxnNo");
    	if ($IsExistTxnNo!='') 
    	{
    		?>
			    <script>
			        ajax_combo3("UpdatePaymntDataSave.php","#UpdatePaymntDataFrm","#ShowList","",".body_overlay","ShowList");
			    </script>
			<?
    	}
        else
        {
        	new_alert('fa fa-warning', 'WARNING', 'Transaction No Not Found...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
}
elseif($_GET['spcl_value']=='ShowList')
{
	require_once("UpdatePaymntDataTbl.php");
}
?>