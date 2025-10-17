
<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$StuWrkFlwMode=$_SESSION['StuWrkFlwMode'];
$ArrForObtMinMax=array("Obt"=>'Obt Marks',"Min"=>'Min Marks',"Max"=>'Max Marks');
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
$LabelForLevel="Course Level "; 
$LabelForQualiName="Course Name";    
$LabelForStream="Faculty";
$LabelForUniversity="Board / University";
$UsrRoleId=$_SESSION['UsrRoleId'];
$StuAcadEmSrNo=GetEmSrNo($StuAcadEmId);
$ArrForSInjection=[$StuQualLvl,$StuQualName,$TxtSubName,$StuQualUni,$StuQualClg,$StuQualRgNo,$StuQualSeatNo,$StuQualMarksObt,$StuQualMarksTot,$StuQualPercent,$StuQualGrade,$StuQualCgpi,$StuQualClass,$StuQualPlace,$StuQualId];
if(PARAM_CONFIG_MODE=='PAHSU')
{
    $LabelForRgNo='Enter PRN No.';
}
else 
{
    $LabelForRgNo='Mark List Registration No.';
}
$ArrForSInjectionMsg=[$LabelForLevel,$LabelForQualiName,'Subject Name',$LabelForUniversity,'College / School  Name','Registration Number','Seat Number','Obtained Marks','Total Marks','Percentage','Grade','CGPI','Class','Place','Hidden Element'];

SqlInjectionChk($ArrForSInjection,$ArrForSInjectionMsg);

$EduDetSeq=$ArrTabOrder[array_search('TabStudEduDetails',$ArrSpclVal)];
$AcadDetSeq=$ArrTabOrder[array_search('TabStudAcadDetails',$ArrSpclVal)];
if($StuAdmMode=='0')
{
    $AdmModeCondi=" and  ( ElgCoAdmMode  like '%|2|%' or ElgCoAdmMode  like '%|3|%' )";
}
else
{
    $AdmModeCondi="and ElgCoAdmMode  like '%|$StuAdmMode|%'";
}

$SessionCondi='';
if(empty($_SESSION['StuSnNo']))
{
    $SessionCondi="SELECT SnNo FROM `Sessions` where SnStatus='O' and SnAdmStat='1'";
}
else{
    $SessionCondi=$_SESSION['StuSnNo'];
}
if($EduDetSeq < $AcadDetSeq and ($DualMode=='DUALFORM' or $UsrRoleId=='R25') )//
{
    $ConditionCouElg=" ElgCoSnNo in ($SessionCondi) and AdmEmSrNo in (SELECT distinct EmSrNo FROM `Exams` where EntryStat='1' and ( EmLatEntry='Y' or (EmLatEntry='N' and EmSrNo='1') )) $AdmModeCondi";
}
elseif($StuWrkFlwMode=='3' and $UsrRoleId=='R25')
{
   $ConditionCouElg=" ElgCoSnNo in ($SessionCondi) and AdmEmSrNo in (SELECT distinct EmSrNo FROM `Exams` where EntryStat='1' and ( EmLatEntry='Y' or (EmLatEntry='N' and EmSrNo='1') )) $AdmModeCondi";
}
elseif($StuWrkFlwMode=='3')
{
   $ConditionCouElg=" ElgCoSnNo in ($SessionCondi) and AdmEmSrNo in (SELECT distinct EmSrNo FROM `Exams` where EntryStat='1' and ( EmLatEntry='Y' or (EmLatEntry='N' and EmSrNo='1') ))  $AdmModeCondi ";
}

else
{
   $ConditionCouElg="ElgCoSnNo='$sel_session' and AdmCoId='$StuAcadCoId' and AdmBrId='$StuAcadBrId' and AdmEmSrNo='$StuAcadEmSrNo'  $AdmModeCondi";
}

if($SpclValue=='ShowClgs')
{
    if($SpclId!='undefined')
    { 
        $ArrSpclId=explode('|',$SpclId);
        $StuQualClg=$ArrSpclId[0]; 
        $CompFlagForSchOrClg=$ArrSpclId[1]; 
    }
    if($StuInHouse=='')
    {
        $StuInHouse=get_val("select StuInHouse from TabStuReservation where StuId='$StuId' and StuStat='1' limit 1","StuInHouse");       
    }
   
    if($StuInHouse=='1' and $StuQualLvl=='-112')
    {
        if(PARAM_CONFIG_MODE=='HBSU'){ $ClgCondi=" where CgId in ('1','3')";}
        select_college("","","","form-control input-sm",$disabled,$ClgCondi,"",'','1',$AllId,$AllLabel,'',"StuQualClg","");
    }
    else
    {
        ?>
        <label style="padding-left:0;" class="control-label"  for="textinput">College / School  Name</label>
        <label id="LabelClgSch"> <? if($CompFlagForSchOrClg=='1'){ ?> <font style='color:red;'> *</font> <?}?></label>
        <input class="form-control input-sm" type="text" id="StuQualClg" name="StuQualClg" value="<? echo $StuQualClg; ?>" />
        <?
    }
}

