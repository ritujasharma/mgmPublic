<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];
$ArrForObtMinMax=array("Obt"=>'Obt Marks',"Min"=>'Min Marks',"Max"=>'Max Marks',"HTOT"=>"Horizontal Total","VTOT"=>"Vertical Total");


if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["sel_faculty","sel_course","sel_branch","AdmEmSrNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>ajax_combo3("QualiConfigSave.php","#AdmElg","#Res","",".body_overlay","ShowTbl"); $("#PdfDiv").show(); </script><?
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_branch","AdmEmSrNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>ajax_combo3("QualiConfigSave.php","#AdmElg","#Res","",".body_overlay","ShowTbl");</script><?
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("QualiConfigSave.php","#AdmElg","#TdBranch","",".body_overlay","Course")',$label,$name,$value,'1');
}
elseif($_REQUEST['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch","AdmEmSrNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>ajax_combo3("QualiConfigSave.php","#AdmElg","#Res","",".body_overlay","ShowTbl");</script><?
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("QualiConfigSave.php","#AdmElg","#TdExam","",".body_overlay","Branch")',$label,'1',$IsLabel,$name);
}
elseif($_REQUEST['spcl_value']=='Branch')
{
    select_exam('1','1',$size,'form-control input-sm',$disabled," and CfBrId='$sel_branch'",'ajax_combo3("QualiConfigSave.php","#AdmElg","#Res","",".body_overlay","CheckSrnNo")','Exam Sr No.','AdmEmSrNo',$IsLabel,'1',$multicheckbox,'EmSrNo');
   ?><script> 
       
        $("#Group option").prop("selected", false);
        $("#ElgCoAdmMode option").prop("selected", false);
        $('#AdmEmSrNo').val('');
        ajax_combo3("QualiConfigSave.php","#AdmElg","#Res","",".body_overlay","ShowTbl");   </script><?
}

elseif($_REQUEST['spcl_value']=='SaveCoElg')
{
    $ElgCoYrSem='';
    if(!empty($TxtForNoYrOrSem) and !empty($TxtForheads))
    {
        $ArrValidationCheck=[$YrSemRow,$YrSemColumn];
        foreach($ArrValidationCheck as $VCheck)
        {
            if(empty(array_filter($VCheck)))
            {
                new_alert('fa fa-warning', 'WARNING', 'Please Enter Year/Semester Name and Head Name...!', 'Red', 'close','','','',$Val); exit();
            }
        }
        $RowsString='';
        $YrSemComp='';
        
        for($r=0;$r<$TxtForNoYrOrSem;$r++)
        {
            $RowRandValue=$YrSemRowRand[$r];
            $RowsString= $RowsString.$RowRandValue."@".$YrSemRow[$r]."#";
            $ColumnString='';
            for($c=0;$c<$TxtForheads;$c++)
            {
                $ColRandValue=$YrSemColumnRand[$c];
                foreach($ArrForObtMinMax as $Index => $ObtMinMax)
                {
                     $RequestFor=$RowRandValue.'_'.$ColRandValue.'_'.$Index;
                    $IsComp=$_REQUEST[$RequestFor];
                    if($IsComp==''){ $IsComp='0';}
                    $YrSemComp= $YrSemComp.$RequestFor.'@'.$IsComp.'#';
                }
                $ColumnString= $ColumnString.$ColRandValue."@".$YrSemColumn[$c]."#";
            }
        }
        
       $ElgCoYrSem="|RowCount#".$TxtForNoYrOrSem."|ColumnCount#".$TxtForheads."|Rows#".$RowsString."|Columns#".$ColumnString."|Validation#".$YrSemComp."|";
       $ArrayOfTieData1=array(
        "RowCount"=>$TxtForNoYrOrSem,
        "ColumnCount"=>$TxtForheads,
        "Rows"=>$RowsString,
        "Columns"=>$ColumnString,
        "Validation"=>$YrSemComp,
       );
    }
    
    $ElgCoMust='';
    if($QualCourse=='N')
    {
        foreach($ArrMustFie as $KeyFie => $MustFie)
        {
            if(in_array($MustFie,$CheckMustFields))
            {
                $ElgCoMust=$ElgCoMust."|".$MustFie."=>1";
                $ArrayOfTieData[$MustFie]=1;
            }
            else{
                $ElgCoMust=$ElgCoMust."|".$MustFie."=>0";
                $ArrayOfTieData[$MustFie]=0;
            }
        }
        $ElgCoMust=$ElgCoMust."|";

    }
    else
    {
        $ElgCoMust=$HiddenMustFields;
    }
    $ElgCoMust=$ElgCoMust.$ElgCoYrSem;
    
    $ArrVal=["sel_session","sel_faculty","sel_course","sel_branch","AdmEmSrNo","Group","QualCourse","ElgCoCode","ElgCoShName","ElgCoName",'ElgCoAdmMode'];
    if($QualCourse=='N')
    {
        $ElgCoPId=0;
        array_push( $ArrVal,"ElgCoLevel","ElgCoType");
    }
    elseif($QualCourse!='N')
    {
        $ElgCoPId=$QualCourse;
        if(empty($ElgCoLevel)){ $ElgCoLevel=$HiddenElgCoLevel;}
        if(empty($ElgCoType)){ $ElgCoType=$HiddenElgCoType;}
    }

    foreach($ArrVal as $Val)
    {
       if(empty($$Val))
       {
            new_alert('fa fa-warning', 'WARNING', 'Please Enter / Select All Fields...!', 'Red', 'close','','','',$Val); exit();
       } 
    }
    $ElgCoGrpCode='|'.implode('|',$Group).'|';
    $ElgCoAdmMode='|'.implode('|',$ElgCoAdmMode).'|';
    $ElgCoMustJson=FetchJsonQualiMasterData($_POST);

    $SqlInsert="INSERT INTO `CoursesElg`(`ElgCoSnNo`, `AdmCoId`, `AdmBrId`, `AdmEmSrNo`, `ElgCoPId`, `ElgCoGrpCode`, `ElgCoCode`, `ElgCoShName`, `ElgCoName`, `ElgCoLevel`, `ElgCoStat`, `EntryStat`, `EntryBy`, `EntryTime`,`ElgCoType`,`ElgCoMust`,`ElgCoAdmMode`,`ElgCoMustJson`) VALUES ('$sel_session','$sel_course','$sel_branch','$AdmEmSrNo','$ElgCoPId','$ElgCoGrpCode','$ElgCoCode','$ElgCoShName','$ElgCoName','$ElgCoLevel','1','E','$login_id','$TimeStamp','$ElgCoType','$ElgCoMust','$ElgCoAdmMode','$ElgCoMustJson')";
    $ResInsert=fexecute($SqlInsert);
    $LastInsId=$conn->insert_id;
    if($ElgCoPId=='0')
    {
        $Update="update CoursesElg set ElgCoPId='$LastInsId' where 	ElgCoId='$LastInsId' limit 1 ";
        $UpdateRes=fexecute($Update);
    }?>
    <script>
        ajax_combo3("QualiConfigSave.php","#AdmElg","#QualCo","",".body_overlay","ShowQualCourse");
        ajax_combo3("QualiConfigSave.php","#AdmElg","#Res","",".body_overlay","ShowTbl");
        $("#Group option").prop("selected", false);
        $("#ElgCoAdmMode option").prop("selected", false);
        $('#ShowTblView').empty();
    </script><?
    if($ResInsert)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Qualification Course Added Sucessfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    { 
        new_alert('fa fa-warning', 'WARNING', 'Failed To Add Qualification Course...!', 'Red', 'close','','',''); exit();
    }
    
}
elseif($_REQUEST['spcl_value']=='ShowQualCourse')
{?>
    <script>
    jQuery(document).ready(function($){
        $('.add option:first').after($('<option />', { "value": 'N', text: 'Add New' }));
    });
    </script><?
    Select_Course_Elg(" and ElgCoPId=ElgCoId ",1,$required,$size,"form-control input-sm add",$disabled,'ajax_combo3("QualiConfigSave.php","#AdmElg","#SaveMsg","",".body_overlay","ShowQuaLvl")',$label,'QualCourse',$QualCourse,$compl);
}
elseif($_REQUEST['spcl_value']=='ShowQuaLvl')
{
    $ArrFlush=array('ElgCoCode','ElgCoShName','ElgCoName','ElgCoLevel','ElgCoType','HiddenElgCoLevel','HiddenElgCoType','TxtForNoYrOrSem','TxtForheads');
    foreach( $ArrFlush as $flush)
    { 
        ?><script>$('<? echo"#".$flush;?>').val('');</script><?
    }
    if($QualCourse!='N' and !empty($QualCourse))
    {
        $GetCourseElgRecords= GetCourseElgRecords($QualCourse,'1');
        extract($GetCourseElgRecords);
        ?><script> ajax_combo3("QualiConfigSave.php","#AdmElg","#ShowTblView","",".body_overlay","ShowTblView","<? echo $QualCourse."|1";?>");</script><?
       
        $ArrFlushAttr=array('readonly','readonly','readonly','disabled','disabled','','','readonly','readonly');
        foreach( $ArrFlush as $KeyFlush => $flush)
        { 
            ?><script>
                $('<? echo"#".$flush;?>').val('<? echo $$flush;?>');
                $('<? echo"#".$flush;?>').attr('<? echo $ArrFlushAttr[$KeyFlush];?>', 'true');
            </script><?
        }
    }
    else
    {
        $ArrFlushAttr=array('readonly','readonly','readonly','disabled','disabled','','','readonly','readonly');
        foreach( $ArrFlush as $KeyFlush => $flush)
        { 
            ?><script>
                $('<? echo"#".$flush;?>').removeAttr('<? echo $ArrFlushAttr[$KeyFlush];?>', 'false');
            </script><?
        }
        foreach( $ArrMustFie as $Field)
        { 
            ?><script> $('<? echo"#".$Field;?>').prop('checked', false); 
            $('<? echo"#".$Field;?>').removeAttr('disabled', false);</script><?
        }
        ?><script>$('#ShowTblView').empty();</script><?
    }?>
    <script> 
        $('#HiddenElgCoLevel').val('<? echo $ElgCoLevel;?>');
        $('#HiddenElgCoType').val('<? echo $ElgCoType;?>');
        $('#HiddenMustFields').val('<? echo $ElgCoMust;?>');
        $('#HiddenElgCoMustJson').val('<? echo $ElgCoMustJson;?>');
    </script><?
}
elseif($_REQUEST['spcl_value']=='CheckSrnNo')
{
    $MaxEmSrno=get_val("SELECT EmSrNo FROM `Exams` WHERE `CfBrId` ='$sel_branch' order by EmSrNo desc limit 1","EmSrNo");
    if($AdmEmSrNo >$MaxEmSrno)
    {
        ?><script>ajax_combo3("QualiConfigSave.php","#AdmElg","#Res","",".body_overlay","ShowTbl")</script><?
        new_alert('fa fa-warning', 'WARNING', 'Please Define Exam Master For This Serial No...!', 'Red', 'close','','','','','AdmEmSrNo'); exit();
    }
    ?><script>ajax_combo3("QualiConfigSave.php","#AdmElg","#Res","",".body_overlay","ShowTbl")
    ajax_combo3("QualiConfigSave.php","#AdmElg","#DivAdmTyp","",".body_overlay","ADM_TYPE");</script><?
}
elseif($_REQUEST['spcl_value']=='ADM_TYPE')
{
    $CoAdmMode=get_val("SELECT CoAdmMode FROM `Courses` where CfCoId='$sel_course' limit 1","CoAdmMode");
    $ImplodeCoAdmMode="'".implode("','",explode('|',$CoAdmMode))."'";
    SelectCodes(" and CdId in ($ImplodeCoAdmMode) ",$refresh,"form-control input-sm multiselect ","ElgCoAdmMode",$onclick,'1','Admission Mode','ADM_TYPE',$disabled,'1');
}
elseif($_REQUEST['spcl_value']=='ShowTbl')
{
    $ArrBlank=array('ElgCoCode','ElgCoShName','ElgCoName','ElgCoLevel','ElgCoType','HiddenElgCoLevel','HiddenElgCoType','Group','QualCourse','HiddenMustFields','ElgCoAdmMode',"TxtForNoYrOrSem",'TxtForheads');
    $ArrBlankAttr=array('readonly','readonly','readonly','disabled','disabled','','','','disabled','','','readonly','readonly');
    foreach($ArrBlank as $KeyBlank => $Element)
    {
        ?><script>
            $("#<?echo $Element;?>").val(""); 
            $('#<?echo $Element;?>').removeAttr('<? echo $ArrBlankAttr[$KeyBlank];?>', 'false');
        </script><?
    }
    foreach( $ArrMustFie as $Field)
    { 
         ?><script> $('<? echo"#".$Field;?>').prop('checked', false); 
         $('<? echo"#".$Field;?>').attr('disabled', false);</script><?
    }
    ?>
    <script> 
        $('#ShowTblView').empty();
        $("#Group option").prop("selected", false);
        $("#ElgCoAdmMode option").prop("selected", false);
        $('#btn_save').attr('onclick','return ajax_combo3("QualiConfigSave.php","#AdmElg","#SaveMsg","",".body_overlay","SaveCoElg")');
        $("#btn_save").val("Save");
    </script>
    <?
    if(!empty($AdmEmSrNo) and !empty($sel_branch) and !empty($sel_course) and !empty($sel_faculty) and !empty($sel_session))
    {
        include 'QualiConfigTbl.php';
    }
}
elseif($_REQUEST['spcl_value']=='ShowEditMode')
{
    $GetCourseElgRecords= GetCourseElgRecords($del_id,'0');
    extract($GetCourseElgRecords);
   ?><script> ajax_combo3("QualiConfigSave.php","#AdmElg","#ShowTblView","",".body_overlay","ShowTblView","<? echo $del_id."|0";?>");</script><?
   
    if($ElgCoPId==$del_id)
    {
        $QualCourse=$del_id;
    }
    else{
        $QualCourse=$ElgCoPId;
    }
    $ArrElgCoGrpCode=array_filter(explode('|',$ElgCoGrpCode));
    $ArrElgCoAdmMode=array_filter(explode('|',$ElgCoAdmMode));
    $ImpElgCoGrpCode='"'.implode('","',$ArrElgCoGrpCode).'"';
    $ImpElgCoAdmMode='"'.implode('","',$ArrElgCoAdmMode).'"';
    $PassId="|".$ElgCoId."|".$ElgCoPId."|".$QualCourse."|";
   
    $ArrBlank=array('ElgCoCode','ElgCoShName','ElgCoName','ElgCoLevel','ElgCoType','HiddenElgCoLevel','HiddenElgCoType','Group','QualCourse','HiddenMustFields','ElgCoAdmMode');
    $ArrBlankAttr=array('readonly','readonly','readonly','disabled','disabled','','','','disabled','');
    foreach($ArrBlank as $KeyBlank => $Element)
    {
        ?><script>
        $('<? echo"#".$Element;?>').val('<? echo $$Element;?>');
            $('#<?echo $Element;?>').removeAttr('<? echo $ArrBlankAttr[$KeyBlank];?>', 'false');
        </script><?
    }
    ?><script> 
        $('#ElgCoLevel').attr('disabled', 'true');
        $('#QualCourse').attr('disabled', 'true');
        $('#Group').val([<? echo $ImpElgCoGrpCode; ?>]);
        $('#ElgCoAdmMode').val([<? echo $ImpElgCoAdmMode; ?>]);
        $('#btn_save').attr('onclick','return ajax_combo3("QualiConfigSave.php","#AdmElg","#SaveMsg","",".body_overlay","Update","<? echo $PassId;?>");');
        $("#btn_save").val("Update");
    </script><?
}
elseif($_REQUEST['spcl_value']=='Update')
{

    $ArrVal=["sel_session","sel_faculty","sel_course","sel_branch","AdmEmSrNo","Group","ElgCoCode","ElgCoShName","ElgCoName",'ElgCoAdmMode'];
    $ElgCoGrpCode='|'.implode('|',$Group).'|'; 
    $ElgCoAdmMode='|'.implode('|',$ElgCoAdmMode).'|'; 
    $PassId=array_filter(explode('|',$del_id));
    $AutoId=$PassId[1];
    $ParenId=$PassId[2];
    $QualCourse=$PassId[3];
    if($QualCourse=='N')
    {
        $ElgCoPId=0;
        array_push( $ArrVal,"QualCourse","ElgCoLevel");
    }
    $ElgCoYrSem='';
    if(!empty($TxtForNoYrOrSem) and !empty($TxtForheads))
    {
        $ArrValidationCheck=[$YrSemRow,$YrSemColumn];
        foreach($ArrValidationCheck as $VCheck)
        {
            if(empty(array_filter($VCheck)))
            {
                new_alert('fa fa-warning', 'WARNING', 'Please Enter Year/Semester Name and Head Name...!', 'Red', 'close','','','',$Val); exit();
            }
        }
        $RowsString='';
        $YrSemComp='';
        
        for($r=0;$r<$TxtForNoYrOrSem;$r++)
        {
            $RowRandValue=$YrSemRowRand[$r];
            $RowsString= $RowsString.$RowRandValue."@".$YrSemRow[$r]."#";
            $ColumnString='';
            for($c=0;$c<$TxtForheads;$c++)
            {
                $ColRandValue=$YrSemColumnRand[$c];
                foreach($ArrForObtMinMax as $Index => $ObtMinMax)
                {
                    $RequestFor=$RowRandValue.'_'.$ColRandValue.'_'.$Index;
                    $IsComp=$_REQUEST[$RequestFor];
                    if($IsComp==''){ $IsComp='0';}
                    $YrSemComp= $YrSemComp.$RequestFor.'@'.$IsComp.'#';
                }
                $ColumnString= $ColumnString.$ColRandValue."@".$YrSemColumn[$c]."#";
            }
        }
       
        $ElgCoYrSem="|RowCount#".$TxtForNoYrOrSem."|ColumnCount#".$TxtForheads."|Rows#".$RowsString."|Columns#".$ColumnString."|Validation#".$YrSemComp."|";
        $ArrayOfTieData1=array(
        "RowCount"=>$TxtForNoYrOrSem,
        "ColumnCount"=>$TxtForheads,
        "Rows"=>$RowsString,
        "Columns"=>$ColumnString,
        "Validation"=>$YrSemComp,
       );
    }
    $ElgCoMust='';
    
    foreach($ArrMustFie as $KeyFie => $MustFie)
    {
        if(in_array($MustFie,$CheckMustFields))
        {
            $ElgCoMust=$ElgCoMust."|".$MustFie."=>1";
            $ArrayOfTieData[$MustFie]=1;
        }
        else{
            $ElgCoMust=$ElgCoMust."|".$MustFie."=>0";
            $ArrayOfTieData[$MustFie]=0;
        }
        
    }
    $ElgCoMust=$ElgCoMust."|";
    
    $ElgCoMust=$ElgCoMust.$ElgCoYrSem;
    $ElgCoMustJson=FetchJsonQualiMasterData($_POST);
    
    foreach($ArrVal as $Val)
    {
       if(empty($$Val))
       {
            new_alert('fa fa-warning', 'WARNING', 'Please Enter / Select All Fields...!', 'Red', 'close','','','',$Val); exit();
       } 
    }
    $UpdateAutoIdCoursesElg="update CoursesElg set ElgCoGrpCode='$ElgCoGrpCode',ElgCoCode='$ElgCoCode',ElgCoShName='$ElgCoShName',ElgCoName='$ElgCoName',ElgCoType='$ElgCoType',ElgCoMust='$ElgCoMust',ElgCoAdmMode='$ElgCoAdmMode',ElgCoMustJson='$ElgCoMustJson' where ElgCoId='$AutoId' and  ElgCoStat='1' and EntryStat='E' and ElgCoPId='$ParenId' limit 1";
    $ResAutoIdCoursesElg=fexecute($UpdateAutoIdCoursesElg);
    if($ResAutoIdCoursesElg )
    {
        $UpdateParenIdCoursesElg="update CoursesElg set ElgCoCode='$ElgCoCode',ElgCoShName='$ElgCoShName',ElgCoName='$ElgCoName',ElgCoType='$ElgCoType',ElgCoMust='$ElgCoMust',ElgCoAdmMode='$ElgCoAdmMode',ElgCoMustJson='$ElgCoMustJson' where ElgCoPId='$AutoId' and  ElgCoStat='1' and EntryStat='E' ";
        $ReseParenIdCoursesElg=fexecute($UpdateParenIdCoursesElg);
    }?>
    <script>
        ajax_combo3("QualiConfigSave.php","#AdmElg","#QualCo","",".body_overlay","ShowQualCourse");
        ajax_combo3("QualiConfigSave.php","#AdmElg","#Res","",".body_overlay","ShowTbl");
        $("#ShowTblView").empty();
        $('#btn_save').attr('onclick','return ajax_combo3("QualiConfigSave.php","#AdmElg","#SaveMsg","",".body_overlay","SaveCoElg")');
        $("#btn_save").val("Save");
    </script><?
    if($ResAutoIdCoursesElg)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Qualification Course Updated Sucessfully...!', 'Green', 'close','','','');exit();
    }
    else
    { 
        new_alert('fa fa-warning', 'WARNING', 'Failed To Updated Qualification Course...!', 'Red', 'close','','',''); exit();
    }
}
elseif($_REQUEST['spcl_value']=='Delete')
{
    $UpdateAutoIdCoursesElg="update CoursesElg set ElgCoStat='0' where ElgCoId='$del_id' and  ElgCoStat='1' and EntryStat='E' limit 1";
    $ResAutoIdCoursesElg=fexecute($UpdateAutoIdCoursesElg);
    ?>
    <script>
        ajax_combo3("QualiConfigSave.php","#AdmElg","#QualCo","",".body_overlay","ShowQualCourse");
        ajax_combo3("QualiConfigSave.php","#AdmElg","#Res","",".body_overlay","ShowTbl"); 
        $('#btn_save').attr('onclick','return ajax_combo3("QualiConfigSave.php","#AdmElg","#SaveMsg","",".body_overlay","SaveCoElg")');
        $("#btn_save").val("Save");
    </script><?
    if($ResAutoIdCoursesElg)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Qualification Course Deleted Sucessfully...!', 'Green', 'close','','','');exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Delete Qualification Course...!', 'Red', 'close','','',''); exit();
    }
}
elseif($_REQUEST['spcl_value']=='ShowTblView')
{
    if(!empty($TxtForheads) and !empty($TxtForNoYrOrSem))
    {
        if($del_id!='undefined')
        {
            $Arrdel_id=array_filter(explode('|',$del_id));
            $ElgCoMustJson=get_val("SELECT ElgCoMustJson  FROM `CoursesElg` where  ElgCoId='$Arrdel_id[0]' and ElgCoStat='1' and EntryStat='E' limit 1","ElgCoMustJson");
           
            $JsonDecodedCoMust=json_decode($ElgCoMustJson);
            $RowCount=$JsonDecodedCoMust[0]->RowCount;
            $ColCount=$JsonDecodedCoMust[0]->ColCount;
            $ArrRowName=$JsonDecodedCoMust[1]->ArrRowName;
            $ArrColName=$JsonDecodedCoMust[1]->ArrColName;
            $ArrRowValRand=$JsonDecodedCoMust[2]->ArrRowValRand;
            $ArrColValRand=$JsonDecodedCoMust[2]->ArrColValRand;
            $ArrForVerticalTot=$JsonDecodedCoMust[3]->ArrForVerticalTot;
            $ArrForHorizontalTot=$JsonDecodedCoMust[3]->ArrForHorizontalTot;
            $ArrResultStat=$JsonDecodedCoMust[4]->ArrResultStat;
            $ArrExtraDetails=$JsonDecodedCoMust[5]->ArrExtraDetails;
          
        }
        else
        {
            $RowCount=$TxtForNoYrOrSem;
            $ColCount=$TxtForheads;
        }?>
           <table class="table table-bordered">
            <tbody>
                <tr>
                    <td> Head Name </td>
                    <td rowspan="3" >Ask For Result Status</td>
                    <? unset($ArrRandForCol);
                    for($c=0;$c<$ColCount;$c++)
                    {
                        if(!empty($ArrColValRand))
                        {
                            $RandForCol=$ArrColValRand[$c];
                        }
                        else{
                            $RandForCol=mt_rand(10, 10000);
                            $ArrRandForCol[]=$RandForCol;
                        }

                       ?><td colspan='<? echo count($ArrForObtMinMax);?>'> 
                            <input type="text" name="YrSemColumn[]" value="<?echo $ArrColName[$c];?>" placeholder="Head <? echo $c;?>" style="width:100%" id="YrSemColumn<? echo $c;?>" class="ClassToRead" > 
                            <input type="hidden" name='YrSemColumnRand[]' value="<?echo $RandForCol;?>">
                        </td><?
                    }?>
                    <td rowspan="3" align="center">Attach Marksheet </td>
                    <td rowspan="3 " align="center"> Horizontal Total </td>
                    <td rowspan="3 " align="center"> Other</td>
                </tr>
                <tr>
                    <td> Vertical Total </td>
                    <? 
                    for($c=0;$c<$ColCount;$c++)
                    {
                       if(!empty($ArrColValRand))
                       {
                           $RandForCol=$ArrColValRand[$c];
                       }
                       else{
                           $RandForCol=$ArrRandForCol[$c];
                       }
                        $VertiTotId="IsVertiTot_".$RandForCol;
                       ?><td colspan='<? echo count($ArrForObtMinMax);?>' align="center"> 
                           <input type="checkbox" name="IsVertiTot_<?echo $RandForCol; ?>" id="IsVertiTot_<?echo $RandForCol; ?>" value="1" <? if($ArrForVerticalTot->$VertiTotId=='1'){ ?> checked <?}?>  onclick="return checkthis('IsVertiTot_<?echo $RandForCol; ?>','VTOT<? echo $RandForCol;?>','')" >
                           <input type="hidden" name="IsVertiTot[]" value="IsVertiTot_<?echo $RandForCol; ?>">
                        </td><?
                    }?>
                </tr>
                <tr>
                    <td> Year / Semester </td> <?
                    for($c=0;$c<$ColCount;$c++)
                    {
                        foreach($ArrForObtMinMax as $ObtMinMax) {?><td align="center"><? echo $ObtMinMax;?></td><? }
                    }?>
                </tr>
                <?for($r=0;$r<$RowCount;$r++)
                {
                    if(!empty($ArrRowValRand))
                    {
                        $RandForRow=$ArrRowValRand[$r];
                    }
                    else{
                        $RandForRow=mt_rand(10, 10000);
                    }
                    ?><tr>
                        <td>
                            <input type="text" name="YrSemRow[]" value="<?echo $ArrRowName[$r];?>" placeholder="Year / Semester <? echo $r;?>" style="width:100%" class="ClassToRead" "> 
                            <input type="hidden" name='YrSemRowRand[]' value="<?echo $RandForRow;?>"> 
                        </td>
                        <td align="center"> 
                            <input type="checkbox" name="ResultStat_<? echo $RandForRow; ?>" id="ResultStat_<? echo $RandForRow; ?>" value="1"> 
                        </td><?
                        for($c=0;$c<$ColCount;$c++)
                        {
                            if(!empty($ArrColValRand))
                            {
                                $RandForCol=$ArrColValRand[$c];
                            }
                            else{
                                $RandForCol=$ArrRandForCol[$c];
                            }
                            foreach($JsonDecodedCoMust as $Index => $ArrJsonMust)
                            {
                                if($JsonDecodedCoMust[$Index]->RowValRand==$RandForRow and $JsonDecodedCoMust[$Index]->ColValRand==$RandForCol)
                               
                                { 
                                    $JsonDecodedRCCompData=$JsonDecodedCoMust[$Index]->Config;
                                }
                               
                            }
                            foreach($ArrForObtMinMax as $Index1 => $ObtMinMax)
                            {
                                if(!empty($ArrColValRand))
                                {
                                    $RandForCol=$ArrColValRand[$c];
                                }
                                else{
                                    $RandForCol=$ArrRandForCol[$c];
                                }
                                $ChkBoxName=$RandForRow.'_'.$RandForCol.'_'.$Index1;
                                $Class='';
                                $IsVerticalTotal=$_REQUEST["IsVertiTot_".$RandForCol];
                                $IsHorizontalTotal=$_REQUEST["IsHorizTot_".$RandForRow];
                                if(($Index1=='VTOT' and  $IsVerticalTotal=='') or (  $Index1=='HTOT' and  $IsHorizontalTotal==''))
                                {  
                                    $readonly="readonly"; 
                                    $style="background:transparent;pointer-events: none;";
                                }
                                else
                                { 
                                    $readonly='';$style='';
                                }
                                if($Index1=='VTOT'){ $Class=$Index1.$RandForCol;}
                                if($Index1=='HTOT'){ $Class=$Index1.$RandForRow;}
                                
                                if($Index1==' '){ $Class=$Index1.$RandForRow;}
                                ?>
                                <td align="center"> 
                                    <input type="checkbox" name="<? echo $ChkBoxName; ?>"  value="1"  <? if($JsonDecodedRCCompData->$Index1=='1'){?> checked <?} ?> class="ClassToRead <? echo $Class;?>" style="<? echo $style;?>" <? echo $readonly;?>>
                                       
                                </td><?
                            }
                        }?>
                        
                        <td align="center">
                            <input type="checkbox" name="Attach<? echo $RandForRow; ?>" id="Attach<? echo $RandForRow; ?>" value="1" class="ClassToRead" >
                        </td>
                        <td align="center">
                            <?php 
                            $HorizTotId="IsHorizTot_".$RandForRow;
                            ?>
                            <input type="checkbox" name="IsHorizTot_<? echo $RandForRow; ?>" id="IsHorizTot_<? echo $RandForRow; ?>" value="1"   <? if($ArrForHorizontalTot->$HorizTotId=='1'){ ?> checked <?}?>  class="ClassToRead"  onclick="return checkthis('IsHorizTot_<?echo $RandForRow; ?>','HTOT<? echo $RandForRow;?>','')">
                            <input type="hidden" name="IsHorizTot[]" value="IsHorizTot_<?echo $RandForRow; ?>">
                        </td>
                        <td> 
                            <?php 
                            SelectCodes($condition,$refresh,"multiselect-ui form-control input-sm","ExtraQualiDet_".$RandForRow,$onclick,$compl,$label,'QUA_EXTRA',$disabled,"1","CdCode",$size);
                             $RowWiseExtraDet=$ArrExtraDetails->$RandForRow; unset($ArrRExtraDetIndex);
                             foreach($RowWiseExtraDet as $RExtraDetIndex => $RExtraDet)
                             {
                                 if($RExtraDet=='1'){ $ParaRExtraDet='COMP_';}else{$ParaRExtraDet='OPT_';}
                                $ArrRExtraDetIndex[]=$ParaRExtraDet.$RExtraDetIndex;
                             }
                            $ImpMarksheetShowTyp='"'.implode('","',$ArrRExtraDetIndex).'"';?>
                            <script> $('#ExtraQualiDet_<?echo $RandForRow;?>').val([<? echo $ImpMarksheetShowTyp; ?>]);</script>
                        </td>
                    </tr><?
                    $SqlQUA_EXTRA="SELECT CdCode,CdId,CdSpFlag FROM `codes` where CdType='QUA_EXTRA' ";
                    $ResQUA_EXTRA=fexecute($SqlQUA_EXTRA);
                    while($QUA_EXTRAData=farray_fetch($ResQUA_EXTRA))
                    {
                        extract($QUA_EXTRAData);?>
                        <input type="hidden" name="QUA_EXTRA_Vali[<? echo $CdCode;?>]" value="<? echo $CdId;?>"> 
                        <input type="hidden" name="QUA_EXTRA_Combi[<? echo $CdCode;?>]" value="<? echo $CdSpFlag;?>">   <?
                    }

                    $ResultStatId='ResultStat_'.$RandForRow;
                    if($ArrResultStat->$ResultStatId=='1')
                    {?> 
                        <script> $('#ResultStat_<? echo $RandForRow; ?>').prop('checked',true); </script> <?
                    }
                    if($JsonDecodedRCCompData->Doc=='1')
                    {
                        ?><script> $('#Attach<? echo $RandForRow; ?>').prop('checked',true); </script> <?
                    }
                }?>
            </tbody>
         </table>
        <?
        if($Arrdel_id[1]=='1')
        {?>
            <script>
                $('.ClassToRead').prop('readonly',true);
                $(".ClassToRead").css("cursor", "not-allowed");
                $(".ClassToRead").css("background-color", "#eee");
                $(".ClassToRead").css("pointer-events", "none");   
            </script><?
        }
    }
}


