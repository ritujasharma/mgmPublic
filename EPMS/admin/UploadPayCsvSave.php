<?php
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
$upload_date=$CurrentTime;
if($_REQUEST['spcl_value']=='BtnSave')
{
    $path="../PaymentCsv/".$upload_date;
    $name = $_FILES['PaymentCSV']['name'];
    $ext = strtolower(end(explode('.', $name)));
    $type = $_FILES['PaymentCSV']['type'];
    $tmpName = $_FILES['PaymentCSV']['tmp_name'];
    if($ext==='csv')
    {
        $Insert=0;
        $file_data = fopen($tmpName, 'r'); 
        $column = fgetcsv($file_data);
       // print_r($column);
        while($column = fgetcsv($file_data)) 
        {
            $CsvMonth=$column[0];
           echo "<br>". $CsvAppID=$column[1];
            $CsvPGTxnID=$column[2];
            $CsvTxnAmount=$column[3];
            $CsvPG=$column[4];
            $CsvTxnDate=$column[5];
            $CsvServiceID=$column[6];
            $CsvServiceName=$column[7];
            $CsvStatus=$column[8];
            $CsvCount=$column[9];
            $CsvPortalAmount=$column[10];
            $CsvRefund=$column[11];
            $CsvDiff=$column[12];
            $CsvUpdateStat=0;
            $CsvEntryTime=NULL;

            

          $SqlInsert='INSERT into TempPayRes (`Month`,`AppID`,`PGTxnID`, `TxnAmount`, `PG`, `TxnDate`, `ServiceID`, `ServiceName`, `Status`, `Count`, `PortalAmount`, `Refund`, `Diff`, `UpdateStat`, `EntryTime`) values ("'.$CsvMonth.'", "'.$CsvAppID.'", "'.$CsvPGTxnID.'", "'.$CsvTxnAmount.'", "'.$CsvPG.'", "'.$CsvTxnDate.'", "'.$CsvServiceID.'", "'.$CsvServiceName.'", "'.$CsvStatus.'", "'.$CsvCount.'", "'.$CsvPortalAmount.'", "'.$CsvRefund.'", "'.$CsvDiff.'", "'.$CsvUpdateStat.'", "'.$CsvEntryTime.'")';
            $result=fexecute($SqlInsert);
            //$Insert++; 
        }
        if($result)
        {
            new_alert('fa fa-check', 'Success', "CSV file Uploaded Successfully...!", 'Green', 'close','','','','');
            exit();
        }
        else
        {
            new_alert('fa fa-warning', 'Warning', "Failed To Upload CSV file...!", 'Red', 'close','','','','');
            exit();
        }
        fclose($file_data);
        $target_path1=$path."/".$_FILES['PaymentCSV']['name']; 
        if (!file_exists($path)){   mkdir($path, 0777, true);} 
        move_uploaded_file($_FILES['PaymentCSV']['tmp_name'],$target_path1);
    }
    elseif($ext!='csv')
    {
        new_alert('fa fa-warning', 'Warning', "Please Upload CSV File Only...!", 'Red', 'close','','','','');
        exit();
    }
}
?>