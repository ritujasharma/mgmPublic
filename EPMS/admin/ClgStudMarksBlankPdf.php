<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,51,25,15,10);
$mpdf->SetDisplayMode('fullpage');
//$mpdf->setFooter("||Print Date: $TimeStamp");
$Mode="";
if(isset($btn_print_blnk))
{
	$Mode="BLANK";
}
elseif(isset($btn_print))
{
	$Mode="NORMAL";
}
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$ShId=GetShId($sel_session,$ExmId,$EmId);

if (PARAM_CONFIG_MODE=='BATU') { $SeatNoTitle = 'Unique no.'; }else{ $SeatNoTitle = 'Seat no.'; }
if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}
if ($CentId!="")  // for muhs
{
   $CgId=$CentId;
   $RoleId=get_val("select RoleId from CtAssignRole where TeId='$TId' and Centre_type='PR' and AcptStat='Y' and Batch='1' and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and EmId='$EmId' and EsId='$sel_subject' limit 1","RoleId");
}
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
$CollegeSql="select CfPinCod,DsName,CfAdd1,CfAdd2,CgName,TnCode,TnName from Colleges where CgId='$CgId'";
$ResCollege=fexecute($CollegeSql);
$CollData=farray_fetch($ResCollege);
extract($CollData);
$SubjectName="";
if($sel_subject!="")
{
    $EsName=get_val("select EsName from ExamSub where EsId='$sel_subject' limit 1","EsName");
    $SubjectName=$EsName;
    if($SelPart!="")
    {
        $EsThPr=get_val("select EsThPr from ExamSub where EsId='$SelPart' limit 1","EsThPr");
        $EsName=get_val("select CdDesc from codes where CdType='part' and CdCode='$EsThPr' limit 1","CdDesc");
        $SubjectName=$SubjectName." | ".$EsName;
        if($SelHead!="")
        {
            $EsThPr=get_val("select EsThPr from ExamSub where EsId='$SelHead' limit 1","EsThPr");
            $EsName=get_val("select CdDesc from codes where CdType='EHIH' and CdCode='$EsThPr' limit 1","CdDesc");
            $SubjectName=$SubjectName." | ".$EsName;
            if($SelPaper!="")
            {
                $EsName=get_val("select EsName from ExamSub where EsId='$SelPaper' limit 1","EsName");
                $SubjectName=$SubjectName." | ".$EsName;
                if($SelSection!="")
                {
                    $EsName=get_val("select EsName from ExamSub where EsId='$SelSection' limit 1","EsName");
                    $SubjectName=$SubjectName." | ".$EsName;
                    if($SelSubSection!="")
                    {
                        $EsName=get_val("select EsName from ExamSub where EsId='$SelSubSection' limit 1","EsName");
                        $SubjectName=$SubjectName." | ".$EsName;
                    }
                }
            }
        }
    }
}
if(NAAC_CAPTION=='True')
{
    $NaacDesc= NaacCaption($sel_session); 
}

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center" ><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h5>'.$NaacDesc.'</h5> '.UNIVERSITY_ADDRESS.'<br></td>
</tr>
</tbody>
</table>
<table border="1" width="100%" style="border-collapse: collapse;">
<tr>
    <td colspan="4" align="center" style="font-size:10px;"><h4>Blank Mark List For </h4> '.$CoName.' '.$ExmName.' '.$BrName.' '.$SnName.'
        <p><b>Town Code</b> : '.$TnName.' ( '.$TnCode.' )</p>
    	<p><b>College</b> : '.$CgName.' </p>
    	<p><b>Address </b> : '.$CfAdd1.' '.$CfAdd2.' </p>
    	<p><b>Taluka </b> : '.$TnName.' <b>District</b> : '.$DsName.' , <b>Pin</b> : '.$CfPinCod.' </p>
    </td>
</tr>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
        <td width="53.33%" style="font-size:14px; border:0px !important; text-align:right;">Signature Of HOD&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Signature Of DEAN</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:10px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
