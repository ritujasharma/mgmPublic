<? 
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];

    $SqlQuota="Select QuotaName,QuotaId from " . TABLE_QUOTA ."";
	$ResSqlQuota=fexecute($SqlQuota);
	$ArrQuotaName=array();
	while($DataResSqlQuota=farray_fetch($ResSqlQuota))
	{
		extract($DataResSqlQuota);
		$ArrQuotaName[$QuotaId]=$QuotaName;
	}

    $SqlState="Select StateName,StateId from " . TABLE_STATE . " where StateId in (select distinct CfState from icrregnforms where BatchNo='$m_sel_session' and CfFcId='$sel_faculty')";
	$ResSqlState=fexecute($SqlState);
	$ArrStateName=array();
	while($DataResSqlState=farray_fetch($ResSqlState))
	{
		extract($DataResSqlState);
		$ArrStateName[$StateId]=$StateName;
	}

    $SqlCate="select CatCode,CatId from ". TABLE_CATEMASTER ." WHERE CatType='1' ";
	$ResSqlCate=fexecute($SqlCate);$ArrCatCode=array();
	while($DataResSqlCate=farray_fetch($ResSqlCate))
	{
		extract($DataResSqlCate);
		$ArrCatCode[$CatId]=$CatCode;
	}

    $SqlEnt="select EntName,EntId from ". TABLE_EntranceExm ." where EntId in (select distinct CfCetType from icrregnforms where BatchNo='$m_sel_session' and CfFcId='$sel_faculty')";
	$ResSqlEnt=fexecute($SqlEnt);
	$ArrEntName=array();
	while($DataResSqlEnt=farray_fetch($ResSqlEnt))
	{
		extract($DataResSqlEnt);
		$ArrEntName[$EntId]=$EntName;
	}
if($sel_rmkby=='C'){$CfApprovStat="(CfApprovStat='C' or CfApprovStat='F' or CfApprovStat='S' or CfApprovStat='H')";}
if($sel_rmkby=='F'){$CfApprovStat="(CfApprovStat='F' or CfApprovStat='S' or CfApprovStat='H')";}
if($sel_rmkby=='S'){$CfApprovStat="(CfApprovStat='S' or CfApprovStat='H')";}
if($sel_rmkby=='H'){$CfApprovStat="CfApprovStat='H'";}
$i=1;
foreach($Arrsel_college as $CgId)
{
    
    foreach($m_sel_course as $CoId)
    {
        $sql="select RgNo,CfIsProv,Name,Father,CfLastName,Sex,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk, CfAdmiDate, CfQuotaId,CfState,Branch,FullName from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session' and CfFcId='$sel_faculty' and CfCoId='$CoId' and CgId='$CgId' and $CfApprovStat";
        $result=fexecute($sql);
        $IsData=mysqli_num_rows($result);
        if($IsData!=0)
        {
            $clg_name=get_val("select concat(CgCode,'-',CgName) as clg from Colleges where CgId='$CgId' limit 1","clg");
            $course_name=get_val("select CoName from Courses where CfCoId='$CoId' limit 1","CoName");
            $intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' And CfCoId='$CoId' And CfCgId='$CgId'","Intake");
            ?>
            <table id="myTable" class="table mytable table-hover table-bordered table-inverse">
                <tr>
                    <th colspan="7" style="text-align:left;font-size:14px !important;">College Name: <? echo $clg_name;?> </th>
                    <th colspan="7" style="text-align:left;font-size:14px !important;">Course Name: <? echo $course_name;?> </th>
                </tr>
                <tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
                    <th style="text-align:center">Sr. No.</th>
                    <th style="text-align:center">PRN. No.</th>
                    <th >Name of the Student</th>
                    
                    <th >Birth Date</th>
                    <th >Admission Date</th>
                    <? if($LevelId!='8'){?><th >Quota</th><?}?>
                    <th>Branch</th>
                    <th>Domicile State</th>
                    <th>Student Category</th>
                    <th>Admitted Category</th>
                    <th style="text-align:center">Gender</th>
                    <? if($LevelId!='8'){?><th>CET Type</th><th style="text-align:center">CET Marks</th><?}?>
                    <th>Eligibility</th>
                </tr> <?$CountOfGrant=0;$NotGrantedCount=0;
                while($fetch=farray_fetch($result))
                {
                    extract($fetch);
                    if(empty($RgNo))
                    {
                        $NotGrantedCount++;    
                    }
                    $gender=$fetch['Sex'];
                    $stu_dob1=$fetch['BirthDate'];
                    $stu_dob=substr($stu_dob1,0,10);
                    $admi_date1=$fetch['CfAdmiDate'];
                    $admi_date = date("d-m-Y", strtotime($admi_date1));
                    $stu_dob1 = date("d-m-Y", strtotime($stu_dob1));
                    $QuotaId=$fetch['CfQuotaId'];
                    $QuotaName=$ArrQuotaName[$QuotaId];
                    $state_id=$fetch['CfState'];
                    $domicile=$ArrStateName[$state_id];
                    $CfIsProv=$fetch['CfIsProv'];
                    if($CfIsProv=='Y')
                    {
                        $CfIsProv='Provision';
                    }
                    elseif($CfIsProv=='N')
                    {
                       $CountOfGrant++;
                        $CfIsProv='Grant';
                    }
                    
                    $AdmiCatName=$ArrCatCode[$CfAdmiCate];
                    $StuCatName=$ArrCatCode[$Caste];
                    $EntShName=$ArrEntName[$CfCetType];
                    ?>
                    <tr>
                        <td style="text-align:center"><?php echo $i++;?></td>
                        <td style="text-align:center"><?php echo $RgNo; ?></td>
                        <td >
                            <?php  
                            if(empty($FullName))
                            {
                                echo $CfLastName.' '. $Name .' '.$Father;
                            }
                            else
                            { 
                                echo $FullName;
                            }  ?>
                        </td>   
                        
                        
                        <td ><?php echo $stu_dob1; ?></td>
                        <td ><?php echo $admi_date; ?></td>
                        <? if($LevelId!='8')
                        {?>
                            <td><?php echo $QuotaName; ?></td>
                        <?}?>
                        <td><?php echo $Branch; ?></td>
                        <td><?php echo $domicile; ?></td>
                        <td><?php echo $StuCatName; ?></td>
                        <td><?php echo $AdmiCatName; ?></td>
                        <td style="text-align:center"><?php 
                            if($gender=='M'){ echo "Male";}elseif($gender=='F'){echo "Female";}elseif($gender=='T'){echo "TransGender";}?>
                        </td>
                        <? if($LevelId!='8')
                        {?>
                            <td><?php echo $EntShName; ?></td>
                            <td style="text-align:center"><?php echo $CfCetMk; ?></td>
                        <?}?>
                        <td><?php echo $CfIsProv; ?></td>
                    </tr><? 
                } 
                ?>
            </table>
            <table border="1" id="myTable" class="table mytable table-hover table-bordered table-inverse">
				<tr style="font-weight:bold">
					<td>Intake : <?echo $intake;?></td>
                    <td>Admitted : <?echo $IsData;?></td>
                    <td>Vacant Seats : <?echo $vacant=($intake - $IsData);?></td>
                    <td>Granted : <?echo $CountOfGrant;?></td>
                    <td>Eligibility Not Granted : <?echo $NotGrantedCount;?></td>
				</tr>
			</table><?
        }
    }
}
?>
