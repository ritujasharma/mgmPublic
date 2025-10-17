<?php
session_start();
require_once("../shared/shared_files.php");
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/table_config.php");
require_once("form_post.php");
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");
require_once('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',10,10,50,15,10,10);
$mpdf->SetDisplayMode('real');
ob_start();

$faculty=base64_decode($_REQUEST['d']);
$FcDesc=get_val("select FcDesc from " . TABLE_FACULTY . " where CfFacId='$faculty' limit 1","FcDesc");
$course=base64_decode($_REQUEST['c']);
$CoName=get_val("select CoName from " . TABLE_COURSES . " where CfCoId='$course' limit 1","CoName");
$sel_branch=base64_decode($_REQUEST['b']);
$branch_name=get_val("select branch_name from " . TABLE_BRANCH . " where CfBrId='$sel_branch' limit 1","branch_name");
$EmId=base64_decode($_REQUEST['a']);
$EmName=get_val("select EmName from " . TABLE_EXAMS . " where EmId='$EmId' limit 1","EmName");
function space($val)
{
	for($i=0;$i<$val;$i++)
	{
		echo "&nbsp;";
	}
}

$header = '

<table border="1" style="border-collapse: collapse;" width="100%">
	<tr>
		<td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
		<td align="center" colspan="3">
			<h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2>
		</td>
	</tr>
</table>
<table border="1" style="border-collapse: collapse; margin-top:10px;" width="100%">
<tbody>
    <tr>
        <td><b>Faculty: </b>'.$FcDesc.'</td>
        <td><b>Course: </b>'.$CoName.'</td>
	</tr>
	<tr>
        <td><b>Branch: </b>'.$branch_name.'</td>
        <td><b>Exam: </b>'.$EmName.'</td>
	</tr>
</tbody>
</table>';

$footer = '
<table style="" width="100%" border="0" style="border:0px;">
<tbody>
    <tr>
        <td style="border:0px;" align="left"><b>Page {PAGENO} of {nb}</b></td>
        <td style="border:0px;" align="right"><b>Print Date & Time: </b>'.$date.'</td>
	</tr>
</tbody>
</table>';
$mpdf->SetHTMLHeader($header);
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
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
<table border="1" width="100%" style="border-collapse: collapse;">
	<tbody>
		<tr>
			<td><b>No.</b></td>
			<td><b>Specialization</b></td>
			<td align="left"><b>Subject Code - Name</b></td>
			<td><b>Subject Details</b></td>
		</tr>
