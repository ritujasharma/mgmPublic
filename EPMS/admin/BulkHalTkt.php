<?ob_start();
$ElgId=base64_decode($_REQUEST['A']);
if(!empty($ElgId))
{
    require_once("../shared/shared_files.php");    
}
$WrkFlwElgStud=GetWrkFlwElgStud($ElgId, "1");
foreach($WrkFlwElgStud as $Index => $Value)
{
    $m_sel_session=$sel_session= $SnNo=$Value['SnNo'];
    $ExmId=$Value['ExmId'];
    $EmId=$Value['EmId'];
    $sel_college=$CgId=$Value['CgId'];
    $RgNo=$Value['RgNo'];
    $Extra1=$Value['Extra1'];
    $sel_workflow_type=5;
}
$SnNo=$sel_session;
$SnName=GetSnName($sel_session);
$SqlCtDefExam="select ExmFullName,ExmSrNo,ExmShName from CtDefExam where ExmId='$ExmId' and ExmStat='1' limit 1";
$ResSqlCtDefExam=fexecute($SqlCtDefExam);
$DataResSqlCtDefExam=farray_fetch($ResSqlCtDefExam);
extract($DataResSqlCtDefExam);
$ExmName=$ExmFullName;

$SqlHallticketHeads="SELECT * FROM `HallticketHeads` where HtHeadEntryStat='1'";
$ResHallticketHeads=fexecute($SqlHallticketHeads);
unset($ArrShoeTypVal); unset($ArrShowTyp); UNSET($ArrShoeTypSeq);
$ArrShoeTypSeq[]='';
$ArrFirstTdAlign[]='';
while($DataHallticketHeads=farray_fetch($ResHallticketHeads))
{
    extract($DataHallticketHeads);
    $ArrShoeTypVal[]=$HtHeadCode;
    $ArrShowTyp[]=$HtHeadName;
    $ArrShowTypLabel[]=$HtHeadLabel;
    
    if($HtHeadSeq=='1')
    {
        $ArrShoeTypSeq[]=$HtHeadCode;
        $ArrFirstTdAlign[]=$HtHeadAlign;
    }
}

$HallticketId=get_val("select HallticketId from AssignHallticket where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EntryStat='1' limit 1","HallticketId");
if(empty($HallticketId))
{
    ?><script>
        alert("Please Add / Assign Hallticket Configurtion...!");
        window.close();
    </script><?
}
 $SqlHallticketMaster="select * from HallticketMaster where HallticketId='$HallticketId' and HallticketStat='1' limit 1";
$ResHallticketMaster=fexecute($SqlHallticketMaster);
$GetHallticketMaster=farray_fetch($ResHallticketMaster);
extract($GetHallticketMaster);

$HallticketShowTyp=array_filter(explode('|',$HallticketShowTyp));
$HallticketShowTypLabel=array_filter(explode('|',$HallticketShowTypLabel));
$HallticketHeadSeq=(explode('|',$HallticketHeadSeq));
$PdfOrientation=get_val("select CdCode from codes where CdId='$HallticketOrient' and CdType='ORIEN' limit 1","CdCode");

array_push($HallticketShowTyp,'-99','-999');
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252',$PdfOrientation,'','',5,5,5,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true;
if($_SESSION['CgId']!="")
{
    $CgId=$_SESSION['CgId'];
}
else
{
	$CgId=$sel_college;
}
if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3">
				<h1>'.UNIVERSITY_NAME_HALLTICKET.'</h1><h5>'.$NaacDesc.'</h5>
			</td>
        </tr>
        <tr>
            <td align="center" colspan="4"><h2>Admission Card</h2></td>
        </tr>
    </tbody>
</table>
';
//$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
		<td width="33.33%" align="left" style="font-size:12px !important; border:0px;"></td>
		<td width="33.33%" align="right" style="font-size:12px !important; border:0px;">Print Date:'.$CurrentTime.'</td>
    </tr>
</table>
';
if(in_array('SPRINTDT',$HallticketShowTyp))
{
	$mpdf->SetHTMLFooter($footer);
}

