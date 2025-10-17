<style>
table thead tr {
    background-color:#d8d6d4;
}
table thead th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?php
extract($_POST);
require_once("../shared/shared_files.php");
$ApiUrl="http://uom.campus-iums.com/MGM/admin/OnscreenApiSend.php";

$GetData=curl_init();
curl_setopt($GetData, CURLOPT_URL, $ApiUrl);
curl_setopt($GetData, CURLOPT_HTTPHEADER, array('username:OnscreenApi','pwd:KimsKarad@SmbExxon@2021@Covid','content-type: application/json','requestfor:'.$RequestFor));
curl_setopt($GetData, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($GetData, CURLOPT_RETURNTRANSFER, true);
$HttpCode=curl_getinfo($GetData, CURLINFO_HTTP_CODE);
$CurlError=curl_error($GetData);
$JsonDataString=curl_exec($GetData);
$ArrayData=json_decode($JsonDataString, true);
curl_close($GetData);
$ArrOfColumnNames=array();
$NumberOfRecords=0;
foreach($ArrayData as $SingleArray)
{
    if(sizeof($ArrOfColumnNames)==0)
    {
        $ArrWithZeroIndex=$SingleArray[0];
        foreach($ArrWithZeroIndex as $ColumnNames => $ColumnValuesX)
        {
            $ArrOfColumnNames[]=$ColumnNames;
        }
    }
    
    foreach($SingleArray as $Key => $Element)
	{
        unset($ArrOfColumnValues);
        $NumberOfRecords++;
        foreach($Element as $ColumnValues)
        {
            $ColumnValues = mysqli_real_escape_string($conn, $ColumnValues);
            $ArrOfColumnValues[]=$ColumnValues;
        }
        
        if($Key==0)
        {
            $SqlInsert="insert ignore into ".$RequestFor." ( `" . implode($ArrOfColumnNames, "`, `") . "` ) values ( '" . implode($ArrOfColumnValues, "', '") . "' )";
        }
        else
        {
            $SqlInsert=$SqlInsert.", ( '" . implode($ArrOfColumnValues, "', '") . "' ) ";
        }
    }
}

$ResInsert=fexecute($SqlInsert);
?>
<h4 style="color:green;"><?php echo $NumberOfRecords ?> Record Imported Successfully...!</h4>