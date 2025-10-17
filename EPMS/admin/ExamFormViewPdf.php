<?
ob_start();
ini_set('display_errors','0');
session_start();

require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

// mamta (8/7)
$UserRole = $_SESSION['RgNo'];

if ($UserRole == 'R25') {
    $RgNo=$_SESSION['RgNo'];
}else{
     $RgNo=$_GET['RgNo'];
}
// mamta

//Fetch Student Data From 'icrregnforms' Table...
$form="select * from  icrregnforms where RgNo='$RgNo' limit 1";
$result=fexecute($form);
$data=farray_fetch($result);
extract($data);
$Gender=get_val("select CdDesc from codes where CdType='SX' and CdCode='$Sex' limit 1","CdDesc");
$course=get_val("select CoName from Courses where CfCoId='$CfCoId' limit 1 ","CoName"); 
$colg_name=get_val("select CgName from Colleges where CgId='$CgId' limit 1", "CgName");
$StateName = get_val("select StateName from CtState where StateId='$CfState' limi1 1","StateName");


$ElgId=base64_decode($_REQUEST['A']);
$WrkFlwElgStud=GetWrkFlwElgStud($ElgId, "1");
foreach($WrkFlwElgStud as $Index => $Value)
{
    $SnNo=$Value['SnNo'];
    $ExmId=$Value['ExmId'];
    $EmId=$Value['EmId'];
    $CgId=$Value['CgId'];
    $AfId=$Value['AfId'];
    $Extra1=$Value['Extra1'];
}
$SnName=GetSnName($SnNo);
$ExmName=GetExmName($ExmId);
$ExmSrNo=GetExmSrNo($ExmId);
$EmName=GetEmName($EmId);
$ShId=GetShId($SnNo,$ExmId,$EmId);

$ArrEsId=explode("|",$Extra1);
$ArrEsId=array_filter($ArrEsId);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',8,8,30,60,5,5);
$mpdf->SetDisplayMode('fullpage');
$mpdf->SetHTMLFooter("Print Date: $TimeStamp");

