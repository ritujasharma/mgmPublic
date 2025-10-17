<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4-L','','',3,3,60,15,5,5);
$mpdf->SetDisplayMode('fullpage');
ob_start();
require_once("../shared/shared_files.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
extract($_POST);

$para=explode(',',base64_decode($_REQUEST['para']));
$sel_college=$para[4];
if($_SESSION['CgCode'])
{
    $CgCode=$_SESSION['CgCode'];
    $sel_college=get_val("select CgId from colleges where CgCode='$CgCode' limit 1","CgId");
}
else
{
    $CgCode=get_val("select CgCode from colleges where CgId ='$sel_college' limit 1","CgCode");//$sel_college=$_REQUEST['sel_college'];
}

$m_sel_session=$para[0];
$sel_faculty=$para[1];
$sel_course=$para[2];
$sel_rmkby=$para[3];
$sel_level=$para[5];

$SnName=get_val("select concat(SnYear,' - ',SnName) as SnName from Sessions where SnNo='$m_sel_session' limit 1","SnName");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty' limit 1","FcDesc");
$course_name=get_val("select CoName from Courses where CfCoId='$m_sel_course' limit 1","CoName");
$college_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
$approved_by_name=get_val("select CdDesc from codes where CdCode='$sel_rmkby' and CdType='RB' limit 1","CdDesc");

$m_sel_course=explode('|', $sel_course);
$condiCourse=" CfCoId IN ( '" . implode($m_sel_course, "', '") . "' )";

$sql_stud="select Branch from " . TABLE_ICRREGN . " where CgId='$sel_college' and CfCoId='$m_sel_course[0]' and BatchNo='$m_sel_session'";
$result_stud=fexecute($sql_stud);
$count_stud=fnum_rows($result_stud);
unset($ArrBr);
unset($GetIntkCap);

$SqlBr="select distinct CfBrId from branch where CfCoId='$m_sel_course[0]' and CfCoId!=''";
$ResBr=fexecute($SqlBr);
while($fetch=farray_fetch($ResBr))
{
    $CfBrId=$fetch['CfBrId'];
}
$GetIntkCap[]=ChkIntakeLevel($CgCode,$m_sel_session,$m_sel_course[0],$CfBrId);//anuja
$SumIntake=array_sum($GetIntkCap);
$seats=$SumIntake-$count_stud;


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
                <td  width="30%"><b>Session :</b>'.$SnName.'</td><td><b>Faculty : </b>'.$faculty_name.'</td> <td><b>Course : </b>'.$course_name.'</td>
            </tr>
            <tr>
                <td colspan="2"><b>College : </b>'.$college_name.'</td> <td width="50%"><b>Approved By :</b>'.$approved_by_name.'</td>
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
<body><?
    $ArrColg=array_filter(explode('|', $sel_college));
    if(count($m_sel_course)=='1' and count($ArrColg)=='1')
    {?>
        <table class="table"  width="100%">
            <tr>
                <td>Total Seats : <?echo $SumIntake;?></td>
                <td>Admitted Seats : <? echo $count_stud; ?></td>
                <td>Vacant Seats : <?echo $seats;?></td>
            </tr>
        </table><br> <? 
    }
       
        if($sel_rmkby=='' and $_SESSION['CgCode']){ $QueryCond="CfApprovStat='N'";}
        elseif($sel_rmkby=='C' and $_SESSION['CgCode']){$QueryCond="(CfApprovStat='CR' or CfApprovStat='VCR')";}
        elseif($fact_login=='R2' and $sel_rmkby==''){$QueryCond=" CfApprovStat='C'";}
        elseif($fact_login=='R2' and $sel_rmkby=='F'){$QueryCond="(CfApprovStat='FR' or CfApprovStat='VFR')";}
        elseif($scrut_login=='R3' and $sel_rmkby==''){$QueryCond=" CfApprovStat='F'";}
        elseif($scrut_login=='R3' and $sel_rmkby=='S'){$QueryCond="(CfApprovStat='SR' or CfApprovStat='VSR')";}
        elseif($hod_login=='R4' and $sel_rmkby==''){$QueryCond=" CfApprovStat='S'";}
        elseif($hod_login=='R4' and $sel_rmkby=='H'){$QueryCond="(CfApprovStat='HR' or CfApprovStat='VHR')";}
        elseif($sel_rmkby!=''){$QueryCond=" (CfApprovStat='".$sel_rmkby."R' or CfApprovStat='V".$sel_rmkby."R')";}

        if($sel_rmkby=='CF')
        { 
            $QueryCond="CfCoId!=''";//$QueryCond="CfApprovStat=''";
        }
        if($sel_rmkby=='CF')
		{ 
			$QuertCouCondi=" and ". $condiCourse;
		}
		else
		{
			$QuertCouCondi=" and ". $condiCourse . " and stage4='yes' ";
		}
        

        $CgCondi="'".implode("','",explode('|', $sel_college))."'";
        $SqlCoursesMaster="SELECT CoName,CfCoId FROM `Courses` where CfCoId in (select distinct CfCoId from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session' and RgNo=''  $QuertCouCondi and $QueryCond)";
        $ResCoursesMaster=fexecute($SqlCoursesMaster);
        $CoursesMaster=array();
        while($DataCourses=farray_fetch($ResCoursesMaster))
        {
            extract($DataCourses);
            $CoursesMaster[$CfCoId]=$CoName;
        }
        $SqlQuota="Select QuotaName,QuotaId from " . TABLE_QUOTA ." where QuotaId in (select distinct CfQuotaId from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session' and RgNo='' $QuertCouCondi and $QueryCond)";
        $ResSqlQuota=fexecute($SqlQuota);
        $ArrQuotaName=array();
        while($DataResSqlQuota=farray_fetch($ResSqlQuota))
        {
            extract($DataResSqlQuota);
            $ArrQuotaName[$QuotaId]=$QuotaName;
        }
        $SqlState="Select StateName,StateId from " . TABLE_STATE . " where StateId in (select distinct CfState from icrregnforms where BatchNo='$m_sel_session'  and RgNo='' $QuertCouCondi and $QueryCond)";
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
        $SqlEnt="select EntName,EntId from ". TABLE_EntranceExm ." where EntId in (select distinct CfCetType from icrregnforms where BatchNo='$m_sel_session'  and RgNo='' $QuertCouCondi and $QueryCond)";
        $ResSqlEnt=fexecute($SqlEnt);
        $ArrEntName=array();
        while($DataResSqlEnt=farray_fetch($ResSqlEnt))
        {
            extract($DataResSqlEnt);
            $ArrEntName[$EntId]=$EntName;
        }
        
        
        $CustomArr=array("1"=>"Yes","0"=>"No",""=>"NA","2"=>"NA");
       
        foreach ($ArrColg as $key => $Colg) 
        {
            $ColgName=get_val("SELECT CgName FROM `Colleges` where CgId='$Colg' limit 1","CgName"); ?>
            <div>
                <b><span> College Name :  <? echo $ColgName;?></span></b>
                <table class="table table-bordered"  width="100%">
                    <thead>
                        <tr>
                            <th align="center">Sr.No.</th>
                            <th align="left">Subject </th>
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
                            <?if($sel_level == '2')
                            {?>
                                <th align="left">Marks in English</th>
                                <th align="left">Marks in Urdu</th>
                                <th align="left">Marks in Physics</th> 
                                <th align="left">Marks in Chemistry</th>  
                                <th align="left">Marks in Biology</th><?
                            } 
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
                    </thead>
                    <tbody><?
                    
                        $sql="select * from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session' and RgNo='' and CgId='$Colg'  $QuertCouCondi and $QueryCond";
                        $result=fexecute($sql);
                        $i=1;
                        while($fetch=farray_fetch($result))
                        {
                            extract($fetch);
                            $gender=$fetch['Sex'];
                            $stu_dob1=$fetch['BirthDate'];
                            $stu_dob=substr($stu_dob1,0,10);
                            $admi_date1=$fetch['CfAdmiDate'];
                            $CourseName=$CoursesMaster[$CfCoId];
                            $admi_date = date("d-m-Y", strtotime($admi_date1));
                            $stu_dob = date("d-m-Y", strtotime($stu_dob));
                            $domicile=$ArrStateName[$CfState];
                            $StuCatName=$ArrCatCode[$Caste];
                            $AdmiCatName=$ArrCatCode[$CfAdmiCate];
                            $EntShName=$ArrEntName[$CfCetType];
                            $CfCastCert=$CustomArr[$CfCastCert];
                            $CfCastVal=$CustomArr[$CfCastVal];
                            $CfCrmLayr=$CustomArr[$CfCrmLayr];
                            if($CfIsProv=='Y')
                            {
                                $CfIsProv='Provision';
                            }
                            elseif($CfIsProv=='N')
                            {
                                $CfIsProv='Grand';
                            }
                            ?>
                            <tr>
                                <td align="center"><?php echo $i++;?></td>
                                <td><?php echo $CourseName; ?></td>
                                <td><?php  if(empty($FullName)){echo $CfLastName.' '. $Name .' '.$Father;}else{ echo $FullName;}  ?></td>
                                <td><?php if($gender=='M'){ echo "Male";}elseif($gender=='F'){echo "Female";}elseif($gender=='T'){echo "TransGender";}?></td>
                                <td><?php echo $stu_dob; ?></td>
                                <td><?php echo $admi_date; ?></td>
                                <td><?php echo  $ArrQuotaName[$CfQuotaId];; ?></td>
                                <td><?php echo $domicile; ?></td>
                                <td><?php echo $StuCatName; ?></td>
                                <td><?php echo $AdmiCatName; ?></td>
                                <td><?php echo $EntShName; ?></td>
                                <td><?php echo $CfCetMk; ?></td>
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
                            </tr><?
                        }?>
                    </tbody>
                </table>
            </div><br><?
         } ?>     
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