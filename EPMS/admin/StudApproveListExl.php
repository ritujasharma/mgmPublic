<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");

header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-type: application/x-msdownload");
header("Content-Disposition: attachment; filename=ApprovedStudentList.xls");
header("Pragma: no-cache");
header("Expires: 0");
extract($_POST);

if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId'];
    $CgName=$_SESSION['CgName'];
}

$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty' limit 1","FcDesc");
$session_year=get_val("select SnYear from Sessions where SnNo='$m_sel_session' limit 1","SnYear");
date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");
$RmkByName=get_val("select CdDesc from " . TABLE_CODES . " WHERE CdType='RB' and  CdCode not in ('CF') and CdCode='$sel_rmkby' order by CdSeq","CdDesc");

$Arrsel_college=explode("|",$sel_college);
$m_sel_course=explode('|', $sel_course);
?>
<!DOCTYPE html>
<html>
<head>
	<style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 5px;
        }
        table tr td{font-size:12px;}
    </style>
</head>
<body>
<table border="1" width="100%" style="border-collapse: collapse;font-size:14px !important;">
<tbody>
	<tr>
		<td colspan="3" align="center"> <h2> <b>Approved Student List Report </b></h2></td>
	</tr>
    <tr>
        <td><b>Academic Year :</b><? echo $session_year;?></td>
        <td><b>Faculty :</b><? echo $faculty_name;?></td>
        <td><b>Approved By :</b><? echo $RmkByName;?></td>
    </tr>