?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body>
<?
$SqlExams="select EmName,CfCoId,CfBrId from Exams where EmId='$EmId' and EntryStat='1' limit 1";
$ResSqlExams=fexecute($SqlExams);
$DataResSqlExams=farray_fetch($ResSqlExams);
extract($DataResSqlExams);

$SqlPhyHandMaster="SELECT PhyHandId,PhyHandName FROM `PhyHandMaster` where PhyHandStat='1'";
$ResSqlPhyHandMaster=fexecute($SqlPhyHandMaster);
while($DataResSqlPhyHandMaster=farray_fetch($ResSqlPhyHandMaster))
{
    extract($DataResSqlPhyHandMaster);
    $ArrPhyHandId[]=$PhyHandId;
    $ArrPhyHandName[]=$PhyHandName;
}

$SqlCourse="SELECT CoMediums,CoName FROM `Courses` where CfCoId='$CfCoId' and EntryStat='1' limit 1";
$ResSqlCourse=fexecute($SqlCourse);
$DataResSqlCourse=farray_fetch($ResSqlCourse);
extract($DataResSqlCourse);
$ArrCoMediums=array_filter(explode('|',$CoMediums));//print_r($ArrCoMediums);
unset($ArrLangName);
foreach($ArrCoMediums as $Mediums)
{
    $ArrLangName[]=get_val("SELECT LangName FROM `LanguageMaster` where LangId='$Mediums' and LangStat='1'","LangName"); 
}
$LangName=implode(',',$ArrLangName);
$BrName=GetMasterName("branch",$CfBrId);
$ShId=GetShId($SnNo,$ExmId,$EmId);

$SqlColleges="select CgName,CfAdd1 from Colleges where CgId='$CgId' limit 1";
$ResSqlColleges=fexecute($SqlColleges);
$DataResSqlColleges=farray_fetch($ResSqlColleges);
extract($DataResSqlColleges);
$CgAddr=$CfAdd1;

$GetPrinciSignFile=get_val("select AuthFileName from AuthFileMaster where ExmSrNo<='$ExmSrNo' and AuthFileType='1' and CgId='$CgId' and AuthFileStat='1' and EntryStat='E' order by AuthFileId desc limit 1","AuthFileName");

$SqlExamSub="select EsName,EsCode,EsOmrCode,EsCredit,EsId from ExamSub where EsEmId='$EmId' and EsType='S'";
    $ResSqlExamSub=fexecute($SqlExamSub);
    unset($ArrSubName);unset($ArrSubId);unset($ArrSubOMRCode);unset($ArrSubCode);unset($ArrSubCredit);
    while($DataResSqlExamSub=farray_fetch($ResSqlExamSub))
    {
        extract($DataResSqlExamSub);
        $ArrSubName[]=$EsName;
        $ArrSubId[]=$EsId;
        $ArrSubOMRCode[]=$EsOmrCode;
        $ArrSubCode[]=$EsCode;
        $ArrSubCredit[]=$EsCredit;
        $SqlHeads="select EsThPr,EsId from ExamSub where EsPSubId='$EsId' and  EsType='H' and EntryStat='1' ";
        $ResHeads=fexecute($SqlHeads);
        while($DataResHeads=farray_fetch($ResHeads))
        {
            $ArrEsThPr[]=$DataResHeads['EsThPr'];
            $GetFirstEsId=$DataResHeads['EsId'];
            $ArrHeadLvlChildEsId[]=GetChildEsId($GetFirstEsId);
            $ArrFailedEsId1[]=$EsId;
        }
    }
    
