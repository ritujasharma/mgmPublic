<?
    $ShowHeader='1';
    $ShowFooter='1';
    require_once("../shared/shared_files.php");
    extract($_POST);
    $MarkSheetId=$_REQUEST['MarkSheetId'];
    $TblArray=array('MarkSheetMaster','MarkSheetHead');
    $TabFields=array('MarkSheetAbbr','MarkSheetName','MarkSheetRmk','MarkSheetTitle','MsGroupName','MsHeadName');

    
// // Create myerror function which prints message to user and logs the error
// function myerror($error_no, $error_msg,$error_file, $error_line) { 
//     echo "Error: [$error_no] $error_msg Error in $error_file on line $error_line<br>"; 
// 	$err_date = date("Y-m-d H:i:s");
//     error_log("$err_date:Custom Error-Failed to connect to MySQL!\r\n", 3, "c:/wamp/logs/apache_error.log"); //File 
//     //If required,when the error occurs the script can be stopped or redirected to an index page
//     //die(); 
// }  
  
// // Setting the default Error Handler function using set_error_handler command
// set_error_handler("myerror"); 
  
// $a = 10; 
// $b = 0; 
// if ($a > 18)
// {
//   // This will force a user defined error due to failure in Business Logic
//   trigger_error("Triggered Validation Error<br>",E_USER_NOTICE);
// }
	
// // This will generate Normal Divide by zero error 
// echo($a / $b);

// // Restore previous error handler
// restore_error_handler(); 

  
?>
<html>
<head>
    <link rel="stylesheet" href="../css/styles.css">
    <script src="../js/choosen.js"></script>
    <style type="text/css">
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
       
        .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
        .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
        .toggle .btn .btn-primary
        {
            margin-top: 38px !important;
        }
    </style>
    <script> $('#MsHeadActive').val('off');</script>
</head>
<body>
    <form method="post" name="MarksStatement" id="MarksStatement" autocomplete="off" class="form-group">
    <?php
    $SqlParts="select CdCode, CdDesc from codes where CdType='part' order by CdSeq";
    $ResParts=fexecute($SqlParts);
    while($GetParts=farray_fetch($ResParts))
    {
        extract($GetParts);
        $PartName[]=$CdDesc;
        $PartCode[]=$CdCode;
    }

    $SqlHeads="select CdCode, CdDesc from codes where CdType='EHIH' order by CdSeq";
    $ResHeads=fexecute($SqlHeads);
    while($GetHeads=farray_fetch($ResHeads))
    {
        extract($GetHeads);
        $HeadName[]=$CdDesc;
        $HeadCode[]=$CdCode;
    }
    $ArrForBoldVal=array("BFN"=>"Bold Field Name","BFV"=>"Bold Field Value","BFVN"=>"Bold Field + Bold Field Value");
    foreach($ArrForBoldVal as $IndexBold => $BoldVal)
    {
        ?><input type="hidden" name="ArrForBoldVal[<?php echo $IndexBold; ?>]" value="<?php echo $BoldVal; ?>"> <?   
    }?>

    <input type="hidden" name="HidArrHeadingName[]" id="HidArrHeadingName[]" value="None">
    <input type="hidden" name="HidArrHeadingCode[]" id="HidArrHeadingCode[]" value="NA-NA"><?
    foreach($PartCode as $Index1 => $SinglePartCode)
    {
        $SinglePartName=$PartName[$Index1];
        $ArrHeadingName[]=$SinglePartName." -  Assessment";
        $ArrHeadingCode[]=$SinglePartCode;
        ?>
        <input type="hidden" name="HidArrHeadingName[]" id="HidArrHeadingName[]" value="<? echo $SinglePartName." -  Assessment"; ?>">
        <input type="hidden" name="HidArrHeadingCode[]" id="HidArrHeadingCode[]" value="<? echo $SinglePartCode; ?>">
        <?
    }

    foreach($PartCode as $Index1 => $SinglePartCode)
    {
        $SinglePartName=$PartName[$Index1];
        foreach($HeadCode as $Index2 => $SingleHeadCode)
        {        
            $SingleHeadName=$HeadName[$Index2];
            $ArrHeadingName[]=$SinglePartName." - ".$SingleHeadName;
            $ArrHeadingCode[]=$SinglePartCode."-".$SingleHeadCode;
            ?>
            <input type="hidden" name="HidArrHeadingName[]" id="HidArrHeadingName[]" value="<? echo $SinglePartName." - ".$SingleHeadName; ?>">
            <input type="hidden" name="HidArrHeadingCode[]" id="HidArrHeadingCode[]" value="<? echo $SinglePartCode."-".$SingleHeadCode; ?>"><?
        }
    }
    ?>
    <input type="hidden" name="HidArrHeadingName[]" id="HidArrHeadingName[]" value="Internal - Theory - Paper">
    <input type="hidden" name="HidArrHeadingCode[]" id="HidArrHeadingCode[]" value="IN-TH-P"> 
    <input type="hidden" name="HidArrHeadingName[]" id="HidArrHeadingName[]" value="External - Theory - Paper">
    <input type="hidden" name="HidArrHeadingCode[]" id="HidArrHeadingCode[]" value="EX-TH-P">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    
        <!--Marksheet Abbrevations-->
        <?php include 'MarkSheetMasterConfig.php'; ?>

        <!--Marksheet Abbrevations-->
        <?php include 'MarkSheetAbbrMarginConfig.php'; ?>

        <!--Marksheet Other Details-->
        <?php include 'MarkSheetOthDetailsConfig.php'; ?>
        
        <!--Marksheet Header Config-->
        <?php include 'MarkSheetHeaderConfig.php';?> 

        <!--Marksheet Save Part 1-->
        <div class="row form-group">        
            <div class="form-group col-md-2">
                <div style="margin-top:25px;">
                    <input type="button" style="width:100%;" class="btn btn-primary btn-sm" type="button" name="BtnSave" id="BtnSave" value="Define Marksheet" onclick='ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#SaveMsg","",".body_overlay","DefineMarksheet")'>
                </div>
            </div>
            <div class="form-group col-md-1">
                <div style="margin-top:25px;">
                    <a href="MarkSheetMaster.php"><input type="button" style="width:100%;" class="btn btn-danger btn-sm" value="Cancel"></a>
                </div>
            </div>
        </div>

        <!--Marksheet Head Code-->
        <?php include 'MarkSheetHeadsConfig.php';?> 

        <input type='hidden' name='MarkSheetId' id='MarkSheetId' value='<? echo $MarkSheetId; ?>'>
        <input type='hidden' name='MarkSheetHeader' id='MarkSheetHeader' value=''>
        <input type='hidden' name='MarkSheetExtra' id='MarkSheetExtra' value=''>
        <div id="SaveMsg"></div>
        <div id="ViewHeads"></div>
    </form>