if ($SpclValue=='QualLevel') 
{
    $QualLevelCondi='';
    $ArrBlank=["StuQualName","StuQualUni", "StuQualName", "StuQualPassYr", "StuQualRgNo", "StuQualSeatNo", "StuQualMarksObt","StuQualGrade", "StuQualMarksTot", "StuQualPercent", "StuQualClass","StuQualPlace",'StuQualCgpi','StuQualClg','StuQualLvl'];
   
    if(SHOW_COURSE_FORMAT=='COMBO' )
    {
        $QualLevelCondi=" and LevelId in (select ElgCoLevel from `CoursesElg` where $ConditionCouElg and  ElgCoStat='1' and EntryStat='E' )";
        
        if($SpclId=='undefined')
        {
            $QualLevelCondi=$QualLevelCondi. "  and LevelId not in (select StuQualLvl from TabStuQualification where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$HidStuId')";
        }
       
       $CompFlag=0;
    }
    else
    {
        $ValidArrayId=['LabelObtainedMarks', 'LabelTotalMarks','LabelPercentage'];
        foreach($ValidArrayId as $KeyId => $COMust)
        {
            ?><script>$('<? echo "#".$COMust;?>').html("<span style='color:red'> * </span>");</script><?
        }
        $CompFlag=1;
    }
    ?><script>ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#DivPassYr","",".body_overlay","ShowYear","<? echo $CompFlag;?>");  
    ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#SaveMsgEdu","",".body_overlay","ResultStatValidation");
    $('#ShowTblView').empty(); </script>
    
    <? select_level($QualLevelCondi,"1","","","form-control input-sm",$disabled,"","StuQualLvl","StuQualLvl",'ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#DivQualName","",".body_overlay","QualName");',"","","","1","1");
     if($SpclId!='undefined')
     {
        ?><script> $('#StuQualLvl').val('<? echo $SpclId;?>');
        $('#StuQualLvl').css({"pointer-events":"none","background":"#eee"});</script><?
     }
     else
     {
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        ?><script>
        $('#BtnEduDetsSave').attr('onclick','return SaveEdu(0);');
        $("#BtnEduDetsSave").val("Save Qualification Details");
        $('#BtnEduDetsSaveC').attr('onclick','return SaveEdu(1);');
        $("#BtnEduDetsSaveC").val("Save & Continue");
        $('#StuQualName').css({"pointer-events":"","background":""});
        </script><?
     }
   
}
elseif($SpclValue=='QualName')
{
   
    if($SpclId!='undefined')
    {
        $ArrSpclId=explode('|',$SpclId);
        $StuQualLvl=$ArrSpclId[0];
        $StuQualName=$ArrSpclId[1];
        ?><script> $('#StuQualName').val('<? echo $StuQualName;?>'); $('#StuQualName').css({"pointer-events":"none","background":"#eee"});</script><?
    }
    else
    {
        $ArrBlank=["StuQualName","StuQualUni", "StuQualName", "StuQualPassYr", "StuQualRgNo", "StuQualSeatNo", "StuQualMarksObt","StuQualGrade", "StuQualMarksTot", "StuQualPercent", "StuQualClass","StuQualPlace",'StuQualCgpi','StuQualClg'];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");  </script><?      
        }
    }
    ?><script>$('#ShowTblView').empty();</script><?
    if(SHOW_COURSE_FORMAT=='TEXT')
    {
        ?><label ><? echo $LabelForQualiName;?></label><span style="color:red"> *</span>
        <input type="text" name="StuQualName" id="StuQualName" value=""  class="form-control input-sm">
         <script type="text/javascript">ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#UnivBoardId","",".body_overlay","ShowUnivBoard");
        </script><?
    }
    elseif(SHOW_COURSE_FORMAT=='COMBO' )
    {
        if($SpclId=='undefined')
        {
            $StuQualName=get_val("select group_concat(StuQualName) as StuQualName  from TabStuQualification where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$HidStuId' ","StuQualName");
        
            if(!empty($StuQualName))
            {
                $SqlElgGrp="SELECT ElgCoGrpCode,ElgCoPId  FROM `CoursesElg` WHERE `ElgCoPId`in($StuQualName) ";
                $ResElgGrp=fexecute($SqlElgGrp);
                unset($ArrElgGrp);
                while($DataElgGrp=farray_fetch($ResElgGrp))
                {
                    extract($DataElgGrp);
                    $ElgCoGrpCode=array_filter(explode('|',$ElgCoGrpCode));
                    foreach($ElgCoGrpCode as $Grp)
                    {
                        $ArrElgGrp[]=$Grp;
                    }
                }
                
                $ArrElgGrpCount=array_count_values($ArrElgGrp);
                $ArrElgGrpCountMax=max($ArrElgGrpCount);
                $C=0;
                $QualiCondition='';
                foreach($ArrElgGrpCount  as $Key =>$Count)
                {
                   // if($Count==$ArrElgGrpCountMax)
                    {
                        if($C > 0){   $QualiCondition=$QualiCondition." or "; }
                        if($C=='0'){ $QualiCondition=$QualiCondition." and ( ";}
                        $QualiCondition=$QualiCondition."ElgCoGrpCode like '%|$Key|%' ";
                        $C++;
                    }
                }
                $QualiCondition=$QualiCondition.")  and ElgCoPId not in ($StuQualName)";
            }
        }
        Select_Course_Elg("and $ConditionCouElg and ElgCoLevel='$StuQualLvl' $QualiCondition ",'1',$required,$size,"form-control input-sm add",$disabled,'ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#UnivBoardId","",".body_overlay","ShowUnivBoard");',$LabelForQualiName,'StuQualName',$StuQualName,'1','distinct ElgCoPId as ElgCoId ,ElgCoName');
    } 
    else 
    {
        select_course("  and CfLevelId='$StuQualLvl'  ",$refresh,$required,$size,"form-control input-sm",$disabled,$onclick,$LabelForQualiName,"StuQualName",$StuQualName,'1',$IsAcad,$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,$IsLabel,$selectAllActive,$multicheckbox);
    }
}
elseif($SpclValue=='ShowYear')
{
    $ArrSpclId=explode('|',$SpclId);
    $StuQualPassYr=$ArrSpclId[1];
    if($StuQualPassYr!='')
    {
        ?><script> $('#StuQualPassYr').val('<? echo $StuQualPassYr;?>');</script><?
    }
    $DefinedStrtYr=date("Y",strtotime($StuBirthDate));
    $CustomEndYr=date("Y");
    Select_PassYear('Year Of Passing','StuQualPassYr',$StuQualPassYr,$disabled,$session_start,'',$ArrSpclId[0],$required,'0', '',$CustomEndYr,$DefinedStrtYr);
    $JsonDecodedCoMust=json_decode($ElgCoMustJson);
    $RowCount=$JsonDecodedCoMust[0]->RowCount;
    $ColCount=$JsonDecodedCoMust[0]->ColCount;
    if($RowCount >0 and $ColCount > 0)
    {
       $disabledFlag=true;
    }
    else
    {
        $disabledFlag=false;
    } ?>
    <script>   $('#StuQualPassYr').prop('disabled','<? echo $disabledFlag;?>');</script> <?
}
elseif($SpclValue=='ShowUnivBoard')
{?>
    <label style="padding-left:0;" class="control-label" id="LabelBoardUniversity" for="textinput"><? echo $LabelForUniversity;?></label><span style="color:red"> *</span> <?
    if($StuQualLvl >0){ $Condi=" and UnivBoardType='1'";}else{ $Condi=" and UnivBoardType='2'"; }

    if(SHOW_COURSE_FORMAT=='COMBO' )
    {
        if($SpclId=='undefined'){$SpclId='1';}else{ $ArrSpclId=explode('|',$SpclId); $StuQualName=$ArrSpclId[2];}
       
        $COMustLabelId = array("PassYear"=>"LabelPassYear", "RgNo"=>"LabelRegistrationNumber", "SeatNo"=>"LabelSeatNumber", "ObtMarks"=>"LabelObtainedMarks", "TotMarks"=>"LabelTotalMarks", "EnterPerc"=>"LabelPercentage", "AutoPerc"=>"LabelAutoPercentage", "Grade"=>"LabelGrade", "Class"=>"LabelClass", "Place"=>"LabelPlace", "Doc"=>"LabelAttachDocument","SchOrClg"=>"LabelClgSch");
        $ElgCoMustJson='';
        $SqlCoMust="select ElgCoMust,ElgCoMustJson from `CoursesElg` where $ConditionCouElg AND ElgCoPId='$StuQualName' and ElgCoStat='1' and EntryStat='E' limit 1";
        $ResCoMust=farray_fetch(fexecute($SqlCoMust));
        extract($ResCoMust);
        
        if(!empty($ElgCoMust))
        {
            ?><script>$('#ElgCoMust').val('<? echo $ElgCoMust;?>');$('#ElgCoMustJson').val('<? echo $ElgCoMustJson;?>');</script><?
            $JsonDecodedCoMust=json_decode($ElgCoMustJson);
            $RowCount=$JsonDecodedCoMust[0]->RowCount;
            $ColCount=$JsonDecodedCoMust[0]->ColCount;
            if($RowCount >0 and $ColCount > 0)
            {
               $disabledFlag=true;
               ?><script>  $('#StuQualResStat').val(''); </script><?
            }
            else
            {
                $disabledFlag=false;
            }
            ?>
            <script> 
                $('#StuQualMarksObt').prop('disabled','<? echo $disabledFlag;?>');
                $('#StuQualMarksTot').prop('disabled','<? echo $disabledFlag;?>');
                $('#StuQualPercent').prop('disabled','<? echo $disabledFlag;?>');
                $('#StuQualPassYr').prop('disabled','<? echo $disabledFlag;?>');
                $('#StuQualSeatNo').prop('disabled','<? echo $disabledFlag;?>');
                $('#StuQualResStat').prop('disabled','<? echo $disabledFlag;?>');
               
            </script>
            <?
            unset($ArrElgCoMust);
            $ArrElgCoMust=array_filter(explode('|',$ElgCoMust));
            foreach($ArrElgCoMust as $KeyId => $COMust)
            {
                unset($ArrCoMust);
                if (strpos($COMust, '=>') !== false) 
                {  
                    $ArrCoMust=explode('=>',$COMust);
                    $Id='#'.$COMustLabelId[$ArrCoMust[0]];
                    if(!empty($ArrCoMust) and $ArrCoMust[1]=='1')
                    {
                        if($ArrCoMust[0]=='EnterPerc')
                        {
                            ?><script>$('#StuQualMarksTot').removeAttr('onblur');$('#StuQualMarksObt').removeAttr('onblur');</script><?
                        }
                        if($ArrCoMust[0]=='SchOrClg')
                        {
                           $CompFlagForSchOrClg=$ArrCoMust[1];
                        }
                        elseif($ArrCoMust[0]=='AutoPerc' )
                        {
                            ?><script>
                                $('#StuQualMarksTot').attr('onblur','return CalPercent()');
                                $('#StuQualMarksObt').attr('onblur','return CalPercent()');
                            </script><?
                        }?> 
                        <script>$('<? echo $Id;?>').html("<span style='color:red'> * </span>");</script><?
                    }
                    else
                    {
                        ?><script>$('<? echo $Id;?>').html("");</script><?
                    }
                    if($ArrCoMust[0]=='PassYear' )//and $ArrCoMust[1]=='1'
                    {
                        ?><script>ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#DivPassYr","",".body_overlay","ShowYear","<? echo $ArrCoMust[1].'|'.$ArrSpclId[1];?>"); </script><?
                    }
                }
            }
            ?><script> ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#ShowTblView","",".body_overlay","ShowTblView","<? echo $ArrSpclId[0].'|'.$ArrSpclId[3];?>");</script><?
        }
        else
        {
            foreach($COMustLabelId AS $LabelId)
            {
                ?><script>$('<? echo "#".$LabelId;?>').html("");</script><?
            }
            ?><script>$('#ShowTblView').empty();//$('#FileStuQualDoc').empty();</script><?
        }
    }
    if($StuQualId!='')
    {
        $ParaClgSch= $StuQualClg."|".$CompFlagForSchOrClg."|";
        ?><script>ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#ClgDiv","",".body_overlay","ShowClgs","<? echo $ParaClgSch;?>")</script><?
    }
    if(SHOW_BOARD_OR_UNIVERSITY_FORMAT=='TEXT')
    {?>
        <input type="text" name="StuQualUni" id="StuQualUni" value="<? echo $StuQualUni;?>"  class="form-control input-sm"><?
    }
    elseif(SHOW_BOARD_OR_UNIVERSITY_FORMAT=='COMBO' and SHOW_COLLEGE_NAME=='1')
    {
       $ParaClgSch= "|".$CompFlagForSchOrClg."|";
        SelectBoardUniversity("","1","form-control input-sm","StuQualUni",'ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#ClgDiv","",".body_overlay","ShowClgs","'.$ParaClgSch.'");ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#SaveMsgEdu","",".body_overlay","ChkRgnoValid")');//and UnivBoardType='$StuQualLvl'
    }
    elseif(SHOW_BOARD_OR_UNIVERSITY_FORMAT=='COMBO')
    {
        SelectBoardUniversity("","1","form-control input-sm","StuQualUni",'ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#SaveMsgEdu","",".body_overlay","ChkRgnoValid")');//and UnivBoardType='$StuQualLvl'
    }
    
  
}
elseif($SpclValue=='ChkRgnoValid')
{
    echo $UnivBoardIsHome=get_val("select UnivBoardIsHome from UnivBoardMaster where UnivBoardId='$StuQualUni' and UnivBoardStat='1' limit 1","UnivBoardIsHome");
    if($UnivBoardIsHome=='1' and PARAM_CONFIG_MODE!='SRTMU')
    {
        ?> <script> $('#LabelRegistrationNumber').html("<span style='color:red'> * </span>");</script> <?
    }
    else{
        ?> <script> $('#LabelRegistrationNumber').html("");</script> <?
    }
}
elseif($SpclValue=='SaveEducationDetails')
{  
    
    $ArrImgExt = ['PNG','png','JPG','jpg','JPEG','jpeg','PDF','pdf'];
    $ArrAllowedFile = array("image/jpg","image/JPG","image/jpeg","image/png","image/JPEG","image/PNG","application/pdf","application/PDF");
    $ReturnValidData=ValidationForQualification($_POST,$ConditionCouElg);
    $StuQualMarksData=$ReturnValidData[0];
    $DocValidFlag=$ReturnValidData[1];
    $StuQualMarksJsonData=$ReturnValidData[2];
    if (PARAM_CONFIG_MODE != 'KKH') 
    {
        $DocStuQualFile=$_FILES['StuQualDoc']['name'];
        $DocStuQualFileSize = $_FILES["StuQualDoc"]["size"];
        $DocSizeLimit = 256000; // 250kb
        if(!empty($DocStuQualFile))
        {
            $file_extension = pathinfo($_FILES["StuQualDoc"]["name"], PATHINFO_EXTENSION);
            $AllowedFiles=implode(',', $ArrImgExt);
            // if (!in_array($file_extension, $ArrImgExt))
            // {
            //     new_alert('fa fa-warning', 'WARNING', 'Please Upload Only '.$AllowedFiles.' file...!', 'Red', 'close','','','','');
            //     exit();
            // }
            $DocumentTempLoc = $_FILES['StuQualDoc']['tmp_name'];
            $MimeTypeDoc = ChkFileExt($DocumentTempLoc,$ArrAllowedFile);
            if ($MimeTypeDoc != '1' OR !in_array($file_extension, $ArrImgExt))
            {
                new_alert('fa fa-warning', 'WARNING', 'Invalid File, Only '.$AllowedFiles.' File Formats Are Allowed...!', 'Red', 'close','','','','');
                ?><script>$("#StuQualDoc").val("");</script><?php
                exit();
            }
            elseif ($DocStuQualFileSize > $DocSizeLimit)
            {
                // elseif (($_FILES["StuQualDoc"]["size"] > 104857600)) 
                new_alert('fa fa-warning', 'WARNING', 'Please Upload Softcopy  Less Than 250 KB...!', 'Red', 'close','','','','');
                ?><script>$("#StuQualDoc").val("");</script><?php
                exit();
            }
            $Rand=rand(10,100);
            $FileName="DegOrBoard_".$StuUniqId."_".$Rand.".".$file_extension;
            $FileName_Final="../uploads/".$StuUniqId."/".$FileName;
            move_uploaded_file($_FILES['StuQualDoc']['tmp_name'], $FileName_Final);
            $StuQualiFile=$FileName;
        }
        elseif($DocValidFlag=='1' and empty($DocStuQualFile))
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Upload Board / Degree Document...!', 'Red', 'close','','','',''); exit();
        }
    }
    // Validation Ends...
    if(SHOW_COURSE_FORMAT=='COMBO')
    {
        $DupliWhereCondi=" StuUniqId='$StuUniqId' and StuQualLvl='$StuQualLvl' and StuStat='1' and StuId='$HidStuId' and StuQualName='$StuQualName'";
    }
    else 
    {
        $DupliWhereCondi=" StuUniqId='$StuUniqId' and StuQualLvl='$StuQualLvl' and StuStat='1' and StuId='$HidStuId' ";
    }
    $DuplicateCheck=get_val("select StuQualId from `TabStuQualification` where $DupliWhereCondi  order by StuQualId desc limit 1","StuQualId");
    if($DuplicateCheck=='')
    {
        $StuQualClg = mysqli_real_escape_string($conn, $StuQualClg);
        $StuQualPlace = mysqli_real_escape_string($conn, $StuQualPlace);
        if(SHOW_BOARD_OR_UNIVERSITY_FORMAT=='TEXT'){  $StuQualUni = mysqli_real_escape_string($conn, $StuQualUni); }
        if(SHOW_COURSE_FORMAT=='TEXT'){  $StuQualName = mysqli_real_escape_string($conn, $StuQualName); }

        $SqlQualificationDetails="INSERT INTO `TabStuQualification`(`StuUniqId`, `StuRgNo`, `StuQualLvl`, `StuQualStr`, `StuQualUni`, `StuQualName`, `StuQualPassYr`, `StuQualRgNo`, `StuQualSeatNo`, `StuQualMarksObt`, `StuQualMarksTot`, `StuQualPercent`,`StuQualCgpi`, `StuQualClass`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`,`StuQualGrade`,`StuQualPlace`,`StuQualDoc`,`StuId`,`StuQualClg`,`StuQualMarksData`,`StuQualMarksJsonData`,`StuQualResStat`,`StuStatGenMerit`,`StuSGMPassPer`,`StuSGMFrom`,`StuSGMNo`,`StuQualClgType`,`StuQualMediIns`) VALUES ('$StuUniqId', '$StuRgNo', '$StuQualLvl', '$StuQualStr', '$StuQualUni', '$StuQualName', '$StuQualPassYr', '$StuQualRgNo', '$StuQualSeatNo', '$StuQualMarksObt', '$StuQualMarksTot', '$StuQualPercent', '$StuQualCgpi', '$StuQualClass', '1', '$EntryRemark', 'E', '$login_id', '$CurrentTime','$StuQualGrade','$StuQualPlace','$StuQualiFile','$HidStuId','$StuQualClg','$StuQualMarksData','$StuQualMarksJsonData','$StuQualResStat','$StuStatGenMerit','$StuSGMPassPer','$StuSGMFrom','$StuSGMNo','$StuQualClgType','$StuQualMediIns')";
        $ResQualificationDetails=fexecute($SqlQualificationDetails);
        $SuccessMessage="Student Qualification Details Saved Successfully...!";
        $FailureMessage="Unable To Save Student Qualification Details...!";
    }
    else
    {
        $FailureMessage="Student Qualification Details Already Added...!";
    }
    
    
    if($ResQualificationDetails)
    {
        $ArrBlank=["StuQualLvl", "StuQualUni", "StuQualName", "StuQualPassYr", "StuQualRgNo", "StuQualSeatNo", "StuQualMarksObt", "StuQualMarksTot", "StuQualPercent","StuQualGrade","StuQualCgpi", "StuQualClass","StuQualPlace","StuQualDoc",'StuQualClg','HidStuQualDoc','StuQualId','ElgCoMust','StuQualResStat'];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        ?><script>
            ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#DivEduTbl","",".body_overlay","ShowQualTbl");
            ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#Colvl","",".body_overlay","QualLevel");
            $("#StuQualPercent").prop('readonly',false);
            $('#ShowTblView').empty();
            $('#FileStuQualDoc').empty();
        </script><?
        if($SpclId==1)
        {
            ?><script> ajax_combo3("TabStudRegFormSave.php","#FormTabMenu","#DivResponse","",".body_overlay",'<? echo $NextTabEduDets; ?>'); </script><?
        }
        new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close','','','',''); exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', $FailureMessage, 'Red', 'close','','','',''); exit();
    }
}
elseif($SpclValue=='ShowQualTbl')
{
    require("TabStudEduDetailsTbl.php");
}