if(EXM_TIME_TBL_MODE=="SrNo")//for muhs
{
    $query="select * from ". TABLE_TIME_TABLE ." where ExmId='$ExmId' and EmId='$EmId' and Verified='FS' and delete_stat!='delete' order by Sr_No"; 
    $result = fexecute($query);
    $m_count=0;
    unset($ArrEsIdTT);unset($ArrEsOmrCode);unset($ArrEsIdCodeTT);unset($ArrEsIdNameTT);unset($ArrEsHead);unset($ArrEsCredit);unset($ArrExmDate);unset($ArrExmFrmTime);unset($ArrExmToTime);
    while($rows=farray_fetch($result)) 
    {
        extract($rows);
        $ArrEsIdTT[]=$EsId;$IndexEsId='';
        if(in_array($EsId,$ArrSubId))
        {
            $IndexEsId=array_search($EsId,$ArrSubId);
            $ArrEsIdCodeTT[]=$ArrSubCode[$IndexEsId];
            $sub_name=$ArrSubName[$IndexEsId];
            $ArrEsOmrCode[]=$ArrSubOMRCode[$IndexEsId];
            $ArrEsCredit[]=$ArrSubCredit[$IndexEsId]; 
        }
       
        $SqlPaperDetails="select EsThPr,EsName from ". TABLE_EXAMSUB ." where EsId='$Paper' limit 1";
        $ResSqlPaperDetails=fexecute($SqlPaperDetails);
        $DataResSqlPaperDetails=farray_fetch($ResSqlPaperDetails);
        $paper_code=$DataResSqlPaperDetails['EsThPr'];
        $paper_name=$DataResSqlPaperDetails['EsName'];
    
        if ($paper_name=='Not Applicable' or $paper_name=='NA' or $paper_name=='') 
        {
            $paper_name="";
        }
        else
        {
            $paper_name='-'.$paper_name;
        }
        if ($paper_code=='Not Applicable' or $paper_code=='NA' or $paper_code=='') 
        {
            $paper_code="";
        }
        else
        {
            $paper_code='-'.$paper_code;
        }

        $ArrEsIdNameTT[]=$sub_name.$paper_name;

        $GetDate=get_val("select date_of_exam from ". TABLE_DATE_MASTER ." where sr_no='$Date_sr_no' and SnNo='$SnNo' and ExmId='$ExmId'","date_of_exam");
        $ExamDate=date("d-m-Y", strtotime($GetDate));

        $SqlTimeMaster="select Stime,Etime from ". TABLE_TIME_MASTER ." where SrNo='$Time_sr_no' and SnNo='$SnNo' and ExmId='$ExmId'";
        $ResSqlTimeMaster=fexecute($SqlTimeMaster);
        $DataSqlTimeMaster=farray_fetch($ResSqlTimeMaster);
        $Stime=$DataSqlTimeMaster['Stime'];
        $Etime=$DataSqlTimeMaster['Etime'];
        $ArrExmDate[]=$ExamDate;
        $ArrExmFrmTime[]=$Stime;
        $ArrExmToTime[]=$Etime;
    }
    print_r($ArrEsIdNameTT);
}
else
{
    
    //Fetch Exam TimeTable From 'CtExmTimeMaster' Table...
    $SqlCtExmTimeMaster="select * from CtExmTimeMaster where ExmId='$ExmId' and EmId='$EmId' and SnNo='$m_sel_session' order by EsSrNo"; // and EsId in ( '" . implode($Extra1, "', '") . "' )
    $ResCtExmTimeMaster=fexecute($SqlCtExmTimeMaster);
    unset($ArrEsIdTT);unset($ArrChildEsIdTT);unset($ArrEsHead); unset($ArrExmToTime);unset($ArrEsOmrCode);unset($ArrEsCredit);unset($ArrEsIdNameTT);
    while($DataCtExmTimeMaster=farray_fetch($ResCtExmTimeMaster))
    {
        unset($ArrChildEsId);
        extract($DataCtExmTimeMaster);
        $ArrChildEsId=explode("|",$ChildEsId);
        $ArrChildEsId=array_filter($ArrChildEsId);
        $EndEsId=end($ArrChildEsId);
        $ArrEsIdTT[]=$EsId;
        $IndexForSubId='';
        if(in_array($EsId,$ArrSubId))
        {
            $IndexForSubId=array_search($EsId,$ArrSubId);
            $ArrEsIdCodeTT[]=$ArrSubCode[$IndexForSubId];
            $ArrEsOmrCode[]=$ArrSubOMRCode[$IndexForSubId];
            $ArrEsCredit[]=$ArrSubCredit[$IndexForSubId];
            $ArrEsIdNameTT[]=$ArrSubName[$IndexForSubId];
        }
        $ArrChildEsIdTT[]=$EndEsId;
       // $ChildEsIdNameTT=get_val("select EsCode from ExamSub where EsId='$EndEsId' limit 1","EsCode");die();
        $ChildEsIdNameTT=get_val("select EsName from ExamSub where EsId='$EndEsId' and EsType!='S' limit 1","EsName");
        if($ChildEsIdNameTT=="- Not Applicable" or $ChildEsIdNameTT=="Not Applicable")
        {
            $ChildEsIdNameTT="";
        }
        $ArrChildEsIdNameTT[]=$ChildEsIdNameTT;
        $ArrExmDate[]=$ExmDate;
        $ArrExmFrmTime[]=$ExmFrmTime;
        $ArrExmToTime[]=$ExmToTime;
    }

}

