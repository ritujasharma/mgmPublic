<?

if($_SESSION['CgId']!="")
{
    $CgId=$_SESSION['CgId'];
    $ClgIdSql=" and  AdmCancCgId='$CgId'";
}
else
{
	$CgId=$sel_college;
}

?>
<table id="myTable" class="table table-hover abc">
    <thead>
        <tr>
        <th style="text-align:center">Sr. No.</th>
        <th style="text-align:left">Student Name</th>
        <th style="text-align:left">College</th>
        <th style="text-align:left">Course</th>
        <th style="text-align:left">Branch</th>
        <th style="text-align:left">Exam</th>
        <th style="text-align:center">Gender</th>
        <th style="text-align:center">Birth Date</th>
        <th style="text-align:center">Mobile</th>
        <th style="text-align:left">Email</th>
        <th style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?
       //$SqlIcrStud="select * from icrregnforms where BatchNo='$sel_session' and CfFcId='$sel_faculty' and CfCoId='$sel_course' and CgId='$CgId' and EmId='$EmId'";
       $UsrRoleId=$_SESSION['UsrRoleId'];
       $UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
       $CtWrkFlwId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwRole='$UsrRoleAutoId' and WrkFlwId='5' limit 1","WrkFlwPId");
       $Condition="";
      if($sel_session!='')
      {
            $Cond= "";
            if($ApproveStat==1)
            {
                $CtWrkFlwId=$CtWrkFlwId+1;
                $Cond = " and EntryStat='$CtWrkFlwId' OR EntryStat='E' and AdmCancReject='0'"; //fac= 18 clg= 17
                
            }
            elseif($ApproveStat==2)
            {
                $Cond = " and EntryStat='$CtWrkFlwId' and AdmCancReject='0'";
            }
            elseif($ApproveStat==3)
            {
                $Cond = " and AdmCancReject!='0'";
            }


            $Condition=$Condition." RgNo in (select AdmCancRgNo from AdmCancRequest where AdmCancSnNo='$sel_session' and AdmCancStat='1' $ClgIdSql $Cond)";
            if($sel_faculty!='')
            {
                $Condition=$Condition." and CfFcId='$sel_faculty'";
                if($sel_course!='')
                {
                    $Condition=$Condition." and CfCoId='$sel_course'";
                    if($sel_college!='')
                    {
                        $Condition=$Condition." and CgId='$sel_college'";
                        if($sel_branch!='')
                        {
                            $Condition=$Condition." and Branch in (select branch_code from branch where CfBrId='$sel_branch')";
                            if($EmId!='')
                            {
                                $Condition=$Condition." and EmId='$EmId'";
                            }
                        }
                    }
                }
            }
      } 
      ECHO  $SqlIcrStud="select * from icrregnforms where $Condition ";
      //$SqlIcrStud="select * from icrregnforms where RgNo in (select AdmCancRgNo from AdmCancRequest where AdmCancSnNo='$sel_session' and AdmCancCgId='$CgId' and AdmCancEmId='$EmId' and AdmCancStat='1')";

      $ResultIcr=fexecute($SqlIcrStud);
      while($GetResult=farray_fetch($ResultIcr))
      {
            extract($GetResult);
            $CandidateName=$Name." ".$Father." ".$CfLastName;

            if($Sex=='M'){$Gender = "Male";}elseif($Sex=='F'){$Gender="Female";}

            $BirthDate = date("d-m-Y", strtotime($BirthDate));
            $GetAdmCancId=get_val("select AdmCancId from AdmCancRequest where AdmCancFormNo='$FormNo' and AdmCancUniqId='$uniq_id' and AdmCancRgNo='$RgNo' and AdmCancSnNo='$sel_session' and AdmCancEmId='$EmId' and AdmCancStat='1' limit 1","AdmCancId");

            $StudAdmCnclFile=get_val("select AdmCancFile from AdmCancRequest where AdmCancUniqId='$uniq_id' limit 1","AdmCancFile");

            $CoName=GetMasterName('Courses',$CfCoId);
            $EmName=GetMasterName('Exams',$EmId);
            $CgName=GetMasterName('Colleges',$CgId);
            $BrName=get_val("select branch_name from branch where CfCoId='$CfCoId' and branch_code='$Branch' limit 1","branch_name");
            
            $FileName_Final="../uploads/".$uniq_id."/".$StudAdmCnclFile; 
          ?>
            <tr>
                <td align="center"><?echo ++$count;?></td>
                <td><?echo $CandidateName;?></td>
                <td><?echo $CgName;?></td>
                <td><?echo $CoName;?></td>
                <td><?echo $BrName;?></td>
                <td><?echo $EmName;?></td>
                <td align="center"><?echo $Gender;?></td>
                <td align="center"><?echo $BirthDate;?></td>
                <td align="center"><?echo $Mobile;?></td>
                <td><?echo $EMail;?></td>
                <td style="text-align:center">
                    <!--<a href="StudAdmCnclAppvl.php?FormNo=<? echo $FormNo; ?>&uniq_id=<?echo $uniq_id;?>&ApproveStat=<?echo $ApproveStat;?>&Id=<?echo $GetAdmCancId;?>" style="color:green;">View</a>-->
					
					<a href="StudAdmCnclAppvl.php?B=<?echo base64_encode($GetAdmCancId);?>&C=<?echo base64_encode($ApproveStat);?>" style="color:green;">View</a>
	
                </td>
            </tr>
          <?
      }
    if($count==0)
    {
        ?><tr><td style="text-align:center;color:red" colspan="10">No Records Found...!</td></tr><?
    }
        ?>
    </tbody>
</table>
