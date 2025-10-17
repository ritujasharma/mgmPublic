<?php
session_start();
$LoginId=$_SESSION['login_id'];
$DisableSqlCheckInjection=1;
require_once("../shared/shared_files.php");
extract($_POST);

if($_GET['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty", "sel_course", "sel_branch", "EmId"];
    foreach($ArrBlank as $Element) {?><script>$("#<?php echo $Element;?>").val("");</script><?php }

    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ImportOldStudentDataSave.php","#ImportOldMarksData","#SaveMsg","",".body_overlay","ExamName")','','1');
}
elseif($_GET['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty", "sel_course", "sel_branch", "EmId"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course", "sel_branch", "EmId"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_course("and CfFcId='$sel_faculty'","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("ImportOldStudentDataSave.php","#ImportOldMarksData","#TdBranch","",".body_overlay","Course")','','','','1');
}
elseif($_GET['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch", "EmId"];
    foreach($ArrBlank as $Element){ ?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ImportOldStudentDataSave.php","#ImportOldMarksData","#TdExam","",".body_overlay","Branch")','','1');
}
elseif($_GET['spcl_value']=='Branch')
{
    $ArrBlank=["EmId"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ImportOldStudentDataSave.php","#ImportOldMarksData","#SaveMsg","",".body_overlay","Exam")','','','','1'); 
}
elseif($_GET['spcl_value']=='Exam')
{
    ?><script>$("#CreateTemplate").hide();</script><?php
    ?><script>$("#ImportTemplate").hide();</script><?php
}
elseif($_GET['spcl_value']=='CreateTemplate'){
    $HtmlArray=["sel_session","ExmId","sel_faculty", "sel_course", "sel_branch", "EmId"];
    foreach($HtmlArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			exit();
		}
	}
    ?><script>$("#ImportTemplate").hide();</script><?php
    ?><script>$("#CreateTemplate").show();</script><?php
    include("ImportOldStudentDataTemplate.php");
}
elseif($_GET['spcl_value']=='SaveTemplate'){
    foreach($ArrOfDataId as $Index => $FieldId){
        $ArrOfAllColumnNames[]=$MainFieldName=$ArrOfMainFieldName[$FieldId];
        $ArrOfAllColumnNames[]=$PassFailStatusFieldName=$ArrOfPassFailStatus[$FieldId];
        $ArrOfAllColumnNames[]=$GraceFieldName=$ArrOfGraceFieldName[$FieldId];
        $ArrOfAllColumnNames[]=$ThfFieldName=$ArrOfThfFieldName[$FieldId];
        $ArrOfAllColumnNames[]=$CreditFieldName=$ArrOfCredFieldName[$FieldId];
        $ArrOfAllColumnNames[]=$GradePointFieldName=$ArrOfGradePointFieldName[$FieldId];
        $ArrOfAllColumnNames[]=$GradeNameFieldName=$ArrOfGradeNameFieldName[$FieldId];
        $ArrOfAllColumnNames[]=$GradeDescFieldName=$ArrOfGradeDescFieldName[$FieldId];

        if($MainFieldName!=''){
            $ArrOfImportDataFields[]=$FieldId;
        }
        
        if($MainFieldName!=''){
            $FieldName=$ArrOfDataName[$Index];
            $FieldType=$ArrOfDataType[$Index];

            $ArrrOfTemplateField[]=array("FieldType"=>$FieldType,"FieldId"=>$FieldId,"FieldName"=>$FieldName,"MainFieldName"=>$MainFieldName,"PassFailStatusFieldName"=>$PassFailStatusFieldName,"GraceFieldName"=>$GraceFieldName,"ThfFieldName"=>$ThfFieldName,"CreditFieldName"=>$CreditFieldName,"GradePointFieldName"=>$GradePointFieldName,"GradeNameFieldName"=>$GradeNameFieldName,"GradeDescFieldName"=>$GradeDescFieldName);
        }
    }

    if(sizeof(array_filter($ArrOfAllColumnNames))!=sizeof(array_unique(array_filter($ArrOfAllColumnNames)))){
        new_alert('fa fa-warning', 'WARNING', 'Duplicate Data Column Found => '.implode(", ",array_diff_key(array_filter($ArrOfAllColumnNames), array_unique($ArrOfAllColumnNames))), 'Red', 'close','','','');
        exit();
    }

    $ArrOfMustFieldIds=array("PR_No","CollegeCode","Roll_No","Obtained_Total_Marks","Total_Marks","Result_P_F_H");
    if(PARAM_CONFIG_MODE=='MUHS'){
        $ArrOfMustFieldIds=array("PR_No","CollegeCode","Roll_No","Obtained_Total_Marks","Result_P_F_H");
    }
    
    foreach($ArrOfMustFieldIds as $CheckingForSingleField){
        if(!in_array($CheckingForSingleField,$ArrOfImportDataFields)){
            new_alert('fa fa-warning', 'WARNING', 'Field <b>'.$CheckingForSingleField.'</b> Is Mandatory...!', 'Red', 'close','','','');
            exit();
        }
    }
    
    if(sizeof(array_unique(array_filter($ArrOfAllColumnNames)))==0){
        new_alert('fa fa-warning', 'WARNING', 'Template Should Not Be Empty...!', 'Red', 'close','','','');
        exit();
    }

    $TemplateFormat=json_encode($ArrrOfTemplateField);

    $SqlUpdateTemplate="update TemplateMaster set EntryStat=0 where ExmId=$ExmId and TemplateFor=1 and EntryStat=1 and EmId=$EmId limit 1";
    $ResUpdateTemplate=fexecute($SqlUpdateTemplate);

    $SqlInsert="INSERT INTO `TemplateMaster`(`TemplateFor`, `SnNo`, `ExmId`, `EmId`, `TemplateFormat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('1', '$sel_session', '$ExmId', '$EmId', '$TemplateFormat', '1', '$LoginId', '$CurrentTime')";
    $ResInsert=fexecute($SqlInsert);

    if($ResInsert){
        new_alert('fa fa-success', 'Success', 'Marks Entry Template Saved Successfully...!', 'Green', 'close','','','','');
        exit();
    }else{
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Marks Entry Template...!', 'Red', 'close','','','');
        exit();
    }
}
elseif($_GET['spcl_value']=='ExportTemplate' and $_FILES['StudentData']['name']=='')
{
    include("ImportOldStudentDataTemplateExcel.php");
}
elseif($_GET['spcl_value']=='ImportStudentData' and $_FILES['StudentData']['name']!='')
{
    ?><script>$("#CreateTemplate").hide();</script><?php
    ?><script>$("#ImportTemplate").show();</script><?php
    include("ImportOldStudentDataRoutine.php");
}
?>