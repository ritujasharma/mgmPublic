<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
<meta charset="UTF-8">
<meta name="description" content="Free Web tutorials">
<meta name="keywords" content="HTML,CSS,XML,JavaScript">
<meta name="author" content="John Doe">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style type="text/css">
    table tr tr {
    background-color:#d8d6d4;
    }
   table thead tr th
   {
       text-align: center;
   }
    table tr th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
    }
    table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
    }
</style>
<script src="../js/ajax_js.js"></script>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
</head>

<body>
<?
$SqlCategoy="select * from CtCatMaster";
$ResCategoy=fexecute($SqlCategoy);
unset($ArrCatId); unset($ArrCatCode);
while($GetCategoy=farray_fetch($ResCategoy))
{
    extract($GetCategoy);
    $ArrCatId[]=$CatId;
    $ArrCatCode[]=$CatCode;
}

?>
<table width="100%" class="table mytable table-hover table-bordered">
    <thead>
        <tr>
        <th width="1%" rowspan="2">अ.क्र.</th>
        <th width="1%" rowspan="2">अभ्यास क्रमाचे नाव</th>
        <th width="1%" colspan="2">परिक्षेसाठी नोंद students</th>
        <?
        foreach($ArrCatId as $Index=>$SingleCate)
        {
            $Category= $ArrCatCode[$Index];
            ?><th width="2%" colspan="2"><?echo $Category;?></th><?
        }
        ?>
        <th width="2%" colspan="2">Physically Handicap</th>
        <th width="2%" colspan="2">Total</th>
        </tr>
        
    </thead>
    <tbody>
    <tr>
        <td></td>   
        <td></td>
        <td>Girls</td>   
        <td>Boys</td>
        <?foreach($ArrCatId as $Index=>$SingleCate)
        {
            ?><td>Girls</td>   
            <td>Boys</td><?
        }?>
        <td>Girls</td>   
        <td>Boys</td>
        <td>Girls</td>   
        <td>Boys</td>
    </tr>
    <?
    $SqlCourse="select distinct(CoYears) from Courses where IsExamDept='1' and CoStat='1' order by CoYears";
    $ResCourse=fexecute($SqlCourse);
    while($GetCourse=farray_fetch($ResCourse))
    {
        extract($GetCourse);
        $SqlCoName="select CfCoId,CoName from Courses where CoYears='$CoYears'";
        $ResCoName=fexecute($SqlCoName);
        $Cnt=0;
        if($CoYears==1){$CoYears="First Year";}
        if($CoYears==2){$CoYears="Second Year";}
        if($CoYears==3){$CoYears="Third Year";}
        if($CoYears==4){$CoYears="Fourth Year";}
        if($CoYears==5){$CoYears="Fifth Year";}
        if($CoYears==6){$CoYears="Sixth Year";} 
        ?><tr><td colspan="38"><?echo $CoYears;?></td></tr><?
        
        while($GetCoName=farray_fetch($ResCoName))
        {
            echo "<tr>";
            $CfCoId=$GetCoName['CfCoId'];
            $CoName=$GetCoName['CoName'];
            //$SqlGetCnt="SELECT count(*) as num FROM `ExamForms` , `icrregnforms` , `Exams` where EfRgId=RgNo and EfResult='P' and ExamForms.EfEmId=Exams.EmId  and icrregnforms.CfCoId='$CfCoId'  group by Sex";
            $SqlGetCnt="SELECT count(*) as num FROM `ExamForms` , `icrregnforms` , `Exams` where EfRgId=RgNo and ExamForms.EfEmId=Exams.EmId  and icrregnforms.CfCoId='$CfCoId'  group by Sex";
            $ResGetCnt=fexecute($SqlGetCnt);
            echo "<td>".++$Cnt."</td>";
            echo "<td>".$CoName."</td>";
			$Count1=fnum_rows($ResGetCnt);
			if($Count1>0)
			{
				while($GetCnt=farray_fetch($ResGetCnt))
				{   
					extract($GetCnt);?>
					<td><?echo $num;?></td>
				<?}
			}
			else
			{
				?><td>0</td><td>0</td><?
			}
            foreach($ArrCatId as $Index=>$SingleCate)
            {
               unset($GetCntCate);
               $SqlGetCntcate="SELECT count(*) as count FROM `ExamForms` , `icrregnforms` , `Exams` where EfRgId=RgNo and EfResult='P' and ExamForms.EfEmId=Exams.EmId  and icrregnforms.CfCoId='$CfCoId' and icrregnforms.CfAdmiCate='$SingleCate' group by Sex";
               $ResGetCntCate=fexecute($SqlGetCntcate);
			   $Count=fnum_rows($ResGetCntCate);
			   if($Count>0)
			   {
				   while($GetCntCate=farray_fetch($ResGetCntCate))
					{   
						extract($GetCntCate);?>
						<td><?echo $count;?></td>
					<?}
			   }
               else
			   {
				?><td>0</td><td>0</td><?
			   }
            }
            $SqlPHyHand="SELECT count(*) as phycnt FROM `ExamForms` , `icrregnforms` , `Exams` where EfRgId=RgNo and EfResult='P' and ExamForms.EfEmId=Exams.EmId  and icrregnforms.CfCoId='$CfCoId' and icrregnforms.PhyHand='y' group by Sex";
            $ResPHyHand=fexecute($SqlPHyHand);
            $cnt=fnum_rows($ResPHyHand); 
            if($cnt>0)
            {
                while($GetPHyHand=farray_fetch($ResPHyHand))
                {
                    extract($GetPHyHand);
                    ?><td><?echo $phycnt;?></td><?
                }
            }
            else{
                ?><td>0</td><td>0</td><?
            }

           $SqlGetTotCnt="SELECT count(*) as TotalCnt FROM `ExamForms` , `icrregnforms` , `Exams` where EfRgId=RgNo and EfResult='P' and ExamForms.EfEmId=Exams.EmId  and icrregnforms.CfCoId='$CfCoId'  group by Sex";
           $ResGetTotCnt=fexecute($SqlGetTotCnt);
           $TotCnt=fnum_rows($ResGetTotCnt); 
           if($TotCnt>0)
           {
                while($GetTotCnt=farray_fetch($ResGetTotCnt))
                {
                    extract($GetTotCnt);
                    ?><td><?echo $TotalCnt;?></td><?
                }
           }
           else
           {
                ?><td>0</td><td>0</td><?
           }
            echo "</tr>";
        }
    }
    ?>
    </tbody>
</table>
</body>
</html>