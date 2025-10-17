<?
ob_start();
require_once("../shared/shared_files.php");
extract($_REQUEST);
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',5,5,35,10,10,2);
$mpdf->SetDisplayMode('fullpage');

if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}

$header='
<table border="1" width="100%" style="border-collapse: collapse;font-size:12px;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3">
				<h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2><h5>'.$NaacDesc.'</h5>
			</td>
        </tr>
        <tr>
            <td align="center" colspan="4"><h2>Result Statistics Report</h2></td>
        </tr>
    </tbody>
</table>
<br>
';

$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
		<td width="33.33%" align="left" style="font-size:12px !important; border:0px;"></td>
        <td width="33.33%"  style="font-size:10px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
		<td width="33.33%" align="right" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);

$B= $sel_college;
$A=  explode("|",$B);
$ArrCgId= array_filter($A);
?>

<!DOCTYPE html>
<html>
<head>
</head>
<body>
<?foreach($ArrCgId as $Index => $SingleColg)
{
    $SnName=GetSnName($sel_session);
    $ExmName=GetExmName($ExmId);
    $faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty' limit 1","FcDesc");
    $CfCoId=GetCfCoId($EmId);
    $CoName=GetMasterName("Courses",$CfCoId);
    $CgName=get_val("select CgName from Colleges where CgId='$SingleColg' limit 1","CgName");
    $CgAddr=get_val("select CfAdd1 from Colleges where CgId='$CgId' limit 1","CfAdd1");
    $CfBrId=GetCfBrId($EmId);
    $BrName=GetMasterName("branch",$CfBrId);
    $EmName=GetEmName($EmId);

    $SqlExams="select EmMaxCr,EfClassVal from Exams where EmId='$EmId' limit 1";
    $ResSqlExams=fexecute($SqlExams);
    $DataExams=farray_fetch($ResSqlExams);
    extract($DataExams);
    
    $TotCredits=$EmMaxCr;
    $CoMarkList=get_val("select CoMarkList from Courses where CfCoId='$CfCoId' and EntryStat='1' limit 1","CoMarkList");
    
    
    ?>



<table border="1" width="100%" style="border-collapse: collapse;font-size:13px;">
<thead>
    <tr> <td colspan="2"><b>Academic Year : </b><? echo $SnName; ?></td></tr>
    <tr> <td colspan="2"><b>Name of Examination : </b><? echo $ExmName; ?></td></tr>
    <tr> 
        <td><b>Faculty : </b><? echo $faculty_name; ?></td>
        <td><b>Course : </b><? echo $CoName; ?></td>
    </tr> 
    <tr> 
        <td><b>Branch : </b><? echo $BrName ;?></td>
        <td><b>Exam : </b><? echo $EmName; ?></td>
    </tr>
     
    <tr></tr>
    <?if(PARAM_CONFIG_MODE!='MUHS')
    {
        ?><tr><td colspan="2"><b>College : </b><? echo$CgName.' '.$CgAddr; ?></td></tr><?
    }?>
</thead>
</table><br>
<? 

unset($ArrGradeDesc);
unset($ArrGradePointMaster);
unset($GradeCount);
unset($GradeCountPerc);
$SqlSub="select EsId, EsName from ExamSub where EsType='S' and EntryStat='1' and EsEmId='$EmId' and EsStrId='$sel_branch' ORDER BY EsId";
$ResSub=fexecute($SqlSub);
unset($ArrParentEsId);
while($GetRes=farray_fetch($ResSub))
{
    extract($GetRes);
    $ArrParentEsId[]=$EsId;
    $ArrParentEsName[]=$EsName;
}
//print_r($ArrParentEsId);
//print_r($ArrParentEsName);

foreach($ArrParentEsId as $Index => $SingleParentEsId)
{
   $GetEsId=get_val("select EsId from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and CgId='$SingleColg' and EsId='$SingleParentEsId'","EsId");

   if($GetEsId!='')
   {
        echo "<br><b>Subject : <font>".$ParentEsName=$ArrParentEsName[$Index]. "</font></b>";
   
        if(PARAM_CONFIG_MODE!='MUHS')
        {
            $WhereCondi="SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfAprEsId Like '%|$GetEsId|%' and EfCgId='$SingleColg'  and EntryFlag='E' and EfPayStat='E' ";
        }
        else
        {
            $WhereCondi="SnNo='$sel_session' and ExmId='$ExmId'  and EntryFlag='E' and EfPayStat='E' and EfEmId in (select EmId from Exams where CfCoId='$sel_course')";
        }

        //$TotalStudents=get_val("SELECT count(EfId) as Tot FROM `ExamForms` where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCgId='$sel_college'  and EntryFlag='E' and EfPayStat='E' ","Tot");

        //echo "<br>SELECT count(EfId) as Tot FROM `ExamForms` where $WhereCondi";
        $TotalStudents=get_val("SELECT count(EfId) as Tot FROM `ExamForms` where $WhereCondi ","Tot");
        $TotalStudPerc=($TotalStudents/$TotalStudents)*100;

        //////////////////////////////////////////////////////////////////////////////////////////////// Subject wise grade count  
        $ArrGradePointMaster=GradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
        unset($ArrGradeDesc); 
        unset($GradeCount); 
        foreach($ArrGradePointMaster as $key => $Grade) 
        {
            $GradePnt= $Grade['GradePoints'];
            $GradeNm= $Grade['GradeName'];
            $ArrGradeDesc[]="Count of students passed in ".$Grade['GradeName'];
            $StuGradeCou=get_val("SELECT count(distinct(RgNo)) as ResDecl FROM `CtStuMarksMaster` where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$GetEsId' and CgId='$SingleColg' and EntryFlag='E' and GradeName='$GradeNm' and GradePoints='$GradePnt' and ChildEsId='|$GetEsId|' limit 1","ResDecl");

            //echo "<br>SELECT count(distinct(RgNo)) as ResDecl FROM `CtStuMarksMaster` where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$GetEsId' and CgId='$sel_college' and EntryFlag='E'  and GradeName='$GradeNm' and  GradePoints='$GradePnt' and ChildEsId='|$GetEsId|'";

            $StuGradeCouPerc=($StuGradeCou/$TotalStudents)*100;
            $GradeCount[]=array($StuGradeCou,$StuGradeCouPerc);
        }



        ////////////////////////////////////////////////////////////////////////////////////////////////////
    
    ///////////////////////////////////////////////////////////////////////////////////////////////// overall count for each grade
    /*  if($CoMarkList=='1' and PARAM_CONFIG_MODE!='MUHS')
        {
            $ArrGradePointMaster=GradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
            $ArrGradePointMaster=array('','Distinction ','First Class','Higher Second Class','Second Class');
            $ArrGradePointMasterMks=array_filter(explode('|',$EfClassVal));
            foreach($ArrGradePointMasterMks as $key => $Grade)  
            {
                $PrevKey=$key-1;
                if($key!='1')
                {
                    $PrevGrade=$ArrGradePointMasterMks[$PrevKey]; 
                    $CondiPrevGrade=" and EfPC< '$PrevGrade'";
                }
                $ArrGradeDesc[]="Count of students passed in ".$ArrGradePointMaster[$key];
                $StuGradeCou=get_val("SELECT count(EfId) as ResDecl FROM `ExamForms` where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCgId='$sel_college'  and EntryFlag='E' and EfPayStat='E' AND EfPC >= '$Grade' $CondiPrevGrade  and ResProStat='1'" ,"ResDecl");

                $StuGradeCouPerc=($StuGradeCou/$TotalStudents)*100;
                $GradeCount[]=array($StuGradeCou,$StuGradeCouPerc);
            }
        }
        elseif($CoMarkList=='2' and PARAM_CONFIG_MODE!='MUHS')
        {
            unset($ArrGradeDesc);
            $ArrGradePointMaster=CgpaGradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
            foreach($ArrGradePointMaster as $Grade)  
            {
                $GradePoints='';
                $ArrGradeDesc[]="Count of students passed in ".$Grade['GradeName'];
                $GradePoints= $Grade['GradeName'];
                //$StuGradeCou=get_val("SELECT count(EfId) as ResDecl FROM `ExamForms` where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCgId='$sel_college'  and EntryFlag='E' and EfPayStat='E' and ResProStat='1' AND EfCGPA between ".$Grade['MarksFrom']. " and  ". $Grade['MarksTo'],"ResDecl");
                $StuGradeCou=get_val("SELECT count(EfId) as ResDecl FROM `ExamForms` where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCgId='$sel_college'  and EntryFlag='E' and EfPayStat='E' and ResProStat='1' AND EfGrdPts='$GradePoints'  and EfPasEsId Like '%|$GetEsId|%'","ResDecl");

                $StuGradeCouPerc=($StuGradeCou/$TotalStudents)*100;
                $GradeCount[]=array($StuGradeCou,$StuGradeCouPerc);
            }
        } */
        //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

        if(PARAM_CONFIG_MODE!='MUHS')
        {
            $WhereCondi="SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCgId='$SingleColg' and EfAprEsId Like '%|$GetEsId|%'  and EntryFlag='E' and EfPayStat='E' and ResProStat='1'";
        }
        else
        {
            $WhereCondi="SnNo='$sel_session' and ExmId='$ExmId' and EfEmId in (select EmId from Exams where CfCoId='$sel_course')  and EntryFlag='E' and EfPayStat='E' and ResProStat='1'";
        }
        $ResultDeclaredStudents=get_val("SELECT count(EfId) as ResDecl FROM `ExamForms` where $WhereCondi","ResDecl");
        $ResultDeclaredStuPerc=($ResultDeclaredStudents/$TotalStudents)*100;

        if(PARAM_CONFIG_MODE!='MUHS')
        {
            $WhereCondi="SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCgId='$SingleColg' and EfAprEsId Like '%|$GetEsId|%'  and EntryFlag='E' and EfPayStat='E' and EfSemeResult='N' and EfAction!='' and ResProStat='1'";
        }
        else
        {
            $WhereCondi="SnNo='$sel_session' and ExmId='$ExmId' and EfEmId in (select EmId from Exams where CfCoId='$sel_course') and EntryFlag='E' and EfPayStat='E' and EfSemeResult='N' and EfAction!='' and ResProStat='1'";
        }

        $ResultheldStudents=get_val("SELECT count(EfId) as ResHeld FROM `ExamForms` where $WhereCondi","ResHeld");
        $ResultheldStuPerc=($ResultheldStudents/$TotalStudents)*100;

        if(PARAM_CONFIG_MODE!='MUHS')
        {
            $WhereCondi="SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCgId='$SingleColg' and EfPasEsId Like '%|$GetEsId|%'  and EntryFlag='E' and EfPayStat='E' and ResProStat='1'";
        }
        else
        {
            $WhereCondi="SnNo='$sel_session' and ExmId='$ExmId'  and EfEmId in (select EmId from Exams where CfCoId='$sel_course')  and EntryFlag='E' and EfPayStat='E' and EfResult='P' and ResProStat='1'";
        }
        $PassResultStudents=get_val("SELECT count(EfId) as ResPass FROM `ExamForms` where $WhereCondi","ResPass");
        $PassResultStuPerc=($PassResultStudents/$TotalStudents)*100;

        $ExmSrNo=GetExmSrNo($ExmId);
        $GetRecentElgExmSrNo=get_val("select Id from CtExmElgMaster where WrkFlwId='2' and CondEmId='$EmId' and CondId='3' and ExmSrNo<='$ExmSrNo' and EntryStat='1' order by Id desc limit 1","Id");

        if($GetRecentElgExmSrNo!='')
        {
            $SqlAtKtCrit="select CondCriteria, CondValue from CtExmElgMaster where Id='$GetRecentElgExmSrNo' and EntryStat='1' limit 1";
            $ResAtKtCrit=fexecute($SqlAtKtCrit);
            $GetAtKtCrit=farray_fetch($ResAtKtCrit);
            extract($GetAtKtCrit);

            $CondiOperator=get_val("SELECT CdSpFlag FROM `codes` WHERE `CdType`='OPRTR' and CdId='$CondCriteria' limit 1","CdSpFlag");

            if(PARAM_CONFIG_MODE!='MUHS')
            {
                $WhereCondi="SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCgId='$SingleColg'  and EntryFlag='E' and EfPayStat='E' and EfFailEsCount $CondiOperator $CondValue and EfResult!='P' and ResProStat='1' and EfRemark='0'";
            }
            else
            {
                $WhereCondi="SnNo='$sel_session' and ExmId='$ExmId' and EfEmId in (select EmId from Exams where CfCoId='$sel_course') and EntryFlag='E' and EfPayStat='E' and EfFailEsCount $CondiOperator $CondValue and EfResult!='P' and ResProStat='1' and EfRemark='0'";
            }

        $FailATKT=get_val("SELECT count(EfId) as ATKT FROM `ExamForms` where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCgId='$SingleColg' and EfPasEsId Like '%|$GetEsId|%' and EntryFlag='E' and EfPayStat='E' and EfFailEsCount $CondiOperator $CondValue and EfResult!='P' and ResProStat='1' and EfRemark='0'","ATKT");
            $FailATKTPerc=($FailATKT/$TotalStudents)*100;
        }
        else
        {
            $FailATKT=0;
            $FailATKTPerc=0;
        }

        if(PARAM_CONFIG_MODE!='MUHS')
        {
            $WhereCondi="SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCgId='$SingleColg' and EfPasEsId Like '%|$GetEsId|%'  and EntryFlag='E' and EfPayStat='E' and ResProStat='1' and  EfRemark>0 ";
        }
        else
        {
            $WhereCondi="SnNo='$sel_session' and ExmId='$ExmId' and EfEmId in (select EmId from Exams where CfCoId='$sel_course') and EntryFlag='E' and EfPayStat='E' and ResProStat='1' and  EfRemark>0 ";
        }

        //$ABStudents=get_val("SELECT count(EfId) as ResAB FROM ExamForms where $WhereCondi","ResAB");
        $ABStudents= get_val("SELECT count(distinct(RgNo)) as ResAB FROM CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EsId='$GetEsId' and (ObtMarks='-11' or ObtMarks='-11.11') and CgId='$SingleColg'","ResAB");
        $ABStudPerc=($ABStudents/$TotalStudents)*100;

        $FailResultStudents=$TotalStudents-($FailATKT+ $ABStudents+$PassResultStudents);
        $FailResultStuPerc=($FailResultStudents/$TotalStudents)*100;

        $Querycodes="SELECT CdId,CdDesc FROM `codes` WHERE `CdType` ='HELD_BCK' ";
        $ResQuerycodes=fexecute($Querycodes); unset($ArrHeldCdId); unset($ArrHeld); unset($ArrHeldByCount);
        while($DataQuerycodes=farray_fetch($ResQuerycodes))
        {
            extract($DataQuerycodes);
            $ArrHeldCdId[]=$CdId;
            $ArrHeld[]="Count of students with result held back due to ". $CdDesc;

            if(PARAM_CONFIG_MODE!='MUHS')
            {
                $WhereCondi="SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCgId='$SingleColg' and EfPasEsId Like '%|$GetEsId|%'  and EntryFlag='E' and EfPayStat='E' and EfSemeResult='N' and EfAction='$CdId' and ResProStat='1'";
            }
            else
            {
                $WhereCondi="SnNo='$sel_session' and ExmId='$ExmId' and EfEmId in (select EmId from Exams where CfCoId='$sel_course') and EntryFlag='E' and EfPayStat='E' and EfSemeResult='N' and EfAction='$CdId' and ResProStat='1'";
            }
            $CountHeldby=get_val("SELECT count(EfId) as Heldby FROM `ExamForms` where $WhereCondi","Heldby");
            $CountHeldbyPerc=($CountHeldby/$TotalStudents)*100;
            $ArrHeldByCount[]=array($CountHeldby,$CountHeldbyPerc);
        }

        $ArrSubHead=array(
        array("Total Count of students appeared for examination (2+3)","Total Count of students with result declared (4+5+6+7)","Total Count of student with result held back (Out of 8,9,10,11,12)"),
        array("Count of Passed students","Count of Failed students","Count of Failed ATKT students","Total Count of students absent for examination"),$ArrHeld);

        $ArrMainHead=array("Result Statistics <br>Note:Percentage calucation done according to the formula: (Count of Students in a category * 100) / Total number of students","Results declared","Result Held back students");

        $ArrSubHeadVal=array(
        array(array($TotalStudents, $TotalStudPerc),array($ResultDeclaredStudents,$ResultDeclaredStuPerc),array($ResultheldStudents,$ResultheldStuPerc)),
        array(array($PassResultStudents,$PassResultStuPerc),array($FailResultStudents,$FailResultStuPerc),array($FailATKT,$FailATKTPerc),array($ABStudents,$ABStudPerc)),$ArrHeldByCount);

        if(PARAM_CONFIG_MODE!='MUHS')
        { 
            $countProElg=get_val("SELECT count(FormNo) as ProElg FROM `icrregnforms` where BatchNo='$sel_session' and Branch='$sel_branch' and EmId='$EmId' and CgId='$SingleColg'   and CfCoId='$sel_course'  and CfFcId='$sel_faculty' and CfApprovStat='H' and CfIsProv='Y' ","ProElg");
            $countProElgPerc=($countProElg/$TotalStudents)*100;

            array_push($ArrSubHead,$ArrGradeDesc,
            array("Count of students with Provisional Eligibility"),
            array("Count of students with Performance Annulled and Excluded from Examination","Count of students with No Punishment") ); 
            array_push($ArrMainHead,"Passed students","Provisionally Eligible students","Unfair means cases"); 
            array_push($ArrSubHeadVal,$GradeCount,array(array($countProElg,$countProElgPerc)),array("",""));
        }
        ?>
        <table width="100%" border="1" style="border:1px !important;font-size:13px;border-collapse: collapse;">
            <tr>
                <td colspan="2"></td>
                <td align="center">Count</td>
                <td align="center">Percentage</td> 
            </tr>
        <?
        $c=1;
        foreach($ArrMainHead as $index => $MainHead)
        {
            ?>
            <tr><td colspan="4"><b><? echo $MainHead;?></b></td></tr>
            <?
            $SubHeadArr=$ArrSubHead[$index];
            $SubHeadValArr=$ArrSubHeadVal[$index];
            foreach($SubHeadArr as $key =>$SubHead)
            {
                ?><tr>
                <td align="center"><? echo $c++;?></td>
                <td><? echo $SubHead;?></td>
                <td align="center"><? echo $SubHeadValArr[$key][0];?></td>
                <td align="center"><?echo number_format((float)$SubHeadValArr[$key][1], 2, '.', '')."%";?></td>
                </tr><?
            }
        }
        ?></table><?
    }
}
?>
<br><br><br>
<table border="0" width="100%" style="border-collapse: collapse;">
    <tr>
        <td width="30%" align="center" >I/C Faculty</td>
        <td ></td>
        <td align="center">CEO</td>
    </tr>
    <tr>
        <td align="center" style="padding-top: 6%;">Member 1</td>
        <td align="center" style="padding-top: 6%;">Member 2</td>
        <td align="center" style="padding-top: 6%;">Member 3</td>
    </tr>
    <tr>
        <td align="center" style="padding-top: 6%;">Chairman</td>
        <td></td>
        <td align="center" style="padding-top: 6%;">VC</td>
    </tr>
</table>
<pagebreak>
<? } ?>
</body>
</html>
<? 

$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();

?>