
<?
if($_SESSION['CgId']!="")
{
    $CgId=$_SESSION['CgId'];
}
else
{
	$CgId=$sel_college;
}

if($_SESSION['uniq_id']!='')  //student login
{
  $uniq_id=$_SESSION['uniq_id'];
  $RgNo=$_SESSION['RgNo'];
  $SqlIcrStud="select * from icrregnforms where RgNo='$RgNo' and uniq_id='$uniq_id' limit 5";
 
}
else
{
    if($myInput!='')
    {
         $SqlIcrStud="select * from icrregnforms where RgNo='$myInput'"; 
    }
    else
    {
         $SqlIcrStud="select * from icrregnforms where BatchNo='$sel_session' and CfFcId='$sel_faculty' and CfCoId='$sel_course' and CgId='$CgId' and EmId='$EmId' limit 5";
    }
    
}
?>
<table id="myTable" class="table table-hover abc">
    <thead>
        <tr>
        <th style="text-align:center" width="4%">Sr. No.</th>
        <th style="text-align:left" width="25%">Student Name</th>
        <th style="text-align:left" >PRN</th>
        <th style="text-align:center">Gender</th>
        <th style="text-align:center">Birth Date</th>
        <th style="text-align:center">Mobile</th>
        <th style="text-align:left">Email</th>
        <th style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody id="myTableBody">
        <?
       
       
      $ResultIcr=fexecute($SqlIcrStud);
      while($GetResult=farray_fetch($ResultIcr))
      {
            extract($GetResult);
            $CandidateName=$Name." ".$Father." ".$CfLastName;

            if($Sex=='M'){$Gender = "Male";}elseif($Sex=='F'){$Gender="Female";}

            $BirthDate = date("d-m-Y", strtotime($BirthDate));

			$GetAdmCancId=get_val("select AdmCancId from AdmCancRequest where AdmCancFormNo='$FormNo' and AdmCancUniqId='$uniq_id' and AdmCancRgNo='$RgNo' and AdmCancEmId='$EmId' and AdmCancStat='1' limit 1","AdmCancId");
			
			
            $StudAdmCnclFile=get_val("select AdmCancFile from AdmCancRequest where AdmCancUniqId='$uniq_id' limit 1","AdmCancFile");

            $FileName_Final="../uploads/".$uniq_id."/".$StudAdmCnclFile; 
          ?>
          <tr>
              <td align="center"><?echo ++$count;?></td>
              <td><?echo $CandidateName;?></td>
              <td><?echo $RgNo;?></td>
              <td align="center"><?echo $Gender;?></td>
              <td align="center"><?echo $BirthDate;?></td>
              <td align="center"><?echo $Mobile;?></td>
              <td><?echo $EMail;?></td>
              <td style="text-align:center">
                <?
                if($GetAdmCancId!='')
                {
                    ?><a href="StudAdmsnCancl.php?B=<?echo base64_encode($GetAdmCancId);?>" style="color:green" >View</a><?
                }
                else
                {
                    ?><a href="StudAdmsnCancl.php?&A=<?echo base64_encode($uniq_id);?>" style="color:red" >Click Here To Cancel Admission</a><?
                }
                ?>
              </td>
          </tr>
          <?
      }
      if($count==0)
      {
          ?><tr><td style="text-align:center;color:red" colspan="7">No Records Found...!</td></tr><?
      }
        ?>
    </tbody>
</table>