<?
$roman_array_name=array("I","II","III","IV","V","VI","VII","VIII","IX","X");
$roman_array_code=array("1","2","3","4","5","6","7","8","9","10");
$sql="select * from ExamSub where  EsType='S' and EsThPr='S' and EsEmId='$EmId' and EsStrId='$sel_branch' and EntryStat='1' ORDER BY EsPrint asc";
$res=fexecute($sql);
$i=0;
while($data=farray_fetch($res))
{
	$EsName=$data['EsName'];
	$EsCode=$data['EsCode'];
	$EsMaxMarks=$data['EsMaxMarks'];
	$EsPassMarks=$data['EsPassMarks'];
	$EsOpCode=$data['EsOpCode'];
	$ArrOfEsOpCode=array_filter(explode("|",$EsOpCode));
	
	unset($ArrOfOpCode);
	unset($ArrOfOpGrpCode);
	unset($ArrOfOpGrpName);
	unset($ArrOfOpSpFlag);
	unset($ArrOpSpecial);
	$SqlExamMaster="select OpCode, OpGrpCode, OpGrpName, OpSpFlag from EsOptions where OpEmId='$EmId'";
	$ResExamMaster=fexecute($SqlExamMaster);
	while($GetExamMaster=farray_fetch($ResExamMaster))
	{
		extract($GetExamMaster);
		$ArrOfOpCode[]=$OpCode;
		$ArrOfOpGrpCode[]=$OpGrpCode;
		$ArrOfOpGrpName[]=$OpGrpName;
		$ArrOfOpSpFlag[]=$OpSpFlag;

		if($OpSpFlag=='NA' and $OpSpFlag=='')
		{
			$ArrOpSpecial[]="Not Applicable";
		}
		elseif($OpSpFlag!='NA' and $OpSpFlag!='')
		{
			$ArrOpSpecial[]=get_val("select SpecName from SpecializationMaster where EntryStat='1' and SpecBrId='$sel_branch' and SpecId='$OpSpFlag' limit 1","SpecName"); 
		}
	}
?>
<tr>
	<td align="center" style="vertical-align:middle;"><? echo ++$i;?></td>
	<td nowrap style="text-align:left;vertical-align:middle;"><? foreach($ArrOfEsOpCode as $SingleOpCode)
	{
		if(in_array($SingleOpCode,$ArrOfOpCode))
		{
			$NameOfSpec=$ArrOpSpecial[array_search($SingleOpCode,$ArrOfOpCode)];
			//$NameOfGrp=" Group : ".$ArrOfOpGrpName[array_search($SingleOpCode,$ArrOfOpCode)];
			echo $NameOfSpec."<br>";
		}
	} ?></td>
	<td style="vertical-align:middle;" align="left"><?echo $EsCode." - ".$EsName; space(1);?><span style="margin-left:15px; color:red;"><?echo $EsPassMarks." / ".$EsMaxMarks; space(5);?></span></td>
	<td style="padding-top:0px;">
<?	
	$EsId=$data['EsId'];
	$sql1="select * from ExamSub where EsType='E' and EsParent='$EsId' and EntryStat='1' ORDER BY EsId";
	$res1=fexecute($sql1);
	$pcnt=0;
	while($data1=farray_fetch($res1))
	{
		$Pbordertop="";
		if($pcnt>0){echo "<hr>";} $pcnt++;
		$EEsThPr=$data1['EsThPr']; 
		$EEsThPr=get_val("select CdDesc from ". TABLE_CODES ." where CdType='part' and CdCode='$EEsThPr' limit 1","CdDesc");
		$EEsId=$data1['EsId'];
		$EEsMaxMarks=$data1['EsMaxMarks'];
		$EEsPassMarks=$data1['EsPassMarks'];
		?><br><span class="block" style="<?echo $Pbordertop;?>"><span class="block" style="width:12%;margin:0px; padding:3px 0px 3px 10px;"><?echo $EEsThPr;?><?space(3);?><span style="float:right; color:red;"><?echo $EEsPassMarks." / ".$EEsMaxMarks;?></span></span></span><?
		
		$sql2="select * from ExamSub where EsType='H' and EsParent='$EEsId' and EntryStat='1' ORDER BY EsId";
		$res2=fexecute($sql2);
		$ecnt=0;
		while($data2=farray_fetch($res2))
		{
			$Hbordertop="";
			if($hcnt>0){} $hcnt++;
			$HEsThPr=$data2['EsThPr'];
			$HEsThPr=get_val("select CdDesc from ". TABLE_CODES ." where CdType='EHIH' and CdCode='$HEsThPr' limit 1","CdDesc");
			$HEsId=$data2['EsId'];
			$HEsMaxMarks=$data2['EsMaxMarks'];
			$HEsPassMarks=$data2['EsPassMarks'];
			?><br><?space(42);?><span class="block" style="<?echo $Hbordertop;?> margin:0px 0px 0px 170px;"><span class="block" style="width:18%; padding:3px 0px 3px 0px;"><? echo $HEsThPr;?><?space(10);?><span style="text-align:right !important; color:red;"><?echo $HEsPassMarks." / ".$HEsMaxMarks;?></span></span></span><?
		
			$sql3="select * from ExamSub where EsType='P' and EsParent='$HEsId' and EntryStat='1' ORDER BY EsThPr, EsId";
			$res3=fexecute($sql3);
			$hcnt=0;
			while($data3=farray_fetch($res3))
			{
				$Ebordertop="";
				if($ecnt>0){echo "";} $ecnt++;
				$PEsThPr=$data3['EsThPr'];
				$spc=14;
				if($PEsThPr=="NA")
				{
					$spc=5;
				}
				$PEsThPr=str_replace("P","Paper - ",$PEsThPr);
				$PEsThPr=str_replace("NA","Not Applicable",$PEsThPr);
				$PEsId=$data3['EsId'];
				$PEsMaxMarks=$data3['EsMaxMarks'];
				$PEsPassMarks=$data3['EsPassMarks'];
				?><br><?space(97);?><span class="block" style="<?echo $Ebordertop;?> padding:0px 0px 0px 380px;"><span class="block" style="width:21%; padding:3px 0px 3px 0px;"><? echo $PEsThPr;?><?space($spc);?><span style="text-align:right; color:red;"><?echo $PEsPassMarks." / ".$PEsMaxMarks;?></span></span></span><?
			
				$sql4="select * from ExamSub where EsType='Sx' and EsParent='$PEsId' and EntryStat='1' ORDER BY EsThPr, EsId";
				$res4=fexecute($sql4);
				$scnt=0;
				while($data4=farray_fetch($res4))
				{
					$Sbordertop="";
					if($scnt>0){} $scnt++;
					$SEsThPr=$data4['EsThPr']; 
					$SxEsName=$data4['EsName'];
					if($SEsThPr=="NA")
					{
						$SEsThPr=str_replace("NA","Not Applicable",$SEsThPr);
					}
					else
					{
						$SEsThPr="Section - ".$SEsThPr." (". $SxEsName .")";
					}
					$SEsId=$data4['EsId'];
					$SEsMaxMarks=$data4['EsMaxMarks'];
					$SEsPassMarks=$data4['EsPassMarks'];
					$SbEsName=$data4['EsName'];
					?><br><?space(155);?><span class="block" style="<?echo $Sbordertop;?> margin:0px 0px 0px 570px;"><span class="block" style="width:27%; padding:3px 0px 3px 0px;"><? echo $SEsThPr;?><?space(7);?><span style="float:right; color:red;"><?echo $SEsPassMarks." / ".$SEsMaxMarks;?></span></span></span><?
						
					$sql5="select * from ExamSub where EsType='Sbx' and EsParent='$SEsId' and EntryStat='1' ORDER BY EsThPr, EsId";
					$res5=fexecute($sql5);
					$sbcnt=0;
					while($data5=farray_fetch($res5))
					{
						$Sbbordertop="";
						$SbEsName=$data5['EsName'];
						if($sbcnt>0){} $sbcnt++;
					$SbEsThPr=$data5['EsThPr'];
					if($SbEsThPr=="NA")
					{
						$SbEsThPr=str_replace("NA","Not Applicable",$SbEsThPr);
					}else
					{
						$position=array_search($SbEsThPr,$roman_array_code);
						$SbEsThPr="Sub Section - ".$roman_array_name[$position]." (". $SbEsName .")";
					}
					$spc=7-$sbcnt;
					$SbEsId=$data5['EsId'];
					$SbEsMaxMarks=$data5['EsMaxMarks'];
					$SbEsPassMarks=$data5['EsPassMarks'];
					
					?><br><?space(205);?><span class="block" style="<?echo $Sbbordertop;?> margin:0px 0px 0px 735px;"><span class="block" style="width:52%; padding:3px 0px 3px 0px;"><? echo $SbEsThPr;?><?space($spc);?><span style="float:right; color:red;"><?echo $SbEsPassMarks." / ".$SbEsMaxMarks;?></span></span></span><?
					}
				}
			}
		}
	}
	?>
	
	</td>
	</tr>
	
	<?
}
?>
	</tbody>
</table>
</body>
</html>
<?php 
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?> 