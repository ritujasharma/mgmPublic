<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,50,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$SnName=GetSnName($sel_session);
$EntName=get_val("select EntName from `CtEntranceExm` where FacId='$sel_faculty'","EntName");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$colg_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1", "CgName");
$co_name=get_val("select CoName from Courses where CfCoId='$sel_course' limit 1", "CoName");
$BranchName=get_val("select branch_name from branch where CfBrId='$sel_branch' limit 1", "branch_name");
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3"><h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2><br><h2>Admission Cornfirmation List</h2></td>
        </tr>
        <tr>
            <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Faculty :</b> '.$faculty_name.'</td>
            <td width="30%" style="padding-top:10px;padding-bottom:10px;"><b>Course :</b> '.$co_name.' ('.$BranchName.')</td>
           
            <td  width="25%" style="padding-top:10px;padding-bottom:10px;"><b>Print Date :</b> '.$TimeStamp.'</td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style type="text/css">
    table thead td {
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
	<?
	unset($ArrCgId);
	if($sel_college=="All")
	{
	    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
	    {
	        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$sel_session')";
	    }
	    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
	    {
	        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$sel_session')";
	    }
	    $SqlCollegeAll="select CgId, CgName from Colleges $condition";
	    $ResCollegeAll=fexecute($SqlCollegeAll);
	    while($Row=farray_fetch($ResCollegeAll))
	    {
	        $ArrCgId[]=$Row['CgId'];
	        $ArrCgName[]=$Row['CgName'];
	    } 
	}
	else
	{
	    $ArrCgId[]=$sel_college;
	    $ArrCgName[]=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
	}
	foreach($ArrCgId as $Key => $SingleCgId)
	{
    	 $SingleCgName=$ArrCgName[$Key];
    
	?>
	 <font><b>College Name : </b><?echo $SingleCgName;?></font><br><br>
	  <table border="1" width="100%" style="border-collapse: collapse;">
	  	<thead>
	  		<tr>
	  			<td width="05%" style="text-align:center"><b>No</b></td>
	  			<td width="20%"><b>Student Name</b></td>
                <td width="10%"><b>Mother Name</b></td>
                <td width="10%" style="text-align:center"><b>Mobile No.</b></td>
                <td width="10%"><b>Email Id</b></td>
                <td width="10%" style="text-align:center"><b>Gender</b></td>
                <td width="10%" style="text-align:center"><b>Date of Birth</b></td>
                <td width="10%" style="text-align:center"><b>Status</b></td>
	  		</tr>
	  	</thead>
	  	<tbody>
	  		<?
	  			if($AdmMode==2)
		        {
		            $Sql="select * from CtMeritPrefMaster where SnNo='$sel_session' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CgId='$SingleCgId' and MeritNo!='0' and PrefApprStat='V' and JoinStat='2' and PrefStat='1'";
		        }
		        elseif($AdmMode==3)
		        {
		            $Sql="select * from CtCetAllotMaster where CgId='$SingleCgId' and CfCoId='$sel_course' and CfBrId='$sel_branch' and AllotStat='A' and AssignSeat='X' and JoinStat='2'";
		        }
		        $Res=fexecute($Sql);
       			$Count=0;
       			while($Row=farray_fetch($Res))
        		{
        			extract($Row);
		            if($AdmMode==2)
		            {
		                $AutoId=$MeritPrefId;
		            }
		            elseif($AdmMode==3)
		            {
		                $AutoId=$AllotId;
		            }
		             $SqlPersDet="select StuFirstNameEng, StuMidNameEng, StuLastNameEng, StuMothNameEng, StuGender, StuBirthDate from TabStuPersonal where StuUniqId='$StuUniqId' and StuId='$StuId' limit 1";
		            $ResPersDet=fexecute($SqlPersDet);
		            $GetPersDet=farray_fetch($ResPersDet);
		            extract($GetPersDet);
		            $SqlContactDet="select StuMobNo, StuEmailId from TabStuAddress where StuUniqId='$StuUniqId' limit 1";
		            $ResContactDet=fexecute($SqlContactDet);
		            $GetContactDet=farray_fetch($ResContactDet);
		            extract($GetContactDet);
		            ?>
		              <tr>
		                <td style="text-align:center"><? echo ++$Count; ?></td>
		                <td style="text-align:left"><? echo $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng; ?></td>
		                <td style="text-align:left"><? echo $StuMothNameEng; ?></td>
		                <td style="text-align:center"><? echo $StuMobNo; ?></td>
		                <td style="text-align:left"><? echo $StuEmailId; ?></td>
		                <td style="text-align:center"><? echo $StuGender; ?></td>
		                <td style="text-align:center"><? echo date("d-m-Y", strtotime($StuBirthDate)); ?></td>
		                <td style="text-align:center">
		            <?
		                if($AllotIcr=='0'){
		            ?>
		                  <span>Pending</span>
		            <?
		                }
		                elseif($AllotIcr=='1' or $AllotIcr=='2')
		                {
		            ?>
		                    <span>Admission Confirmed</span>
		            <?
		                }
		            ?>
		                </td>
		            </tr>
		            <?
        		}
        		if($Count==0)
		        {
		    ?>
		            <tr>
		                <td style="text-align:center;color: red;" colspan="8">No Records Found...!</td>
		            </tr>
		    <?
		        }
	  		?>
	  	</tbody>
	  </table><br>
	<? } ?>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html)); // HTML contains invalid UTF-8 character(s) - this error we added this line
$mpdf->Output();
?>