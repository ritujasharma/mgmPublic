<?
session_start();
$CfFcId=$_SESSION['CfFcId'];
$AnsEntryBy=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$AnsEntryTime=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='SaveCsvData')
{
    $name = $_FILES['AnsCsv']['name'];
    $ext = strtolower(end(explode('.', $_FILES['AnsCsv']['name'])));
    $type = $_FILES['AnsCsv']['type'];
    $tmpName = $_FILES['AnsCsv']['tmp_name'];
    if($ext==='csv')
    {
        $file_data = fopen($tmpName, 'r');  
        while($column = fgetcsv($file_data))  
        {   
            $AnsSerialNo=$column[0];
            $AnsBatchNo=$column[1];
            $AnsExmBarcode=$column[2];
            $AnsUniqBarcode=$column[3];

            $SqlInsertBuffer="INSERT INTO `AnsBufferMaster`(`AnsBufId`, `AnsSerialNo`, `AnsBatchNo`, `AnsExmBarcode`, `AnsUniqBarcode`, `AnsStat`, `AnsEntryTime`, `AnsEntryBy`, `AnsUsed`) VALUES ('','$AnsSerialNo','$AnsBatchNo','$AnsExmBarcode','$AnsUniqBarcode','1','$AnsEntryTime','$AnsEntryBy','0')";
            $ResInsertBuffer=fexecute($SqlInsertBuffer);
        }

        new_alert('fa fa-check', 'SUCESS', 'Buffer Data Uploaded Successfully...!', 'Green', 'close','','','',"");
		exit();
    }
    elseif($ext!='csv')
    {
        new_alert('fa fa-warning', 'Warning', "Please Upload CSV File Only...!", 'Red', 'close','','','','');
        exit();
    }
}
?>