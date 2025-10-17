<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$date=date("d-m-y h:i:s A");
extract($_POST);
$CgId=$_SESSION['CgId'];

$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$AcadSelFaculty'","FcDesc");
$co_name=get_val("select CoName from Courses where CfCoId='$AcadCourse' limit 1", "CoName");
$DeptName=get_val("select DeptName from CtDeptMaster where DeptFac='$AcadSelFaculty' and DeptId='$sel_dept' limit 1","DeptName");
$AcadEsName=get_val("select EsName from CtAcadSub where CfFacId='$AcadSelFaculty' and CfCoId='$AcadCourse' and DeptId='$sel_dept' and Id='$AcadSubId' limit 1","EsName");

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,1,65,15,5,6);
$mpdf->SetDisplayMode('fullpage');
$br_name=get_val("select branch_name from branch where CfBrId='$sel_branch' limit 1", "branch_name");
$footer = '<table width="100%" style="border:0px !important;margin-top:15%;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
$header=file_get_contents("../shared/pdf_header.php");

$header=$header.'<table width="100%"  style="border:1px !important;" cellpadding=3 cellspacing=3>
        <tr>
            <td style="text-align:center;font-weight:bold;font-size:14px !important;" colspan="2"> Academic Subject Details List </td>
        </tr>
        <tr>
            <td style=" border:1px !important;font-weight:bold"> Academic Year: '.$SessionName.'</td>
            <td style=" border:1px !important;font-weight:bold">Faculty: '.$faculty_name.'</td>
        </tr>
        <tr>
                <td style=" border:1px !important;font-weight:bold" > Course: '.$co_name.'</td>
                <td style=" border:1px !important;font-weight:bold;" > Department: '.$DeptName.'</td>
        </tr>
       
    </table>  <hr>';

$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>
<html>
    <head>
    </head>
    <body>
   
        <table  border="1" width="100%" style="border-collapse: collapse;">
            <thead>
            <tr>
                <td><b>Sr No.</b></td>
                <td><b>Academic Subject :</b></td>
                <td><b>Subject Name</b></td>
                <td><b>Exam Name</b></td>
            </tr>
            </thead>
            <tbody>
                
                <?
                $SqlCtAcadtoExmAsgn="select ExmSubId from AcadExmSubAsgn  where AcdSubId='$AcadSubId' and AcadSubStat='1'";
                $resCtAcadtoExmAsgn=fexecute($SqlCtAcadtoExmAsgn); unset($ArrExmEsId);
                while($Asgndata=farray_fetch($resCtAcadtoExmAsgn))
                {
                    $ArrExmEsId[]=$ExmSubId=$Asgndata['ExmSubId'];
                    $SubjectName=get_val("SELECT EsName FROM `ExamSub` where EsId='$ExmSubId' limit 1","EsName");
                   
                }

                $ImplodArrExmEsId="'".implode("','",$ArrExmEsId)."'";
                $count=0;$count1=0;
            ?>
                <tr>            
                    <td rowspan="<? echo sizeof($ArrExmEsId)+1;?>" style="text-align:center;vertical-align: top;"><?echo ++$count;?></td>
                    <td rowspan="<? echo sizeof($ArrExmEsId)+1;?>" style="vertical-align: top;"><? echo $AcadEsName; ?></td>
                </tr>
            <?
                foreach ($ArrExmEsId as $key => $value) 
                {?>
                    <?
                    $sql="SELECT * FROM `ExamSub` where EsId='$value' order by EsId asc ";
                    $res=fexecute($sql);
                    unset($ArrEsParent);unset($ArrEsName);unset($ArrGetExm);unset($ArrGetBranch);unset($ArrGetSub);
                    while($data=farray_fetch($res))
                    {
                        $EsId=$data['EsId'];
                        $EsName=$data['EsName'];
                        $ArrEsName[]=$data['EsName'];
                        $EsParent=$data['EsParent'];
                        $ArrEsParent[]=$data['EsParent'];
                        $EsEmId=$data['EsEmId'];
                        $EsStrId=$data['EsStrId'];
                        $ArrGetExm[]=get_val("SELECT EmName FROM `Exams` where EmId='$EsEmId' and EntryStat='1' limit 1","EmName");
                        $ArrGetBranch[]=get_val("SELECT branch_name FROM `branch` where CfBrId='$EsStrId' and EntryStat='1' limit 1","branch_name");
                        if($EsParent=='0')
                        {?>
                            
                            <tr>
                                <td style="vertical-align: top;">
                                <?
                                foreach ($ArrEsName as $key => $value) 
                                {?>
                                   <?echo ++$count1." ) ".$value;?>  <br> 
                               <? }
                                ?></td>                    
                                <td style="vertical-align: top;">
                                <? 
                                    foreach ($ArrGetExm as $Ekey => $Evalue) 
                                    {
                                       echo $Evalue." ( ".$ArrGetBranch[$Ekey]." )"."<br>";
                                    }
                                ?></td>                    
                            </tr>
                        <?  
                        }
                        else
                        {
                           $GetHeadId=get_val("SELECT EsParent FROM `ExamSub` where EsType='H' and EsName='Theory' and EsId='$EsParent' limit 1","EsParent");

                           $GetExternalId=get_val("SELECT EsParent FROM `ExamSub` where EsId='$GetHeadId'  and EsType='E' and EsName='External' limit 1","EsParent");
                           
                           $ArrGetSub[]=get_val("SELECT EsName FROM `ExamSub` where EsId='$GetExternalId'  and EsType='S'limit 1","EsName"); 
                           ?>
                            <tr>
                                <td style="vertical-align: top;">
                                <?
                                foreach ($ArrEsName as $key => $value) 
                                {?>
                                   <?echo ++$count1." ) ".$ArrGetSub[$key].$value;?>  <br> 
                               <? }
                                ?></td>                    
                                <td style="vertical-align: top;">
                                <? 
                                    foreach ($ArrGetExm as $Ekey => $Evalue) 
                                    {
                                       echo $Evalue." ( ".$ArrGetBranch[$Ekey]." )"."<br>";
                                    }
                                ?></td>                 
                            </tr>
                            
                            <?
                        }
                       
                    }
                
                } 
                ?>
            </tbody>
        </table>
    </body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>