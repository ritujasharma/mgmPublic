<?php
ob_start();
session_start();
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/table_config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("form_post.php");

$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");
extract($_POST);
require_once('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,45,15,10,10);
$mpdf->SetDisplayMode('fullpage');
$FcDesc=get_val("select FcDesc from " . TABLE_FACULTY . " where CfFacId='$sel_faculty' limit 1","FcDesc"); if($FcDesc==""){$FcDesc="NA";}
$CoName=get_val("select CoName from Courses where CfCoId='$sel_course' limit 1","CoName"); if($CoName==""){$CoName="NA";}
$LevelDesc=get_val("select LevelDesc from CtCourseLevel where LevelId='$sel_level' limit 1","LevelDesc"); if($LevelDesc==""){$LevelDesc="NA";}
$DeptName=get_val("select DeptName from CtDeptMaster where DeptId='$sel_dept' limit 1","DeptName"); if($DeptName==""){$DeptName="NA";}
$header = '
<h2 align="center">MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</h2>
<h4 align="center">List Of Designation </h4>
';

$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:10px!important;
}
.wrap table {
}

table.head tr td {
    background: #eee;
}
.inner_table {
}
.block
{
	display: block;
}
</style>
</head>
<body>
	<div class="container-fluid">
    <table border="1" class="table mytable table-hover " width="100%" style="font-size:12px;border-collapse: collapse;">
        <thead>
            <tr>
				<th style="text-align:center;">Sr. No.</th>
				<th style="text-align:left;">Designation Name</th>
				<th style="text-align:left;">Designation Type</th>
            </tr>
        </thead>
        <?
			$query = "select * from " . TABLE_DESIGMASTER ." where DesStat ='1'";
			$result = fexecute($query);
			$m_count = 0;
		
			while($rows = farray_fetch($result))
			{	
				$Designation_Id = $rows['DesId'];
				$Designation_Name = $rows['DesName'];
				$Designation_Type = $rows['DesType'];
				$m_count ++;
			
		?>
			<tr>
				<td style="text-align:center;"><? echo $m_count; ?></td>
				<td style="text-align:left;"><? echo $Designation_Name; ?></td>
				<td style="text-align:left;"><? echo $Designation_Type; ?></td>
			</tr>
		<?
			}
		?>
			</tbody>
		</table>
    </table>
    </div>
</body>
</html>
<?php 
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>