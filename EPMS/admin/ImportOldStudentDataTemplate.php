<?php
$ArrOfTemplateDataName=array("Candidate_First_Name","Candidate_Middle_Name","Candidate_Last_Name","Candidate_Mother_Name","Candidate_Full_Name","Email_Id","Mobile_No","PR_No","Date_Of_Birth_YYYY_MM_DD","Gender","Constitutional_Category","CollegeCode","Roll_No","Regular_Repeater","Obtained_Total_Marks","Total_Marks","Percentage","Appearing_Subject_Obtained_Total_Marks","Appearing_Subject_Total_Marks","Appearing_Subject_Percentage","Obtained_Credits","Total_Credits","SGPI","CGPI","Grade","Result_P_F_H","Marksheet_Sr_No","Result_Date_YYYY_MM_DD","Grace_Ordinance","Total_Attempts");

$ArrOfTemplateDataId=array("Candidate_First_Name","Candidate_Middle_Name","Candidate_Last_Name","Candidate_Mother_Name","Candidate_Full_Name","Email_Id","Mobile_No","PR_No","Date_Of_Birth_YYYY_MM_DD","Gender","Constitutional_Category","CollegeCode","Roll_No","Regular_Repeater","Obtained_Total_Marks","Total_Marks","Percentage","Appearing_Subject_Obtained_Total_Marks","Appearing_Subject_Total_Marks","Appearing_Subject_Percentage","Obtained_Credits","Total_Credits","SGPI","CGPI","Grade","Result_P_F_H","Marksheet_Sr_No","Result_Date_YYYY_MM_DD","Grace_Ordinance","Total_Attempts");

$ArrOfTemplateDataType=array("Profile_Info","Profile_Info","Profile_Info","Profile_Info","Profile_Info","Profile_Info","Profile_Info","Profile_Info","Profile_Info","Profile_Info","Profile_Info","Profile_Info","Exam_Form_Info","Exam_Form_Info","Exam_Form_Info","Exam_Form_Info","Exam_Form_Info","Exam_Form_Info","Exam_Form_Info","Exam_Form_Info","Exam_Form_Info","Exam_Form_Info","Exam_Form_Info","Exam_Form_Info","Exam_Form_Info","Exam_Form_Info","Exam_Form_Info","Exam_Form_Info","Exam_Form_Info","Exam_Form_Info");

$ExmSrNo=GetExmSrNo($ExmId);
$GetRecentExmId=get_val("select ExmId from CtGroupMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EntryStat=1 order by Id desc limit 1","ExmId");

$SqlExamSub="select EsType, EsId, EsType, EsPSubId from ExamSub where EsEmId=$EmId and EntryStat=1 and EsType IN ('S','E','H','P') order by EsPSubId asc, EsId desc";
$ResExamSub=fexecute($SqlExamSub);
while($GetExamSub=farray_fetch($ResExamSub)){
    extract($GetExamSub);
    $SubjectName=GetMasterName('ExamSub',$EsPSubId);
    
    $GetExamSub['ChildEsId']=$ChildEsId=GetChildEsId($EsId);

    $CaptionArray=GetHeaderName(GetChildEsId($EsId),'1','1');
    if(sizeof($CaptionArray)>0){
        $ChildEsName=$SubjectName."|".implode("|",$CaptionArray);
    }else{
        $ChildEsName=$SubjectName;
    }
    
    $ArrOfTemplateDataName[]=$ChildEsName;
    $ArrOfTemplateDataType[]='Marks_Data';
    $ArrOfTemplateDataId[]=$ChildEsId;

    if($EsType=='S'){
        $SqlGetGroups="select Id, EsId as GrpEsId, EmId, GrpName, EsMinMarks, EsMaxMarks from CtGroupMaster where EmId='$EmId' and GrpLvl='S' and EsId='$EsId' and ExmId='$GetRecentExmId' and EntryStat=1";
        $ResGetGroups=fexecute($SqlGetGroups);
        while($DataGetGroups=farray_fetch($ResGetGroups))
        {
            extract($DataGetGroups);
            $ArrOfTemplateDataName[]=GetMasterName('ExamSub',$GrpEsId)." : ".$GrpName;
            $ArrOfTemplateDataType[]='Marks_Data';
            $ArrOfTemplateDataId[]="G-".$Id;
        }
    }
}

