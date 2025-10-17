<?
ini_set('display_errors', 1);
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',5,5,40,25,10,10);
$mpdf->SetDisplayMode('fullpage');
extract($_POST);

if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}

/* if($sel_course=='All Courses'){echo "All";}else{echo "hi";} */
$AcadSesName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
$FacName=GetMasterName('Faculty',$sel_faculty);
$CoName=GetMasterName('Courses',$sel_course);
$BrName=GetMasterName('branch',$sel_branch);
$EmName=GetMasterName('Exams',$EmId);
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1",'CgName');
$ExmSrNo=GetExmSrNo($ExmId);
$SnSrNo=GetSnSrNo($sel_session);
$condiLevelId=" CfLevelId IN ( '" . implode($sel_level, "', '") . "' )";
$Arrcoid=explode(" ",$sel_course);
print_r($Arrcoid);
$SqlCoType="select * from CtCoType";
$ResCoType=fexecute($SqlCoType);
unset($ArrCTypeId); unset($ArrCoType);
while($GetCotype=farray_fetch($ResCoType))
{
extract($GetCotype);
$ArrCTypeId[]=$CTypeId;
$ArrCoType[]=$CoType;
}
/* if (in_array($sel_course, $Arrcoid)){echo "All";}else {echo "id";} */
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<thead>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>Coursewise Admitted Student Statistics</h4></td>
</tr>
</thead>
</table>
<table border="1" width="100%" style="border-collapse: collapse;">
<thead>
<tr>
    <td width="20%" ><b>Academic Year: </b>'.$AcadSesName.'</td>
    <td width="30%" ><b>Faculty: </b>'.$FacName.'</td>
