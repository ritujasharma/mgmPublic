<?
session_start();
require_once("../shared/shared_files.php");
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/table_config.php");
require_once("form_post.php");
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");
require_once('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',10,10,45,15,10,10);
$mpdf->SetDisplayMode('real');
ob_start();

$faculty=base64_decode($_REQUEST['d']);
$FcDesc=get_val("select FcDesc from " . TABLE_FACULTY . " where CfFacId='$faculty' limit 1","FcDesc");
$course=base64_decode($_REQUEST['c']);
$CoName=get_val("select CoName from " . TABLE_COURSES . " where CfCoId='$course' limit 1","CoName");
$sel_branch=base64_decode($_REQUEST['b']);
$branch_name=get_val("select branch_name from " . TABLE_BRANCH . " where CfBrId='$sel_branch' limit 1","branch_name");
$EmId=base64_decode($_REQUEST['a']);
$EmName=get_val("select EmName from " . TABLE_EXAMS . " where EmId='$EmId' limit 1","EmName");
function space($val)
{
	for($i=0;$i<$val;$i++)
	{
		echo "&nbsp;";
	}
}

$header = '

<table style="font-size:10px !important;" width="100%" border="0">
	<tr>
		<td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
		<td align="center" colspan="3">
			<h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2>
			<br>
			<h4>List Of Subjects</h4>
		</td>
    </tr>
    <tr>
        <td  style="border:0px;font-size:15px !important;"><b>Faculty: </b>'.$FcDesc.'</td>
        <td  style="border:0px;font-size:15px !important;" ><b>Course: </b>'.$CoName.'</td>
        <td  style="border:0px;font-size:15px !important;" ><b>Branch: </b>'.$branch_name.'</td>
    </tr>
</table>';

$footer = '
<table style="font-size:10px !important;" width="100%" border="0" style="border:0px;">
    <tr>
        <td style="border:0px;font-size:10px !important;" align="left"><b>Page {PAGENO} of {nb}</b></td>
        <td style="border:0px;font-size:10px !important;" align="right"><b>Print Date & Time: </b>'.$date.'</td>
    </tr>
</table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:10px!important;
}

table tr td {
    border-collapse:collapse !important;
    border: 1px solid #c5bfbf !important; 
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}

.block
{
	display: block;
}
</style>
</head>
<body>
    <?
     $B= $sel_course;
     $A=  explode("|",$B);
     $Count=0;
     $SqlCoName="select  distinct(CfCoId) ,CoName from Courses where  CfCoId in ('" . implode($A, "', '") . "') and IsExamDept='1' and CoStat='1'";
     $ResCoName=fexecute($SqlCoName);
     unset($ArrCfCoId); unset($ArrCoName);  unset($AllArrEsName); 
     
     while($GetCoName=farray_fetch($ResCoName))
     {
         extract($GetCoName);
         $ArrCfCoId[]=$CfCoId;
         $ArrCoName[]=$CoName;
     
         $SemSql="select EmId,EmName from Exams where CfCoId='$CfCoId' and EntryStat='1' order by EmSrNo";
         $ResSem=fexecute($SemSql);
         unset($ArrEmId); unset($ArrEmName); unset($ArrEsIdval); unset($ArrEsNameVal); 
         while($GetSem=farray_fetch($ResSem))
         {
             extract($GetSem);
             $ArrEmId[]=$EmId;
             $ArrEmName[]=$EmName;
         }
         $AllArrEmId[]=$ArrEmId;
         $AllArrEmName[]=$ArrEmName;
        //echo "<br>";
     }



     foreach($ArrCfCoId as $Index => $SingleCourse)
     {
         $CourseName=$ArrCoName[$Index];
         ?>
         <table border="1" width="100%" style="border-collapse: collapse;">
         <thead>
             <tr>
                 <td width="4%"><b>Sr No</b></td>
                 <td width="15%" style="text-align: left"><b>Course Name</b></td>
                 <? 
                 foreach($AllArrEmName[$Index] as $Index2 => $SingleEmName)
                 {
                         ?><td style="text-align: left"><b><?echo $SingleEmName;?></b></td>
                         <!--  <td style="text-align: left"><b>Part</b></td> -->
                         <!--  <td style="text-align: left"><b>Head</b></td> -->
                         <?
                 }
                 ?>
             </tr>
         </thead>
        
         <tbody>
         <tr>
            <td align="center" ><? echo ++$Count; ?></td>
            <td  align="left" ><? echo $CourseName; ?></td>      
            <?
            foreach($AllArrEmId[$Index] as $Index3 => $SingleEmId)
            {
                ?>
                <td>
                    <?
                    $SqlExamSub="select EsId, EsName,EsEmId from ExamSub where EsEmId='$SingleEmId' and EsType='S' and EntryStat='1'";
                    $ResExamSub=fexecute($SqlExamSub);
                    unset($AllEsNmPart); unset($AllEsNmHead);
                    while($GetExamSub=farray_fetch($ResExamSub))
                    {
                        extract($GetExamSub);
                        
                        ?><h5 style="padding-top:10%;"><? echo $EsName."<br>"; ?></h5><?
                        $SqlPart= "select EsName, EsId from ExamSub where EsEmId='$SingleEmId' and  EsParent='$EsId' and EsType='E' and EntryStat='1'";
                        $ResPart=fexecute($SqlPart);
                        unset($ArrEsNamePart); unset($ArrEsNameHead);
                        while($GetPart=farray_fetch($ResPart))
                        {
                            extract($GetPart);
                            //echo "<br>".$EsName;
                            $ArrEsNamePart[]=$EsName;
                            $sqlHead="select EsName from ExamSub where EsType='H' and EsParent='$EsId' and EntryStat='1' ORDER BY EsId";
                            $ResHead=fexecute($sqlHead);
                            unset($AEsNameHead); 
                            while($GetHead=farray_fetch($ResHead))
                            {
                                extract($GetHead);
                                // echo "<br>".$EsName;
                                $AEsNameHead[]=$EsName;

                            }
                            $ArrEsNameHead[]=$AEsNameHead;
                        }
                        $AllEsNmPart[]=$ArrEsNamePart;
                        $AllEsNmHead[]=$ArrEsNameHead;
                    }
                    //print_r($AllEsNmHead);
                    ?>
                        </td>
                       
                <?
            }
            ?>
        </tr>
         </tbody>
         </table>
         <br>
         <?
 
     }
 
    ?>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html)); 
$mpdf->Output();
?>