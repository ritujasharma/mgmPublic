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
$SnName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty' limit 1","FcDesc");
$CfCoId=GetCfCoId($EmId);
$CoName=GetMasterName("Courses",$CfCoId);

$CfBrId=GetCfBrId($EmId);
$BrName=GetMasterName("branch",$CfBrId);


$SqlExams="select EmMaxCr,EfClassVal,EmName,EfClassVar,EfClassVal  from Exams where EmId='$EmId' limit 1";
$DataExams=farray_fetch(fexecute($SqlExams));
extract($DataExams);
$TotCredits=$EmMaxCr;
$ArrEfClassVal=(explode('|',$EfClassVal));
$ArrEfClassVar=(explode('|',$EfClassVar));
$CombineClass=array_combine($ArrEfClassVar,$ArrEfClassVal);

$CoMarkList=get_val("select CoMarkList from Courses where CfCoId='$CfCoId' and EntryStat='1' limit 1","CoMarkList");

$ExmSrNo=GetExmSrNo($ExmId);

// $GetRecentElgExmSrNo=get_val("select Id from CtExmElgMaster where WrkFlwId='2' and CondEmId='$EmId' and CondId='3' and ExmSrNo<='$ExmSrNo' and EntryStat='1' order by Id desc limit 1","Id");
//  $SqlAtKtCrit="select CondCriteria, CondValue from CtExmElgMaster where Id='$GetRecentElgExmSrNo' and EntryStat='1' limit 1";
// $ResAtKtCrit=fexecute($SqlAtKtCrit);
// $GetAtKtCrit=farray_fetch($ResAtKtCrit);
// extract($GetAtKtCrit);

// $CondiOperator=get_val("SELECT CdSpFlag FROM `codes` WHERE `CdType`='OPRTR' and CdId='$CondCriteria' limit 1","CdSpFlag");

$SqlSub="select EsId, EsName from ExamSub where EsType='S' and EntryStat='1' and EsEmId='$EmId' and EsStrId='$sel_branch' ORDER BY EsId";
$ResSub=fexecute($SqlSub);
unset($ArrParentEsId);
while($GetRes=farray_fetch($ResSub))
{
    extract($GetRes);
    $ArrParentEsId[]=$EsId;
    $ArrParentEsName[]=$EsName;
}

if($RepotType==3)
{
    $Mode="SWR";
}


if($RepotType==2)
{
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
         $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
         $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    $SqlClg="select  CgId from  ". TABLE_COLLEGE . " "  . $condition . " and EntryStat='1'";
    $Result=fexecute($SqlClg);
    while($GetClg=farray_fetch($Result))
    {
        extract($GetClg);
        $ArrCgId[]=$CgId;
    }
    $ImplodeClgId="'".implode("','",$ArrCgId)."'";
    unset($ArrCgId);
    $ArrCgId[]='-11';
}
else{
    $ArrCgId= array_filter(explode("|",$sel_college));
}