function GetCourseElgRecords($ElgCoId,$DisabledFlag)
    {
        if($DisabledFlag=='1')
        { 
            $DisabFlag=true;
        }
        else{
            $DisabFlag=false;
        }
        $GetSqlCoursesElg="SELECT ElgCoLevel,ElgCoCode,ElgCoShName,ElgCoName,ElgCoPId,ElgCoGrpCode,ElgCoId,ElgCoType,ElgCoMust,ElgCoAdmMode,ElgCoMustJson FROM `CoursesElg` where  ElgCoId='$ElgCoId' and ElgCoStat='1' and EntryStat='E' limit 1";
        $ResGetCoursesElg=fexecute($GetSqlCoursesElg);
        $GetCoursesElg=farray_fetch($ResGetCoursesElg);
        extract($GetCoursesElg);
        unset($ArrElgCoMust);
        $ArrElgCoMust=array_filter(explode('|',$ElgCoMust));
        
        foreach($ArrElgCoMust as $Must)
        {
            unset($ArrMust);
        
            if (strpos($Must, '=>') !== false) 
            {
                $ArrMust=explode('=>',$Must);
                if($ArrMust[1]=='1')
                { 
                    $CheckedFlag=true;
                }
                else
                {
                    $CheckedFlag=false;
                }
              
                ?><script> 
                    $('<? echo"#".$ArrMust[0];?>').prop('checked','<? echo $CheckedFlag;?>');
                    $('<? echo"#".$ArrMust[0];?>').prop('disabled', '<? echo $DisabFlag;?>');
                </script><?
            }
            elseif(strpos($Must, '#') !== false) 
            {
                $ArrMust=explode('#',$Must);

                if($ArrMust[0]=='RowCount')
                {
                    $TxtForNoYrOrSem=$ArrMust[1];
                }
                elseif($ArrMust[0]=='ColumnCount')
                {
                    $TxtForheads=$ArrMust[1];
                }elseif($ArrMust[0]=='Rows')
                {
                    $ArrRows=$ArrMust;
                }
                elseif($ArrMust[0]=='Columns')
                {
                    $ArrColumns=$ArrMust;
                } elseif($ArrMust[0]=='Validation')
                {
                    $ArrValidation =$ArrMust;
                }
            }
        }?>
        <script> 
        $('#TxtForNoYrOrSem').val('<? echo $TxtForNoYrOrSem;?>');
        $('#TxtForheads').val('<? echo $TxtForheads;?>');</script><?
       
       
        $new_array = array('TxtForNoYrOrSem'=>$TxtForNoYrOrSem, 'TxtForheads'=>$TxtForheads);

        $ReturnArray=array_merge($GetCoursesElg, $new_array);
        
        return($ReturnArray);
    }

    Function  FetchJsonQualiMasterData($POST)
    {

        $ArrForObtMinMax=array("Obt"=>'Obt Marks',"Min"=>'Min Marks',"Max"=>'Max Marks',"HTOT"=>"Horizontal Total","VTOT"=>"Vertical Total");
        extract($POST); 

        
       
        $ArrayOfMatrix=array(
            "RowCount"=>$TxtForNoYrOrSem,
            "ColCount"=>$TxtForheads
            );

        $ArrayOfRowCol=array(
            "ArrRowName"=>$YrSemRow,
            "ArrColName"=>$YrSemColumn
            );
        
        $ArrayOfRowColRand=array(
            "ArrRowValRand"=>$YrSemRowRand,
            "ArrColValRand"=>$YrSemColumnRand
            );
        
        $IsVertiTotValidation=array();
        $IsHorizTotValidation=array();
        for($ForColCount=0;$ForColCount<$TxtForheads;$ForColCount++)
        {
            $IsVertiTotId="IsVertiTot_".$YrSemColumnRand[$ForColCount];
            
            unset($RowWiseVertiTot);
            
            for($ForRowCount=0;$ForRowCount<$TxtForNoYrOrSem;$ForRowCount++)
            {
                $RowWiseVertiTotId=$YrSemRowRand[$ForRowCount].'_'.$YrSemColumnRand[$ForColCount]."_VTOT";
                $RowWiseVertiTot[]=$_REQUEST[$RowWiseVertiTotId];
            }
            $IsVertiTotValidation[$IsVertiTotId]=$RowWiseVertiTot;
        }
        
        unset($ColumnWiseHorizTot);
        unset($ArrResultStat);
        
        unset($ArrRowWiseExtraQuali);

        for($ForRowCount=0;$ForRowCount<$TxtForNoYrOrSem;$ForRowCount++)
        {
            $IsHorizTotId="IsHorizTot_".$YrSemRowRand[$ForRowCount];
            $ResultStat="ResultStat_".$YrSemRowRand[$ForRowCount];
            $ExtraQualiDet="ExtraQualiDet_".$YrSemRowRand[$ForRowCount];
            unset($RowWiseExtraQuali);
            foreach($$ExtraQualiDet as $ExtraQuali)
            {
                $ArrExtraQuali=explode('_',$ExtraQuali);
                $NonCombiVal=$QUA_EXTRA_Combi[$ExtraQuali];
                $ExtraQualVal=$QUA_EXTRA_Vali[$ExtraQuali];
                if(in_array($NonCombiVal,$$ExtraQualiDet))
                {
                    new_alert('fa fa-warning', 'WARNING', 'Please Select Valid Combination For Other Details...!', 'Red', 'close','','','',$ExtraQualiDet); exit();
                }
                $RowWiseExtraQuali[$ArrExtraQuali[1]]=$ExtraQualVal;
            }
            for($ForColCount=0;$ForColCount<$TxtForheads;$ForColCount++)
            {
                $ColumnWiseHorizTotId=$YrSemRowRand[$ForRowCount].'_'.$YrSemColumnRand[$ForColCount]."_HTOT";
                $ColumnWiseHorizTot[]=$_REQUEST[$ColumnWiseHorizTotId];
            }
            $IsHorizTotValidation[$IsHorizTotId]=$ColumnWiseHorizTot;
            $ArrResultStat['ResultStat_'.$YrSemRowRand[$ForRowCount]]=$$ResultStat;
            $ArrRowWiseExtraQuali[$YrSemRowRand[$ForRowCount]]=$RowWiseExtraQuali;
        }
        
        foreach($IsVertiTot as $VIndex=> $VTot)
        {
            $ArrIsVertiTot[$VTot]=$$VTot;
            if(sizeOf(array_filter($IsVertiTotValidation[$VTot]))=='0' and $$VTot=='1')
            {
                new_alert('fa fa-warning', 'WARNING', 'Please Select Year / Semester For `'.$YrSemColumn[$VIndex].'` Vertical Total...!', 'Red', 'close','','','',$Val); exit();
            }
        }
        foreach($IsHorizTot as $HIndex=> $HTot)
        {
            $ArrIsHorizTot[$HTot]=$$HTot;
            if(sizeOf(array_filter($IsHorizTotValidation[$HTot]))=='0' and $$HTot=='1')
            {
                new_alert('fa fa-warning', 'WARNING', 'Please Select Head Name For `'.$YrSemRow[$HIndex].'` Horizontal Total...!', 'Red', 'close','','','',$Val); exit();
            }
        }
        $ArrayOfHorizVertiTot=array(
            "ArrForVerticalTot"=>$ArrIsVertiTot,
            "ArrForHorizontalTot"=>$ArrIsHorizTot
            );
        $ArrayOfResultStatus=array(
                "ArrResultStat"=>$ArrResultStat
                );  
        $ArrOfExtraDetails=array(
                "ArrExtraDetails"=>$ArrRowWiseExtraQuali
                );  
        $ArrayOfQualConfig=array();
        $SetOfArrForPush=array('ArrayOfMatrix','ArrayOfRowCol','ArrayOfRowColRand','ArrayOfHorizVertiTot','ArrayOfResultStatus','ArrOfExtraDetails');   
        foreach($SetOfArrForPush as $ArrPush)
        {
            array_push($ArrayOfQualConfig,$$ArrPush);
        }    
    
        for($ForRowCount=0;$ForRowCount<$TxtForNoYrOrSem;$ForRowCount++)
        {
            $Attachment="Attach".$YrSemRowRand[$ForRowCount];
           
            for($ForColCount=0;$ForColCount<$TxtForheads;$ForColCount++)
            {
                foreach($ArrForObtMinMax as $Index => $ObtMinMax)
                {
                    $RequestFor=$YrSemRowRand[$ForRowCount].'_'.$YrSemColumnRand[$ForColCount].'_'.$Index;
                    $IsComp=$_REQUEST[$RequestFor];
                    if($IsComp==''){ $IsComp='0';}
                    $ConfigArray[$Index]=$IsComp;
                }
                $ConfigArray["Doc"]=$$Attachment;
                $ArrayOfMainCrunch=array(
                    "RowId"=>$ForRowCount,
                    "ColId"=>$ForColCount,
                    "RowValRand"=>$YrSemRowRand[$ForRowCount],
                    "ColValRand"=>$YrSemColumnRand[$ForColCount],
                    "RowName"=>$YrSemRow[$ForRowCount],
                    "ColName"=>$YrSemColumn[$ForColCount],
                    "Config"=>$ConfigArray
                    );
                array_push($ArrayOfQualConfig,$ArrayOfMainCrunch);
            }
        }
        array_push($ArrayOfQualConfig,$ArrayOfRowForSumma);
        $ElgCoMustJson=json_encode($ArrayOfQualConfig);
        
        return $ElgCoMustJson;
    }
?>