$Sqlcodes="select CdDesc,CdCode from codes where CdType='SX'";
$ResSqlcodes=fexecute($Sqlcodes); unset($ArrCdDesc); unset($ArrCdCode);
while($GetResSqlcodes=farray_fetch($ResSqlcodes))
{   
    $ArrCdDesc[]=$GetResSqlcodes['CdDesc'];
    $ArrCdCode[]=$GetResSqlcodes['CdCode'];
}
$ArrCenterCgName=array();
$ArrCenterCgId=array();
unset($ArrSeatNo);
unset($ArrCandidateName);
unset($ArrRgNo);
unset($ArrGender);
unset($ArrAprEsId);
unset($ArrSizeOfRowSpan);
unset($ArrProfilePath);
unset($ArrSignPath);
unset($ArrOfArrAprEsId);
unset($ArrEfPrevPasEsId);
unset($ArrOfArrEfPrevPasEsId);unset($ArrPhyHand);
unset($ArrPhyHandTyp);
unset($ArrMarathiName); unset($ArrStudCateName);unset($ArrMother);
if(!empty($RgNo))
{
    $RgNoCondi="and c.RgNo='$RgNo'";
}

$SqlStud="select c.RgNo, c.Extra1, c.FormStat, c.CgId, c.EmId, c.ElgId, e.EfRollNo, e.EfPrevPasEsId, e.EfCate, e.EfEmSrNo, e.SnSrNo, e.EfAprEsId, e.EfCent from CtStuWrkFlwElgMaster as c join  ExamForms as e ON c.RgNo=e.EfRgId and c.SnNo=e.SnNo and c.ExmId=e.ExmId where c.SnNo='$m_sel_session' and c.ExmId='$ExmId' and c.WrkFlwId='$sel_workflow_type' and c.ElgStat='1' and c.CgId='$CgId' and c.EmId='$EmId' and e.SnNo='$m_sel_session' and e.ExmId='$ExmId' and e.EfCgId='$CgId' and e.EfEmId='$EmId' and c.ElgStat=1 and  e.EfCent!='0' $RgNoCondi order by  c.CgId, c.EmId, c.RgNo asc ";
$ResStud=fexecute($SqlStud);
while($GetStud=farray_fetch($ResStud))
{
    extract($GetStud);
    $ArrRgNo[]=$RgNo;
    $ArrEfCate[]=$EfCate;
    if($FormStat=='0')
    {
        $SqlUpdFormStat="update CtStuWrkFlwElgMaster set FormStat='1' where ElgId='$ElgId' limit 1";
        $ResUpdFormStat=fexecute($SqlUpdFormStat);
    }
    //Fetch Student Data From 'icrregnforms' Table.
    $SqlIcr="select Name, Father, CfLastName, Sex, uniq_id, ProfImg, SignImg,PhyHand,PhyHandTyp,concat(CfLnameMar,' ',CfFnameMar,' ',CfMnameMar)  as MarathiName,CfIsProv,Mother,FullName from icrregnforms where RgNo='$RgNo' limit 1";
    $ResIcr=fexecute($SqlIcr);
    $DataIcr=farray_fetch($ResIcr);
    extract($DataIcr);
    $PROV_PRN_IDENTIFIER='';
				
    if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
    {
        $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
    }
    if($EfCate=='R'){ $StudCateName="Regular"; }
    elseif($EfCate=='X'){ $StudCateName="Repeater"; }
   
    
    if(PARAM_CONFIG_MODE=='MUHS' OR PARAM_CONFIG_MODE=='SSUHS')
    {
        $CandidateName=$FullName; 
    }
    elseif(PARAM_CONFIG_MODE=='MGM')
    {
        $CandidateName=$Name; 
    }
    else{
        $CandidateName=$CfLastName." ".$Name." ".$Father; 
    }
    $ArrCandidateName[]=$CandidateName;
    $ArrStudCateName[]=$StudCateName;
    $ArrMarathiName[]=$MarathiName;
    $ArrMother[]=$Mother;
    $ArrPhyHand[]=$PhyHand;
    $ArrPhyHandTyp[]=$PhyHandTyp;

    $ArrCdDesc[]=$CdDesc;
    $ArrCdCode[]=$CdCode;
    if(in_array($Sex,$ArrCdCode))
    {
        $Gender=$ArrCdDesc[array_search($Sex,$ArrCdCode)];
    }
    $ArrGender[]=$Gender;
    
    $SeatNo=$EfRollNo;
    $ArrSeatNo[]=$SeatNo;
    $ArrAprEsId=explode("|",$Extra1);
    $ArrEfPrevPasEsId=explode("|",$EfPrevPasEsId);
    $Extra1=$ArrAprEsId=array_filter($ArrAprEsId);
   
    if(!in_array($EfCent,$ArrCenterCgId))
    {
        $CenterCgName=get_val("select CgName from Colleges where CgId='$EfCent' limit 1","CgName");
        $ArrCenterCgId=$EfCent;
        $ArrCenterCgName=$CenterCgName;
    }
    else
    {
        $CenterCgName=$ArrCenterCgName[array_search($EfCent,$ArrCenterCgId)];
    }
   
    $ProfilePath="../uploads/".$uniq_id."/".$ProfImg;
    $SignPath="../uploads/".$uniq_id."/".$SignImg;
    if($ProfImg!='' and PARAM_CONFIG_MODE=='MGM')
    {
        $ProfilePath="../uploads/".$uniq_id."/".$ProfImg;
        $SignPath="../uploads/".$uniq_id."/".$SignImg;
    }
   
    if(!file_exists($ProfilePath))
    {
        $ProfilePath="../uploads/noimage.png";
    }

    
    if(!file_exists($SignPath))
    {
        $SignPath="../uploads/NoImgProf.jpg";
    }

    $ArrProfilePath[]=$ProfilePath;
    $ArrSignPath[]=$SignPath;
    $SizeOfRowSpan=0;
    foreach($ArrEsIdTT as $Key => $EsId)
    {
        if(in_array($EsId,$ArrAprEsId))
        {
            $SizeOfRowSpan++;
        }
    }
    $ArrSizeOfRowSpan[]=$SizeOfRowSpan;
    $ArrOfArrAprEsId[]=$ArrAprEsId;
    $ArrOfArrEfPrevPasEsId[]=$ArrEfPrevPasEsId;
}
if(PARAM_CONFIG_MODE=='MGM')
{
    $CoeImgPath="";
    $CoeName="";
}
else{
    $CoeImgPath="../images/coe.jpg";
    $CoeName="Dr U. D. Shivhare";
}
if(PARAM_CONFIG_MODE=='MU')
{
    include("BulkHalTktConfig_HBSU.php");
}
elseif(PARAM_CONFIG_MODE=='HBSU' or PARAM_CONFIG_MODE=='MGM')
{
    include("BulkHalTktConfig_HBSU.php");
}
elseif(PARAM_CONFIG_MODE=='KKSU' or PARAM_CONFIG_MODE=="KKSU-ODL")
{
    include("BulkHalTktConfig_KKSU.php");
}
elseif(PARAM_CONFIG_MODE=='MUHS')
{
    include("BulkHalTktConfig_MUHS.php");
}
else
{
    include("BulkHalTktConfig_HBSU.php");
}