<?
ob_start();
require_once("../shared/shared_files.php");

$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
define("COPYRIGHT", "Powered by Talisma, a wholly owned subsidiary of Campus Management.", true);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,40,10,10,10);
$mpdf->SetDisplayMode('fullpage');
//$mpdf->setFooter("||Print Date: $TimeStamp");
$SnName=get_val("select concat(SnName,' ',SnYear) as SnName from Sessions where SnNo='$sel_session' limit 1","SnName");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$colg_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1", "CgName");
$LevelName=get_val("select LevelName from CtCourseLevel where LevelId='$CfLevelId' limit 1", "LevelName");


$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>'.$CourseCaption.'List</h4></td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
<tr>
	<td  align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
	<td  align="center" style="font-size:11px !important; border:0px !important;">'.COPYRIGHT.'</td>
	<td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>
</tr>
</table>';
$mpdf->SetHTMLFooter($footer);

?>
<html>
<head>
<style type="text/css">
table thead tr {
	
}
table thead th {
	font-size:12px;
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
       	<?if($sel_faculty!='' and $CfLevelId==''){
       		?><td  style="padding-top:10px;padding-bottom:10px;"><b><?php echo $FacTitle; ?> :</b><?echo $faculty_name;?></td><?
       	}
       	elseif($sel_faculty!='' and  $CfLevelId!='')
       		{
       			?><td  style="padding-top:10px;padding-bottom:10px;"><b><?php echo $FacTitle; ?> :</b><?echo $faculty_name;?></td>
       			<td  style="padding-top:10px;padding-bottom:10px;"><b><?php echo $CourseCaption; ?> Level :</b><?echo $LevelName;?></td><?
       		}
       		else
       			{
       				
       			}?>
        </tr>
    </tbody>
</table>
	 <table width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="1" >
		<thead>
			<tr>
			<th>Sr. No.</th>
		    <th><?php echo $FacTitle; ?> Code </th> 
			<th style="text-align:left"><?php echo $FacTitle; ?> Name</th>
			<th><?php echo $CourseCaption; ?> Code</th>
			<th style="text-align:left"><?php echo $CourseCaption; ?> Name</th>
			<!-- <th>Course Short Name</th> -->
			<!--<th>Pattern</th>-->
			<th>No. of Years / Semesters</th>
			<th>Max Years</th>
			<th>Max Sessions</th>
			<th>Carry Forward Marks</th>
			<th>For Exam Department</th>
			<th>For Academic Department</th>
			<!-- <th>Is Active</th> -->
		</tr>
		</thead>
		<tbody>
			<?
				if ($sel_faculty!="" and $CfLevelId=="") 
				{
					$condtion=" where CfFcId='$sel_faculty'";
				}elseif ($sel_faculty!="" and $CfLevelId!="") 
				{
					$condtion=" where CfFcId='$sel_faculty' and CfLevelId='$CfLevelId'";
				}else
				{
					$condtion="";
				}
				echo $setSql = "SELECT * FROM `Courses` $condtion";
				$setRec = fexecute($setSql);   
                $count=0;
                while ($rec = farray_fetch($setRec)) 
				{ 
					extract($rec); 
				    $FacName=get_val("select FcDesc from Faculty where CfFacId='$CfFcId' limit 1","FcDesc"); 
					
					if ($CoPattern=='Y'){$CoPattern="Yearly";}elseif ($CoPattern=='S') {$CoPattern="Semester";}

					if ($CfCaryFrwrd=='1') {$CfCaryFrwrd="Yes";}elseif ($CfCaryFrwrd=='0') {$CfCaryFrwrd="No";}

					if ($IsExamDept=='1') {$IsExamDept="Yes";}elseif ($IsExamDept=='0') {$IsExamDept="No";}

					if ($IsAcadDept=='1') {$IsAcadDept="Yes";}elseif ($IsAcadDept=='0') {$IsAcadDept="No";}

					if ($CoStat=='1') {$CoStat="Yes";}elseif ($CoStat=='0') {$CoStat="No";}

			?>
					<tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <td style="text-align:center"><?echo $CoFcCode;?></td>
                        <td style="text-align:left"><?echo $FacName;?></td>
                        <td style="text-align:center"><?echo $CoCode;?></td>
                        <td style="text-align:left"><?echo $CoName;?></td>
                        <!--  <td style="text-align:center"><? //echo $CfCoShName;?></td> -->
                        <!--<td style="text-align:center"><? //echo $CoPattern;?></td>-->
                        <td style="text-align:center"><?echo $CoYears." ".$CoPattern;?></td>
                        <td style="text-align:center"><?echo $CoMaxYr;?></td>
                        <td style="text-align:center"><?echo $CoMaxSn;?></td>
                        <td style="text-align:center"><?echo $CfCaryFrwrd;?></td>
                        <td style="text-align:center"><?echo $IsExamDept;?></td>
                        <td style="text-align:center"><?echo $IsAcadDept;?></td>
                        <!-- <td style="text-align:center"><?echo $CoStat;?></td> -->
                       
                    </tr>
            <?  }
            		if($count==0)
	                {
	            ?>
	                    <tr>
	                        <td style="text-align:center;color:red" colspan="14">No Records Found...!</td>
	                    </tr>
	            <?
	                }
             ?>
		</tbody>
	</table>
</body>

</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>