?>
<html>
<head>
<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 10px;
}
table tr td{font-size:10px;}
table tr th{font-size:10px;padding:5px;}
</style>
</head>
<body>
<div class="container">
<?if(PARAM_CONFIG_MODE=="MUHS")
{ 
    ?>
        <table width="100%">
            <thead> 
                <tr>
                    <td width="15%" align="center"><img src="<?echo UNIVERSITY_LOGO;?>" height="80" width="80" /></td>
                    <td colspan="4" align="center"><?echo UNIVERSITY_NAME;?></td>
                </tr>
            </thead> 
        </table>
        <table width="100%">   
            <tbody> 
                <tr>
                    <td width="25%" align="left"><b>Academic Year : </b><?echo  $SnName; ?></td>
                    <td colspan="4" align="left"><b>Name Of Examination :</b><?echo $ExmName;?></td>
                </tr>
                <tr>
                    <td colspan="3" align="left"><b>Course : </b><?echo $course;?></td>
                    <td align="left"><b>Branch :</b><?echo $Branch;?></td>
                    <td align="left"><b>Exam : </b><?echo $EmName;?></td>
                </tr>
                <tr>
                    <td colspan="4" align="left"><b>College Name : </b><?echo  $colg_name; ?></td>
                    <td align="left"><b>PR No:</b><?echo  $RgNo; ?></td>
                </tr>
                <tr>
                    <td colspan="5" align="left"><b>Candidate's Name :</b> <?echo $Name;?></td>
                </tr>  
                <tr>
                    <td colspan="2" align="left"><b>Mother's Name :</b> <?echo $Mother;?></td>
                    <td colspan="3" align="left"><b>Father's Name :</b> <?echo $Father;?></td>
                </tr>  
                <tr>
                    <td colspan="4" align="left"><b>Address :</b> <?echo $Addr1;?></td>
                    <td align="left"><b>Pincode :</b> <?echo $Pin;?></td>
                </tr> 
                <tr>
                    <td colspan="2" align="left"><b>State :</b> <?echo $StateName;?></td>
                    <td colspan="3" align="left"><b>Contact No :</b> <?echo $Mobile;?></td>
                </tr>
                <tr>
                    <td colspan="2" align="left"><b>Email Address:</b> <?echo $Email;?></td>
                    <td colspan="2" align="left"><b>Gender :</b> <?echo $Gender;?></td>
                    <td align="left"><b>Date Of Birth :</b> <?echo $BirthDate;?></td>
                </tr>
            </tbody>
        </table>
        <br>
        <table width="100%">
            <thead>
                <tr>
                    <th colspan="7" align="left">Subject Details</th>
                </tr>
                <tr>
                    <th rowspan="3">Sr. No.</th>
                    <th rowspan="3">Subject Codes</th>
                    <th rowspan="3">Subject Name</th>
                    <th colspan="2">For Fresh Students Only</th>
                    <th rowspan="3">HOD Name</th>
                    <th rowspan="3">HOD Sign</th>
                </tr>
                <tr>
                    <th colspan="2">Attendance (%)</th>
                </tr>
                <tr>
                	<?
           			$RecentExmSrNo=get_val("select max(ExmSrNo) as RecentExmSrNo from CtAttendMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' order by AtndId desc limit 1","RecentExmSrNo");
    				$CriteriaLevel=get_val("select CritLevel from CtAttendMaster where ExmSrNo='$RecentExmSrNo' and EmId='$EmId' order by AtndId desc limit 1","CritLevel");
    				if($CriteriaLevel=='3')
				    {
				        $ArrNameOfCrit=['Theory Attendnace (%)','Practical Attendance (%)'];
				        $ArrCodeOfCrit=['TH','PR'];
				    }
				    elseif($CriteriaLevel=='2')
				    {
				        $ArrNameOfCrit=['Subject Attendnace'];
				        $ArrCodeOfCrit=['SUB'];
				    }
				    
				    foreach ($ArrNameOfCrit as $key => $value) 
				    {
				    	?>
				    		<th><?echo $value;?></th>
				    	<?
				    }
    				?>
                </tr>
            </thead>
            <tbody>
            <?
                $sql="select * from ". TABLE_EXAMSUB . " where EsId IN ( '" . implode($ArrEsId, "', '") . "' )";
                $res=fexecute($sql);
                $count=0;
                unset($StudAttend);
                while($data=farray_fetch($res))
                {
                    extract($data);
                    if($CriteriaLevel=='3')
                	{
              			$StudAttend[]=get_val("select AtndPrcnt from CtStuAtendMaster where ExmSrNo<='$ExmSrNo' and EsId='$EsId' and EntryFlag='E' and RgNo='$RgNo' and EsThPr='TH' order by AtndId desc limit 1","AtndPrcnt");

                		$StudAttend[]=get_val("select AtndPrcnt from CtStuAtendMaster where ExmSrNo<='$ExmSrNo' and EsId='$EsId' and EntryFlag='E' and RgNo='$RgNo' and EsThPr='PR' order by AtndId desc limit 1","AtndPrcnt");
                	}
                	elseif($CriteriaLevel=='2')
                	{
                		$StudAttend[]=get_val("select AtndPrcnt from CtStuAtendMaster where ExmSrNo<='$ExmSrNo' and EsId='$EsId' and EntryFlag='E' and RgNo='$RgNo' and EsThPr='SUB' order by AtndId desc limit 1","AtndPrcnt");
                	}
			?>
                    <tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <td style="text-align:center"><?echo $EsCode;?></td>
                        <td style="text-align:center"><?echo $EsName;?></td>
                        <?
                        foreach ($ArrCodeOfCrit as $key => $value) 
					    {
					    	?>
					    		<th><?echo $StudAttend[$key];?></th>
					    	<?
					    }
                        ?>
                        <td></td>
                        <td></td>
                    </tr>
            <?
                }
                if($count==0)
                {
            ?>
                    <tr>
                        <td style="text-align:center;color:red" colspan="5">No Records Found...!</td>
                    </tr>
            <?
                }
            ?>
                </tr>
            </tbody>
        </table>
    <?
}
else
{
    ?>	
    <table width="100%"  style="margin-bottom:10px; border:0px !important;">
    	<thead>	
    	<tr>
    	    <th  width="20%"  ></th>
    	    <th colspan="4" width="80%" align="center"><?echo UNIVERSITY_NAME;?></th>
    	</tr>
    	</thead>	
        <tbody>	
        <tr>
            <td height="30" align="left"><b>Academic Year</b></td>
            <td height="30" align="left"><b>Name Of Examination</b></td>
            <td height="30" align="left"><b>Course</b></td>
            <td height="30" align="left"><b>Branch</b></td>
            <td height="30" align="left"><b>Exam</b></td>
        </tr>
        <tr>
            <td height="30" align="left"><?echo  $SnName; ?></td>
            <td height="30" align="left"><?echo $ExmName;?></td>
            <td height="30" align="left"><?echo $course;?></td>
            <td height="30" align="left"><?echo $Branch;?></td>
            <td height="30" align="left"><?echo $EmName;?></td>
        </tr>
        <tr>
            <td  colspan="3"   height="30" align="left"><b>College Name:</b><?echo  $colg_name; ?></td>
            <td colspan="2" height="30" align="left"><b>PR No:</b><?echo  $RgNo; ?></td>
        </tr>
        <tr width="60%">
            <td  colspan="4"   height="30"  align="left">
            <?echo "<b>Name of the Candidate:</b> ".$Name."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Father Name:</b> ".$Father."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Mother Name:</b> ".$Mother;?>
            </td>
            <td height="30" align="left"><?echo "<b>Gender:</b> ".$Gender;?></td>
        </tr>	
        </tbody>
    </table>	
    <table  width="100%" id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th width="10%" style="text-align:center">Sr No.</th>
                <th width="80%">Subject Name</th>
                <th width="20%" style="text-align:center">Maximum Marks</th>
            </tr>
        </thead>
        <tbody>
            <?
                $sql="select EsId, EsName, EsMaxMarks from ". TABLE_EXAMSUB . " where EsId IN ( '" . implode($ArrEsId, "', '") . "' )";
                $res=fexecute($sql);
                $count=0;
                while($data=farray_fetch($res))
                {
                    extract($data);
            ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <td><?echo $EsName;?></td>
                        <td style="text-align:center"><?echo $EsMaxMarks;?></td>
                        <input type="hidden" name="ArrElgEsId[]" id="ArrElgEsId[]" value="<?echo $EsId;?>" />
                    </tr>
            <?
                }
                if($count==0)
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
    <?
}
?>
</div>		
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>