<?
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,5,10,10,10);
$mpdf->SetDisplayMode('fullpage');

if($_SESSION['CgId']!="")
{
    $CgId=$_SESSION['CgId'];
    $sel_college=$CgId;
}
else
{
	$CgId=$sel_college;
}
if(SEATNO_CAPTION=='SEATNO_CAPTION' or SEATNO_CAPTION=='')
{
    define('SEATNO_CAPTION','Seat No');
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
				<h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2>
               <br>
                <h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2><h5>'.$NaacDesc.'</h5>
				<h2>Registration Form</h2>
			</td>
        </tr>
       
    </tbody>
</table>
';
//$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
		<td width="33.33%" align="left" style="font-size:12px !important; border:0px;"></td>
        <td width="33.33%"  style="font-size:10px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
		<td width="33.33%" align="right" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
    </tr>
</table>
';
//$mpdf->SetHTMLFooter($footer);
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
$EmName=GetEmName($EmId);
$CfCoId=GetCfCoId($EmId);
$CoName=GetMasterName("Courses",$CfCoId);
$CfBrId=GetCfBrId($EmId);
$BrName=GetMasterName("branch",$CfBrId);
$ShId=GetShId($SnNo,$ExmId,$EmId);
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");

$SqlSubMaster="select EsName, EsId, EsPassMarks, EsMaxMarks from ExamSub where EsEmId='$EmId' and EsType='S' and EntryStat='1' order by EsPrint asc";
$ResSubMaster=fexecute($SqlSubMaster);
while($GetSubMaster=farray_fetch($ResSubMaster))
{
    extract($GetSubMaster);
    $ArrOfEsId[]=$EsId;
    $ArrOfEsName[]=$EsName;
    $ArrOfEsPassMarks[]=$EsPassMarks;
    $ArrOfEsMaxMarks[]=$EsMaxMarks;
}

$SqlStud="select RgNo, Extra1, FormStat, CgId, EmId, ElgId, StudCate from CtStuWrkFlwElgMaster where SnNo='$m_sel_session' and ExmId='$ExmId' and WrkFlwId='$sel_workflow_type' and ElgStat='1' and CgId='$sel_college' and EmId='$EmId' order by CgId, EmId";
$ResStud=fexecute($SqlStud);
$ExmFromNo=100000;
while($GetStud=farray_fetch($ResStud))
{
    extract($GetStud);
    //Fetch Student Data From 'icrregnforms' Table...
    $SqlIcr="select FullName,Name,Father,CfLastName, Sex, uniq_id, ProfImg, SignImg, Mother,Addr1,Addr2,Addr3,Mobile,EMail,LandLine,PhyHand,BirthDate,Caste,Nation,CfFnameMar,CfMnameMar,CfLnameMar,CgId,Place,CfIsProv,CgCode from icrregnforms where RgNo='$RgNo' limit 1";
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
       $CandidateName=$CfLastName." ".$Name." ".$Father;  
    }
    $Gender=get_val("select CdDesc from codes where CdType='SX' and CdCode='$Sex' limit 1","CdDesc");
    if($StudCate=='R'){ $StudCateName="Regular"; }
    elseif($StudCate=='X'){ $StudCateName="Repeater"; }
    $Caste=get_val("select CatCode from CtCatMaster where CatId='$Caste' limit 1","CatCode");
    $CountryName=get_val("select CountryName from CtCountryMaster where CountryId='$Nation' and CountryStat='1' and EntryStat='E' limit 1","CountryName");
    $PhyHandName=get_val("select PhyHandName from PhyHandMaster where PhyHandId='$PhyHand' and PhyHandStat='1' limit 1","PhyHandName");
    $StuCgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
    $Extra1=array_filter(array_unique(explode("|",$Extra1)));
   
    $SqlTabStuProfSign="select StuSignFile,StuProfFile from TabStuProfSign where StuUniqId='$uniq_id' limit 1";
    $ResTabStuProfSign=fexecute($SqlTabStuProfSign);
    $DataSqlTabStuProfSign=farray_fetch($ResTabStuProfSign);
    extract($DataSqlTabStuProfSign);

    $ProfilePath="../uploads/".$uniq_id."/".$StuProfFile;
    $SignPath="../uploads/".$uniq_id."/".$StuSignFile;
    if(!file_exists($ProfilePath))
    {
        $ProfilePath="../uploads/noimage.png";
    }
   
    $sqlExamForms="select EfRollNo,EfPrevPasEsId,EfId from ExamForms where SnNo='$m_sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfRgId='$RgNo' limit 1";
    $RessqlExamForms=fexecute($sqlExamForms);
    $DataRessqlExamForms=farray_fetch($RessqlExamForms);
    extract($DataRessqlExamForms);
    $ArrEfPrevPasEsId=explode("|",$EfPrevPasEsId);

    ?>
    <table width="100%"></table> <br><br>
    <table border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td align="center" colspan=""><img src="<?echo UNIVERSITY_LOGO;?>" height="10%" width="18%" /></td>
                <td align="center" colspan="7"><h3><? echo UNIVERSITY_NAME_HALLTICKET;?></h3>
                <FONT><? echo UNIVERSITY_ADDRESS;?></FONT><BR>
                <h4>Examination Form</h4><b><?echo $StuCgName;
                if(PARAM_CONFIG_MODE!='BATU')  { echo " ( ". $CgCode. " )";}?></b><br>
                    <?echo $CoName."<br> ".$ExmName." ".$EmName." ".$SnName;?>
                </td>
                <td colspan="">
                    <img style="vertical-align:top;" src="<? echo $ProfilePath;?>" width="55px" height="55px" />
                </td>
            </tr>
        </tbody>
    </table>
        <table border="1" width="100%" style="border-collapse: collapse;">
            <tbody>
                
                 <tr>
                    <td colspan="2" style="padding-top:10px;padding-bottom:10px;"><b>PRN</b></td>
                    <td colspan="2" style="padding-top:10px;padding-bottom:10px;" ><b>Eligibility Status</b></td>
                    <td  style="padding-top:10px;padding-bottom:10px;" align="center" colspan="2"><b>Examination form No : <? //echo $ElgId; ?></b></td>
                    <td  style="padding-top:10px;padding-bottom:10px;" align="center" colspan="2"><b> <? echo SEATNO_CAPTION;?></b></td>
                    <td rowspan="2" style="padding-top:10px;padding-bottom:10px;vertical-align:top;" >
                        <img width="55px" height="55px" src="<? echo $SignPath;?>"  />
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-top:10px;padding-bottom:10px;"><?echo $PROV_PRN_IDENTIFIER.$RgNo;?></td>
                    <td colspan="2"  style="padding-top:10px;padding-bottom:10px;" >Eligible</td>
                    <td style="padding-top:10px;padding-bottom:10px;" align="center" colspan="2" > <?  echo $ExmFromNo + $ElgId; ?></td>
                    <td style="padding-top:10px;padding-bottom:10px;" align="center" colspan="2" ><?echo $EfRollNo;?></td>
                </tr><?
                if(PARAM_CONFIG_MODE=='BATU')
                {?>
                    <tr>
                        <td colspan="9"  style="padding-top:10px;padding-bottom:10px;" ><b>Nationality :</b> <? echo $CountryName; ?> </td>
                    </tr><?
                }
                else {?>
                    <tr>
                        <td colspan="8" width="40%" style="padding-top:10px;padding-bottom:10px;" ><b>Instruction Medium :</b> English </td>
                        <td colspan=""  style="padding-top:10px;padding-bottom:10px;" ><b>Nationality :</b> <? echo $CountryName; ?> </td>
                    </tr><?
                }
                ?>
                <tr>
                    <td colspan="5"  style="padding-top:10px;padding-bottom:10px;"><b>Candidate's Name : <?echo $CandidateName;?></b>
                    </td>
                    <td style="padding-top:10px;padding-bottom:10px;" colspan="3"><b>Mother's Name :</b> <? echo $Mother; ?> </td>
                    <td style="padding-top:10px;padding-bottom:10px;" ><b>Gender :</b> <? echo $Gender; ?> </td>
                </tr><?
                if(PARAM_CONFIG_MODE!='BATU')
                {?>
                    <tr>
                        <td colspan="9"><b>Name In Vernacular Language :</b><span style="font-family: mangal;"> <? echo $CfLnameMar." ".$CfFnameMar." ".$CfMnameMar;?></span> </td>
                    </tr><?
                }?>
                <tr>
                    <td colspan="9"><b>Address :</b> <?echo $Addr1; ?> </td>
                </tr>
                <tr>
                    <td colspan="3"><b>City :</b> <?echo $Place; ?> </td>
                    <td colspan="2"><b>Telephone No :</b> <? echo $LandLine;?> </td>
                    <td colspan="2"><b>Mobile No :</b> <? echo $Mobile;?></td>
                    <td colspan="2" ><b>Email :</b> <? echo $EMail;?> </td>
                </tr>
                
                <tr>
                    <td colspan="4" ><b>DOB :</b> <?if ($BirthDate!='0000-00-00') { echo date("d/m/Y", strtotime($BirthDate)); }?> </td>
                    <td colspan="" ><b>Category :</b> <? echo $Caste;?></td>
                    <td colspan="4" ><b>Physically Handicap :</b> <?
                    if ($PhyHandName=='') { echo "No"; }else{ echo $PhyHandName;}?> </td>
                </tr>
                <tr>
                    <td colspan="4" ><b><?echo $BrName;?></b></td>
                    <td colspan="2" >Exam Appearance Type : <?echo $StudCateName;?></td>
                    <td colspan="3">
                        <?if(PARAM_CONFIG_MODE=='BATU')
                        {
                            
                        }
                        else 
                        {
                            echo  "Division : NA , Roll Number : NA";
                        }?>
                    </td>
                   
                </tr>
                <!-- <tr>
                    <td colspan="9" style="padding-top:10px;padding-bottom:10px;" ><span style="text-align: left;">Paper: Please select Paper details which you want to appear (UA - University Assessment, CA - College Assessment) </span><span style="text-align: right;">Inward Status : Not Inward</span></td>
                </tr> -->
                <?if(PARAM_CONFIG_MODE=='BATU')
                {
                    $LabelForSubjectCode='Subject Code';
                    $LabelForSubjectName='Subject Name';
                }
                else {
                    $LabelForSubjectCode='Paper Code';
                    $LabelForSubjectName='Paper Name';
                }?>
                <tr>
                    <td  width="10%" align="center"><b>Sr. No.</b></td>
                    <td  colspan="4" ><b> <? echo $LabelForSubjectCode;?> </b></td>
                    <td  colspan="3"><b> <? echo $LabelForSubjectName;?></b></td>
                    <td  align="left"><b>AM-AT</b></td>
                </tr>
            <?
                $SrNo=0;
                foreach($ArrOfEsId as $Key => $EsIds)
                {
                    if(in_array($EsIds,$Extra1))
                    { ?>
                        <tr>
                            <td  width="10%" align="center"><? echo ++$SrNo; ?></td>
                            <td  colspan="4"><?echo $EsCode=get_val("select EsCode from ExamSub where EsId='$EsIds' limit 1","EsCode");?></td>
                            <td  colspan="3"><?echo $ArrOfEsName[$Key];?></td>
                            <td nowrap  align="left">Th-UA[];Th-CA[]</td>
                        </tr><?
                    }
                }
            ?>
            </tbody>
        </table><?
        if(PARAM_CONFIG_MODE!='BATU')
        { 
            $AuthorityLabel='Principal / HOD / Chairperson';?>
            <table border="1" width="100%" style="border-collapse: collapse;">
                <tbody>
                    <tr>
                        <td width="15%"><b>Fees Head</b></td> <?
                        for($i=1;$i<=8;$i++) { echo "<td>".$i."</td>";  }?>
                    </tr>
                    <tr>
                        <td width="15%"><b>Exam Form Fee</b></td>  <?
                        for($i=1;$i<=8;$i++) {  echo "<td>".$i."</td>"; } ?>
                    </tr>
                    <tr>
                        <td width="15%"><b>Sub Total</b></td><?
                        for($i=1;$i<=8;$i++){  echo "<td>".$i."</td>"; } ?>
                    </tr>
                </tbody>
            </table> 
            <table border="1" width="100%" style="border-collapse: collapse;">
                <tbody>
                    <tr>
                        <td><b>Payment Details </b></td> <td>Amount Received </td> <td colspan="2">College Receipt No. and Date </td>
                    </tr>
                    <tr>
                        <td>DD No.</td> <td>MICR No. </td> <td>DD Date : </td> <td >Bank : </td>
                    </tr>
                </tbody>
            </table> <?
        }
        else
        {
            $AuthorityLabel='College / University';
            $SqlExam="select * from PaymentResponse where RgNo='$RgNo' and EfId='$EfId' and PaymentStat='1' and module='EF' limit 1";
            $ResultExam=fexecute($SqlExam);
            $DataExam=farray_fetch($ResultExam);
            extract($DataExam);
            if($PaymentType!='3')
            {?>
                <table border="1" width="100%" style="border-collapse: collapse;">
                <tbody>
                    <tr>
                        <td >Payment Order ID : <? echo $PaymentOrdId;?></b></td>
                        <td >Payment Mode : <? echo $PaymentMode;?></b></td>
                        <td >Transcation ID : <? echo $PaymentTxnId;?></b></td>
                    </tr>
                    <tr>
                        <td >Transaction Amount : <? echo $PaymentAmnt;?></b></td>
                        <td >Transaction No. : <? echo $PaymentTxnNo;?></b></td>
                        <td >Transaction Date : <? echo $PaymentTime;?></b></td>
                    </tr>
                    <tr>
                        <td colspan="3">Transaction Status : <? echo $PaymentMsg;?></b></td>
                    </tr>
                </tbody>
                </table><?
            }
        }?>
        <table border="1" width="100%" style="border-collapse: collapse;">
            <tbody>
                <tr>
                    <td colspan="5" style="vertical-align: top;" ><b>To, The Controller Of Examination, </b><br>I request permission to present myself for the ensuing examination. I have remitted the prescribed fee for the same. I hereby declare that all statement made in this application are true,complete and correct to the best of my knowledge and belief. I have gone through the syllabus and the list of books prescribed for the examination for which I am appearing. I shall not request for any special concession such as change in time or day fixed for university Examination etc. on religious or any other ground. I understand that in the event of any information being found false or incorrect, my candidature is liable to be cancelled or rejected.</td>
                    <td colspan="5" style="vertical-align: top;" >Place :  <br><br>Date : <br><br><br>Student's Signature</td>
                   
                </tr>
                <tr>
                    <td colspan="10" style="vertical-align: top;" ><b>Declaration by <? echo $AuthorityLabel;?> </b><br></b> This form is carefully scrutinized by the College staff and by me. The information printed in the form is correct to the best of my knowledge. I also undertake the responsibility of fulfillment/rectification of the information. He/she is regular student of this College and has completed the required attendance and practical course/term work (if any) according to university rules.</td>
                </tr>
                <tr>
                    <td colspan="4">Place : </td>
                    <td align="center" style="vertical-align: bottom; padding-top:15%;" rowspan="2" >College Staff Signature </td>
                   
                    <td align="center" rowspan="2" colspan="5" style="vertical-align: bottom; padding-top:15%;" >Seal and Signature Of  Principal / HOD / Director</td>
                </tr>
                <tr>
                    <td colspan="4">Date : </td>
                </tr>
            </tbody>
        </table>
        <pagebreak><?
}

$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>