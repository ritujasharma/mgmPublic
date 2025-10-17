<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$uniq_id=$_SESSION['uniq_id'];
if($Mode=="Edit")
{
    $uniq_id=$StuUniqId;
}
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];

?><script>$(".abc").hide();</script><?
if($SpclValue=='University')
{
    $ArrBlank=[""];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    SelectCodes(" and CdId in (select distinct(QualUniType) from MarkCaptQualMaster where MCaptSchmId='$MCaptSchmId')","1","form-control input-sm","QualPattern",'ajax_combo3("ApplyUnivDeptFillEduSave.php","#ApplyUnivDeptFillEdu","#DivQualification","",".body_overlay","Pattern");',$compl,"","PAT");
}
elseif($SpclValue=='Pattern')
{
    $ArrBlank=[""];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    SelectMarkCaptQualification(" and MCaptSchmId='$MCaptSchmId' and QualUniType='$QualUniType' and QualPattern='$QualPattern'","1","form-control input-sm","QualId",'ajax_combo3("ApplyUnivDeptFillEduSave.php","#ApplyUnivDeptFillEdu","#SaveMsg","",".body_overlay","Qualification")');
}
elseif($SpclValue=='Qualification')
{
    $ArrBlank=["QualGap", "ExmId", "ExmAtmpt"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    $QualGap=get_val("select QualGap from MarkCaptStuQual where StuUniqId='$uniq_id' and SnNo='$StuSnNo' and MCaptSchmId='$MCaptSchmId' and QualUniType='$QualUniType' and QualId='$QualId' and StuMarkExmStat='1' and EntryStat='E' limit 1","QualGap");
    ?><script>$("#QualGap").val("<? echo $QualGap; ?>");</script><?
    $QualEndTree=get_val("select QualEndTree from MarkCaptQualMaster where QualId='$QualId' limit 1","QualEndTree");
    if($QualEndTree=="1")
    {
        ?><script>// ajax_combo3("ApplyUnivDeptFillEduSave.php","#ApplyUnivDeptFillEdu","#SaveMsg","",".body_overlay","QualificationEnd");</script><?
    }
    else
    {
        ?><script>ajax_combo3("ApplyUnivDeptFillEduSave.php","#ApplyUnivDeptFillEdu","#DivExam","",".body_overlay","QualificationCarry");</script><?
    }
}
elseif($SpclValue=='QualificationEnd')
{
    $ArrBlank=[""];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($SpclValue=='QualificationCarry')
{
    $ArrBlank=[""];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectMarkCaptExam(" and MCaptSchmId='$MCaptSchmId' and QualId='$QualId'","1","form-control input-sm","ExmId",'ajax_combo3("ApplyUnivDeptFillEduSave.php","#ApplyUnivDeptFillEdu","#SaveMsg","",".body_overlay","Exam")');
}
elseif($SpclValue=='Exam')
{
    $ArrBlank=[""];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ExmEndTree=get_val("select ExmEndTree from MarkCaptQualMaster where QualId='$QualId' limit 1","ExmEndTree");
    if($ExmEndTree=="1")
    {
        ?><script>// ajax_combo3("ApplyUnivDeptFillEduSave.php","#ApplyUnivDeptFillEdu","#SaveMsg","",".body_overlay","ExamEnd");</script><?
    }
    else
    {
        ?><script>ajax_combo3("ApplyUnivDeptFillEduSave.php","#ApplyUnivDeptFillEdu","#DivEnterMarks","",".body_overlay","EnterSubrMarks");</script><?
    }
}
elseif($SpclValue=='ExamEnd')
{
    $ArrBlank=[""];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($SpclValue=='EnterSubrMarks')
{
    $ArrBlank=["ExmAtmpt"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if($QualUniType!='' and $QualPattern!='' and $QualId!='' and $ExmId!='')
    {
        ?><script>$(".abc").show();</script><?
        require("ApplyUnivDeptFormSubMarks.php"); 
    }
}
elseif($SpclValue=='Save')
{
    // Validation Starts...
    $ValidArray=["QualUniType", "QualPattern", "QualId", "ExmId", "ExmAtmpt"];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
    // Validation Ends...

    $ArrMarkClubEnd=["2_1"];
    $ExmObtMarks=0;
    $ExmTotMarks=0;
    $ExmThObtMarks=0;
    $ExmThTotMarks=0;
    foreach($ArrSubId as $InxSubId => $ValSubId)
    {
        $SubObtMarks=0;
        $SubTotMarks=0;
        $ValSubName=$ArrSubName[$InxSubId];
        $ValSubTotal=$ArrSubTotal[$InxSubId];
        if($MarksArray!=''){ $MarksArray=$MarksArray."*"; }
        
        foreach($ArrMkModeValId as $Index => $SingleId)
        {
            $SingleDesc=$ArrMkModeValDesc[$Index];
            $SingleSpFlag=$ArrMkModeValSpFlag[$Index];
            
            if(in_array($SingleSpFlag."_".$SingleId, $ArrValidMarkEntryEnd))
            {
                $ObtMarks=$_REQUEST['Obt_'.$SingleSpFlag."_".$SingleId."_".$ValSubId];
                $SubObtMarks=$SubObtMarks+$ObtMarks;
                
                $TotMarks=$_REQUEST['Tot_'.$SingleSpFlag."_".$SingleId."_".$ValSubId];
                $SubTotMarks=$SubTotMarks+$TotMarks;

                $MarksArray=$MarksArray."|".$ValSubId."|".$SingleId."|".$ObtMarks."|".$TotMarks."|";

                if(in_array($SingleSpFlag."_".$SingleId, $ArrMarkClubEnd))
                {
                    $ExmThObtMarks=$ExmThObtMarks+$ObtMarks;
                    $ExmThTotMarks=$ExmThTotMarks+$TotMarks;
                }

                $StuMarkCapId=get_val("select StuMarkCapId from MarkCaptStuSub where StuUniqId='$uniq_id' and MCaptSchmId='$MCaptSchmId' and QualId='$QualId' and ExmId='$ExmId' and SubId='$ValSubId' and HeadId='$SingleId' and StuMarkCapStat='1' and EntryStat='E' limit 1","StuMarkCapId");

                if($StuMarkCapId=='')
                {
                    $InsMarkCaptStuSub="INSERT INTO `MarkCaptStuSub`(`StuUniqId`, `MCaptSchmId`, `QualId`, `ExmId`, `SubId`, `HeadId`, `MarkObt`, `MarkTot`, `MarksArray`, `StuMarkCapStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$uniq_id', '$MCaptSchmId', '$QualId', '$ExmId', '$ValSubId', '$SingleId', '$ObtMarks', '$TotMarks', '$MarksArray', '1', 'E', '$login_id', '$CurrentTime')";
                    $ResMarkCaptStuSub=fexecute($InsMarkCaptStuSub);
                }
                else
                {
                    $UpdMarkCaptStuSub="UPDATE `MarkCaptStuSub` SET `MarkObt`='$ObtMarks', `MarkTot`='$TotMarks', `MarksArray`='$MarksArray' WHERE `StuMarkCapId`='$StuMarkCapId' limit 1";
                    $ResMarkCaptStuSub=fexecute($UpdMarkCaptStuSub);
                }
            }
        }

        $MarksArray=$MarksArray."|".$ValSubId."|"."4"."|".$SubObtMarks."|".$SubTotMarks."|";

        $SubStuMarkCapId=get_val("select StuMarkCapId from MarkCaptStuSub where StuUniqId='$uniq_id' and MCaptSchmId='$MCaptSchmId' and QualId='$QualId' and ExmId='$ExmId' and SubId='$ValSubId' and HeadId='4' and StuMarkCapStat='1' and EntryStat='E' limit 1","StuMarkCapId");

        $ExmObtMarks=$ExmObtMarks+$SubObtMarks;
        $ExmTotMarks=$ExmTotMarks+$SubTotMarks;

        if($SubStuMarkCapId=='')
        {
            $InsSubTot="INSERT INTO `MarkCaptStuSub`(`StuUniqId`, `MCaptSchmId`, `QualId`, `ExmId`, `SubId`, `HeadId`, `MarkObt`, `MarkTot`, `MarksArray`, `StuMarkCapStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$uniq_id', '$MCaptSchmId', '$QualId', '$ExmId', '$ValSubId', '4', '$SubObtMarks', '$SubTotMarks', '$MarksArray', '1', 'E', '$login_id', '$CurrentTime')";
            $ResSubTot=fexecute($InsSubTot);
        }
        else
        {
            $UpdSubTot="UPDATE `MarkCaptStuSub` SET `MarkObt`='$SubObtMarks', `MarkTot`='$SubTotMarks', `MarksArray`='$MarksArray' WHERE `StuMarkCapId`='$SubStuMarkCapId' limit 1";
            $ResSubTot=fexecute($UpdSubTot);
        }
    }

    
    $ArrExamHeadId=[1,2];
    $ArrExamMarksObt=['ExmObtMarks','ExmThObtMarks'];
    $ArrExamMarksTot=['ExmTotMarks','ExmThTotMarks'];
    foreach($ArrExamHeadId as $Key => $HeadId)
    {
        $ExamMarksObt=$ArrExamMarksObt[$Key];
        $AExmObtMarks=$$ExamMarksObt;
        $ExamMarksTot=$ArrExamMarksTot[$Key];
        $AExmTotMarks=$$ExamMarksTot;
        $MarksArray="NA";
        // For Exam Totalling...
        $StuMarkExmId=get_val("select StuMarkExmId from MarkCaptStuExm where StuUniqId='$uniq_id' and MCaptSchmId='$MCaptSchmId' and QualId='$QualId' and ExmId='$ExmId' and HeadId='$HeadId' and StuMarkExmStat='1' and EntryStat='E' limit 1","StuMarkExmId");
        if($StuMarkExmId=='')
        {
            $InsExmTot="INSERT INTO `MarkCaptStuExm` (`StuUniqId`, `MCaptSchmId`, `QualId`, `ExmId`, `HeadId`, `MarkObt`, `MarkTot`, `MarksArray`, `ExmAtmpt`, `StuMarkExmStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$uniq_id', '$MCaptSchmId', '$QualId', '$ExmId', '$HeadId', $AExmObtMarks, '$AExmTotMarks', '$MarksArray', '$ExmAtmpt', '1', 'E', '$login_id', '$CurrentTime')";
            $ResExmTot=fexecute($InsExmTot);
        }
        else
        {
            $UpdExmTot="UPDATE `MarkCaptStuExm` SET `MarkObt`='$AExmObtMarks', `MarkTot`='$AExmTotMarks', `MarksArray`='$MarksArray', `ExmAtmpt`='$ExmAtmpt' WHERE `StuMarkExmId`='$StuMarkExmId' limit 1";
            $ResExmTot=fexecute($UpdExmTot);
        }
    }

    $TotAtmDeduction="";
    $SqlMarkCaptExmMaster="SELECT ExmId FROM `MarkCaptExmMaster` where MCaptSchmId='$MCaptSchmId' and QualId='$QualId' and ExmStat='1' and EntryStat='E'";
    $ResMarkCaptExmMaster=fexecute($SqlMarkCaptExmMaster);
    unset($AtmDedPercent);
    unset($ArrExmIdA);
    while($Row=farray_fetch($ResMarkCaptExmMaster))
    {
        $ArrExmIdA[]=$Row['ExmId'];

        $ExmDedLvl=get_val("select ExmDedLvl from MarkCaptExmMaster where MCaptSchmId='$MCaptSchmId' and QualId='$QualId' and ExmId='$ExmId' and ExmStat='1' and EntryStat='E' limit 1","ExmDedLvl");
        $ExmDedPercent=get_val("select ExmDedPercent from MarkCaptExmMaster where MCaptSchmId='$MCaptSchmId' and QualId='$QualId' and ExmId='$ExmId' and ExmStat='1' and EntryStat='E' limit 1","ExmDedPercent");

        $ExmAtmpt=get_val("select ExmAtmpt from MarkCaptStuExm where StuUniqId='$uniq_id' and MCaptSchmId='$MCaptSchmId' and QualId='$QualId' and ExmId='$ExmId' and StuMarkExmStat='1' and EntryStat='E' limit 1","ExmAtmpt");

        if($ExmDedLvl==1 and $ExmAtmpt>1)
        {
            $AtmDedPercent[]=$ExmDedPercent*$ExmAtmpt;
        }
        elseif($ExmDedLvl==2 and $ExmAtmpt>1)
        {
            $AtmDedPercent[]=$ExmDedPercent;
        }
    }

    $TotAtmDeduction=array_sum($AtmDedPercent);

    $ArrQualHeadId=[1,2];
    $ArrQualTiePercentName=["Tie1","Tie2"];
    foreach($ArrQualHeadId as $Key => $HeadId)
    {
        $TieName=$ArrQualTiePercentName[$Key];
        $QualMarksObt=get_val("select sum(MarkObt) as Marks from MarkCaptStuExm where StuUniqId='$uniq_id' and MCaptSchmId='$MCaptSchmId' and QualId='$QualId' and ExmId in ( '" . implode($ArrExmIdA, "', '") . "' ) and HeadId='$HeadId' and StuMarkExmStat='1' and EntryStat='E'","Marks");
        $QualMarksTot=get_val("select sum(MarkTot) as Marks from MarkCaptStuExm where StuUniqId='$uniq_id' and MCaptSchmId='$MCaptSchmId' and QualId='$QualId' and ExmId in ( '" . implode($ArrExmIdA, "', '") . "' ) and HeadId='$HeadId' and StuMarkExmStat='1' and EntryStat='E'","Marks");
        $MarksArray="NA";

        $QualDedLvl=get_val("select QualDedLvl from MarkCaptQualMaster where MCaptSchmId='$MCaptSchmId' and QualUniType='$QualUniType' and QualStat='1' and EntryStat='E' limit 1","QualDedLvl");
        $QualDedPercent=get_val("select QualDedPercent from MarkCaptQualMaster where MCaptSchmId='$MCaptSchmId' and QualUniType='$QualUniType' and QualStat='1' and EntryStat='E' limit 1","QualDedPercent");

        $AQualGap=get_val("select QualGap from MarkCaptStuQual where StuUniqId='$uniq_id' and SnNo='$StuSnNo' and MCaptSchmId='$MCaptSchmId' and QualUniType='$QualUniType' and QualId='$QualId' and StuMarkExmStat='1' and EntryStat='E' limit 1","QualGap");

        $TotQualDedPercent="";
        if($QualDedLvl==1 and $AQualGap>0)
        {
            $TotQualDedPercent=$ExmDedPercent*$AQualGap;
        }
        elseif($QualDedLvl==2 and $AQualGap>0)
        {
            $TotQualDedPercent=$ExmDedPercent;
        }
		
        $TempPercent=($QualMarksObt/$QualMarksTot)*100;
		if($TempPercent==''){$TempPercent=0;}
		if($TotAtmDeduction==''){$TotAtmDeduction=0;}
		if($TotQualDedPercent==''){$TotQualDedPercent=0;}

        $TotalDeduction=$TotAtmDeduction+$TotQualDedPercent;
		// echo "<br>".$TempPercent."-".$TotAtmDeduction."-".$TotQualDedPercent; 
        $$TieName=$Percent=$TempPercent-$TotAtmDeduction-$TotQualDedPercent;
		
        $StuMarkQualId=get_val("select StuMarkQualId from MarkCaptStuQual where StuUniqId='$uniq_id' and SnNo='$StuSnNo' and MCaptSchmId='$MCaptSchmId' and QualUniType='$QualUniType' and QualId='$QualId' and HeadId='$HeadId' and StuMarkExmStat='1' and EntryStat='E'","StuMarkQualId");
        if($StuMarkQualId=='')
        {
            $InsMarkCaptStuQual="INSERT INTO `MarkCaptStuQual`(`StuUniqId`, `SnNo`, `MCaptSchmId`, `QualUniType`, `QualId`, `HeadId`, `MarkObt`, `MarkTot`, `MarksArray`, `Percent`, `QualGap`, `StuMarkExmStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$uniq_id', '$StuSnNo', '$MCaptSchmId', '$QualUniType', '$QualId', '$HeadId', '$QualMarksObt', '$QualMarksTot', '$MarksArray', '$Percent', '$QualGap', '1', 'E', '$login_id', '$CurrentTime')";
            $ResMarkCaptStuQual=fexecute($InsMarkCaptStuQual);
        }
        else
        {
            $UpdMarkCaptStuQual="UPDATE `MarkCaptStuQual` SET `MarkObt`='$QualMarksObt', `MarkTot`='$QualMarksTot', `MarksArray`='$MarksArray', `Percent`='$Percent', `QualGap`='$QualGap' WHERE `StuMarkQualId`='$StuMarkQualId' limit 1";
            $ResMarkCaptStuQual=fexecute($UpdMarkCaptStuQual);
        }
    }

    if($ResMarkCaptStuSub or $ResSubTot or $ResExmTot)
    {
        $DateOfBirth=get_val("select StuBirthDate from TabStuPersonal where StuUniqId='$uniq_id' limit 1","StuBirthDate");

        $MeritId=get_val("select MeritId from UnivDeptMeritMaster where SnNo='$StuSnNo' and StuUniqId='$uniq_id' and CfCoId='$StuCoId' and CgId='$StuCgId' and PrefStat='1' limit 1","MeritId");

        if($MeritId=='')
        {
            $InsUnivDeptMeritMaster="INSERT INTO `UnivDeptMeritMaster`(`SnNo`, `StuUniqId`, `CfCoId`, `CgId`, `Tie1`, `Tie2`, `DateOfBirth`, `PrefApprStat`, `PrefStat`, `EntryBy`, `EntryStat`, `EntryTime`) VALUES ('$StuSnNo', '$uniq_id', '$StuCoId', '$StuCgId', '$Tie1', '$Tie2', '$DateOfBirth', 'N', '1', '$login_id', 'E', '$CurrentTime')";
            $ResUnivDeptMeritMaster=fexecute($InsUnivDeptMeritMaster);
        }
        else
        {
            $UpdUnivDeptMeritMaster="UPDATE `UnivDeptMeritMaster` SET `Tie1`='$Tie1', `Tie2`='$Tie2', `DateOfBirth`='$DateOfBirth' WHERE `MeritId`='$MeritId' limit 1";
            $ResUnivDeptMeritMaster=fexecute($UpdUnivDeptMeritMaster);
        }

        ?>
        <script>
            ajax_combo3("ApplyUnivDeptFillEduSave.php","#ApplyUnivDeptFillEdu","#DivEnterMarks","",".body_overlay","EnterSubrMarks");
        </script>
        <?

        new_alert('fa fa-check', 'Success', 'Qualification Details Saved Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Save Qualification Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>