</tbody>
</table>
<?
    $SqlState="Select StateName,StateId from " . TABLE_STATE . " where StateId in (select distinct CfState from icrregnforms where BatchNo='$m_sel_session' and CfFcId='$sel_faculty')";
    $ResSqlState=fexecute($SqlState);
    $ArrStateName=array();
    while($DataResSqlState=farray_fetch($ResSqlState))
    {
        extract($DataResSqlState);
        $ArrStateName[$StateId]=$StateName;
    }

    $SqlCate="select CatCode,CatId from ". TABLE_CATEMASTER ." ";
    $ResSqlCate=fexecute($SqlCate);
    $ArrCatCode=array();
    while($DataResSqlCate=farray_fetch($ResSqlCate))
    {
        extract($DataResSqlCate);
        $ArrCatCode[$CatId]=$CatCode;
    }

    if(COLLEGE_MASTER_MODE=="TECHNICAL")
    {
        $CfApprovStat="CfApprovStat='H'";
        $Colspan='6';
    }
    if(COLLEGE_MASTER_MODE=="HELATH_SCIENCE")
    {
        $SqlEnt="select EntName,EntId from ". TABLE_EntranceExm ." where EntId in (select distinct CfCetType from icrregnforms where BatchNo='$m_sel_session' and CfFcId='$sel_faculty')";
        $ResSqlEnt=fexecute($SqlEnt);
        $ArrEntName=array();
        while($DataResSqlEnt=farray_fetch($ResSqlEnt))
        {
            extract($DataResSqlEnt);
            $ArrEntName[$EntId]=$EntName;
        }
        
        $SqlQuota="Select QuotaName,QuotaId from " . TABLE_QUOTA ."";
        $ResSqlQuota=fexecute($SqlQuota);
        $ArrQuotaName=array();    
        while($DataResSqlQuota=farray_fetch($ResSqlQuota))
        {
            extract($DataResSqlQuota);
            $ArrQuotaName[$QuotaId]=$QuotaName;
        }

        if($sel_rmkby=='C'){$CfApprovStat="(CfApprovStat='C' or CfApprovStat='F' or CfApprovStat='S' or CfApprovStat='H')";}
        if($sel_rmkby=='F'){$CfApprovStat="(CfApprovStat='F' or CfApprovStat='S' or CfApprovStat='H')";}
        if($sel_rmkby=='S'){$CfApprovStat="(CfApprovStat='S' or CfApprovStat='H')";}
        if($sel_rmkby=='H'){$CfApprovStat="CfApprovStat='H'";}
        $Colspan='7';
    }
    $PageBrk=0;$i=1;
    $ArrGender=array("M"=>"Male","F"=>"Female","T"=>"TransGender");
    foreach($Arrsel_college as $CgId)
    {
        foreach($m_sel_course as $CoId)
        {
            $sql="select RgNo,CfIsProv,Name,Father,CfLastName,Sex,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk, CfAdmiDate, CfQuotaId,CfState,Branch,FullName from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session' and CfFcId='$sel_faculty' and CfCoId='$CoId' and CgId='$CgId' and $CfApprovStat";
            $result=fexecute($sql);
            $IsData=mysqli_num_rows($result);
            if($IsData!=0)
            {
                $PageBrk++;
                if($PageBrk!='1'){ ?><pagebreak></pagebreak><?}
                $clg_name=get_val("select concat(CgCode,'-',CgName) as clg from Colleges where CgId='$CgId' limit 1","clg");
                $course_name=get_val("select CoName from Courses where CfCoId='$CoId' limit 1","CoName");
                $intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' And CfCoId='$CoId' And CfCgId='$CgId'","Intake");
            ?>
			
            <table id="" class="table mytable table-hover table-bordered">
                <tr>
                    <th colspan="<? echo $Colspan;?>" style="text-align:left;font-size:14px !important;">College Name: <? echo $clg_name;?> </th>
                    <th colspan="<? echo $Colspan;?>" style="text-align:left;font-size:14px !important;">Course Name: <? echo $course_name;?> </th>
                </tr><?
                if(COLLEGE_MASTER_MODE=="TECHNICAL")
                {?>
                    <tr style="background-color: #d8d6d4; color: Black;font-family:arial;font-size:10px !important;">
                        <td style="text-align:center">Sr. No.</td>
                        <td style="text-align:center">PRN. No.</td>
                        <td colspan="2">Name of the Student</th>
                        <td style="text-align:center">Gender</td>
                        <td >Birth Date</td>
                        <td >Admission Date</td>
                        <td>Branch</td>
                        <td>Domicile State</td>
                        <td>Student Category</td>
                        <td>Admitted Category</td>
                        <td width='5%'>Eligibility</td>
                    </tr> <?
                }
                elseif(COLLEGE_MASTER_MODE=="HELATH_SCIENCE")
                {?>
                    <tr style="background-color: #d8d6d4; color: Black;font-family:arial;font-size:10px !important;">
                        <td style="text-align:center">Sr. No.</td>
                        <td style="text-align:center">PRN. No.</td>
                        <td >Name of the Student</th>
                        <td >Birth Date</td>
                        <td >Admission Date</td>
                        <? if($LevelId!='8'){?><td >Quota</td><?}?>
                        <td>Branch</td>
                        <td>Domicile State</td>
                        <td>Student Category</td>
                        <td>Admitted Category</td>
                        <td style="text-align:center">Gender</td>
                        <? if($LevelId!='8'){?><td>CET Type</td><td style="text-align:center">CET Marks</td><?}?>
                        <td width='5%'>Eligibility</td>
                    </tr> <?
                }
                $CountOfGrant=0;$NotGrantedCount=0;
                while($fetch=farray_fetch($result))
                {
                    extract($fetch);
                    if(empty($RgNo))
                    {
                        $NotGrantedCount++;    
                    }
                    $admi_date = date("d-m-Y", strtotime($CfAdmiDate));
                    $stu_dob1 = date("d-m-Y", strtotime($BirthDate));
                    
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
                    if(COLLEGE_MASTER_MODE=="TECHNICAL")
                    {?>
                        <tr>
                            <td style="text-align:center"><?php echo $i++;?></td>
                            <td style="text-align:center"><?php echo $RgNo; ?></td>
                            <td colspan="2"><?php  
                                if(empty($FullName))
                                {
                                    echo $CfLastName.' '. $Name .' '.$Father;
                                }
                                else
                                { 
                                    echo $FullName;
                                }  ?>
                            </td>  
                            <td style="text-align:center"><?php  echo $ArrGender[$Sex]; ?> </td>
                            <td ><?php echo $stu_dob1; ?></td>
                            <td ><?php echo $admi_date; ?></td>
                            <td><?php echo $Branch; ?></td>
                            <td><?php echo $ArrStateName[$CfState]; ?></td>
                            <td><?php echo $StuCatName; ?></td>
                            <td><?php echo $StuCatName; ?></td>
                            <td><?php echo $CfIsProv; ?></td>
                        </tr> <?
                    }
                    elseif(COLLEGE_MASTER_MODE=="HELATH_SCIENCE")
                    {?>
                        <tr>
                            <td style="text-align:center"><?php echo $i++;?></td>
                            <td style="text-align:center"><?php echo $RgNo; ?></td>
                            <td><?php  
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
                            <? if($LevelId!='8'){?> <td><?php echo $ArrQuotaName[$QuotaId]; ?></td><?}?>
                            <td><?php echo $Branch; ?></td>
                            <td><?php echo $ArrStateName[$CfState]; ?></td>
                            <td><?php echo $StuCatName; ?></td>
                            <td><?php echo $AdmiCatName; ?></td>
                            <td style="text-align:center"><?php  echo $ArrGender[$Sex]; ?> </td>
                            <? if($LevelId!='8')
                            {?>
                                <td><?php echo $ArrEntName[$CfCetType]; ?></td>
                                <td style="text-align:center"><?php echo $CfCetMk; ?></td>
                            <?}?>
                            <td><?php echo $CfIsProv; ?></td>
                        </tr><?
                    }
                     
                } 
                ?>
            </table>
            <table width="100%" border="1" id="myTable" class="table mytable table-hover table-bordered table-inverse" style="margin-top:10px;">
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
}?>
</body>
</html>