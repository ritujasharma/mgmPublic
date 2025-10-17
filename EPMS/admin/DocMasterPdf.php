<?
require_once("../MPDF/mpdf.php");

ob_start();
require_once("../shared/shared_files.php");
extract($_POST);
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");
$RptName="Document Master";
require_once("../shared/pdf_header.php");
 
if($ctof_lvl=='IC')
{ 
    $mpdf=new mPDF('win-1252','A4','','',5,5,60,15,5,5);
    $mpdf->SetDisplayMode('fullpage');
    $course_name=get_val("select CoName from Courses where CfCoId='$m_sel_course' limit 1","CoName");
    $LevelDesc=GetMasterName("CtCourseLevel",$sel_level);
    $SessionName=get_val("select concat(SnYear,' - ',SnName) as SessionName from Sessions where SnNo='$m_sel_session' limit 1","SessionName");
    $faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty' limit 1","FcDesc");
    $header=$header.' <br>
        <table border="1" style=" border-collapse: collapse; width: 100%;">
            <tr>
                <td colspan="2" style="text-align: center;text-transform:uppercase;font-size:12px; "><b>'.$RptName.' </b></td>
            </tr>
            <tr>
                <td><b>Session Year : '.$SessionName.'</b></td>
                <td><b>Faculty : '.$faculty_name.'</b></td>
            </tr>
            <tr>
                <td colspan="2"><b>Course : '.$course_name.'</b></td> 
            </tr>
        </table>';
 }
else
{ 
    $mpdf=new mPDF('win-1252','A4','','',5,5,40,15,5,5);
    $mpdf->SetDisplayMode('fullpage');
    $header=$header.'<br>
    <table border="1" style=" border-collapse: collapse; width: 100%;">
        <tr>
            <td colspan="2" style="text-align: center;text-transform:uppercase;font-size:12px; "><b>'.$RptName.' </b></td>
        </tr>
    </table>';
 } 
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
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
        table,td
        {
            font-size:12px;
        }
    </style>
</head>
<body>
 
 <table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th width="07%" style="text-align:center">Sr No.</th>
            <th width="56%" style="text-align:left">Document Name  </th>
            <th width="10%" style="text-align:center"> Assigned </th>
            <?if($ActionTyp=='2')
            {?> 
                <th width="10%" style="text-align:center">Compulsory</th>
                <th width="10%">Document Order</th>
                <th width="10%">Is Report</th>
                <th width="10%">Report Order</th>
                <?
            }?>
        </tr>
    </thead><?
    unset($ArrDocId);
    unset($ArrDocOrder);
            $ArrIsReport=$ArrIsReportOrder=array();
    if($ActionTyp=='2' and $ctof_lvl=='CO' and !empty($sel_level) and !empty($sel_session))
    {
        $condi="LevelId='$sel_level' and SnNo='$sel_session' and CoId='0'";
        $sqlAssi="SELECT * FROM ".TABLE_AsignDoc." where $condi";
    }
    if($ActionTyp=='2' and $ctof_lvl=='IC' and !empty($sel_session) and !empty($sel_course))
    {
        $condi="LevelId='0' and SnNo='$sel_session' and CoId='$sel_course'";
        $sqlAssi="SELECT * FROM ".TABLE_AsignDoc." where $condi";
    }
    $resAssi=fexecute($sqlAssi);
    while($Assi=farray_fetch($resAssi)) 
    {
        extract($Assi);  
        $ArrDocId[]=$DocId; 
        $ArrDocOrder[$DocId]=$DocOrder; 
        $ArrIsCompl[$DocId]=$IsCompl; 
        $ArrIsReport[$DocId]=$IsReport; 
        $ArrIsReportOrder[$DocId]=$Reportorder; 
    }

    ?>
    <tbody id="myTableBody">
        <?
            $sql="select * from CtListDoc where DocId in  ( '" . implode($ArrDocId, "', '") . "' )  order by DocId desc";
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data); 
                $IsCompl=$ArrIsCompl[$DocId];?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td><?echo $DocName;?></td>
                    <td align="center"><?
                        if($ActionTyp=='2')///document master
                        {
                        	if(in_array($DocId, $ArrDocId)){ echo "<b>√</b>"; } else { echo "<b>×</b>"; }
                        }?>
                    </td>
                    <?if($ActionTyp=='2')
                    {?>
                        <td align="center"><? if($IsCompl==$DocId){ echo "<b>√</b>";} else { echo "<b>×</b>"; } ?></td>
                       
                        <td align="center"><? echo $ArrDocOrder[$DocId]; ?></td>
                        <td align="center"><? if($ArrIsReport[$DocId]==$DocId){ echo "<b>√</b>";} else { echo "<b>×</b>"; } ?></td> 
                        <td align="center"><? if($ArrIsReport[$DocId]==$DocId){ echo $ArrIsReportOrder[$DocId];} else { echo ""; } ?></td><? 
                    }?>
                </tr><?
            }
            if($count==0)
            {?>
                <tr> <td style="text-align:center;color:red" colspan="3">No Records Found...!</td> </tr> <?
            }?>
    </tbody>
</table>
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