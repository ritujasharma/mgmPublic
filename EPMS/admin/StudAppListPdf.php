<?ob_start();
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4-L','','',3,3,60,15,5,5);
$mpdf->SetDisplayMode('fullpage');
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true;

require_once("../shared/shared_files.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
if($_SESSION['CgCode'])
{
    $CgCode=$_SESSION['CgCode'];
    $sel_college=get_val("select CgId from colleges where CgCode='$CgCode' limit 1","CgId");
}
else
{
    $sel_college=$_REQUEST['sel_college'];
}
extract($_POST);

$SnName=get_val("select concat(SnYear,' - ',SnName) as SnName from Sessions where SnNo='$m_sel_session' limit 1","SnName");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty' limit 1","FcDesc");
$course_name=get_val("select CoName from Courses where CfCoId='$m_sel_course' limit 1","CoName");
$college_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
$approved_by_name=get_val("select CdDesc from codes where CdCode='$sel_rmkby' and CdType='RB' limit 1","CdDesc");

date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");
echo $header = '<table style="width: 100%;">
            <tr>
                <td width="10%">
                        <img src="../shared/images/logo_muhs.png" height="75" width="100" class="img" class="img-responsive">
                </td>
                <td align="left" colspan="0" width="90%">
                        <div style="padding-bottom:05px !important;font-size:21px;font-family: mangal;">महाराष्ट्र आरोग्य विज्ञान विद्यापीठ, नाशिक</div>
                        <div style="padding-bottom:05px !important;font-size:18x;">MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</div>
                        <div style="padding-bottom:05px !important;font-size:13px;font-family: mangal;">दिंडोरी रोड,म्हसरूळ, नाशिक ४२२००४</div>
                        <div style="padding-top:05px !important;font-size:12px;">Dindori Road, Mhasrul, Nashik - 422004</div>
                </td>
            </tr>
        </table>
        <br>
        <table width="100%">
            <tr>
                <th colspan="3"  style="text-transform: uppercase;">Unapproved Student List</th>
            </tr>
            <tr>
                <td  width="30%"><b>Session :</b>'.$SnName.'</td>
                <td><b>Faculty : </b>'.$faculty_name.'</td>
                <td width="50%"><b>Approved By :</b>'.$approved_by_name.'</td>
            </tr>
        
        </table>';
$footer = '<table width="100%"  style="border:0px !important;">
    <tr>
        <td width="33%" style="border:0px !important;"></td>
        <td width="33%" style="text-align: center; border:0px !important;">Page {PAGENO}/{nbpg}</td>
        <td width="33%" style="text-align: right; border:0px !important;">Print Date:'.$date.'</td>
    </tr>
</table>';
$mpdf->SetHTMLHeader($header);

$mpdf->SetHTMLFooter($footer);

$Arrsel_college=explode("|",$sel_college);
$m_sel_course=explode('|', $sel_course);

?>
<html>
<head>
<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 5px;
    font-size: 12px;
}
</style>
</head>
<body>
<?
$PageBrk=0; $i=1;
$ArrQuotId=array();
$ArrQuotName=array();
$ArrStateId=array();
$ArrStateName=array();
$ArrCateId=array();
$ArrCateName=array();
$ArrAdmCateId=array();
$ArrAdmCateName=array();
$ArrEntId=array();
$ArrEntName=array();
foreach($Arrsel_college as $CgId)
{
    $clg_name=get_val("select concat(CgCode,'-',CgName) as clg from Colleges where CgId='$CgId' limit 1","clg");
	foreach($m_sel_course as $CoId)
    {
        $course_name=get_val("select CoName from Courses where CfCoId='$CoId' limit 1","CoName");
        $intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' And CfCoId='$CoId' And CfCgId='$CgId'","Intake");
        if($sel_rmkby=='' and $_SESSION['CgCode']){ $QueryCond="(CfApprovStat='N' or CfApprovStat='')";}
		elseif($sel_rmkby=='C' and $_SESSION['CgCode']){$QueryCond="(CfApprovStat='CR' or CfApprovStat='VCR')";}
		elseif($fact_login=='R2' and $sel_rmkby==''){$QueryCond=" CfApprovStat='C'";}
		elseif($fact_login=='R2' and $sel_rmkby=='F'){$QueryCond="(CfApprovStat='FR' or CfApprovStat='VFR')";}
		elseif($scrut_login=='R3' and empty($sel_rmkby)){$QueryCond=" CfApprovStat='C'";}
		elseif($scrut_login=='R3' and $sel_rmkby=='S'){$QueryCond="(CfApprovStat='SR' or CfApprovStat='VSR')";}
		elseif($hod_login=='R4' and $sel_rmkby==''){$QueryCond=" CfApprovStat='S'";}
		elseif($hod_login=='R4' and $sel_rmkby=='H'){$QueryCond="(CfApprovStat='HR' or CfApprovStat='VHR')";}
		elseif($sel_rmkby!=''){$QueryCond=" (CfApprovStat='".$sel_rmkby."R' or CfApprovStat='V".$sel_rmkby."R')";}

		if($sel_rmkby=='CF'){ $QueryCond="CfCoId!=''";}
					
		if($sel_rmkby=='CF')
		{ 
			$QuertCouCondi=" and CfCoId='$CoId'";
		}
		else
		{
			$QuertCouCondi=" and CfCoId='$CoId' and stage4='yes' ";
        }
        
        $sql="select FormNo,Name,Father,CfLastName,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date, CfAdmiDate,CfQuotaId,CfState,Branch,CfCoId,stage4,FullName from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session' and RgNo='' $QuertCouCondi  and CgId='$CgId' and $QueryCond order by FullName ,Name asc";
        $ResGetStud=fexecute($sql);
        $IsData=mysqli_num_rows($ResGetStud);
        if($IsData!=0)
        {
            $PageBrk++;
            if($PageBrk!='1'){ ?><pagebreak></pagebreak><?}
            ?>
             <table class="table table-bordered"  width="100%">
                <tr>
					<th colspan="7" style="text-align:left;font-size:14px !important;">College Name: <? echo $clg_name;?> </th>
					<th colspan="7" style="text-align:left;font-size:14px !important;">Course Name: <? echo $course_name;?> </th>
                </tr>
                <tr>
                    <th align="left">Sr.No.</th>
                    <!-- <th align="left">Subject </th> -->
                    <th align="left">Student Name</th>
                    <th align="left">Gender</th>
                    <th align="left">Birthdate</th>
                    <th align="left">Admission Date</th>
                    <th align="left">Quota</th>
                    <th align="left">Domicile State</th>
                    <th align="left">Student Category</th>
                    <th align="left">Admission Category</th>
                    <th align="left">CET Type</th>
                    <th align="left">CET Marks</th>
                    <?if($sel_level == '2'){?>
                    <th align="left">Marks in English</th>
                    <th align="left">Marks in Urdu</th>
                    <th align="left">Marks in Physics</th> 
                    <th align="left">Marks in Chemistry</th>  
                    <th align="left">Marks in Biology</th> 
                    <? } 
                    if($sel_rmkby!='CF')
                    { ?> 
                    <th align="left">Total Marks (PCB / PCBE /Maths / Comp)</th>
                    <th align="left">Caste Certificate</th>
                    <th align="left">Caste Validity Certificate</th>
                    <th align="left">Non Creamy layer Certificate</th>
                    <th align="left">Eligibility</th>
                    <th align="left">Registration & Eligibility Fees</th>
                    <? }?>    
                </tr>

                <?
               $CountOfGrant=0;$NotGrantedCount=0;
                while($GetResult=farray_fetch($ResGetStud)) 
                {
                    extract($GetResult);
                    $stu_dob=substr($BirthDate,0,10);
                    $stu_dob1 = date("d-m-Y", strtotime($stu_dob));
                    $admi_date = date("d-m-Y", strtotime($CfAdmiDate));
                    

                    if(in_array($CfQuotaId, $ArrQuotId))
                    {
                        $IndexForQuota=array_search($CfQuotaId, $ArrQuotId);
                        $QuotaName=$ArrQuotName[$IndexForQuota];
                    }
                    else 
                    {
                        $QuotaName=get_val("Select QuotaName from " . TABLE_QUOTA . " where QuotaId='$CfQuotaId'  limit 1","QuotaName");
                        $ArrQuotId[]=$CfQuotaId;
                        $ArrQuotName[]=$QuotaName;
                    }
                    
                    
                    if(in_array($CfState, $ArrStateId))
                    {
                        $IndexForState=array_search($CfState, $ArrStateId);
                        $domicile=$ArrStateName[$IndexForState];
                    }
                    else 
                    {
                        $domicile=get_val("Select StateName from " . TABLE_STATE . " where StateId='$CfState'","StateName");
                        $ArrStateId[]=$CfState;
                        $ArrStateName[]=$domicile;
                    }
                   

                    if(in_array($Caste, $ArrCateId))
                    {
                        $IndexForCate=array_search($Caste, $ArrCateId);
                        $StuCatName=$ArrCateName[$IndexForCate];
                    }
                    else 
                    {
                        $StuCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$Caste' limit 1","CatCode");
                        $ArrCateId[]=$Caste;
                        $ArrCateName[]=$StuCatName;
                    }
                    
                    if(in_array($CfAdmiCate, $ArrAdmCateId))
                    {
                        $IndexForAdmCate=array_search($CfAdmiCate, $ArrAdmCateId);
                        $AdmiCatName=$ArrAdmCateName[$IndexForAdmCate];
                    }
                    else 
                    {
                        $AdmiCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$CfAdmiCate' limit 1","CatCode");
                        $ArrAdmCateId[]=$CfAdmiCate;
                        $ArrAdmCateName[]=$AdmiCatName;
                    }
                   
                    
                    if(in_array($CfCetType, $ArrEntId))
                    {
                        $IndexForEnt=array_search($CfCetType, $ArrEntId);
                        $EntShName=$ArrEntName[$IndexForEnt];
                    }
                    else 
                    {
                        $EntShName=get_val("select EntName from ". TABLE_EntranceExm ." where EntId='$CfCetType' limit 1","EntName");
                        $ArrEntId[]=$CfCetType;
                        $ArrEntName[]=$EntShName;
                    }
                    

                    
                    ?>
                    <tr>
                        <td style="text-align:center"><?php echo $i++;?></td>
                        <td><?php if(empty($FullName)){echo $CfLastName.' '. $Name .' '.$Father;}else{ echo $FullName;} ?></td>
                        <td style="text-align:center"><?php if($Sex=='M'){ echo "Male";}elseif($Sex=='F'){echo "Female";}elseif($Sex=='T'){echo "TransGender";}?></td>
                        <td align="center"><?php echo $stu_dob1; ?></td>
                        <td align="center"><?php echo $admi_date; ?></td>
                        <? if($LevelId!='8'){?>
                        <td align="center"><?php echo $QuotaName; ?></td>
                        <? }?>
                        <td align="center"><?php echo $domicile; ?></td>
                        <td align="center"><?php echo $StuCatName; ?></td>
                        <td align="center"><?php echo $AdmiCatName; ?></td>
                        <? if($LevelId!='8'){?>
                        <td><?php echo $EntShName; ?></td>
                        <td align="center"><?php echo $CfCetMk; ?></td>
                        <? }?>
                        <?if($sel_level == '2')
                        {?>
                            <td><?php echo $CfEngliMk;?></td>
                            <td><?php echo $CfUrduMk;?></td>
                            <td><?php echo $CfPhyMk;?></td>
                            <td><?php echo $CfChemMk;?></td>
                            <td><?php echo $CfBioMk;?></td><? 
                        } 
                        if($sel_rmkby!='CF')
                        {?>
                            <td><?php echo $CfPcbMk;?></td>
                            <td><?php echo $CfCastCert;?></td>
                            <td><?php echo $CfCastVal;?></td>
                            <td><?php echo $CfCrmLayr;?></td>
                            <td><?php echo $CfIsProv;?></td>
                            <td><?php echo $CfRegElgFee;?></td><? 
                        }?>
                    </tr>
                    <?
                }
                ?>
             </table>
             <br>   
             <table class="table table-bordered"  width="100%">
                    <tr style="font-weight:bold">
                        <td>Intake : <?echo $intake;?></td>
                        <td>Admitted : <?echo $IsData;?></td>
                        <td>Vacant Seats : <?echo $vacant=($intake - $IsData);?></td>
                    </tr>
                </table> <br>
                <table width="100%" border="1" id="myTable" class="table mytable table-hover table-bordered table-inverse" style="margin-top:10px;font-weight:bold">
                    <tr><td colspan="3">Summary Report</td></tr>
                    <tr>
                        <td>College Intake : <?echo $intake;?></td>
                        <td>College Admitted Student : <?echo $IsData;?></td>
                        <td>Vacant Seats : <?echo $vacant=($intake - $IsData);?></td>
                    </tr>
                        
                    <!-- <tr>
                        <td>Eligibility Cancelled : 0</td>
                        <td>Eligibility Not Granted : <?echo $NotGrantedCount;?></td>
                        <td colspan="2">Eligibility Proposal accepted as per Court Order : 0</td>
                    </tr> -->
                </table>   
            <?
        }
    }
}
?>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean(); 
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit; 
?>