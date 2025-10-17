<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,50,30,6,6);
$mpdf->SetDisplayMode('fullpage');
$GetFaculty=get_val("select FcDesc from Faculty where CfFacId='".$FacId."' limit 1","FcDesc");
$GetDivision=get_val("select DivName from CfDivision where DivId='".$sel_division."' limit 1","DivName");
$GetDistrict=get_val("select DsName from Districts where CfDsId='".$CfDsId."' limit 1","DsName");
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        
		<tr>
			<td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
			<td align="center" colspan="2"><h3 style="margin-bottom: 15px;">'.UNIVERSITY_NAME_HALLTICKET.'</h3>
			<h3>Form-A Report</h3></td>
		</tr>
		<tr>
			<td><b>Division: </b>'.$GetDivision.'</td>
			<td><b>District: </b>'.$GetDistrict.'</td>
			<td><b>Faculty: </b>'.$GetFaculty.'</td>
		</tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
		<td width="33.33%" align="left" style="font-size:12px !important; border:0px;"></td>
        <td width="33.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
		<td width="33.33%" align="right" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>

<!DOCTYPE html>
<html>
<head>
	<title></title>
	<style>
		table tr td{padding: 5px; font-size:15px;}
		table tr th{padding: 5px; font-size:16px;}
	</style>
</head>
<body>
<table border="1" width="100%" style="border-collapse: collapse;">
<thead>
        <tr>
            <th>Sn No.</th>
            <th>College Name</th>
            <th>Teacher Name</th>
            <th>Designation</th>
            <th>Mobile Number</th>
            <th style="text-align: center">Email Address</th>
            <th>Residential Address</th>
        </tr>
    </thead>
    <tbody>
    <?
	    $SqlGetStudents="select * from TeacherProfile as a inner join Colleges as b on a.CgId=b.CgId and a.CfFacId='$FacId' and b.CfDsId='$CfDsId'";
		$Count = 0;
		$ResGetStudents=fexecute($SqlGetStudents);
		while($Row=farray_fetch($ResGetStudents))
		{
			extract($Row);
	?>
			<tr>
				 <td><?echo ++$Count;?></td>
				 <td><?echo $CgName;?></td>
				 <td><?echo $FullName." ".$MiddleName." ".$LastName;?></td>
				 <td>
					<?
						$SqlGetDesignation="select DISTINCT (DesigId), TeacherId from TeacherAcadDesig where TeacherId='$TeacherId'";
						$ResGetDesignation=fexecute($SqlGetDesignation);
						while($RowDesignation=farray_fetch($ResGetDesignation))
						{
							extract($RowDesignation);
							$GetDesig=get_val("select DesName from CtDesigMaster where DesId='".$DesigId."' limit 1","DesName");
							
					?>
							<li><?echo $GetDesig;?></li>
					<?
						}
					?>
				</td>
				 <td><?echo $Mobile;?></td>
				 <td style="text-align: center"><?echo $EmailId;?></td>
				 <td><?echo $Address;?></td>
			</tr>
	<?
		}
             if($Count==0)
                {
            ?>
                    <tr>
                        <td style="text-align:center;color:red" colspan="5">No Records Found...!</td>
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