</tr>
</thead>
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
$ArrayOfCourse=array_filter(explode('|',$sel_course));
foreach($ArrayOfCourse as $Index2 => $SingleCourse)
{
    $CoName=get_val("select CoName from Courses where CfCoId='$SingleCourse' limit 1","CoName");
    echo "<font><b>Course Name: </b>".$CoName." <br><br>";
    ?>
    <!-- Course wise Statistic Report -->
    <table border="1" width="100%" style="border-collapse: collapse;">
        <thead>
            <tr>
                <td width="10%" align="center"><b>Total Colleges</b></td>
                <td width="10%" align="center"><b>Intake</b></td>
                <td width="15%" align="center"><b>Admitted Student</b></td>
                <td width="15%" align="center"><b>Boys Student</b></td>
                <td width="15%" align="center"><b>Girls Student</b></td>
            </tr>
        </thead>
        <tbody>
            <?
            $sqlCocol="select CfCgId,Intake from cocolleges where SnNo='$sel_session' and $condiLevelId  And CfCoId='$SingleCourse' and CfCgId in (SELECT CgId FROM `Colleges` where CfCgAffTo='1' and CfCgAffStat='CA' and EntryStat='1') and EntryStat='1' group by CfCgId,CfCoId,SnNo  order by CfCgId asc";
            $Res=fexecute($sqlCocol);unset($ArrOfCfCgId);unset($ArrOfIntake);unset($ArrOfAdmited);unset($ArrOfBoys);unset($ArrOfGirls);
            while($dataCfCg=farray_fetch($Res))
            {
                extract($dataCfCg);
                $ArrOfCfCgId[]=$CfCgId;
                $ArrOfIntake[]=$Intake;
                $ArrOfAdmited[]=get_val("select count(*) as num from icrregnforms where CgId='$CfCgId' and CfCoId='$SingleCourse' and BatchNo='$sel_session' and EmId!='0'","num");
                $ArrOfBoys[]=get_val("select count(*) As TotBoys from icrregnforms where BatchNo='$sel_session' AND CfSnSrNo='$SnSrNo' AND CfFcId='$sel_faculty' AND CfCoId='$SingleCourse' AND Sex='M' and CgId='$CfCgId' ","TotBoys");
                $ArrOfGirls[]=get_val("select count(*) As TotGirls from icrregnforms where BatchNo='$sel_session' AND CfSnSrNo='$SnSrNo' AND CfFcId='$sel_faculty' AND CfCoId='$SingleCourse' AND Sex='F' and EmId!='0' and CgId='$CfCgId'","TotGirls");

            }
            $TotalCollege=sizeof(array_unique($ArrOfCfCgId));
            $TotalIntake=array_sum($ArrOfIntake);
            $AdmittedStud=array_sum($ArrOfAdmited);
            ?>
            <tr>		
                <td  align="center"><? echo $TotalCollege;?></td>
                <td  align="center"><? echo $TotalIntake; ?></td>
                <td  align="center"><? echo $AdmittedStud; ?></td>
                <td  align="center"><? echo $TotalBoys=array_sum($ArrOfBoys); ?></td>
                <td  align="center"><? echo $TotalGirls=array_sum($ArrOfGirls); ?></td>
            </tr>
        </tbody>
    </table><br><br>

    <!-- ends CourseWise Stat report -->

    <!-- College Type Statistic Report -->
    <table border="1" width="100%" style="border-collapse: collapse;">
        <thead>
            <tr>
                <td width="10%"><b>College Type</b></td>
                <td width="10%" align="center"><b>Total Colleges</b></td>
                <td width="10%" align="center"><b>Intake</b></td>
                <td width="15%" align="center"><b>Admitted Student</b></td>
                <td width="15%" align="center"><b>Boys Student</b></td>
                <td width="15%" align="center"><b>Girls Student</b></td>
            </tr>
        </thead>
        <tbody>
            <?
            foreach($ArrCTypeId as $Keyval=>$SingleCtType)
            {
                $CtTypeName=$ArrCoType[$Keyval];
                //$ClgCount=get_val("select count(*) as clgcnt from Colleges where CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfCoId='$SingleCourse' and $condiLevelId) and CfCgType='$SingleCtType' and EntryStat='1' and CfCgAffTo='1' and CfCgAffStat='CA' limit 1","clgcnt");
                
                $sqlCocol="select distinct(CfCgId) as CgIdN,Intake as IntakeN from cocolleges where SnNo='$sel_session' and $condiLevelId  And CfCoId='$SingleCourse' and CfCgId in (SELECT CgId FROM `Colleges` where CfCgAffTo='1' and CfCgAffStat='CA' and CfCgType='$SingleCtType') and EntryStat='1'";
                $Res=fexecute($sqlCocol);unset($ArrOfCfCgId);unset($ArrOfIntake);
                while($dataCfCg=farray_fetch($Res))
                {
                    extract($dataCfCg);
                    $ArrOfCfCgId[]=$CgIdN;
                    $ArrOfIntake[]=$IntakeN;

                }
                $ClgIntake=array_sum($ArrOfIntake);
                $ClgCount=sizeof(array_unique($ArrOfCfCgId));
                if($ClgIntake==''){$ClgIntake='0';}
                
                $AdmittedStud=get_val("select count(*) as AdmStud from icrregnforms where BatchNo='$sel_session'  and CfFcId='$sel_faculty' and CfCoId='$SingleCourse' and CgId in (select CgId from Colleges where CfCgType='$SingleCtType' and CfFcId= '$sel_faculty' and CfCgAffTo='1' and CfCgAffStat='CA') limit 1","AdmStud");

                $AdmittedBoys=get_val("select count(*) as AdmBoys from icrregnforms where BatchNo='$sel_session'  and CfFcId='$sel_faculty' and CfCoId='$SingleCourse' and Sex='M' and CgId in (select CgId from Colleges where CfCgType='$SingleCtType' and CfFcId= '$sel_faculty' and CfCgAffTo='1' and CfCgAffStat='CA') limit 1","AdmBoys");

                $AdmittedGirls=get_val("select count(*) as AdmGirls from icrregnforms where BatchNo='$sel_session'  and CfFcId='$sel_faculty' and CfCoId='$SingleCourse' and Sex='F' and CgId in (select CgId from Colleges where CfCgType='$SingleCtType' and CfFcId= '$sel_faculty' and CfCgAffTo='1' and CfCgAffStat='CA') limit 1","AdmGirls");

                ?>
                <tr>
                    <td><?echo $CtTypeName;?></td>
                    <td align="center"><?echo $ClgCount;?></td>
                    <td align="center"><?echo $ClgIntake;?></td>
                    <td align="center"><?echo $AdmittedStud;?></td>
                    <td align="center"><?echo $AdmittedBoys;?></td>
                    <td align="center"><?echo $AdmittedGirls;?></td>
                </tr>
                <?
            }
            ?>
        </tbody>
    </table><br><br>
    <!-- ends College Type Stat report -->

     <!-- Domination Statistic Report -->
    <table border="1" width="100%" style="border-collapse: collapse;">
        <thead>
            <tr>
            <td><b>Parameter</b></td>
            <td align="center"><b>Total Colleges</b></td>
            <td align="center"><b>Admitted Student</b></td>
            </tr>
        </thead>
        <tbody>
            <tr>
            <td><b>Other than Maharashtra Student(OMS)</b></td>

            <td align="center"><? echo $tot_oms=get_val("select count(*) as num from cocolleges where SnNo='$sel_session' And CfCoId='$SingleCourse' and CfCgId in (select CgId from icrregnforms where BatchNo='$sel_session' and CfCoId='$SingleCourse' and CfDomicile='OMS' ) and $condiLevelId and EntryStat='1' and CfCgId in (select CgId from cocolleges where CfCgAffTo='1' and CfCgAffStat='CA') ","num"); ?></td>

            <td align="center"><?echo $Admtd_studentOms=get_val("select count(*) As StuCnt from icrregnforms where BatchNo='$sel_session' AND CfSnSrNo='$SnSrNo' AND CfFcId='$sel_faculty' AND CfCoId='$SingleCourse' AND CfDomicile='OMS'","StuCnt"); ?></td>
            </tr>

            <tr>
                <td><b>Non-Resident of Indian Student(NRI)</b></td>
                <td align="center"><? echo $tot_NonRes=get_val("select count(*) as Count from cocolleges where SnNo='$sel_session' And CfCoId='$SingleCourse' and CfCgId in (select CgId from icrregnforms where BatchNo='$m_sel_session' and CfCoId='$SingleCourse' and Nation='O') and $condiLevelId and EntryStat='1' and CfCgId in (select CgId from cocolleges where CfCgAffTo='1' and CfCgAffStat='CA')","Count");  ?></td>
				<td align="center"><?echo $Admtd_studentNon=get_val("select count(*) As StuCntNon from icrregnforms where BatchNo='$sel_session' AND CfSnSrNo='$SnSrNo' AND CfFcId='$sel_faculty' AND CfCoId='$SingleCourse' AND Nation='O'","StuCntNon"); ?></td>
            </tr>

        </tbody>
    </table><br><br>
    <!-- ends Domination Stat report -->

    <table border="1" width="100%" style="border-collapse: collapse;">
        <thead>
            <tr>
                <td ><b>Category</b></td>
                <td  align="center"><b>Total</b></td>
                <td  align="center"><b>Girls</b></td>
                <td align="center"><b>PWD Total</b></td>
                <td  align="center"><b>PWD Girls</b></td>
                <td  align="center"><b>Boys</b></td>
            </tr>
        </thead>
        <tbody>
            <?
             $sql2="select DISTINCT (Caste) from icrregnforms where BatchNo='$sel_session' and CfSnSrNo='$SnSrNo' and CfFcId='$sel_faculty' and CfCoId='$SingleCourse'";
             $result2=fexecute($sql2);
             while ($rows=farray_fetch($result2)) 
             {
                extract($rows);

                $categoty=get_val("select CatCode from CtCatMaster where CatId='$Caste' and PCatId='0' and IsActive='1'","CatCode");
                
                $tot_caste=get_val("select count(*) as num from icrregnforms where BatchNo='$sel_session' and CfSnSrNo='$SnSrNo' and CfFcId='$sel_faculty' and CfCoId='$SingleCourse' and Caste='$Caste'","num");
                
                $tot_girls=get_val("select count(Sex) as num from icrregnforms where BatchNo='$sel_session' and CfSnSrNo='$SnSrNo' and CfFcId='$sel_faculty' and CfCoId='$SingleCourse'and Sex='F' and Caste='$Caste'","num");
                
                $tot_pwd=get_val("select count(PhyHand) as num from icrregnforms where BatchNo='$sel_session' and CfSnSrNo='$SnSrNo' and CfFcId='$sel_faculty' and CfCoId='$SingleCourse' and PhyHand='y'","num");
                
                $tot_pwdgls=get_val("select count(*) as num from icrregnforms where BatchNo='$sel_session' and CfSnSrNo='$SnSrNo' and CfFcId='$sel_faculty' and CfCoId='$SingleCourse' and PhyHand='y' and Sex='F'","num");

                $tot_boys=get_val("select count(Sex) as numboys from icrregnforms where BatchNo='$sel_session' and CfSnSrNo='$SnSrNo' and CfFcId='$sel_faculty' and CfCoId='$SingleCourse'and Sex='M' and Caste='$Caste'","numboys");
                ?>
                <tr>
					<?if($categoty!=''){ ?>
					<td style="text-align:left;"><?echo $categoty;?></td>
					<td align="center"><?echo $tot_caste;?></td>
					<td align="center"><?echo $tot_girls;?></td>
					<td align="center"><?echo $tot_pwd;?></td>
					<td align="center"><?echo $tot_pwdgls;?></td>
					<td align="center"><?echo $tot_boys;?></td>
					<? } ?>
				</tr>
                <?
             }
            ?>
        </tbody>
    </table><br><br>
    <?
}
?>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>