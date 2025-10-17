<?
$ShowHeader='0';
$ShowFooter='0';
require_once("../shared/shared_files.php");
extract($_POST);
?><script>$("#abc").hide();$("#Entpdf").prop("disabled", true);</script><?
if($_REQUEST['spcl_value']=='td_faculty')
{
    $HtmlArray=['sel_faculty','EntId'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("EntranceExamReportSave.php","#EntExmReport","#td_CetType","",".body_overlay","td_CetType")');
}
elseif($_REQUEST['spcl_value']=='td_CetType')
{
    $HtmlArray=['EntId'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    SelectCetType(" FacId='$sel_faculty'","1","form-control input-sm","EntId",'ajax_combo3("EntranceExamReportSave.php","#EntExmReport","#ShowStudList","",".body_overlay","ShowStudList")',$compl,"CET Type");
}
elseif($_REQUEST['spcl_value']=='ShowStudList')
{
    ?><script>$("#abc").show();$("#Entpdf").prop("disabled", false);</script><?
    include("EntranceExamReportTbl.php");
}
elseif($_REQUEST['spcl_value']=='ApproveProfile')
{
    $HtmlArray=['EntId'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }

    foreach($ArrStuId1 as $IndexStudId => $SingleStudId)
    {
        $SqlUpdatePayStat="update CtCetStuRequest set StuPayStat='E', EntryStat='E' where StuCetId='$SingleStudId' limit 1";
        $ResUpdatePayStat=fexecute($SqlUpdatePayStat);
    }
    ?><script>ajax_combo3("EntranceExamReportSave.php","#EntExmReport","#ShowStudList","",".body_overlay","ShowStudList");</script><?
    if($ResUpdatePayStat)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Candidate Approved Successfully For Further Process...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Approve Candidates...!', 'Red', 'close','','','');
        exit();
    }
}
elseif($_REQUEST['spcl_value']=='AllocateCenter')
{
    $SnSrNo=GetSnSrNo($sel_session);
    $GetRecentSnSrNo=get_val("select SnSrNo from CtCetCentMaster where SnSrNo<='$SnSrNo' order by CtId desc limit 1","SnSrNo");

    $SqlCenterDst="select CfDsId from Districts where DsStat='1'";
    $ResCenterDst=fexecute($SqlCenterDst);
    while($GetCenterDst=farray_fetch($ResCenterDst))
    {
        extract($GetCenterDst);
        $SqlDstClgList="select CtCgId, CtInTake, CtSeatCap from CtCetCentMaster where SnSrNo='$GetRecentSnSrNo' and CtDisId='$CfDsId' and EntryStat='1'";
        $ResDstClgList=fexecute($SqlDstClgList);
        while($GetDstClgList=farray_fetch($ResDstClgList))
        {
            extract($GetDstClgList);
            $ResTabStuPersonal=fexecute($SqlTabStuPersonal);
            $SqlPrefCentStudent="select StuCetId from CtCetStuRequest where StuPrefLocation='$CfDsId' and EntId='$EntId' and StuPayStat='E' and StuExmCent='0' and StuStat='1' and EntryStat='E' and  StuCetId in ( '" . implode($ArrStuId2, "', '") . "' ) limit $CtInTake";
            $ResPrefCentStudent=fexecute($SqlPrefCentStudent);
            while($GetPrefCentStudent=farray_fetch($ResPrefCentStudent))
            {
                extract($GetPrefCentStudent);
                $SqlUpdateCenter="update CtCetStuRequest set StuExmCent='$CtCgId' where StuCetId='$StuCetId' limit 1";
                $ResUpdateCenter=fexecute($SqlUpdateCenter);
            }
        }
    }
    
    ?><script>ajax_combo3("EntranceExamReportSave.php","#EntExmReport","#ShowStudList","",".body_overlay","ShowStudList");</script><?
    if($ResUpdateCenter)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Center Allocation Done Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Allocate Center...!', 'Red', 'close','','','');
        exit();
    }
}
elseif($_REQUEST['spcl_value']=='GenerateSeatNo')
{
    $GetSnYear=get_val("select SnYear from Sessions where SnNo='$sel_session' limit 1","SnYear");
    $Prefix=substr($GetSnYear,0,4);
    $SqlDistCenters="select distinct(StuExmCent) from CtCetStuRequest where EntId='$EntId' and SnNo='$sel_session'";
    $ResDistCenters=fexecute($SqlDistCenters);
    while($GetDistCenters=farray_fetch($ResDistCenters))
    {
        extract($GetDistCenters);
        $ArrOfCenters[]=$StuExmCent;
    }

    foreach($ArrOfCenters as $CenterIndex => $SingleCenter)
    {
        $MaxRollForCenter=get_val("select Max(StuRollNo) as MaxRollCount from CtCetStuRequest where SnNo='$sel_session' and StuExmCent='$SingleCenter' and EntId='$EntId'","MaxRollCount");
        if($MaxRollForCenter!='0')
        {
            $MaxRollForCenter=$MaxRollForCenter+1;
        }
        if($MaxRollForCenter=='0')
        {
            $StrLen1=strlen($SingleEntrance);
			$Remainder1=2-$StrLen1;
			if($Remainder1>=0)
			{
				$AppendZero1="";
				for($i=0;$i<$Remainder1;$i++)
				{
					$AppendZero1=$AppendZero1."0";
				}
				$RollCodePart2=$AppendZero1.$SingleCenter;
            }
            
            $StrLen2=strlen($EntId);
			$Remainder2=2-$StrLen2;
			if($Remainder2>=0)
			{
				$AppendZero2="";
				for($j=0;$j<$Remainder2;$j++)
				{
					$AppendZero2=$AppendZero2."0";
				}
				$RollCodePart1=$AppendZero2.$EntId;
            }
            $StartRollForCenter=$Prefix.$RollCodePart1.$RollCodePart2."001";
        }
        
        $SqlStuForRollNo="select StuCetId, StuExmCent from CtCetStuRequest where EntId='$EntId' and StuPayStat='E' and StuStat='1' and StuRollNo='0' and EntryStat='E' and StuExmCent='$SingleCenter' and StuCetId in ( '" . implode($ArrStuId3, "', '") . "' )";
        $ResStuForRollNo=fexecute($SqlStuForRollNo);
        while($GetStuForRollNo=farray_fetch($ResStuForRollNo))
        {
            extract($GetStuForRollNo);
            if($MaxRollForCenter=='0')
            {
                $MaxRollForCenter=$StartRollForCenter;
            }
            $SqlUpdateRollNo="update CtCetStuRequest set StuRollNo='$MaxRollForCenter' where StuCetId='$StuCetId' limit 1";
            $ResUpdateRollNo=fexecute($SqlUpdateRollNo);
            $MaxRollForCenter=$MaxRollForCenter+1;
        }
    }

    ?><script>ajax_combo3("EntranceExamReportSave.php","#EntExmReport","#ShowStudList","",".body_overlay","ShowStudList");</script><?
    if($ResUpdateRollNo)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Candidate Seat No. Generation Done Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Generate Seat No...!', 'Red', 'close','','','');
        exit();
    }
}
?>