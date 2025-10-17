<?
ob_start();
require_once("../shared/shared_files.php");
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,55,10,10,10);
$mpdf->SetDisplayMode('fullpage');
//$mpdf->setFooter("||Print Date: $TimeStamp");
$co_lvl=$_SESSION['co_lvl'];
$ArrCoLvl=array_filter(explode('|',$co_lvl));

$SnName=GetSnName($sel_session);
$FcDesc=GetMasterName("Faculty",$sel_faculty);
$CgName=GetMasterName("Colleges",$sel_college);
$LevelDesc=GetMasterName("CtCourseLevel",$sel_level);

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="2"><h3>'.UNIVERSITY_NAME.'</h3><br><h4>'.$CgName.'</h4><br><h4>College Wise Course Wise Intake Report</h4></td>
        </tr>
        <tr>
            <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Academic Year</b></td>
            <td width="80%" style="padding-top:10px;padding-bottom:10px;"><b>Name Of Faculty</b></td>
        </tr>
        <tr>
            <td width="20%" style="padding-top:10px;padding-bottom:10px;">'.$SnName.'</td>
            <td width="80%" style="padding-top:10px;padding-bottom:10px;">'.$FcDesc.'</td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$CurrentTime.'</td>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
        <td width="53.33%" style="font-size:14px; border:0px !important; text-align:right;"><b></b></td>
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
        font-size:12px;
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
    <table border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td width="10%" style="padding-top:10px;padding-bottom:10px;" align="center"><b>Sr No.</b></td>
                <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Course Level</b></td>
                <td width="60%" style="padding-top:10px;padding-bottom:10px;"><b>Course / Branch Name</b></td>
                <td width="10%" style="padding-top:10px;padding-bottom:10px;" align="center"><b>Intake</b></td>
            </tr>

        <?
			$count=0;
			$TotIntake=0;
			foreach($ArrCoLvl as $CoLvl)
			{
				$CoLvlName=GetMasterName("CtCourseLevel",$CoLvl);
				$sql="select distinct(CfCoId) from cocolleges where SnNo='$sel_session' and CfCgId='$sel_college' and CfLevelId='$CoLvl'";
				$res=fexecute($sql);
				while($data=farray_fetch($res))
				{
					$CfCoId=$data['CfCoId'];
					$Sql1="select CfBrId, CfIntkLvl, Intake from cocolleges where SnNo='$sel_session' and CfCgId='$sel_college' and CfLevelId='$CoLvl' and CfCoId='$CfCoId' order by id desc limit 1";
					$Res1=fexecute($Sql1);
					$Data1=farray_fetch($Res1);
					extract($Data1);
					
					$CoName=GetMasterName("Courses",$CfCoId);
					$BrName=GetMasterName("branch",$CfBrId);
					$Name=$CoName."( ".$BrName." )";
					if($CfIntkLvl=="1")
					{
						$Name=$CoName;
					}
					$TotIntake=$TotIntake+$Intake;
		?>
					<tr>
						<td style="padding-top:10px;padding-bottom:10px;" align="center"><?echo ++$count;?></td>
						<td style="padding-top:10px;padding-bottom:10px;"><?echo $CoLvlName;?></td>
						<td style="padding-top:10px;padding-bottom:10px;"><?echo $Name;?></td>
						<td style="padding-top:10px;padding-bottom:10px;" align="center"><?echo $Intake;?></td>
					</tr>
		<?
				}
			}
		?>
			<tr>
				<td style="text-align:right" colspan="3"><b>Total : </b></td>
				<td style="text-align:center"><b><?echo $TotIntake; ?></b></td>
			</tr>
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