$SqlExistingTemplate="select TemplateFormat from TemplateMaster where ExmId=$ExmId and TemplateFor=1 and EntryStat=1 and EmId=$EmId limit 1";
$ResExistingTemplate=fexecute($SqlExistingTemplate);
$GetExistingTemplate=farray_fetch($ResExistingTemplate);
extract($GetExistingTemplate);
$TemplateJsonDecode=json_decode($TemplateFormat);
foreach($TemplateJsonDecode as $SingleDecode){
    $FieldId=$SingleDecode->FieldId;
    $FieldName=$SingleDecode->FieldName;
    $FieldSequence=$SingleDecode->FieldSequence;
    $MainFieldName=$SingleDecode->MainFieldName;
    $GraceFieldName=$SingleDecode->GraceFieldName;
    $ThfFieldName=$SingleDecode->ThfFieldName;
    $CreditFieldName=$SingleDecode->CreditFieldName;
    $GradePointFieldName=$SingleDecode->GradePointFieldName;
    $GradeNameFieldName=$SingleDecode->GradeNameFieldName;
    $GradeDescFieldName=$SingleDecode->GradeDescFieldName;
    $ArrOfExistingData[$FieldId]=array('FieldId'=>$FieldId,'FieldName'=>$FieldName,'FieldSequence'=>$FieldSequence,'MainFieldName'=>$MainFieldName,'GraceFieldName'=>$GraceFieldName,'ThfFieldName'=>$ThfFieldName,'CreditFieldName'=>$CreditFieldName,'GradePointFieldName'=>$GradePointFieldName,'GradeNameFieldName'=>$GradeNameFieldName,'GradeDescFieldName'=>$GradeDescFieldName);
}