elseif($SpclValue=='DelQual')
{
    $UpdTabStuQualification="UPDATE `TabStuQualification` SET `StuStat`=0 WHERE `StuQualId`='$SpclId' LIMIT 1";
    $ResUpdTabStuQualification=fexecute($UpdTabStuQualification);
    $ArrBlank=["StuQualLvl", "StuQualUni", "StuQualName", "StuQualPassYr", "StuQualRgNo", "StuQualSeatNo", "StuQualMarksObt", "StuQualMarksTot", "StuQualPercent","StuQualGrade","StuQualCgpi", "StuQualClass","StuQualPlace","StuQualDoc",'StuQualClg','HidStuQualDoc','StuQualId','ElgCoMust','StuQualResStat'];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>
        ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#DivEduTbl","",".body_overlay","ShowQualTbl");
        ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#Colvl","",".body_overlay","QualLevel");
        ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#SaveMsgEdu","",".body_overlay","ResultStatValidation");
        $('#ShowTblView').empty();
        $('#FileStuQualDoc').empty();
    </script><?
    if($ResUpdTabStuQualification)
    {
        new_alert('fa fa-check', 'Success', 'Student Qualification Details Deleted Successfully...!', 'Green', 'close','','','',''); exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Delete Student Qualification Details...!', 'Red', 'close','','','',''); exit();
    }
}
elseif($_REQUEST['spcl_value']=='DisabledRow')
{
    $ArrSpclId=array_filter(explode('|',$SpclId));
    $RandForRow=$ArrSpclId[0];
    $PerCalFlag=$ArrSpclId[1];
    $ResultStat='ResultStat_'.$RandForRow;
    $JsonDecodedCoMust=json_decode($ElgCoMustJson);
    $ArrColValRand=$JsonDecodedCoMust[2]->ArrColValRand;
    $ArrForVerticalTot=$JsonDecodedCoMust[3]->ArrForVerticalTot;
    $ArrForHorizontalTot=$JsonDecodedCoMust[3]->ArrForHorizontalTot;
    $ArrRowValRand=$JsonDecodedCoMust[2]->ArrRowValRand;
    $r=array_search($RandForRow,$ArrRowValRand);
    $ArrForVerticalTotKeysFromObject = array_keys(get_object_vars($ArrForVerticalTot));
    $ArrForHorizTotKeysFromObject = array_keys(get_object_vars($ArrForHorizontalTot));
    
    if($$ResultStat=='2')
    {
       $ReadOnlyText=true;
       $displayText='none';
       $displayAttach='none';
       $displayColor='rgb(238, 238, 238)';
    }
    else
    {
        $ReadOnlyText=false;
        $displayText='';
        $displayColor='';
        $displayAttach='';
    }
    foreach($ArrColValRand as $c => $RandForCol)
    {
        foreach($ArrForObtMinMax as $Index1 => $ObtMinMax)
        {
            $MarksTextId=$RandForRow.'_'.$RandForCol.'_'.$Index1;
            ?><script>  
                $(".body_overlay1").show();
                $('#<? echo $MarksTextId;?>').prop('readonly','<? echo $ReadOnlyText?>');
                $('#<? echo $MarksTextId;?>').css('background-color','<? echo $displayColor?>');
                $('#StarMarked<? echo $RandForRow;?>').css('display','<? echo $displayText?>');
                $('#Attachment<? echo $RandForRow;?>').css('display','<? echo $displayAttach?>');
                $('#SEATNO<? echo $RandForRow;?>').css('display','<? echo $displayAttach?>');
                
                $('#PASSYR<? echo $RandForRow;?>').css('display','<? echo $displayAttach?>');
                
            </script><?
            if($PerCalFlag=='1')//$$ResultStat=='2' and 
            {
                $HidVertiTotName=$RandForCol.'_'.$Index1.'_TotalHid';
            
                $VertiTotId=$RandForCol.'_'.$Index1.'_Total';
                $InputFieldToSaveVertiTotMarks=$ArrForVerticalTotKeysFromObject[$c].'_'.$Index1;

                $HidHorizTotId=$MarksTextId.'_TotalHHid';
                $HidHorizTotName=$RandForRow.'_'.$Index1.'_TotalHid';
                $HorizTotId=$RandForRow.'_'.$Index1.'_Total';
                $InputFieldToSaveHoriTotMarks=$ArrForHorizTotKeysFromObject[$r].'_'.$Index1;
                ?>
                <script>  
                    $('#<? echo $MarksTextId;?>').val(' ');
                    $('#SEATNO<? echo $RandForRow;?>').val('');
                    $('#PASSYR<? echo $RandForRow;?>').val('');
                    $('#<? echo $MarksTextId."_TotalVHid";?>').val('');
                    ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#SaveMsgEdu","",".body_overlay","ShowTotalSummation","<? echo $HidVertiTotName.'|'.$VertiTotId.'|'.$InputFieldToSaveVertiTotMarks;?>");

                    $('#<? echo $HidHorizTotId;?>').val('');
                    ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#SaveMsgEdu","",".body_overlay","ShowTotalSummation","<? echo $HidHorizTotName.'|'.$HorizTotId.'|'.$InputFieldToSaveHoriTotMarks;?>");
                </script><?
            }
            elseif( $PerCalFlag=='1')
            {
                ?><script>  $('#<? echo $MarksTextId;?>').val(' ');</script><?
            }
        }
    }
    ?><script> $('#Attach<? echo $RandForRow;?>').css('display','<? echo $displayText?>');setTimeout(function(){ $(".body_overlay1").hide(); }, 2000);</script><?
    
       
}
elseif($_REQUEST['spcl_value']=='ShowTblView')
{
    include 'TabStudEduDetailsSubTbl.php';
}
elseif($_REQUEST['spcl_value']=='ShowSummation')
{
    
    $ArrSpclId=array_filter(explode('|',$SpclId));
    
    $Marks=$_REQUEST[$ArrSpclId[0]]; 
    $InputFieldToSaveVertiTotMarks=$ArrSpclId[9]; 
    $InputFieldToSaveHoriTotMarks=$ArrSpclId[10]; 
    
    if($ArrSpclId[4]=='1')//vertical total
    { 
        echo $ArrSpclId[3];?>
        <script>
            $('#<? echo $ArrSpclId[1];?>').val('<? echo $Marks; ?>');
            ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#SaveMsgEdu","",".body_overlay","ShowTotalSummation","<? echo $ArrSpclId[3].'|'.$ArrSpclId[2].'|'.$InputFieldToSaveVertiTotMarks;?>");
        </script><?
    }
    if($ArrSpclId[6]=='1')//horizontal total
    {
        $RowWiseHeadForTotal=$ArrSpclId[5];
        $RowWiseHeadWiseMarksArr=$ArrSpclId[7];
        ?>
        <script>
            $('#<? echo $ArrSpclId[8];?>').val('<? echo $Marks; ?>');
            ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#SaveMsgEdu","",".body_overlay","ShowTotalSummation","<? echo $RowWiseHeadWiseMarksArr.'|'.$RowWiseHeadForTotal.'|'.$InputFieldToSaveHoriTotMarks;?>");
        </script><?
    }
}
elseif($_REQUEST['spcl_value']=='ShowTotalSummation')
{
    $ArrSpclId=array_filter(explode('|',$SpclId));
    ?> <script>  
    $('#<? echo $ArrSpclId[1] ?>').html('<? echo array_sum($_REQUEST[$ArrSpclId[0]]);?>'); 
    $('#<? echo $ArrSpclId[2] ?>').val('<? echo array_sum($_REQUEST[$ArrSpclId[0]]);?>'); 
    ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#SaveMsgEdu","",".body_overlay","ShowTotalPercentage","");
    </script><?
}
elseif($_REQUEST['spcl_value']=='ShowTotalPercentage')
{
    $JsonDecodedCoMust=json_decode($ElgCoMustJson);
    $ColCount=$JsonDecodedCoMust[0]->ColCount;
    $ArrForVerticalTot=$JsonDecodedCoMust[3]->ArrForVerticalTot;
    $ArrForVerticalTotKeysFromObject = array_keys(get_object_vars($ArrForVerticalTot));
    $ArrIsVertiTot= $_REQUEST["ArrIsVertiTot"];
    for($c=0;$c<$ColCount;$c++)
    {
        unset($SumOfMarksForPer);
        foreach($ArrForObtMinMax as $Index1 => $ObtMinMax)
        {
            $ArrIsVertiTotId=$ArrForVerticalTotKeysFromObject[$c].'_'.$Index1;
            if($Index1=='Obt')
            {
                    $SumOfMarksForPer=$ArrIsVertiTot[$ArrIsVertiTotId];
            }
            if($Index1=='Max')
            {
                    $MaxMarksForPer=$ArrIsVertiTot[$ArrIsVertiTotId];
            }
          
        }
        $Percentage='';
        $Percentage= ($SumOfMarksForPer*100)/$MaxMarksForPer;
        $Percentage= round($Percentage, 2).'%';
        if($Percentage > 100)
        {
            $Percentage='';
        }
       ?><script>
       var PerId='<? echo $ArrForVerticalTotKeysFromObject[$c];?>';
       $('#'+PerId).html('<?php echo $Percentage;?>');
       $('#Hid'+PerId).val('<?php echo $Percentage;?>');
       </script><?
    }
}
elseif($_REQUEST['spcl_value']=='ViedwQual')
{
    $ViewStuQualificationFields=[ 'StuQualLvl', 'StuQualUni', 'StuQualName', 'StuQualPassYr', 'StuQualRgNo', 'StuQualSeatNo', 'StuQualMarksObt', 'StuQualMarksTot', 'StuQualPercent', 'StuQualClass','StuQualGrade','StuQualSubjName','StuQualPlace','StuQualClg','StuQualCgpi','StuQualMarksData','StuQualId','StuQualMarksJsonData','StuQualResStat','StuStatGenMerit','StuSGMPassPer','StuSGMFrom','StuSGMNo','StuQualMediIns','StuQualClgType'];

    $SqlView="SELECT `" . implode($ViewStuQualificationFields, "`, `") . "`,StuQualDoc FROM `TabStuQualification` where StuQualId='$SpclId' AND `StuStat`='1' AND `EntryStat`='E' limit 1"; 
    $ViewData=farray_fetch(fexecute($SqlView));
    extract($ViewData);
    foreach($ViewStuQualificationFields as $QualFie)
    {
        ?><script> $('#<? echo $QualFie;?>').val('<? echo $$QualFie;?>');</script><?   
    }
    echo $StuQualRgNo;
    if(SHOW_COURSE_FORMAT=='COMBO' )
    {
        if(empty($StuQualPassYr))
        {
            $StuQualPassYr="NOTINUSED";
        }
        ?><script>
        ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#Colvl","",".body_overlay","QualLevel","<? echo $StuQualLvl;?>");
        ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#DivQualName","",".body_overlay","QualName","<? echo $StuQualLvl."|".$StuQualName; ?>");
        ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#UnivBoardId","",".body_overlay","ShowUnivBoard","<? echo 'NOTINUSED|'.$StuQualPassYr.'|'.$StuQualName.'|'.base64_encode($StuQualMarksJsonData);?>");
        
        setTimeout(function(){ ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#SaveMsgEdu","",".body_overlay","ResultStatValidation","1"); }, 2000);
       </script><?
    }
    $DocFile="../uploads/".$StuUniqId."/".$StuQualDoc;
            
    if($StuQualDoc!='' and file_exists($DocFile))
    {
        ?><script>$("#FileStuQualDoc").html('<a href="#" class="ModalDocumentViewerEdu" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalViewEdu<? echo $StuQualId; ?>" data-prod-id="<? echo $StuQualDoc; ?>" data-id="<? echo "../uploads/".$StuUniqId."/".$StuQualDoc; ?>" title="View Document"> View </a>');</script><?
    }
   ?>
    <script>
            $('#BtnEduDetsSave').attr('onclick','return UpdateEdu()');
            $("#BtnEduDetsSave").val("Update Qualification Details");
            $('#BtnEduDetsSaveC').attr('onclick','return UpdateEdu(1)');
            $("#BtnEduDetsSaveC").val("Update & Continue");
            $("#HidStuQualDoc").val('<? echo $StuQualDoc;?>');
            $('#StuQualLvl').css({"pointer-events":"none","background":"#eee"});
    </script>
    <div id="ModalViewEdu<? echo $StuQualId; ?>" class="modal fade" role="dialog">
        <div class="modal-dialog" style="left:auto !important; width:80% !important; height:70% !important; padding-top:0px;">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><p id="TitleEdu" style="margin-bottom:0px;"></p></h4>
                </div>
                <div class="modal-body">
                    <embed scr="" id='ShowEdu' frameborder="0" width="100%" height="100%"/>
                </div>
            </div>
        </div>
    </div>  <? 
}
elseif($_REQUEST['spcl_value']=='UpdateQualiDetails')
{
    $ArrImgExt = ['PNG','png','JPG','jpg','JPEG','jpeg','PDF','pdf'];
    $ArrAllowedFile = array("image/jpg","image/JPG","image/jpeg","image/png","image/JPEG","image/PNG","application/pdf","application/PDF");

    $ReturnValidData=ValidationForQualification($_POST,$ConditionCouElg);
    $StuQualMarksData=$ReturnValidData[0];
    $DocValidFlag=$ReturnValidData[1];
    $StuQualMarksJsonData=$ReturnValidData[2];

    if (PARAM_CONFIG_MODE != 'KKH') 
    {
        $DocStuQualFile=$_FILES['StuQualDoc']['name'];
        $DocStuQualFileSize = $_FILES["StuQualDoc"]["size"];
        $DocSizeLimit = 256000; // 250kb
        if(!empty($DocStuQualFile))
        {
            $file_extension = pathinfo($_FILES["StuQualDoc"]["name"], PATHINFO_EXTENSION);
            $AllowedFiles=implode(',', $ArrImgExt);
            
            $DocumentTempLoc = $_FILES['StuQualDoc']['tmp_name'];
            $MimeTypeDoc = ChkFileExt($DocumentTempLoc,$ArrAllowedFile);
            if ($MimeTypeDoc != '1' OR !in_array($file_extension, $ArrImgExt))
            {
                new_alert('fa fa-warning', 'WARNING', 'Invalid File, Only '.$AllowedFiles.' File Formats Are Allowed...!', 'Red', 'close','','','','');
                ?><script>$("#StuQualDoc").val("");</script><?php
                exit();
            }
            elseif ($DocStuQualFileSize > $DocSizeLimit) 
            {
                // ($_FILES["StuQualDoc"]["size"] > 104857600)
                new_alert('fa fa-warning', 'WARNING', 'Please Upload Softcopy  Less Than 250 KB...!', 'Red', 'close','','','',''); 
                ?><script>$("#StuQualDoc").val("");</script><?php
                exit();
            }
            $Rand=rand(10,100);
            $FileName="DegOrBoard_".$StuUniqId."_".$Rand.".".$file_extension;
            $FileName_Final="../uploads/".$StuUniqId."/".$FileName;
            move_uploaded_file($_FILES['StuQualDoc']['tmp_name'], $FileName_Final);
            $StuQualiFile=$FileName;
        }
        elseif($DocValidFlag=='1' and empty($DocStuQualFile) and empty($HidStuQualDoc))
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Upload Board / Degree Document...!', 'Red', 'close','','','',''); exit();
        }
        elseif(empty($DocStuQualFile) and !empty($HidStuQualDoc))
        {
            $StuQualiFile=$HidStuQualDoc;
        }
    }
    $StuQualClg = mysqli_real_escape_string($conn, $StuQualClg);
    $StuQualPlace = mysqli_real_escape_string($conn, $StuQualPlace);
    if(SHOW_BOARD_OR_UNIVERSITY_FORMAT=='TEXT'){  $StuQualUni = mysqli_real_escape_string($conn, $StuQualUni); }
    if(SHOW_COURSE_FORMAT=='TEXT'){  $StuQualName = mysqli_real_escape_string($conn, $StuQualName); }

    $UpdateQualifi="update TabStuQualification set StuQualUni='$StuQualUni',StuQualPassYr='$StuQualPassYr',StuQualRgNo='$StuQualRgNo',StuQualSeatNo='$StuQualSeatNo',StuQualMarksObt='$StuQualMarksObt',StuQualMarksTot='$StuQualMarksTot',StuQualPercent='$StuQualPercent',StuQualCgpi='$StuQualCgpi',StuQualClass='$StuQualClass',StuQualClg='$StuQualClg',StuQualGrade='$StuQualGrade',StuQualPlace='$StuQualPlace',StuQualDoc='$StuQualiFile',StuQualClg='$StuQualClg',StuQualMarksData='$StuQualMarksData',StuQualMarksJsonData='$StuQualMarksJsonData',StuQualResStat='$StuQualResStat', StuStatGenMerit = '$StuStatGenMerit',StuSGMPassPer = '$StuSGMPassPer' , StuSGMFrom = '$StuSGMFrom', StuSGMNo = '$StuSGMNo', StuQualClgType = '$StuQualClgType', StuQualMediIns = '$StuQualMediIns' where StuStat='1' and EntryStat='E' and StuUniqId='$StuUniqId' and StuQualId='$StuQualId' and StuId='$HidStuId' limit 1";
    $ResQualificationDetails=fexecute($UpdateQualifi);
    $SuccessMessage="Student Qualification Details Updated Successfully...!";
    $FailureMessage="Unable To Update Student Qualification Details...!";
   
    if($ResQualificationDetails)
    {
        $ArrBlank=["StuQualLvl", "StuQualUni", "StuQualName", "StuQualPassYr", "StuQualRgNo", "StuQualSeatNo", "StuQualMarksObt", "StuQualMarksTot", "StuQualPercent","StuQualGrade","StuQualCgpi", "StuQualClass","StuQualPlace","StuQualDoc",'StuQualClg','HidStuQualDoc','StuQualId','ElgCoMust','StuQualResStat'];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        ?><script>
            ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#DivEduTbl","",".body_overlay","ShowQualTbl");
            ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#Colvl","",".body_overlay","QualLevel");
            $("#StuQualPercent").prop('readonly',false);
            $('#ShowTblView').empty();
            $('#FileStuQualDoc').empty();
        </script><?
        if($SpclId==1)
        {
            ?><script> ajax_combo3("TabStudRegFormSave.php","#FormTabMenu","#DivResponse","",".body_overlay",'<? echo $NextTabEduDets; ?>'); </script><?
        }
        new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close','','','',''); exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', $FailureMessage, 'Red', 'close','','','',''); exit();
    }
}
elseif($_REQUEST['spcl_value']=='ResultStatValidation')
{
    $DisabledTextlname = array("StuQualPassYr","StuQualSeatNo", "StuQualMarksObt","StuQualMarksTot","StuQualPercent");
    if(!empty($StuQualResStat))
    {
        array_push($DisabledTextlname,"StuQualRgNo","StuQualGrade","StuQualClass","StuQualPlace","LabelAttachDocument","StuQualClg","StuQualCgpi","HidStuQualDoc");
    }

    if (PARAM_CONFIG_MODE != 'KKH') 
    {
        if($StuQualResStat=='2' or $StuQualResStat=='')
        {
            $disabledStuQualResStat=true;
            ?> <script> $('#DivForAttMark').hide();$('#FileStuQualDoc').hide();</script><?
        }
        else
        {
            $disabledStuQualResStat=false; ?> <script> $('#DivForAttMark').show(); $('#FileStuQualDoc').show();</script><?
        }
        foreach($DisabledTextlname as $KeyId => $TextId)
        {
            ?> <script> $('#<? echo $TextId;?>').prop('disabled','<? echo $disabledStuQualResStat;?>');</script><?
            if($SpclId!=1 and ($StuQualResStat=='2' or $StuQualResStat==''))
            {
                ?><script> $('#<? echo $TextId;?>').val('');</script><?   
            }
        }
    }
}
if(PARAM_CONFIG_MODE=='SSUHS')
{?>
    <script>
        $("#StuQualMarksObt").val('0');
        $("#StuQualMarksTot").val('0');
        $("#StuQualPercent").val('0');
    </script><?
}

