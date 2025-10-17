<?php
require_once("../shared/shared_files.php");

$ExmId=base64_decode($_REQUEST['ExmId']);
$EmId=base64_decode($_REQUEST['EmId']);

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=DataProcessingReport_".rand().".xls");  
header("Pragma: no-cache");  
header("Expires: 0");

?>
<table border=1>
    <thead>
    <tr>
        <td style="text-align:center;">Sr. No.</td>
        <td style="text-align:center;">PR No.</td>
        <td style="text-align:center;">Status</td>
        <!-- <td>Uploaded Data</td> -->
        <td>Data Errors</td>
    </tr>
    </thead>
<?php
$DataCounter=1;
$SqlRecordMaster="select TemplateId, TemplateStatus, TemplateFormat, TemplateRemark from TemplateMaster where ExmId=$ExmId and EmId=$EmId and TemplateFor=2 and EntryStat=1";
$ResRecordMaster=fexecute($SqlRecordMaster);
while($GetRecordMaster=farray_fetch($ResRecordMaster)){
    extract($GetRecordMaster);
    $ArrTemplateFormat=json_decode($TemplateFormat);

    if($TemplateStatus==1){
        $RecordStatus="Successfull";
    }elseif($TemplateStatus==-1){
        $RecordStatus="Failed";
    }elseif($TemplateStatus==0){
        $RecordStatus="Pending";
    }
    
    $RgNo=$ArrTemplateFormat->PR_No;
    ?>
    <tbody>
    <tr>
        <td style="text-align:center;"><?php echo $DataCounter++; ?></td>
        <td style="text-align:center;"><?php echo $RgNo; ?></td>
        <td style="text-align:center;"><?php echo $RecordStatus; ?></td>
        <!-- <td><?php //echo $TemplateFormat; ?></td> -->
        <td><?php echo $TemplateRemark; ?></td>
    </tr>
    </tbody>
    <?php
}
?>
</table>