foreach($ArrCgId as $Index => $SingleColg)
{
    if($Index!=0){ ?><pagebreak><?}
    $CgName=get_val("select CgName from Colleges where CgId='$SingleColg' limit 1","CgName");
    $CgAddr=get_val("select CfAdd1 from Colleges where CgId='$SingleColg' limit 1","CfAdd1");
    $CdDesc=get_val("SELECT CdDesc FROM `codes` where CdType='RptTyp' and CdId='$RepotType' limit 1","CdDesc");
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
                <td align="center" colspan="4"><h2>'. $CdDesc.' Result Statistics Report</h2></td>
            </tr>
        </tbody>
    </table>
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
    $mpdf->SetHTMLFooter($footer);?>

    <!DOCTYPE html>
    <html>
    <head>
    </head>
    <body>
        <table border="1" width="100%" style="border-collapse: collapse;font-size:13px;">
            <thead>
                <tr> <td ><b>Academic Year : </b><? echo $SnName; ?></td>
                <td ><b>Name of Examination : </b><? echo $ExmName; ?></td></tr>
               
                <tr> 
                    <td><b>Faculty : </b><? echo $faculty_name; ?></td><td><b>Course : </b><? echo $CoName; ?></td>
                </tr> 
                <tr> 
                    <td><b>Branch : </b><? echo $BrName ;?></td> <td><b>Exam : </b><? echo $EmName; ?></td>
                </tr>
                <?if(PARAM_CONFIG_MODE!='MUHS' and $RepotType!=2 )
                {
                    ?><tr><td colspan="2"><b>College : </b><? echo $CgName.' '.$CgAddr; ?></td></tr><?
                }?>
            </thead>
        </table>
        <?
        if($Mode=='SWR')
        {
             $SubjectLvlCondi=" and EsId='$SingleParentEsId' ";
        }
        else
        {
            $SubjectLvlCondi='';
            unset($ArrParentEsId);
            $ArrParentEsId[]=0;
        }

        unset($ArrGradeDesc);
        unset($ArrGradePointMaster);
        unset($GradeCount);
        unset($GradeCountPerc);
        foreach($ArrParentEsId as $Index => $SingleParentEsId)
        {
            if($Mode=='SWR')
            {
                $SubjectLvlCondi=" and EsId='$SingleParentEsId' ";
                $SubjectLvlLikeCondi=" and EfAprEsId Like '%|$SingleParentEsId|%' ";
                $SubjectPassLikeCondi=" and EfPasEsId Like '%|$SingleParentEsId|%' ";
                $SubjectLvl="<br><b>Subject : <font>".$ParentEsName=$ArrParentEsName[$Index]. "</font></b>";
            }
            else{
                $SubjectLvl="";
                $SubjectPassLikeCondi="";
            }
            if($RepotType==2)
            {
                $ClgCtStuMarksMasterCondi="  and CgId in ($ImplodeClgId )";
                $ClgCommonCondi="  and EfCgId in ($ImplodeClgId )";
            }
            else
            {
                $ClgCtStuMarksMasterCondi=" and CgId='$SingleColg'";
                $ClgCommonCondi=" and EfCgId='$SingleColg' ";
               
            }
           
            $GetEsId=get_val("select EsId from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId'  $ClgCtStuMarksMasterCondi $SubjectLvlCondi ","EsId");
            if($GetEsId!='')
            {
                echo $SubjectLvl;
            
                if(PARAM_CONFIG_MODE!='MUHS')
                {
                    $WhereCondi="SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId'  $ClgCommonCondi $SubjectLvlLikeCondi  and EntryFlag='E' and EfPayStat='E' ";
                    
                    if($Mode=='SWR')
                    {
                        $PassedStuCondi=" and EfPasEsId Like '%|$GetEsId|%'";
                        
                    }
                    else{
                        $PassedStuCondi=" and EfResult='P'";
                    }
                }
                else
                {
                    $WhereCondi="SnNo='$sel_session' and ExmId='$ExmId'  and EntryFlag='E' and EfPayStat='E' and EfEmId in (select EmId from Exams where CfCoId='$sel_course')";
                    $PassedStuCondi=" and EfResult='P'";
                }
                
                $TotalStudents=get_val("SELECT count(EfId) as Tot FROM `ExamForms` where $WhereCondi ","Tot");
                $TotalStudPerc=($TotalStudents/$TotalStudents)*100;

                $ResultDeclaredStudents=get_val("SELECT count(EfId) as ResDecl FROM `ExamForms` where $WhereCondi  and ResProStat='1' ","ResDecl");
                $ResultDeclaredStuPerc=($ResultDeclaredStudents/$TotalStudents)*100;
        
                $ResultheldStudents=get_val("SELECT count(EfId) as ResHeld FROM `ExamForms` where $WhereCondi and EfSemeResult='N' and EfAction!='' and ResProStat='1'" ,"ResHeld");
                $ResultheldStuPerc=($ResultheldStudents/$TotalStudents)*100;

                $PassResultStudents=get_val("SELECT count(EfId) as ResPass FROM `ExamForms` where $WhereCondi and ResProStat='1' $PassedStuCondi","ResPass");
                $PassResultStuPerc=($PassResultStudents/$TotalStudents)*100;
                
               //$FailATKT=get_val("SELECT count(EfId) as ATKT FROM `ExamForms` where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' $ClgCommonCondi and EntryFlag='E' and EfPayStat='E' and EfResult!='P' and ResProStat='1' and EfRemark='0' and EfPress='ATKT'","ATKT");
                if($FailATKT!='0')
                {
                   
                    $FailATKTPerc=($FailATKT/$TotalStudents)*100;
                }
                else
                {
                    $FailATKT=0;
                    $FailATKTPerc=0;
                }
            
                if($Mode=='SWR')
                {
                    $ABStudents= get_val("SELECT count(distinct(RgNo)) as ResAB FROM CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' $SubjectLvlCondi and (ObtMarks='-11' or ObtMarks='-11.11') $ClgCtStuMarksMasterCondi ","ResAB");
                }
                else
                {
                    $ABWhereCondi=" and EntryFlag='E' and EfPayStat='E' and ResProStat='1' and  EfRemark>0 ";
                    $ABStudents=get_val("SELECT count(EfId) as ResAB FROM ExamForms where $WhereCondi $ABWhereCondi","ResAB");
                }
                
            
                $ABStudPerc=($ABStudents/$TotalStudents)*100;
                $FailResultStudents=$TotalStudents-($FailATKT +$ABStudents+$PassResultStudents); // "FailATKT +" removed 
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
                        $WhereHeldCondi=" $SubjectPassLikeCondi and EfSemeResult='N' and EfAction='$CdId' and ResProStat='1'";
                    }
                    else
                    {
                        $WhereHeldCondi="";
                    }
                
                    $CountHeldby=get_val("SELECT count(EfId) as Heldby FROM `ExamForms` where $WhereCondi $WhereHeldCondi ","Heldby");
                    $CountHeldbyPerc=($CountHeldby/$TotalStudents)*100;
                    $ArrHeldByCount[]=array($CountHeldby,$CountHeldbyPerc);
                }
                $ArrSubHead=array(
                    array("Total Count of students appeared for examination (2+3)","Total Count of students with result declared (4+5+6+7)","Total Count of student with result held back (Out of 8,9,10,11,12)"),
                    //array("Count of Passed students","Count of Failed students","Count of Failed ATKT students","Total Count of students absent for examination"),$ArrHeld);
                    array("Count of Passed students","Count of Failed students","Total Count of students absent for examination"),$ArrHeld);
            
                    $ArrMainHead=array("Result Statistics <br>Note:Percentage calculation done according to the formula: (Count of Students in a category * 100) / Total number of students","Results declared","Result Held back students");
            
                    $ArrSubHeadVal=array(
                    array(array($TotalStudents, $TotalStudPerc),array($ResultDeclaredStudents,$ResultDeclaredStuPerc),array($ResultheldStudents,$ResultheldStuPerc)),
                    //array(array($PassResultStudents,$PassResultStuPerc),array($FailResultStudents,$FailResultStuPerc),array($FailATKT,$FailATKTPerc),array($ABStudents,$ABStudPerc)),$ArrHeldByCount);
                    array(array($PassResultStudents,$PassResultStuPerc),array($FailResultStudents,$FailResultStuPerc),array($ABStudents,$ABStudPerc)),$ArrHeldByCount);
                    if($CoMarkList=='1')
                    {
                        $CountOfFirstClassStu=get_val("SELECT count(EfId) as FS FROM `ExamForms` where $WhereCondi and $CombineClass[FC]<=round(EfPC) and EfResult='P' ","FS");
                        $CountOfSecClassStu=get_val("SELECT count(EfId) as SC FROM `ExamForms` where $WhereCondi and $CombineClass[HSC]<=round(EfPC) and round(EfPC) < ($CombineClass[FC]) and EfResult='P' ","SC");
                        $CountOfThirdClassStu=get_val("SELECT count(EfId) as TC FROM `ExamForms` where $WhereCondi and $CombineClass[SC]<=round(EfPC) and round(EfPC)< ($CombineClass[HSC]) and EfResult='P' ","TC");
                    
                        $PercOfFirstClassStu=($CountOfFirstClassStu/$TotalStudents)*100;
                        $PercOfSecClassStu=($CountOfSecClassStu/$TotalStudents)*100;
                        $PercOfThirdClassStu=($CountOfThirdClassStu/$TotalStudents)*100;
    
                        array_push($ArrSubHead,array("Third Division","Second Division","First Division"));
                        array_push($ArrMainHead," Class "); 
                        array_push($ArrSubHeadVal,array(
                            array($CountOfThirdClassStu,$PercOfThirdClassStu),
                            array($CountOfSecClassStu,$PercOfSecClassStu),
                            array($CountOfFirstClassStu,$PercOfFirstClassStu)
                        ) );
                    }
                    elseif($CoMarkList=='2')
                    {
                        //***************Subject wise grade count******************************

                        //$ArrGradePointMaster=GradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
                        $ArrGradePointMaster=CgpaGradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
                        unset($ArrGradeDesc); 
                        unset($GradeCount); 
                        foreach($ArrGradePointMaster as $key => $Grade) 
                        {
                           
                            $GradePnt= $Grade['GradePoints'];
                            $GradeNm= $Grade['GradeName'];
                            if($GradeNm=="F")
                            {
                                $ArrGradeDesc[]="Count of students Failed in ".$Grade['GradeName'];
                            }
                            else
                            {
                                $ArrGradeDesc[]="Count of students passed in ".$Grade['GradeName'];
                            }
                            //$ArrGradeDesc[]="Count of students passed in ".$Grade['GradeName'];
                
                            if($Mode=='SWR')
                            {
                                $GradeWiseCondi=" and ChildEsId='|$GetEsId|' ";
                            }
                            else
                            {
                                $GradeWiseCondi=''; 
                            }
                            
                            if($Mode=='SWR')
                            {
                                $StuGradeCou=get_val("SELECT count(distinct(RgNo)) as ResDecl FROM `CtStuMarksMaster` where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId'  $SubjectLvlCondi $ClgCtStuMarksMasterCondi  and EntryFlag='E' and GradeName='$GradeNm' and GradePoints='$GradePnt' $GradeWiseCondi  limit 1","ResDecl");
                            }
                            else
                            {
                                $GradeWhereCondi=" and EntryFlag='E' and EfPayStat='E' and ResProStat='1' and  EfGrdPts='$GradeNm' ";//and EfResult='P'
                                $StuGradeCou=get_val("SELECT count(EfId) as ResDecl FROM ExamForms where $WhereCondi $GradeWhereCondi","ResDecl");
                            }

                            $StuGradeCouPerc=($StuGradeCou/$TotalStudents)*100;
                            $GradeCount[]=array($StuGradeCou,$StuGradeCouPerc);
                        }
                    }
                    
                

                if(PARAM_CONFIG_MODE!='MUHS')
                { 
                    $countProElg=get_val("SELECT count(FormNo) as ProElg FROM `icrregnforms` where BatchNo='$sel_session' and Branch='$sel_branch' and EmId='$EmId' $ClgCtStuMarksMasterCondi  and CfCoId='$sel_course'  and CfFcId='$sel_faculty' and CfApprovStat='H' and CfIsProv='Y' ","ProElg");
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
                    }?>
                </table>
                <br><br>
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
                <?
            }
        }
    }
    ?>
    
</body>
<html>
<?

$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();

?>