Function  ValidationForQualification($POST,$ConditionCouElg)
{
    $ArrImgExt = ['PNG','png','JPG','jpg','JPEG','jpeg','PDF','pdf'];
    $ArrAllowedFile = array("image/jpg","image/JPG","image/jpeg","image/png","image/JPEG","image/PNG","application/pdf","application/PDF");
    
    $ArrForObtMinMax=array("Obt"=>'Obt Marks',"Min"=>'Min Marks',"Max"=>'Max Marks',"HTOT"=>"Horizontal Total","VTOT"=>"Vertical Total");
    extract($POST);   
    $path="../uploads/".$StuUniqId;
    if(!file_exists($path))
    {
        mkdir($path,0777);
    }
    if(SHOW_COURSE_FORMAT=='COMBO')
    {
        $ValidArray=['StuQualLvl','StuQualName'];
        
        $COMustTextlname = array("PassYear"=>"StuQualPassYr", "RgNo"=>"StuQualRgNo", "SeatNo"=>"StuQualSeatNo", "ObtMarks"=>"StuQualMarksObt", "TotMarks"=>"StuQualMarksTot", "EnterPerc"=>"StuQualPercent", "AutoPerc"=>"StuQualPercent", "Grade"=>"StuQualGrade", "Class"=>"StuQualClass", "Place"=>"StuQualPlace","ResultStat"=>"StuQualResStat","Doc"=>"LabelAttachDocument","SchOrClg"=>"StuQualClg","StateGEN_MeritScore"=>"StuStatGenMerit","SGMPassPer"=>"StuSGMPassPer","SGMPassFrom"=>"StuSGMFrom","SGMNo"=>$StuSGMNo);
       
        $JsonDecodedCoMust=json_decode($ElgCoMustJson);
      
        $RowCount=$JsonDecodedCoMust[0]->RowCount; 
        $ColCount=$JsonDecodedCoMust[0]->ColCount;
        $ArrRowName=$JsonDecodedCoMust[1]->ArrRowName;
        $ArrColName=$JsonDecodedCoMust[1]->ArrColName;
        $ArrRowValRand=$JsonDecodedCoMust[2]->ArrRowValRand;
        $ArrColValRand=$JsonDecodedCoMust[2]->ArrColValRand;
        $ArrForExtraDetails=$JsonDecodedCoMust[5]->ArrExtraDetails;
        if($RowCount > 0 and $ColCount > 0)
        {
            unset($COMustTextlname['ObtMarks']);
            unset($COMustTextlname['TotMarks']);
            unset($COMustTextlname['EnterPerc']);
            unset($COMustTextlname['AutoPerc']);
            unset($COMustTextlname['ResultStat']);
            unset($COMustTextlname['ResultStat']);
            unset($COMustTextlname['PassYear']);
            unset($COMustTextlname['SeatNo']);
            unset($COMustTextlname['RgNo']);
        }
        else
        {
            array_push($ValidArray,'StuQualResStat');
        }
        if(!empty($ElgCoMust) and ($StuQualResStat=='1' OR $StuQualResStat=='') )
        {
            unset($ArrElgCoMust);
            $ArrElgCoMust=array_filter(explode('|',$ElgCoMust));
            foreach($ArrElgCoMust as $KeyId => $COMust)
            {
                unset($ArrCoMust);
                if(strpos($COMust, '=>') !== false) 
                {
                    $ArrCoMust=explode('=>',$COMust);
                    if(!empty($ArrCoMust) and $ArrCoMust[1]=='1' and $ArrCoMust[0]!='Doc')
                    {
                        if(SHOW_COLLEGE_NAME=='1' and $ArrCoMust[0]=='SchOrClg') 
                        {
                            array_push($ValidArray,$COMustTextlname[$ArrCoMust[0]]);
                        }
                        elseif($ArrCoMust[0]!='SchOrClg')
                        {
                            array_push($ValidArray,$COMustTextlname[$ArrCoMust[0]]);
                        }
                        
                    }
                    if($ArrCoMust[0]=='Doc'){  $DocValidFlag=$ArrCoMust[1];}
                } 
            }
        }
        
        unset($ArrOfRowColumn);
        unset($AllMarksTextFields);
        $ArrOfCompTextName=array_unique($ArrOfCompTextName);
        $AllMarksTextFields=$ArrOfCompTextName;
        
        unset($ArrResultStat);
        $ValiArrForObtMinMax=array("Obt"=>'Obt Marks',"Min"=>'Min Marks',"Max"=>'Max Marks');
      
        foreach($IsConfigureResStat  as $RandomRowVal=>$IsResStatVal)
        {
            $ResultStatusVal='ResultStat_'.$RandomRowVal;
            if($IsResStatVal=='1' and $$ResultStatusVal=='2')
            {
                for($c=0;$c<$ColCount;$c++)
                {
                    $RandForCol=$ArrColValRand[$c];
                    foreach($ValiArrForObtMinMax as $Index1 => $ObtMinMax)
                    {
                       unset($ArrOfCompTextName[array_search($RandomRowVal.'_'.$RandForCol.'_'.$Index1,$ArrOfCompTextName)]);
                    }
                }
            } 
            elseif($IsResStatVal=='1' and $$ResultStatusVal=='')
            {   
                new_alert('fa fa-warning', 'WARNING', 'Please Select  Result Status...!', 'Red', 'close','','','',$ResultStatusVal); exit();
            } 
            $ArrResultStat['ResultStat_'.$RandomRowVal]=$$ResultStatusVal;
        }
      
        foreach($ArrOfCompTextName as $TextKey=> $TextName)
        {
            $Marks=$_REQUEST[$TextName];
            if($ArrOfCompValue[$TextKey]=='1' and empty($Marks))
            {
                new_alert('fa fa-warning', 'WARNING', 'Please Enter Marks...!', 'Red', 'close','','','',$TextName); exit();
            }
        }

       unset($ArrOfRowColumn);
        foreach($AllMarksTextFields as $TextKey=> $TextName)
        {
            $ArrOfRowColumn[]=substr($TextName,0,-4);
        }

        $ArrOfRowColumn=array_unique($ArrOfRowColumn);
       
        foreach($ArrOfRowColumn as $RowColIndex=> $RowCol)
        {
            $MinValue=$_REQUEST[$RowCol.'_Min'];
            $ObtValue=$_REQUEST[$RowCol.'_Obt'];
            $MaxValue=$_REQUEST[$RowCol.'_Max'];
            if($MaxValue < $ObtValue and $MaxValue!='' and $ObtValue!='')
            {
                new_alert('fa fa-warning', 'WARNING', 'Obtained Marks Should Not Be Greater Than Maximum Marks...!', 'Red', 'close','','','',$RowCol.'_Max'); exit();
            }
            elseif($MaxValue < $MinValue and $MaxValue!='' and $MinValue!='')
            {
                new_alert('fa fa-warning', 'WARNING', 'Minimum Marks Should Not Be Greater Than Maximum Marks...!', 'Red', 'close','','','',$RowCol.'_Max'); exit();
            }
        }
        
        if($RowCount>0 and $ColCount > 0)
        {
            unset($ArrForExtraDet);
            foreach($ArrForExtraDetails as $ExtraDetIndex => $ExtraDet)
            {
                unset($ArrForChildExtraDet);
                 $ResultStatusVal='ResultStat_'.$ExtraDetIndex;
                if($$ResultStatusVal!='2')
                {
                    foreach($ExtraDet as $ChildExtraDetIndex => $ChildExtraDet)
                    {
                        $ChildExtraDetValue=$ChildExtraDetIndex.$ExtraDetIndex;
                        if($ChildExtraDet=='1' and empty($$ChildExtraDetValue))
                        {
                            new_alert('fa fa-warning', 'WARNING', 'Please Enter All Fields...!', 'Red', 'close','','','',$ChildExtraDetValue,$ChildExtraDetValue); exit();
                        }
                        $ArrForChildExtraDet[$ChildExtraDetIndex]=$$ChildExtraDetValue;
                    }
                }
                $ArrForExtraDet[$ExtraDetIndex]=$ArrForChildExtraDet;
            }
            
            $ArrayOfQualConfig=array(); 
            for($ForRowCount=0;$ForRowCount<$RowCount;$ForRowCount++)
            {
                $RandForRow=$ArrRowValRand[$ForRowCount];
                foreach($JsonDecodedCoMust as $Index => $ArrJsonMust)
                {
                    if($JsonDecodedCoMust[$Index]->RowValRand==$RandForRow AND $JsonDecodedCoMust[$Index]->RowId==$ForRowCount )
                    { 
                    $JsonDecodedRCCompData='';
                        $JsonDecodedRCCompData=$JsonDecodedCoMust[$Index]->Config;
                    }
                } 
            
                $ICompAttachment=$JsonDecodedRCCompData->Doc;
                $AttachmentId="Attach".$ArrRowValRand[$ForRowCount];
                $HidAttachmentId="HidAttach".$ArrRowValRand[$ForRowCount];
                $AttachmentFile=$_FILES[$AttachmentId]['name'];
                $ResultStatusVal='ResultStat_'.$RandForRow;
               
                if(empty($AttachmentFile) and empty($$HidAttachmentId) and $ICompAttachment=='1' AND !is_null($ICompAttachment))
                {
                    if($IsConfigureResStat[$RandForRow]=='1' and $$ResultStatusVal!='2')
                    { 
                        new_alert('fa fa-warning', 'WARNING', 'Please Attached All Compulsory (* Mark) Attachments...!', 'Red', 'close','','','',''); exit();
                    }
                    elseif(empty($IsConfigureResStat[$RandForRow]))
                    {
                        new_alert('fa fa-warning', 'WARNING', 'Please Attached All Compulsory (* Mark) Attachments...!', 'Red', 'close','','','',''); exit();
                    } 
                }
                $RowWiseExtraQuali[$RandForRow]=array();
            }
            for($ForRowCount=0;$ForRowCount<$RowCount;$ForRowCount++)
            {
                $AttachmentId="Attach".$ArrRowValRand[$ForRowCount];
                $HidAttachmentId="HidAttach".$ArrRowValRand[$ForRowCount];
                $ResultStatusVal='ResultStat_'.$ArrRowValRand[$ForRowCount];
                $AttachmentFile=$_FILES[$AttachmentId]['name'];

                $AttachmentFileSize = $_FILES[$AttachmentId]["size"];
                $DocSizeLimit = 256000; // 250kb

                $AttachmentFileName='';
                if(!empty($AttachmentFile))
                {
                    $FileExt = pathinfo($_FILES[$AttachmentId]["name"], PATHINFO_EXTENSION);
                    $AllowedFiles=implode(',', $ArrImgExt);
                    
                    $DocumentTempLoc = $_FILES[$AttachmentId]['tmp_name'];
                    $MimeTypeDoc = ChkFileExt($DocumentTempLoc,$ArrAllowedFile);
                    if ($MimeTypeDoc != '1' OR !in_array($FileExt, $ArrImgExt))
                    {
                        new_alert('fa fa-warning', 'WARNING', 'Invalid File, Only '.$AllowedFiles.' File Formats Are Allowed...!', 'Red', 'close','','','','');
                        ?><script>$("#StuQualDoc").val("");</script><?php
                        exit();
                    }
                    elseif ($AttachmentFileSize > $DocSizeLimit) 
                    {
                        new_alert('fa fa-warning', 'WARNING', 'Please Upload Softcopy  Less Than 250 KB...!', 'Red', 'close','','','',''); 
                        ?><script>$("#<?php echo $AttachmentFileSize; ?>").val("");</script><?php
                        exit();
                    }
                    $Rand=mt_rand(100000,999999);
                    $AttachmentFileName="DegOrBoard_".$StuUniqId."_".$Rand.".".$FileExt;
                    $AttachmentName="../uploads/".$StuUniqId."/".$AttachmentFileName; 
                    $_FILES[$AttachmentId]['tmp_name'];
                    move_uploaded_file($_FILES[$AttachmentId]['tmp_name'], $AttachmentName);
                }
                elseif($IsConfigureResStat[$ArrRowValRand[$ForRowCount]]=='1' and $$ResultStatusVal=='2')
                {
                    $AttachmentFileName='';
                }
                else
                {
                    $AttachmentFileName=$$HidAttachmentId;
                }
                $ResultStatusVal='ResultStat_'.$ArrRowValRand[$ForRowCount];
                for($ForColCount=0;$ForColCount<$ColCount;$ForColCount++)
                {
                    foreach($ArrForObtMinMax as $Index => $ObtMinMax)
                    {
                        $RequestFor=$ArrRowValRand[$ForRowCount].'_'.$ArrColValRand[$ForColCount].'_'.$Index;
                        $JMarks=$_REQUEST[$RequestFor];
                        $ConfigArray[$Index]=$JMarks;
                    }
                   
                    $ConfigArray['Doc']=$AttachmentFileName;
                    $ArrayOfMainCrunch=array(
                        "RowId"=>$ForRowCount,
                        "ColId"=>$ForColCount,
                        "RowValRand"=>$ArrRowValRand[$ForRowCount],
                        "ColValRand"=>$ArrColValRand[$ForColCount],
                        "RowName"=>$ArrRowName[$ForRowCount],
                        "ColName"=>$ArrColName[$ForColCount],
                        "Config"=>$ConfigArray
                        );
                    array_push($ArrayOfQualConfig,$ArrayOfMainCrunch);
                }
            }
            $ArrayOfResultStatus=array(
                "ArrResultStat"=>$ArrResultStat
                );    

            $ArrayOfExtraDetails=array(
                "ArrExtraDetails"=>$ArrForExtraDet
                );   
            array_push($ArrayOfQualConfig,$ArrayOfResultStatus);  
            array_push($ArrayOfQualConfig,$ArrayOfExtraDetails);  
            $ArrForSummationOfHorizNVertiTotal=array(
                "ArrSumOfVertiTot"=>$ArrIsVertiTot,
                "ArrSumOfHorizTot"=>$ArrIsHorizTot,
                "Percentage"=>$ArrPercentage
                );
            array_push($ArrayOfQualConfig,$ArrForSummationOfHorizNVertiTotal);
           
            $StuQualMarksJsonData=json_encode($ArrayOfQualConfig);
        }
        else
        {
            $StuQualMarksJsonData='';
        }
       
    }// U-03272000455

    else
    {
        if(is_numeric($StuQualName) and SHOW_COURSE_FORMAT!='COMBO')
        {
            new_alert('fa fa-warning', 'WARNING', 'Courese Name Should not be Numeric...!', 'Red', 'close','','','','StuQualName','StuQualName'); exit();
        }
        $ValidArray=['StuQualLvl','StuQualName','StuQualUni', 'StuQualPassYr', 'StuQualMarksObt', 'StuQualMarksTot','StuQualPercent']; 
    }
    $UnivBoardIsHome=get_val("select UnivBoardIsHome from UnivBoardMaster where UnivBoardId='$StuQualUni' and UnivBoardStat='1' limit 1","UnivBoardIsHome");
  
    if($UnivBoardIsHome=='1' and empty($StuQualRgNo) and PARAM_CONFIG_MODE!='SRTMU' and PARAM_CONFIG_MODE!='BATU' and PARAM_CONFIG_MODE!='HBSU')
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Enter Mark List Registration No...!', 'Red', 'close','','','','StuQualRgNo','StuQualRgNo'); exit();
    }
    if(is_numeric($StuQualUni) and SHOW_BOARD_OR_UNIVERSITY_FORMAT=='TEXT')
    {
        new_alert('fa fa-warning', 'WARNING', 'Board / University Name Should not be Numeric...!', 'Red', 'close','','','','StuQualUni','StuQualUni'); exit();
    }
    
    if(is_numeric($StuQualClg) and SHOW_COLLEGE_NAME=='1' and $StuInHouse!='1')
    {
        new_alert('fa fa-warning', 'WARNING', 'College Name Should not be Numeric...!', 'Red', 'close','','','','StuQualClg','StuQualClg'); exit();
    }
    $GetCoLvl = get_val("SELECT LevelCode FROM `CtCourseLevel` WHERE LevelId='$StuQualLvl' limit 1","LevelCode");
    
    if(PARAM_CONFIG_MODE=='BATU' and $GetCoLvl != 'ENT')
    {
        unset($ValidArray[array_search('StuQualRgNo',$ValidArray)]);
    }
    if(PARAM_CONFIG_MODE=="KKH")
    {
        // Remove element from array
        $RemoveEle = array("StuQualRgNo","StuQualSeatNo");
        $ValidArray = array_diff($ValidArray, $RemoveEle);
    }
    if (PARAM_CONFIG_MODE=="SSUHS") 
    {
        array_push($ValidArray,'StuQualClgType','StuQualMediIns');
    }
    $ValidArray=array_filter($ValidArray);
    foreach($ValidArray as $HtmlEle)
    {
        if(trim($$HtmlEle)=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!'.$HtmlEle, 'Red', 'close','','','',$HtmlEle); exit();
        }
    }
    if(preg_match('/[1-9][0-9]{3}/', $StuQualPassYr)==0 and !empty($StuQualPassYr))
    {
        new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Qualification Passing Year...!', 'Red', 'close','','','','StuQualPassYr','StuQualPassYr');exit();
    }
    if(preg_match('/^(?=.*[0-9])\d*(?:\.\d{1,2})?$/', $StuQualMarksObt)==0 and !empty($StuQualMarksObt))
    {
        new_alert('fa fa-warning','Warning','Please Enter Valid Obtained Marks...!','Red','close','','','','StuQualMarksObt','StuQualMarksObt');exit();
    }
    if(preg_match('/^(?=.*[0-9])\d*(?:\.\d{1,2})?$/', $StuQualMarksTot)==0 and !empty($StuQualMarksTot))
    {
        new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Total Marks...!', 'Red', 'close','','','','StuQualMarksTot','StuQualMarksTot'); exit();
    }
    $path="../uploads/".$StuUniqId;
    if(!file_exists($path))
    {
        mkdir($path,0777);
    }
    return array($StuQualMarksData,$DocValidFlag,$StuQualMarksJsonData);
}

