<?php
$name = $_FILES['StudentData']['name'];
$ext = strtolower(end(explode('.', $_FILES['StudentData']['name'])));
$type = $_FILES['StudentData']['type'];
$tmpName = $_FILES['StudentData']['tmp_name'];
if($ext==='csv')
{
    $SqlExistingTemplate="select TemplateId, TemplateFormat from TemplateMaster where ExmId<=$ExmId and TemplateFor=1 and EntryStat=1 and EmId=$EmId order by ExmId desc limit 1";
    $ResExistingTemplate=fexecute($SqlExistingTemplate);
    $GetExistingTemplate=farray_fetch($ResExistingTemplate);
    extract($GetExistingTemplate);
    $TemplateJsonDecode=json_decode($TemplateFormat);

    if($TemplateId==''){
        new_alert('fa fa-warning', 'Warning', "Kindly Configure Data Import Template First...!", 'Red', 'close','','','','');
        exit();
    }

    foreach($TemplateJsonDecode as $SingleDecode){
        $FieldId=$SingleDecode->FieldId;
        $FieldName=$SingleDecode->FieldName;
        $FieldType=$SingleDecode->FieldType;
        $MainFieldName=$SingleDecode->MainFieldName;
        $GraceFieldName=$SingleDecode->GraceFieldName;
        $ThfFieldName=$SingleDecode->ThfFieldName;
        $CreditFieldName=$SingleDecode->CreditFieldName;
        $GradePointFieldName=$SingleDecode->GradePointFieldName;
        $GradeNameFieldName=$SingleDecode->GradeNameFieldName;
        $GradeDescFieldName=$SingleDecode->GradeDescFieldName;
    
        if($MainFieldName!=''){
            $ArrOfUploadTemplate[]=$MainFieldName;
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

    $file_data = fopen($tmpName, 'r');
    $Counter=1;
    while($column = fgetcsv($file_data))  
    {   
        if(sizeof($column)!=sizeof(array_unique($column)) and $Counter==1){
            new_alert('fa fa-warning', 'Warning', "Duplicate Column Found => ".implode(", ",array_diff_key($column, array_unique($column))), 'Red', 'close','','','','');
            exit();
        }

        if($Counter==1){
            foreach($ArrOfUploadTemplate as $SingleDataColumn){
                if(in_array($SingleDataColumn,$column)){
                    $ArrOfColumnIndexes[$SingleDataColumn]=array_search($SingleDataColumn,$column);
                }else{
                    new_alert('fa fa-warning', 'Warning', "<b>$SingleDataColumn</b> Column Not Found...!", 'Red', 'close','','','','');
                    exit();
                }
            }

            $ArrayOfFileColumns=$column;
        }
  
        if($Counter>1){
            $DataIndex=0;
            foreach($ArrayOfFileColumns as $Index => $SingleRow){
                $SingleCandidateData[$SingleRow]=$column[$Index];
                $DataIndex++;
            }

            $SingleCandidateJson[]=json_encode($SingleCandidateData);
        }
        $Counter++;
    }

    $InsertCounter=0;
    $InsertBatchSize=2;
    foreach($SingleCandidateJson as $PrnIndex => $TemplateData){
        if($InsertCounter % $InsertBatchSize==0){
            $SqlInsertData="INSERT INTO `TemplateMaster`(`TemplateFor`, `SnNo`, `ExmId`, `EmId`, `TemplateFormat`, `TemplateRemark`, `TemplateStatus`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('2', '$sel_session', '$ExmId', '$EmId', '$TemplateData', '', '0', '1', '$LoginId', '$CurrentTime')";
        }else{
            $SqlInsertData=$SqlInsertData.", ('2', '$sel_session', '$ExmId', '$EmId', '$TemplateData', '', '0', '1', '$LoginId', '$CurrentTime')";
        }

        $InsertCounter++;
        if($InsertCounter % $InsertBatchSize==0 or (sizeof($SingleCandidateJson) < $InsertBatchSize and $InsertCounter==sizeof($SingleCandidateJson))){
            $ResInsertData=fexecute($SqlInsertData);
        }
    }

    new_alert('fa fa-check', 'SUCESS', $InsertCounter.' Candidate Marks Data Imported Successfully...!', 'Green', 'close','ImportOldStudentData.php','','',"");
    exit();
}
elseif($ext!='csv')
{
    new_alert('fa fa-warning', 'Warning', "Please Upload CSV File Only...!", 'Red', 'close','','','','');
    exit();
}
?>