?><script>$("#BtnSaveTempl").show();</script><?php
$SqlFetchOldData="select TemplateId from TemplateMaster where ExmId=$ExmId and EmId=$EmId and EntryStat=1 and TemplateFor=2 limit 1";
$ResFetchOldData=fexecute($SqlFetchOldData);
$GetFetchOldData=farray_fetch($ResFetchOldData);
extract($GetFetchOldData);
if($TemplateId>0){
    ?><script>$("#BtnSaveTempl").hide();</script><?php
    new_alert('fa fa-warning', 'WARNING', 'Template Modification Disabled As It Is In Use...!', 'Red', 'close','','','',$HtmlEle);
}
?>
<div width="100%"  class="container-fluid" id="abc">
    <table width="100%" id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th width="05%" style="text-align:center;">No.</th>
                <th width="47%" style="text-align:left;">Data Type - Name</th>
                <th width="12%" style="text-align:left;">Field Name</th>
                <th width="12%" style="text-align:left;">Pass Fail Status Field</th>
                <th width="12%" style="text-align:left;">Grace Field</th>
                <th width="12%" style="text-align:left;">Thf Field</th>
                <!-- <th width="10%" style="text-align:left;">Credit Field</th>
                <th width="10%" style="text-align:left;">Grade Point</th>
                <th width="10%" style="text-align:left;">Grade Name</th>
                <th width="10%" style="text-align:left;">Grade Desc</th> -->
            </tr>
        </thead>
        <tbody>
            <?php
            $SrNo=0;
            foreach($ArrOfTemplateDataName as $Index => $SingleData){
                $DataType=$ArrOfTemplateDataType[$Index];
                $DataId=$ArrOfTemplateDataId[$Index];
                $CustomName=$SingleData;

                $InputType="hidden";
                $NormalPlaceHolder="Main Field";
                if($DataType=='Marks_Data'){
                    $InputType="text";
                    $NormalPlaceHolder="Marks Field";
                }

                $MainFieldName="";
                $GraceFieldName="";
                $ThfFieldName="";
                $CreditFieldName="";
                $GradePointFieldName="";
                $GradeNameFieldName="";
                $GradeDescFieldName="";
                if($ArrOfExistingData[$DataId]!=''){
                    $MainFieldName=$ArrOfExistingData[$DataId]['MainFieldName'];
                    $PassFailStatFieldName=$ArrOfExistingData[$DataId]['PassFailStatFieldName'];
                    $GraceFieldName=$ArrOfExistingData[$DataId]['GraceFieldName'];
                    $ThfFieldName=$ArrOfExistingData[$DataId]['ThfFieldName'];
                    $CreditFieldName=$ArrOfExistingData[$DataId]['CreditFieldName'];
                    $GradePointFieldName=$ArrOfExistingData[$DataId]['GradePointFieldName'];
                    $GradeNameFieldName=$ArrOfExistingData[$DataId]['GradeNameFieldName'];
                    $GradeDescFieldName=$ArrOfExistingData[$DataId]['GradeDescFieldName'];
                }
                ?>
            <tr>
                <td style="text-align:center;"><?php echo ++$SrNo; ?></td>
                <td style="text-align:left;"><p style="" id="data_type_<?php echo $SrNo; ?>"><?php echo $DataType." : ".$SingleData; ?></p></td>
                <td style="text-align:left;"><input placeholder="<?php echo $NormalPlaceHolder; ?>" type="text" name="ArrOfMainFieldName[<?php echo $DataId; ?>]" value="<?php echo $MainFieldName; ?>"></td>
                <td style="text-align:left;"><input placeholder="<?php echo "Pass Fail Status"; ?>" type="text" name="ArrOfPassFailStatus[<?php echo $DataId; ?>]" value="<?php echo $PassFailStatFieldName; ?>"></td>
                <td style="text-align:left;"><input placeholder="Grace Field" type="<?php echo $InputType; ?>" name="ArrOfGraceFieldName[<?php echo $DataId; ?>]" value="<?php echo $GraceFieldName; ?>"></td>
                <td style="text-align:left;"><input placeholder="Thf Field" type="<?php echo $InputType; ?>" name="ArrOfThfFieldName[<?php echo $DataId; ?>]" value="<?php echo $ThfFieldName; ?>"></td>
                <!-- <td style="text-align:left;"><input placeholder="Credits" type="<?php echo $InputType; ?>" name="ArrOfCredFieldName[<?php echo $DataId; ?>]" value="<?php echo $CreditFieldName; ?>"></td>
                <td style="text-align:left;"><input placeholder="Grade Point" type="<?php echo $InputType; ?>" name="ArrOfGradePointFieldName[<?php echo $DataId; ?>]" value="<?php echo $GradePointFieldName; ?>"></td>
                <td style="text-align:left;"><input placeholder="Grade Name" type="<?php echo $InputType; ?>" name="ArrOfGradeNameFieldName[<?php echo $DataId; ?>]" value="<?php echo $GradeNameFieldName; ?>"></td>
                <td style="text-align:left;"><input placeholder="Grade Desc" type="<?php echo $InputType; ?>" name="ArrOfGradeDescFieldName[<?php echo $DataId; ?>]" value="<?php echo $GradeDescFieldName; ?>"></td> -->

                <input type='hidden' name='ArrOfDataType[]' value='<?php echo $DataType; ?>'>
                <input type='hidden' name='ArrOfDataName[]' value='<?php echo $SingleData; ?>'>
                <input type='hidden' name='ArrOfDataId[]' value='<?php echo $DataId; ?>'>
            </tr>
                <?php
            }
            ?>
        </tbody>
    </table>
</div>