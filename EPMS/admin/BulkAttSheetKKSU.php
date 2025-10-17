<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4','','',8,8,1,15,5,5);
ob_start();
require_once("../shared/config.php");
require_once("../shared/shared_files.php");
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");

if($_SESSION['CgId']!="")
{
    $CgId=$_SESSION['CgId'];
    $sel_college=$CgId;
}
else
{
    $CgId=$sel_college;
}

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
    <style type="text/css">
        
        #StudEduDetailsTbl thead th {
            font-size:10px;
            padding:3px !important;
            padding-left:05px !important;
        }
        #StudEduDetailsTbl tbody td {
            font-size:10px;
            padding:2px !important;
            padding-left:05px !important;
        }
        table  th {
            text-align:left;
            padding-left:1%;
            font-size:10px;
            padding-top:5px;
            padding-bottom:5px;
        }
        table  td {
            text-align:left;
            padding-left:1%;
            font-size:10px;
            padding-top:5px;
            padding-bottom:5px;
        }
        
    </style>
</head>
<body>
<?
$SnNo=$sel_session;
$SnName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
$ExmSrNo=GetExmSrNo($ExmId);
$EmName=GetEmName($EmId);
$CfCoId=GetCfCoId($EmId);
$CoName=GetMasterName("Courses",$CfCoId);
$CfBrId=GetCfBrId($EmId);
$BrName=GetMasterName("branch",$CfBrId);
$ShId=GetShId($SnNo,$ExmId,$EmId);
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
$CgCode=get_val("select CgCode from Colleges where CgId='$CgId' limit 1","CgCode");
$GetPrinciSignFile=get_val("select AuthFileName from AuthFileMaster where ExmSrNo<='$ExmSrNo' and AuthFileType='1' and CgId='$CgId' and AuthFileStat='1' and EntryStat='E' order by AuthFileId desc limit 1","AuthFileName");

