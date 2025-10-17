<?php
$JqueryInclude='1';
// ini_set('memory_limit', '512M');
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,25,55,25,15,10);
$mpdf->SetDisplayMode('fullpage');
$mpdf->debug = true;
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
if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}
if ($CentId!="")  // for muhs
{
   $CgId=$CentId;
   $RoleId=get_val("select RoleId from CtAssignRole where TeId='$TId' and Centre_type='PR' and AcptStat='Y' and Batch='1' and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and EmId='$EmId' and EsId='$sel_subject' limit 1","RoleId");
}
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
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
if($SelPart!="")
{
    $EsThPr=get_val("select EsThPr from ExamSub where EsId='$SelPart' limit 1","EsThPr");
    $EsNameThead=get_val("select CdDesc from codes where CdType='part' and CdCode='$EsThPr' limit 1","CdDesc");
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>'.$EsNameThead.' Assessment Sheet</h4></td>
</tr>
</tbody>
</table>
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td><b>Academic Year: </b>'.$SnName.'</td>
    <td><b>Name Of Examination: </b>'.$ExmName.'</td>
</tr>
<tr>
    <td><b>Course: </b>'.$CoName.'</td>
    <td><b>Branch: </b>'.$BrName.'</td>
</tr>
<tr>
    <td><b>Exam : </b>'.$EmName.'</td>
    <td><b>Subject Name : </b>'.$SubjectName.'</td>
</tr>
<tr>
    <td colspan="2"><b>College Name : </b>'.$CgName.'</td>
</tr>
</tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$HodSignCaption="Signature Of HOD";
$DeanSignCaption="Signature Of DEAN";
$HideStudentSignColumn="False";
if(PARAM_CONFIG_MODE=='KKSU-ODL')
{
	$HodSignCaption="Signature of Coordinator";
	$DeanSignCaption="Signature of  Director of ODL";
	$HideStudentSignColumn="True";
}

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:11px !important; border:0px;">Print Date : '.$TimeStamp.'</td>
        <td width="13.33%"  style="font-size:11px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
        <td width="53.33%" style="font-size:11px; border:0px !important; text-align:right;">'.$HodSignCaption.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$DeanSignCaption.'</td>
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
            $ResBatchMaster=fexecute($SqlBatchMaster);
            while($DataBatchMaster=farray_fetch($ResBatchMaster))
            {
                extract($DataBatchMaster);
                $ArrBatch[]=$Batch_name;
            }
        }
        if (!empty($ArrBatch)) 
        {
            $SqlCtAssignBatch="select Studid from CtAssignBatch where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CentreId='$CgId' and Batch in ( '" . implode($ArrBatch, "', '") . "' )";
            $ResCtAssignBatch=fexecute($SqlCtAssignBatch);
        }
        unset($ArrBatchRgNo);
        while($DataCtAssignBatch=farray_fetch($ResCtAssignBatch))
        {
            extract($DataCtAssignBatch);
            $ArrBatchRgNo[]=$Studid;
        }
        
        $BatchCondition=" and a.RgNo in ( '" . implode($ArrBatchRgNo, "', '") . "' )";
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
		$sql="select a.AfId, a.RgNo from CtStuWrkFlwElgMaster as a $condition order by a.RgNo";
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
		
		if($WrkFlwId=='')
		{
			$WrkFlwId='5';
		}
		
        $condition="  where a.ElgStat=1 and  a.WrkFlwId='$WrkFlwId' and a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.Extra1 like '%|$sel_subject|%' and b.SnNo='$sel_session' and b.ExmId='$ExmId' and b.EfEmId='$EmId' $CenterCondition $BatchCondition";
       $sql="select a.AfId, a.RgNo, b.EfRollNo from CtStuWrkFlwElgMaster as a inner join ExamForms as b on a.RgNo=b.EfRgId $condition order by a.RgNo";
    }
    
    //if marks entry to done after the hallticket approval i.e. in traditioanl syllabus internal marks entry is also done after hallticket approval
    if($WrkFlwId=='')
    {
        $condition="  where a.ElgStat=1 and a.WrkFlwId='5' and a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.Extra1 like '%|$sel_subject|%' $CenterCondition $BatchCondition";
		$sql="select a.AfId, a.RgNo from CtStuWrkFlwElgMaster as a $condition order by a.RgNo";
    }
	//echo $sql; die();
    if(SHOW_MARKS_MODE=='INTEGER')
    {
        $EsPassMarks=intval($EsPassMarks);
        $EsMaxMarks=intval($EsMaxMarks);
    }
?>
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
            <th width="10%" style="text-align:left">PR No.</th>
            <th width="40%" style="text-align:left">Student Name</th>
	<?
			if($Mode=="BLANK")
			{
	?>
				<th width="15%" style="text-align:center">Theory IA</th>
				<th width="15%" style="text-align:center">Practical IA</th>
	<?
			}
			else
			{
	?>
				<th width="15%" style="text-align:center">Marks</th>
                <th width="15%" style="text-align:center">Out Of Marks</th>
	<?
			}
	?>
			<?php if($HideStudentSignColumn!='True'){?>
            <th width="10%" style="text-align:center">Student Signature</th>
			<?php } ?>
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
                print_r($data);

                $EfId=get_val("select EfId from ExamForms where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfRgId='$RgNo' and AfId='$AfId' limit 1","EfId");
                $EfRollNo=get_val("select EfRollNo from ExamForms where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfRgId='$RgNo' and AfId='$AfId' limit 1","EfRollNo");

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

                $Marks=get_val("select ObtMarks from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and ChildEsId='$ChildEsId' and RgNo='$RgNo'  order by MarksId desc limit 1","ObtMarks");
                // previous sql for marks
                // echo "select ObtMarks from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and ChildEsId='$ChildEsId' and AfId='$AfId' order by MarksId desc limit 1";
                // echo "<br>";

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

                if($Marks=="-12")
                {
                    $Marks="NA";
                }

                if($Marks=="-13")
                {
                    $Marks="UF";
                }

                if(SHOW_MARKS_MODE=='INTEGER' and $Marks!='AB' and $Marks!='NA' and $Marks!='UF')
                {
                    $Marks=intval($Marks);
                }
        ?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td><?echo $PROV_PRN_IDENTIFIER.$RgNo;?></td>
                    <td><?echo $StudentName;?></td>
		<?
				if($Mode=="BLANK")
				{
		?>
					<td style="text-align:center"></td>
					<td style="text-align:center"></td>
		<?
				}
				else
				{
		?>
					<td style="text-align:center"><?echo $Marks;?></td>
                    <td style="text-align:center"><?echo $EsMaxMarks;?></td>
		<?
				}
		?>			
			<?php if($HideStudentSignColumn!='True'){?>
                    <td style="text-align:center"></td>
			<?php } ?>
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