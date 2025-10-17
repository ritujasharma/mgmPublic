<?
require_once("../shared/shared_files.php");
extract($_POST);
if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}

//header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=TeacherDesignationList.xls");  
header("Pragma: no-cache");  
header("Expires: 0");

$GetFaculty=get_val("select FcDesc from Faculty where CfFacId='".$FacId."' limit 1","FcDesc");
$GetDivision=get_val("select DivName from CfDivision where DivId='".$sel_division."' limit 1","DivName");
$GetDistrict=get_val("select DsName from Districts where CfDsId='".$CfDsId."' limit 1","DsName");
?>

<div>
	<h4>
	<span style="margin-right: 30px;"><b>Division: </b><? echo $GetDivision ?></span> <br>
	<span style="margin-right: 30px;"><b>District: </b><? echo $GetDistrict ?></span> <br>
	<span style="margin-right: 30px;"><b>Faculty: </b><? echo $GetFaculty ?></span>
	</h4>
</div>

<table id="myTable" border='1' class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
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