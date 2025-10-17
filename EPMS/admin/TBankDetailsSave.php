<?
require_once("../shared/shared_files.php");
extract($_POST);
$StuId=$_REQUEST['StuId'];
$Id=$_REQUEST['Id'];
$TId= $_SESSION['TId'];
$TeacherId= $_SESSION['TeacherId'];
$loc="TBankDetails.php";

if($_REQUEST['spcl_value']=='Div_response')
{
    ?><script>$("#btn_save").val("Save");
    $('#btn_save').attr('onclick','return ajax_combo3("TBankDetailsSave.php","#TBankDetails","#DivResponse","",".body_overlay","SaveTBankDetails");');
    </script><?
        exit();
}

if($_REQUEST['spcl_value']=='SaveTBankDetails')
{
    $ValidArray=['sel_acc_type', 'txt_acc_no', 'txt_acc_bnk_name', 'txt_acc_br_name', 'txt_acc_br_ifsc', 'txt_acc_bnk_micr', 'txt_acc_panno', 'txt_acc_hldr_name'];
    
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {	
            ?>
            <script>
            ajax_combo3("TBankDetailsSave.php","#TBankDetails","#DivResponse","",".body_overlay","DivResponse");
            </script>
            <?
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle); exit();
        }
    }
 
    $SqlBank="INSERT INTO `TeacherBank`( `TId`, `TeacherId`, `BnkAcntTyp`, `BnkAcntNo`, `BnkName`, `BnkBrName`, `BnkBrIfsc`, `BnkMicr`, `PanNo`, `AcntHoldName`) VALUES ('$TId','$TeacherId','$sel_acc_type','$txt_acc_no','$txt_acc_bnk_name','$txt_acc_br_name','$txt_acc_br_ifsc','$txt_acc_bnk_micr','$txt_acc_panno','$txt_acc_hldr_name')";
    $ResSqlBank=fexecute($SqlBank);
    $SuccessMessage="Bank Details Saved Successfully...!";
	$FailureMessage="Unable To Save Bank  Details...!";
    if($ResSqlBank)
	{
		
		new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close',$loc,'','','');
		exit();
	}
	else
	{
		 new_alert('fa fa-warning', 'Warning', $FailureMessage, 'Red', 'close',$loc,'','','');
			exit();
	}

}

?>