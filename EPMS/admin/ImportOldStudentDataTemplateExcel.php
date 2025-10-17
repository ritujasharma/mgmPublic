<?php
$JqueryInclude=1;
require_once("../shared/shared_files.php");
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=Marks_Entry_File_Format_".rand().".xls");  
header("Pragma: no-cache");  
header("Expires: 0");

$SqlExistingTemplate="select TemplateFormat from TemplateMaster where ExmId=$ExmId and TemplateFor=1 and EntryStat=1 and EmId=$EmId limit 1";
$ResExistingTemplate=fexecute($SqlExistingTemplate);
$GetExistingTemplate=farray_fetch($ResExistingTemplate);
extract($GetExistingTemplate);
$TemplateJsonDecode=json_decode($TemplateFormat);
foreach($TemplateJsonDecode as $SingleDecode){
    $FieldId=$SingleDecode->FieldId;
    $FieldName=$SingleDecode->FieldName;
    $FieldType=$SingleDecode->FieldType;
    $MainFieldName=$SingleDecode->MainFieldName;
    $PassFailStatusFieldName=$SingleDecode->PassFailStatusFieldName;
    $GraceFieldName=$SingleDecode->GraceFieldName;
    $ThfFieldName=$SingleDecode->ThfFieldName;
    $CreditFieldName=$SingleDecode->CreditFieldName;
    $GradePointFieldName=$SingleDecode->GradePointFieldName;
    $GradeNameFieldName=$SingleDecode->GradeNameFieldName;
    $GradeDescFieldName=$SingleDecode->GradeDescFieldName;

    if($MainFieldName!=''){
        $ArrOfUploadTemplate[]=$MainFieldName;
    }

    if($PassFailStatusFieldName!=''){
        $ArrOfUploadTemplate[]=$PassFailStatusFieldName;
    }

    if($GraceFieldName!=''){
        $ArrOfUploadTemplate[]=$GraceFieldName;
    }

    if($ThfFieldName!=''){
        $ArrOfUploadTemplate[]=$ThfFieldName;
    }
    
    if($CreditFieldName!=''){
        $ArrOfUploadTemplate[]=$CreditFieldName;
    }

    if($GradePointFieldName!=''){
        $ArrOfUploadTemplate[]=$GradePointFieldName;
    }

    if($GradeNameFieldName!=''){
        $ArrOfUploadTemplate[]=$GradeNameFieldName;
    }

    if($GradeDescFieldName!=''){
        $ArrOfUploadTemplate[]=$GradeDescFieldName;
    }
}
?>
<table border='1'>
    <tr>
    <?php foreach($ArrOfUploadTemplate as $SingleColumn){ ?>
    <th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:green;"><?php echo $SingleColumn; ?></th>
    <?php } ?>
    </tr>
</table>