</body>
</html>
    <?
    $SqlMarkSheetMaster="select * from MarkSheetMaster where MarkSheetStat='1' and MarkSheetId='$MarkSheetId' limit 1";
    $ResMarkSheetMaster=fexecute($SqlMarkSheetMaster);
    $ArrShowStatmentNO='';
    while($GetMarkSheetMaster=farray_fetch($ResMarkSheetMaster))
    {
        extract($GetMarkSheetMaster);
        $MarkSheetHeader=mysqli_real_escape_string($conn, $MarkSheetHeader);
        $ArrForShowTyp=array_filter(explode('|',$MarkSheetShowTyp));
        $ImpMarksheetShowTyp='"'.implode('","',$ArrForShowTyp).'"';
        if(in_array('SSRN',$ArrForShowTyp) or in_array('SSRNB',$ArrForShowTyp))
        {
        ?><script> $('#ShowStatmentNO').val([<? echo $ImpMarksheetShowTyp; ?>]); </script><?
        }
        if(in_array('SRDD',$ArrForShowTyp) or in_array('SRDDN',$ArrForShowTyp))
        {
        ?><script> $('#ShowResDeclDt').val([<? echo $ImpMarksheetShowTyp; ?>]); </script><?
        }
        $ShowCandiName=get_val("select CdCode from codes where CdType='NAMEFORMAT' and CdCode in ($ImpMarksheetShowTyp)","CdCode");
        $JsonArrOfMarkSheetShowValue=json_decode($MarkSheetShowValue);
        $MarksheetType=$JsonArrOfMarkSheetShowValue->MarksheetType;
        $MarksContentSize=$JsonArrOfMarkSheetShowValue->MarksContentSize;
  
        foreach($JsonArrOfMarkSheetShowValue as $ActionShowValKey => $ActionShowVal)
        {
            ?><script> $('#<? echo $ActionShowValKey;?>').val('<? echo $ActionShowVal; ?>'); </script><?
        }
        if(empty($MarksheetType)){ $MarksheetType='1';}
        ?>
        <script>
            ajax_combo3("MarkSheetHeaderConfigSave.php","#MarksStatement","#HeaderConfigTbl","",".body_overlay","HeaderConfigTbl");
            ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#SaveMsg","",".body_overlay","ShowMarkType","1");
            $("#MarkSheetName").val('<? echo $MarkSheetName; ?>');
            $("#MarksheetType").val('<? echo $MarksheetType; ?>');
            $("#MarksContentFontSize").val('<? echo $MarksContentSize; ?>');
            $("#ShowCandiName").val('<? echo $ShowCandiName; ?>');
            $("#MarkSheetTitle").val('<? echo $MarkSheetTitle; ?>');
            $("#MarkSheetHeader").val('<? echo $MarkSheetHeader; ?>');
            $("#MarkSheetFontSize").val('<? echo $MarkSheetFontSize; ?>');
            $('#MarkSheetExtra').val('<? echo $MarkSheetExtra?>');
            $("#MarkSheetOrient").val('<? echo $MarkSheetOrient; ?>');
            $("#MarkSheetRmk").val('<? echo $MarkSheetRmk; ?>');
            $("#MarkSheetAbbr").val('<? echo $MarkSheetAbbr; ?>');
            $('#MarksheetShowTyp').val([<? echo $ImpMarksheetShowTyp; ?>]);
            $("#BtnSave").val("Update Marksheet");
            $("#BtnSaveHead").prop("disabled",false);
            $("#MsHeadName").val("");
            $("#MsHeadCode").val("");
            $('#BtnSave').attr('onclick','return ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#SaveMsg","",".body_overlay","UpdateMarksheet");');
            ajax_combo3("MarkSheetHeadsConfigSave.php","#MarksStatement","#ViewHeads","",".body_overlay","ViewHeads");
            ajax_combo3("MarkSheetOthDetailsConfigSave.php","#MarksStatement","#ResOfConfigTypeTbl","",".body_overlay","ShowCummuConfigTbl");
        </script>
        <?
        if($MarksheetType=='2')
        {
            $SqlAssignMarkSheet="select SnNo,ExmId,EmId from AssignMarkSheet where MarkSheetId='$MarkSheetId'  and EntryStat='1' limit 1";
            $AssignMarkSheetInfo=farray_fetch(fexecute($SqlAssignMarkSheet));
            extract($AssignMarkSheetInfo);
            $sel_course=get_val("select CfCoId from Exams where EmId='$EmId' limit 1","CfCoId");
            $sel_faculty=get_val("select CfFcId from Courses where CfCoId='$sel_course' limit 1","CfFcId"); 
            $CfBrId=get_val("SELECT CfBrId FROM `Exams` where EmId='$EmId' limit 1","CfBrId"); 
            ?>
                <script>
                    $('#sel_session').val('<? echo $SnNo;?>');
                    
                    ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#td_esession","",".body_overlay","ShowExamination",'1');
                    setTimeout(function(){   
                        $('#ExmId').val('<? echo $ExmId;?>');	
                        $('#sel_session').css('pointer-events','none');$('#sel_session').css('background-color','#eee');
                        $('#ExmId').css('pointer-events','none');$('#ExmId').css('background-color','#eee');
                    }, 2000);
                    setTimeout(function(){   
                        $('#sel_faculty').val('<? echo $sel_faculty;?>');  
                        $('#sel_faculty').css('pointer-events','none');$('#sel_faculty').css('background-color','#eee'); 
                        }, 2000);
                    setTimeout(function(){  ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#TdBranch","",".body_overlay","cts_course","<? echo $sel_course;?>"); }, 2000);
                    setTimeout(function(){  ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#TdExam","",".body_overlay","Branch","<? echo $sel_course;?>"); }, 2000);
                    setTimeout(function(){     $('#sel_course').val('<? echo $sel_course;?>'); $('#sel_branch').val('<? echo $CfBrId;?>'); }, 3000);
                    ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#td_course","",".body_overlay","cts_faculty","<? echo $sel_faculty;?>");
                
                    setTimeout(function(){    
                        $('#EmId').val('<? echo $EmId;?>');  
                        $('#EmId').css('pointer-events','none');$('#EmId').css('background-color','#eee');
                        $('#sel_course').css('pointer-events','none');$('#sel_course').css('background-color','#eee');
                        $('#sel_branch').css('pointer-events','none');$('#sel_branch').css('background-color','#eee');
                    }, 4000);  
                    $("#MarksheetType").prop("readonly",true); 
                    $('#MarksheetType').css('pointer-events','none');
                    $('#MarksheetType').css('background-color','#eee');
                </script><?   
        }
    }
    $ArrForConfSplval=array("1"=>"CumuDetails","2"=>"CurrentExam","3"=>"PreviousExam");
    foreach($ArrForConfTyp as $KyTyp => $ConfTyp)
    {
        
        $FontSizeLabel="FontSize".$ConfTyp;?><script> 
        $('#<? echo $ConfTyp;?>').val('<? echo $JsonArrOfMarkSheetShowValue->$ConfTyp?>');
        $('#<? echo 'FontSize'.$ConfTyp;?>').val('<? echo $JsonArrOfMarkSheetShowValue->$FontSizeLabel?>');
        </script><?
    }
    $InfoSchem=GetINFORMATION_SCHEMA($TblArray,$TabFields,$mysql_database,'1');
    foreach($InfoSchem as $Key =>$Schem)
    {
        if($Key=='MsGroupName'){$Key='TextGrpName';}
        ?> <script> $("#<? echo $Key?>").attr('maxlength','<? echo $Schem;?>');</script><?php
    }
    $HideShowArr=array('td_session','td_esession','td_faculty','td_course','TdExam','TdBranch');
    if(empty($MarkSheetId))
    {
        array_push($HideShowArr,"DivMarkSchema","DivCopyMarkSchema");
    }
    foreach($HideShowArr as $HideShowArrElement)
    {
        ?><script>$("#<?echo $HideShowArrElement;?>").hide();</script><?php
    }?><script type="text/javascript">
    $(function() 
    {
        $('.multiselect-ui').multiselect({
            includeSelectAllOption: true,
            enableFiltering: true,
             maxHeight: 350      
        });
    });
</script>