//Fetch Exam TimeTable From 'CtExmTimeMaster' Table...
$SqlCtExmTimeMaster="select * from CtExmTimeMaster where ExmId='$ExmId' and EmId='$EmId'"; // and EsId in ( '" . implode($Extra1, "', '") . "' )
$ResCtExmTimeMaster=fexecute($SqlCtExmTimeMaster);
unset($ArrEsIdTT);
unset($ArrChildEsIdTT);
unset($ArrExmDate);
unset($ArrExmFrmTime);
unset($ArrExmToTime);
while($DataCtExmTimeMaster=farray_fetch($ResCtExmTimeMaster))
{
    unset($ArrChildEsId);
    extract($DataCtExmTimeMaster);
    $ArrChildEsId=explode("|",$ChildEsId);
    $ArrChildEsId=array_filter($ArrChildEsId);
    $EndEsId=end($ArrChildEsId);
    $ArrEsIdTT[]=$EsId;
    $ArrEsIdNameTT[]=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
    $ArrChildEsIdTT[]=$EndEsId;
    $ChildEsIdNameTT="- ".get_val("select EsName from ExamSub where EsId='$EndEsId' limit 1","EsName");
    if($ChildEsIdNameTT=="- Not Applicable")
    {
        $ChildEsIdNameTT="";
    }
    $ArrChildEsIdNameTT[]=$ChildEsIdNameTT;
    $ArrExmDate[]=$ExmDate;
    $ArrExmFrmTime[]=$ExmFrmTime;
    $ArrExmToTime[]=$ExmToTime;
}
$CoMediums=get_val("SELECT CoMediums FROM `Courses` where CfCoId='$sel_course' and EntryStat='1'","CoMediums");
$LangName=get_val("SELECT LangName FROM `LanguageMaster` where LangId='$CoMediums' and LangStat='1'","LangName");
$SqlStud="select RgNo, Extra1, FormStat, CgId, EmId, ElgId,StudCate from CtStuWrkFlwElgMaster where SnNo='$m_sel_session' and ExmId='$ExmId' and WrkFlwId='$sel_workflow_type' and ElgStat='1' and CgId='$sel_college' and EmId='$EmId' order by CgId, EmId ";
$ResStud=fexecute($SqlStud);
while($GetStud=farray_fetch($ResStud))
{
    extract($GetStud);
    //Fetch Student Data From 'icrregnforms' Table...
    $SqlIcr="select FullName,Name,Father,CfLastName, Sex, uniq_id, ProfImg, SignImg,Mother,Addr1,Addr2,Addr3,Mobile,EMail,LandLine,PhyHand,BirthDate,Caste,Nation,CfFnameMar,CfMnameMar,CfLnameMar,Place,CfIsProv from icrregnforms where RgNo='$RgNo' limit 1";
    $ResIcr=fexecute($SqlIcr);
    $DataIcr=farray_fetch($ResIcr);
    extract($DataIcr);
    $PROV_PRN_IDENTIFIER='';
            
    if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
    {
        $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
    }
    if ($FullName!='') 
    {
        $CandidateName=$FullName;
    }
    else
    {
       $CandidateName=$Name.$Father.$CfLastName; 
    }
    $Gender=get_val("select CdDesc from codes where CdType='SX' and CdCode='$Sex' limit 1","CdDesc");
    $Category=get_val("select CatCode from CtCatMaster where CatId='$Caste' limit 1","CatCode");
    if($StudCate=='R'){ $StudCateName="Regular"; }
    elseif($StudCate=='X'){ $StudCateName="Repeater"; }
    $PhyHandName=get_val("select PhyHandName from PhyHandMaster where PhyHandId='$PhyHand' and PhyHandStat='1' limit 1","PhyHandName");
    $SqlExamForms="select a.EfAprEsId, a.EfCent, a.EfRollNo from ExamForms as a inner join CtStuWrkFlwElgMaster as b where b.ElgStat=1 and a.EfShId='$ShId' and a.ExmId=b.ExmId and a.EfEmId=b.EmId and a.EfRgId='$RgNo' and a.EfRgId=b.RgNo and b.WrkFlwId='5' and a.ExmId='$ExmId' limit 1";
    $ResExamForms=fexecute($SqlExamForms);
    $DataExamForms=farray_fetch($ResExamForms);
    extract($DataExamForms);
    $SeatNo=$EfRollNo;
    $ArrAprEsId=explode("|",$Extra1);
    $Extra1=$ArrAprEsId=array_filter($ArrAprEsId);
    $CenterCgName=get_val("select CgName from Colleges where CgId='$EfCent' limit 1","CgName");
    $CenterCgCode=get_val("select CgCode from Colleges where CgId='$EfCent' limit 1","CgCode");
    $ProfilePath="../uploads/".$uniq_id."/".$ProfImg;
    $SignPath="../uploads/".$uniq_id."/".$SignImg;
    if(!file_exists($ProfilePath))
    {
    $ProfilePath="../uploads/NoImgProf.jpg";
    }

    if(!file_exists($SignPath))
    {
    $SignPath="../uploads/NoImgProf.jpg";
    }

    $SizeOfRowSpan=0;
    foreach($ArrEsIdTT as $Key => $EsId)
    {
        if(in_array($EsId,$ArrAprEsId))
        {
            $SizeOfRowSpan++;
        }
    }
    if(NAAC_CAPTION=='True')
    {
    $NaacDesc= NaacCaption($sel_session); 
    }
    ?>
    <table width="100%">
        
        </table>
        <br><br>
        <table border="1" width="100%" style="border-collapse: collapse;">
            <tbody>
                <tr>
                    <td align="center" colspan="3"><img src="<?echo UNIVERSITY_LOGO;?>" height="08%" width="08%" /></td>
                    <td align="center" colspan="5"><h2><? echo UNIVERSITY_NAME_HALLTICKET;?></h2><h5><? echo $NaacDesc;?></h5>
                    <!-- <font>Mauda Road, Ramtek, District: Nagpur - 441 106 Maharashtra, India</font> -->
                    <? echo UNIVERSITY_ADDRESS; ?>
                    <h4>Attendance Sheeet</h4><br>
                        <?echo $CoName." ".$ExmName." ".$EmName." ".$SnName;?>
                    <h4>College:  <?echo $CgCode." ".$CgName;?></h4>
                    </td>
                    <td>
                        <img style="vertical-align:top;" src="<? echo $ProfilePath;?>" width="60px" height="55px" />
                    </td>
                </tr>
                <tr>
                    <td colspan="3" style="padding-top:10px;padding-bottom:10px;">PRN: <b><?echo $PROV_PRN_IDENTIFIER.$RgNo;?></b></td>
                    <td colspan="2" style="padding-top:10px;padding-bottom:10px;" align="center">Seat Number/Roll No : <b><?echo $SeatNo;?></b></td>
                    <td colspan="2" style="padding-top:10px;padding-bottom:10px;">Center Name : <b><?echo $CenterCgName;?></b></td>
                    <td style="padding-top:10px;padding-bottom:10px;" >Gender : <b><?echo $Gender;?></b></td>
                    <td rowspan="4" style="padding-top:10px;padding-bottom:10px;vertical-align:top;" >
                        <img src="<? echo $SignPath;?>"  style="width:50px; height:35px" /></td>
                </tr>

                <tr>
                    <td colspan="5" style="padding-top:10px;padding-bottom:10px;">Student Name : <b><?echo $CandidateName;?> (<?echo $Mother;?>)</b></td>
                    <td colspan="3" style="padding-top:10px;padding-bottom:10px;" >Phy. Challenged: <b>
                        <? if ($PhyHandName=='') { echo "No"; }else{ echo $PhyHandName;}?></b></td>
                </tr>
                <tr>
                    <td colspan="5" style="padding-top:10px;padding-bottom:10px;" >Category : <b><?echo $Category;?></b></td>
                     <td colspan="1" style="padding-top:10px;padding-bottom:10px;" >Medium : <b><? echo $LangName; ?></b></td>
                     <td colspan="2" style="padding-top:10px;padding-bottom:10px;">Appearance Type : <b><?echo $StudCateName;?></b></td>
                </tr>
                <tr>
                    <td colspan="8" style="padding-top:10px;padding-bottom:10px;" >Exam Center : <?echo $CenterCgCode." ".$CenterCgName; ?> </td>
                </tr>
                <tr>
                    <td align="center">(1)</td>
                    <td align="center" colspan="3">(2)</td>
                    <td align="center">(3)</td>
                    <td align="center">(4)</td>
                    <td align="center">(5)</td>
                    <td align="center">(6)</td>
                    <td align="center">(7)</td>
                </tr>
                <tr>
                    <td style="padding-top:10px;padding-bottom:10px;" align="center" width="4%"><b>SN</b></td>
                    <td style="padding-top:10px;padding-bottom:10px;" colspan="3"><b>Paper Name</b></td>
                    <td style="padding-top:10px;padding-bottom:10px;" width="15%"><b>Sr.No of Main Answer Book</b></td>
                    <td style="padding-top:10px;padding-bottom:10px;"  width="15%"><b>Sr.No of Additional Answer Book</b></td>
                    <td style="padding-top:10px;padding-bottom:10px;" align="center"><b>Date & Time</b></td>
                    <td style="padding-top:10px;padding-bottom:10px;" align="center"><b>Sign. of the Examinee</b></td>
                    <td style="padding-top:10px;padding-bottom:10px;" align="center" width="15%"><b>Sign. of the Invigilator</b></td>
                    
                </tr>
            <?
                $SrNo=0;
                foreach($ArrEsIdTT as $Key => $EsId)
                {
                    if(in_array($EsId,$ArrAprEsId))
                    {
                    ?>
                        <tr>
                            <td style="padding-top:10px;padding-bottom:10px;" align="center"><? echo ++$SrNo; ?></td>
                            <td style="padding-top:10px;padding-bottom:10px;" colspan="3"><?
                            echo $ArrEsIdNameTT[$Key]." - Theory ".$ArrChildEsIdNameTT[$Key]." ";?></td>
                            <td style="padding-top:10px;padding-bottom:10px;"></td>
                            <td style="padding-top:10px;padding-bottom:10px;"></td>
                            <td nowrap style="padding-top:10px;padding-bottom:10px;" align="center"><?echo date("d-m-Y", strtotime($ArrExmDate[$Key]));?><br><?echo $ArrExmFrmTime[$Key]." To ".$ArrExmToTime[$Key];?></td>
                            <td nowrap style="padding-top:10px;padding-bottom:10px;" align="center"></td>
                            <td style="padding-top:10px;padding-bottom:10px;" align="center"></td>
                        </tr>
                    <?
                    }
                }
            ?>
            </tbody>
        </table>
        <div style="font-size:12px;">
            <h4 style="text-align: left; color:red;"><u>Important Instructions</u></h4>
            <ol style="font-size: 9px;">
                <li>The invigilators should write Absent and not AA if the examinee remains absent and Sign. The invigilator shall verify the information furnished in columns 2 to 6 below and then sign in volumn No.7.</li>
                <li>The Office-in-Charge shall return all the attendance sheet to the University Office immediately after the concerned examination is over and obtain the acknowledgement.</li>
           
            </ol>
        </div>
        <pagebreak>
        <?
}

$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>