<?
    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);
    $SqlExamSub="select EsPassMarks, EsMaxMarks from ExamSub where EsId='$EndOfSeq' limit 1";
    $ResExamSub=fexecute($SqlExamSub);
    $DataExamSub=farray_fetch($ResExamSub);
    extract($DataExamSub);

    if($_SESSION['CgId']==""){
        $CgId=$sel_college;
    }
    if ($CentId!="")  // for muhs
    {
        $CgId=$CentId;
    }
    $ChildEsId=GetChildEsId($EndOfSeq);

    //Batch Wise Marks Entry For External Practical...
    $BatchCondition="";
    $CenterCondition="and a.CgId='$CgId'";    //College Wise Students... (If Other Than External Practical)
    $PEsThPr=get_val("select EsThPr from ExamSub where EsId='$SelPart' limit 1","EsThPr");
    $HEsThPr=get_val("select EsThPr from ExamSub where EsId='$SelHead' limit 1","EsThPr");
    if($PEsThPr=="EX" and ($HEsThPr=="PR" or $HEsThPr=="OR") and MARK_ENTRY_BATCH_MODE=="True")
    {
        if ($TId!='' and $RoleId=='R10') 
        {
            $SqlBatchMaster="SELECT Batch FROM `CtScheduleBatch` WHERE SnNo='$sel_session' and FcId='$sel_faculty' and CoId='$sel_course' and EmId='$EmId'  and EsId='$sel_subject' and CentreId='$CgId' and TId='$TId' and ExmId='$ExmId' and EntryStat='1' and Date='$CurrentDate' "; 
           // for assigned batch for that teacher
            $ResBatchMaster=fexecute($SqlBatchMaster);unset($ArrBatch);
            while($DataBatchMaster=farray_fetch($ResBatchMaster))
            {
                extract($DataBatchMaster);
                $ArrBatch[]=$Batch;
            }
            $Batch_name='';
        }
        else
        {
            $SqlBatchMaster="select Batch_name from BatchMaster where From_date='$CurrentDate' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Centre_id='$CgId'";
            $ResBatchMaster=fexecute($SqlBatchMaster);unset($ArrBatch);
            while($DataBatchMaster=farray_fetch($ResBatchMaster))
            {
                extract($DataBatchMaster);
                $ArrBatch[]=$Batch_name;
            }
            if (empty($ArrBatch)) // 07/10/24 added below code for cross center student practical marks entry yogeeraj borge
            {
                $get_cgid_sql="select CenterId from CtAssign_student_pr where SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CgId='$CgId'";
                $res_get_cg_id = fexecute($get_cgid_sql);unset($array_of_get_cent_id);
                while($data_get_cg_id=farray_fetch($res_get_cg_id))
                {
                    $array_of_get_cent_id[]=$data_get_cg_id['CenterId']; 
                }
                $SqlBatchMaster="select Batch_name from BatchMaster where From_date='$CurrentDate' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Centre_id in ( '" . implode($array_of_get_cent_id, "', '") . "' ) and EntryStat='1'";
                $ResBatchMaster=fexecute($SqlBatchMaster);unset($ArrBatch);
                while($DataBatchMaster=farray_fetch($ResBatchMaster))
                {
                    extract($DataBatchMaster);
                    $ArrBatch[]=$Batch_name;
                }
                $cent_condition = "and CentreId in ( '" . implode($array_of_get_cent_id, "', '") . "' )";
            }
            else{
                $cent_condition = "and CentreId='$CgId'";
            }
        }
        if (!empty($ArrBatch)) 
        {
            $SqlCtAssignBatch="select Studid from CtAssignBatch where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' $cent_condition and Batch in ( '" . implode($ArrBatch, "', '") . "' )";
            $ResCtAssignBatch=fexecute($SqlCtAssignBatch);
        }
        unset($ArrBatchRgNo);
        while($DataCtAssignBatch=farray_fetch($ResCtAssignBatch))
        {
            extract($DataCtAssignBatch);
            $ArrBatchRgNo[]=$Studid;
        }
        
        $BatchCondition=" and a.RgNo in ( '" . implode($ArrBatchRgNo, "', '") . "' ) and b.EfCgId = '$CgId'";
        $CenterCondition="";
    }


    $CheckPartType=get_val("select EsThPr from ExamSub where EsId='$SelPart' limit 1","EsThPr");
    if($CheckPartType=='IN')
    {
		$CurrentPg="ClgStudMarksSave.php";
		if(in_array($CurrentPg,$CondPhpArrr))
		{
			$ExmSrNo=GetExmSrNo($ExmId);
			$Key=array_search($CurrentPg,$CondPhpArrr);
			$CondId=$CondIdsArrr[$Key];
			$WrkFlwId=CheckCondWrkFLwId($ExmSrNo,$EmId,$CondId);
		}
		
		if(SESSION_CALENDAR=="True")
		{
			DataEntryStat($ExmId, $EmId, "6", $CurrentDate, $ExtraParam, "0", "Internal Marks Entry Date Is Closed...!");
		}
		
		$condition="  where a.ElgStat=1 and a.WrkFlwId='$WrkFlwId' and a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.AfId!=0 and a.Extra1 like '%|$sel_subject|%' $CenterCondition $BatchCondition";
        $sql="select a.AfId, a.RgNo from CtStuWrkFlwElgMaster as a $condition  order by a.RgNo";
       
    }
    elseif($CheckPartType!='IN' and $CheckPartType!="")
    {
		if(SESSION_CALENDAR=="True")
		{
			DataEntryStat($ExmId, $EmId, "7", $CurrentDate, $ExtraParam, "0", "External Marks Entry Date Is Closed...!");
		}
        if ($CentId!="") // for muhs
        {
            $ClbCentId=get_val("select ClbCentId from PracticalTimeTable where CgId='$CgId' and EntryStat='1' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and EmId='$EmId' and SubId='$sel_subject' limit 1","ClbCentId");
            $ClubCenter=array_filter(explode("|", $ClbCentId));
            array_unshift($ClubCenter,$CgId);
            $CenterCondition="and a.CgId in ( '" . implode($ClubCenter, "', '") . "' )";
        }
		$WrkFlwId='5';
        $condition="  where a.ElgStat=1 and a.WrkFlwId='$WrkFlwId' and a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.Extra1 like '%|$sel_subject|%' and b.SnNo='$sel_session' and b.ExmId='$ExmId' and b.EfEmId='$EmId' $CenterCondition $BatchCondition";
        $sql="select a.AfId, a.RgNo, b.EfRollNo from CtStuWrkFlwElgMaster as a inner join ExamForms as b on a.RgNo=b.EfRgId $condition order by a.RgNo";
       
    }
    
    //if marks entry to done after the hallticket approval i.e. in traditioanl syllabus internal marks entry is also done after ahllticket approval
    if($WrkFlwId=='')
    {
       $condition="  where a.ElgStat=1 and a.WrkFlwId='5' and a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId=b.EfEmId and a.EmId='$EmId' and a.Extra1 like '%|$sel_subject|%' $CenterCondition $BatchCondition";
       $sql="select a.AfId, a.RgNo, b.EfRollNo from CtStuWrkFlwElgMaster as a inner join ExamForms as b on a.RgNo=b.EfRgId and a.ExmId=b.ExmId $condition order by a.RgNo ASC";
    }
   
    $res2=fexecute($sql);
   
    while($data2=farray_fetch($res2))
    {
        extract($data2);
        $GetStuCnt=get_val("select count(*) as StuCnt from ". TABLE_ICRREGN ." where RgNo='$RgNo' limit 1","StuCnt");
        $ArrCunt[]=$GetStuCnt;
    }
    $StudentCnt= sizeof($ArrCunt);
   