function Select_PassYear($label,$name,$value,$disabled,$session_start,$session_end,$compl,$required,$refresh,$onclick,$CustomStrYr,$CustomEndYr,$m_bootstrap_css)
{ 
    
    global $$value;?>
    <label><?echo $label;?> <?if($compl=="1"){?><span style="color:red">*</span><?}?></label> <?if(CHECKBOX == "True"){?><input type="checkbox"><?}

    if($session_start=="1")
    {
        $start_yr=date("Y");
    }
    elseif(!empty($CustomStrYr))
    {
        $start_yr=$CustomStrYr;
    }
    else
    { 
        $start_yr=date("Y",strtotime("-68 year"));//$start_yr=date("Y",strtotime("+0 year"));anuja
    }
    if($session_end=="1")
    {
        $end_yr=date("Y");
    }
    elseif(!empty($CustomEndYr))
    {
        $end_yr=$CustomEndYr;
    }
    else
    {
        $end_yr=date("Y")+82;
    }
    if(empty($m_bootstrap_css)){ $m_bootstrap_css="form-control input-sm";} ?>
    
    <select name="<?echo $name;?>" id="<?echo $name;?>" class="<?echo $m_bootstrap_css;?>" <?echo $disabled;?> class="a" <? if($required=="1"){?> required="required" <?}?><?if($refresh==1){ if(empty($onclick)){?>onchange='form.submit()'<?}else{ ?> onchange='<? echo $onclick;?>;'<?} } ?>>
        <option value="">Select</option><?
        for($i=$start_yr; $i>=$end_yr; $i--)
        {?>
            <option value="<?echo $i;?>" <? if($$value==$i) {?> Selected <?}?> ><?echo $i;?></option><?     
        }   ?>
    </select><?
}
if (PARAM_CONFIG_MODE=="BATU")
{
    // Mamta If course level is Entrance then don't show board/univ combo and Change Enter PRN box Label
    // If Level is not Entrance then Hide Enter PRN text box
    $GetCoLvl = get_val("SELECT LevelCode FROM `CtCourseLevel` WHERE LevelId='$StuQualLvl' limit 1","LevelCode");
    if($GetCoLvl == 'ENT' )
    {
        ?><script>
            $('#LabelNameForRgNo').text('State CET cell application form is applicable to all candidate');
            $('#StuQualUni').prop('disabled',true);
        </script><?php
    }
    if($GetCoLvl == 'ENT' and $StuQualResStat!='2')
    {
        ?><script>
            $('#LabelNameForRgNo').text('State CET cell application form is applicable to all candidate');
            $('#StuQualUni').prop('disabled',true);$('#StuQualRgNo').prop('disabled',false);
        </script><?php
    }
    elseif ($GetCoLvl != 'ENT')
    {
        ?><script>$('#StuQualUni').prop('disabled',false);  $('#StuQualRgNo').prop('disabled',true); $('#LabelNameForRgNo').text('<? echo $LabelForRgNo;?>');</script><?php
    }
}

?>