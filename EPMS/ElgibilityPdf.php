<?
ini_set('max_execution_time', '30000'); //300 seconds = 5 minutes
ini_set('display_errors', 1);
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','LEGAL-L','','',5,5,50,25,10,10);
$mpdf->SetDisplayMode('fullpage');
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true;
?>
<style type="text/css">
     table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style><?
extract($_POST);
$AcadSesName=GetSnName($sel_session);
if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>Eligibilty Criteria</h4></td>
</tr>
</tbody>
</table>
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td width="20%" ><b>Academic Year: </b>'.$AcadSesName.'</td>
</tr>
</tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
$SqlLvl="SELECT LevelId,LevelDesc FROM `CtCourseLevel`";
$ResSqlLvl=fexecute($SqlLvl);
$ArrLvlDesc=array();
while($GetLvl=farray_fetch($ResSqlLvl))
{
    extract($GetLvl);
    $ArrLvlDesc[$LevelId]=$LevelDesc;
}

$Sqlcodes="SELECT CdId,CdDesc,CdType FROM `codes` where CdType in ('QUALI_TYP','ADM_TYPE')";
$ResSqlcodes=fexecute($Sqlcodes);
$ArrCdDesc=array();
$ArrADM_TYPE=array();
while($GetCodes=farray_fetch($ResSqlcodes))
{
    extract($GetCodes);
    if($CdType=='QUALI_TYP'){  $ArrCdDesc[$CdId]=$CdDesc; }
    elseif($CdType=='ADM_TYPE'){  $ArrADM_TYPE[$CdId]=$CdDesc; }
   
}
$SqlFac="SELECT CfFacId,FcDesc FROM `Faculty` where EntryStat='1'";
$ResFac=fexecute($SqlFac);
while ($FacData=farray_fetch($ResFac)) 
{
    extract($FacData);
    $SqlCourse="SELECT CfCoId,CoName,CoCode FROM `Courses` where CfFcId='$CfFacId' and EntryStat='1'";
    $ResCourse=fexecute($SqlCourse);
    while ($CourseData=farray_fetch($ResCourse)) 
    {
        extract($CourseData);
        $SqlBranch="SELECT CfBrId,branch_name FROM `branch` where CfCoId='$CfCoId' and IsActive='1'";
        $ResBranch=fexecute($SqlBranch);
        while ($BranchData=farray_fetch($ResBranch)) 
        {
            extract($BranchData);
            
            $SqlExam="SELECT EmSrNo,EmName FROM `Exams` where CfBrId='$CfBrId' and CfCoId='$CfCoId' and EntryStat='1'";
            $ResExam=fexecute($SqlExam);
            while ($ExamData=farray_fetch($ResExam)) 
            {
                extract($ExamData);
		       	$GetSqlCoursesElg="SELECT ElgCoLevel,ElgCoCode,ElgCoShName,ElgCoName,ElgCoPId,ElgCoGrpCode,ElgCoId,ElgCoType,ElgCoAdmMode FROM `CoursesElg` where ElgCoSnNo='$sel_session' and AdmCoId='$CfCoId' and AdmBrId='$CfBrId' and AdmEmSrNo='$EmSrNo' and ElgCoStat='1' and EntryStat='E' ";
		        $ResGetCoursesElg=fexecute($GetSqlCoursesElg);
		        $ElgCount=fnum_rows($ResGetCoursesElg);
		        
		        if ($ElgCount!=0) 
		        {
		        ?>
	            <!-- <table  width="100%" style="border-collapse: collapse;">
	                <tr>
	                    <td align="left"><b>Faculty Name :</b><?echo $FcDesc;?> </td>
	                    <td align="left"><b>Course Name : </b><?echo $CoName;?></td>
	                    <td align="left"><b>Branch Name : </b><?echo $branch_name;?></td>
	                    <td align="left"><b>Exam Name : </b><?echo $EmName;?></td>
	                </tr>
	            </table> -->
		        <?
		        unset($ElgCoGrpCode);
		        unset($ElgCoAdmMode);
		        unset($ArrElgCoGrpCode);
		        unset($ArrElgCoCode);
		        unset($ArrElgCoLevel);
		        unset($ArrElgCoId);
		        unset($ArrElgCoType);
		        unset($ArrElgCoPId);
		        unset($ArrElgCoAdmMode);
		        unset($ArrElgCoName);
		        while($GetCoursesElg=farray_fetch($ResGetCoursesElg))
		        {
		            extract($GetCoursesElg);
		            $ElgCoGrpCode=array_filter(explode('|',$ElgCoGrpCode));
		           // $ElgCoAdmMode=array_filter(explode('|',$ElgCoAdmMode));
		            foreach($ElgCoGrpCode as $ElgGrp)
		            {
		                $ArrElgCoGrpCode[]=$ElgGrp;
		                $ArrElgCoAdmMode[]=$ElgCoAdmMode;
		                $ArrElgCoCode[]=$ElgCoCode;
		                $ArrElgCoLevel[]=$ElgCoLevel;
		                $ArrElgCoName[]=$ElgCoName;
		                $ArrElgCoId[]=$ElgCoId;
		                $ArrElgCoType[]=$ElgCoType;
		                $ArrElgCoPId[]=$ElgCoPId;
		            }

		        }
		        $ArrUniqGrp=array_unique($ArrElgCoGrpCode);
		        sort($ArrUniqGrp);
	                ?>
	                <table border="1" width="100%" style="border-collapse: collapse;">
	                    <thead>
	                        <tr>                        
	                        <th width="5%" style="text-align:center;">Sr No</th>
	                        <th width="7%" align="left">Group</th>
	                        <th align="left"><b>Faculty Name </b></th>
	                        <th align="left"><b>Course Code </b></th>
	                    	<th align="left"><b>Course Name  </b></th>
	                    	<th align="left"><b>Branch Name  </b></th>
	                    	<th align="left"><b>Exam Name </b></th>
	                        <th align="left">Eligibilty </th>
	                        
	                        </tr>

	                    </thead>
	                    <tbody>
	                    <?$A=1;
	                    
	                    foreach($ArrUniqGrp as $KeyGrp => $UniGrp)
	                    { 
	                        unset($UniqCoLvl);
	                        unset($UniqCoCode);
	                        unset($UniqCoName);
	                        unset($UniqElgCoAdmMode);
	                        unset($UniqCoId);unset($UniqCoTyp); unset($UniqCoPId);
	                        unset($UniqCoId);unset($UniqCoTyp); unset($UniqCoPId);
	                        foreach($ArrElgCoGrpCode as $KeyGrpCode => $GrpCode)
	                        {
	                            if($GrpCode==$UniGrp)
	                            {
	                                $UniqCoLvl[]=$ArrElgCoLevel[$KeyGrpCode];
	                                $UniqCoCode[]=$ArrElgCoCode[$KeyGrpCode];
	                                $UniqCoName[]=$ArrElgCoName[$KeyGrpCode];
	                                $UniqCoId[]=$ArrElgCoId[$KeyGrpCode];
	                                $UniqCoTyp[]=$ArrElgCoType[$KeyGrpCode];
	                                $UniqCoPId[]=$ArrElgCoPId[$KeyGrpCode];
	                                $UniqElgCoAdmMode[]=$ArrElgCoAdmMode[$KeyGrpCode];
	                                
	                            }
	                        }
	                        
	                       ?>
	                        <tr>
	                            <td rowspan="<? echo count($UniqCoLvl)+1; ?>" align="center"><? echo $A++;?></td>
	                            <td rowspan="<? echo count($UniqCoLvl)+1; ?>"><? echo "Group - ".$UniGrp;?></td>
	                        </tr>
	                        <?foreach($UniqCoLvl as $KeyUniq=> $CoLvl)
	                        {
	                            $ElgCoAdmMode=array_filter(explode('|',$UniqElgCoAdmMode[$KeyUniq]));
	                            ?>
	                            <tr>
	                                <td><? echo $FcDesc;//$ArrLvlDesc[$CoLvl];?></td>
	                                <td><? echo $CoCode;//$ArrLvlDesc[$CoLvl];?></td>
	                                <td><? echo $CoName;//foreach($ElgCoAdmMode as $AdmMode){ echo $ArrADM_TYPE[$AdmMode]; echo "<br>";}?></td>
	                                <td><? echo $branch_name; //echo $ArrCdDesc[$UniqCoTyp[$KeyUniq]];?></td>
	                                <td align="left"><? echo $EmName;//echo $UniqCoCode[$KeyUniq];?></td>
	                                <td><? echo $UniqCoName[$KeyUniq];?></td>
	                                
	                            </tr>
	                        <?}
	                    } if(sizeof($ArrUniqGrp)==0){ ?>
	                        <tr>
	                            <td colspan="7"><p style="color: red;">No Records Found..!</p></td>
	                        </tr><?}?>
	                    </tbody>
	                </table><br><?
	            }
            }
        }
    }
}

$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>