?>
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td><b>Academic Year: </b><?echo $SnName;?></td>
    <td><b>Name Of Examination: </b><?echo $ExmName;?></td>
    <td><b>Course: </b><?echo $CoName;?></td>
    <td><b>Branch: </b><? echo $BrName;?></td>
</tr>

<tr>
    <td colspan="" ><b>Exam : </b><? echo $EmName;?></td>
    <td colspan="" ><b>Subject Name : </b><? echo $SubjectName ." (Max Marks : ". $EsMaxMarks ." Min Marks :" . $EsPassMarks ." )";?></td>
    <td colspan="2" ><b>Count of Student : </b><?echo $StudentCnt;?></td>
</tr>
</tbody>
</table>
<table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
    <?
        if($Batch_name!="")
        {
    ?>
        <tr>
           <th style="text-align:center; color:red;" colspan="5">
                <strong>Batch Date : </strong><?$BatchDate=strtotime($CurrentDate); echo date("d-m-Y", $BatchDate);?>  |  <strong>Batch Name : </strong><?echo $Batch_name;?>
            </th>
        </tr>
    <?
        }
    ?>
        <tr>
            <th width="10%" style="text-align:center">No.</th>
            <th width="10%" style="text-align:center"><?php echo $SeatNoTitle; ?></th>
            <th width="10%" style="text-align:left">PR No.</th>
            <th width="40%" style="text-align:left">Student Name</th>
            <th width="15%" style="text-align:center">Marks</th>
            <th width="15%" style="text-align:center">Total</th>
        </tr>
    </thead>
    <tbody>
        <?php
		
            if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
            {
                $NameColumns="FullName";
            }
			elseif(PARAM_CONFIG_MODE=='MGM')
			{
				$NameColumns="Name";
			}
			else
			{
				$NameColumns="concat(Name,' ',Father,' ',CfLastName)";
			}
				
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data);
                $EfId=get_val("select EfId from ExamForms where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfRgId='$RgNo' and AfId='$AfId' limit 1","EfId");
                $EfRollNo=get_val("select EfRollNo from ExamForms where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfRgId='$RgNo' and AfId='$AfId' order by EfRollNo ASC limit 1","EfRollNo");
				
                $Queryicrregnforms="select $NameColumns as FullName,CfIsProv from icrregnforms where RgNo='$RgNo' and CfCoId='$sel_course' limit 1";
				$ResQueryicrregnforms=fexecute($Queryicrregnforms);
				$DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
				$StudentName=$DataQueryicrregnforms['FullName'];
				$CfIsProv=$DataQueryicrregnforms['CfIsProv'];
				$PROV_PRN_IDENTIFIER='';
				
				if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
				{
					$PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
                }
                $Marks=get_val("select ObtMarks from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and ChildEsId='$ChildEsId' and AfId='$AfId' order by MarksId desc limit 1","ObtMarks");
				
				if($CheckPartType=='IN')
				{
					if($Marks=="")
					{
						$MarksPrev=get_val("select PassFailStat from CtStuMarksMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='$sel_subject' and ChildEsId='$ChildEsId' and AfId='$AfId' order by MarksId desc limit 1","PassFailStat");
						if($MarksPrev=="1")
						{
							$Marks=get_val("select ObtMarks from CtStuMarksMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='$sel_subject' and ChildEsId='$ChildEsId' and AfId='$AfId' order by MarksId desc limit 1","ObtMarks");
						}
					}
				}
				
                //Batch Wise Marks Entry For External Practical... (Disable Marks Once Entered)
                if($PEsThPr=="EX" and ($HEsThPr=="PR" or $HEsThPr=="OR") and MARK_ENTRY_BATCH_MODE=="True")
                {
                    $Readonly="";
                    if($Marks!="")
                    {
                        $Readonly="readonly";
                    }
                }
				if($Marks=="-11.11")
				{
					$Marks="AB";
				}
        ?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td style="text-align:center"><?echo $EfRollNo;?></td>
                    <td><?echo $PROV_PRN_IDENTIFIER.$RgNo;?></td>
                    <td><?echo $StudentName;?></td>
                    <td style="text-align:center"><??></td>
		            <td style="text-align:center"></td>
                </tr>
        <?
            }
        ?>
    </tbody>
</table>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>