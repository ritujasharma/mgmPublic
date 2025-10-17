<?php
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=CategoryWiseAdmList.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
extract($_POST);
?>

<html>
<head>
<style type="text/css">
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
</style>
</head>
<body>

<?php
$SqlCategoy="select * from CtCatMaster  where IsActive='1'";
$ResCategoy=fexecute($SqlCategoy);
unset($ArrCatId); unset($ArrCatCode);
while($GetCategoy=farray_fetch($ResCategoy))
{
    extract($GetCategoy);
    $ArrCatId[]=$CatId;
    $ArrCatCode[]=$CatCode;
}
$SqlCourse="select distinct(CoYears) as CoYears from Courses where IsExamDept='1' and CoStat='1' order by CoYears";
$ResCourse=fexecute($SqlCourse);
unset($ArrCoYears); unset($ArrAllCfCoId); unset($ArrAllCoName); unset($ArrAllEmId); unset($ArrAllEmName); 
while($GetCourse=farray_fetch($ResCourse))
{
    $CoYears=$GetCourse['CoYears'];
    $ArrCoYears[]=$CoYears;
    
    unset($ArrCfCoId); unset($ArrCoName); unset($ArrEmId); unset($ArrEmName);
    $SqlCoName="select CfCoId, CoName from Courses where CoYears='$CoYears' and IsExamDept='1' and CoStat='1'";
    $ResCoName=fexecute($SqlCoName);
    while($GetCoName=farray_fetch($ResCoName))
    {
        extract($GetCoName);
        $ArrCfCoId[]=$CfCoId;
        $ArrCoName[]=$CoName;

        unset($ArrayEmId); unset($ArrayEmName);
        $SqlExams="select EmId, EmName from Exams where CfCoId='$CfCoId'";
        $ResExams=fexecute($SqlExams);
        while($DataExams=farray_fetch($ResExams))
        {
            $ArrayEmId[]=$EmId=$DataExams['EmId'];
            $ArrayEmName[]=$EmName=$DataExams['EmName'];
        }

        $ArrEmId[]=$ArrayEmId;
        $ArrEmName[]=$ArrayEmName;
    }
    $ArrAllCfCoId[]=$ArrCfCoId;
    $ArrAllCoName[]=$ArrCoName;
    $ArrAllEmId[]=$ArrEmId;
    $ArrAllEmName[]=$ArrEmName;
}
?>

<table width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="1" >
<thead>
    <tr>
    <th width="1%" rowspan="2">Sr No</th> <!--  अ.क्र -->
        <th width="1%" rowspan="2">Course Name</th>   <!-- अभ्यास क्रमाचे नाव -->
        <th width="1%" >Year</th>
        <th width="1%" colspan="2">Admitted students</th>   <!-- परिक्षेसाठी नोंद -->
        <?
        foreach($ArrCatId as $Index=>$SingleCate)
        {
            $Category=$ArrCatCode[$Index];
            ?><th width="2%" ><?echo $Category;?></th><?
        }
        ?>
        <th width="1%" >PHY</th>
        <th width="1%">Minority</th>
        <th width="1%">Foreigner</th>
        <th width="1%" colspan="2">Total</th>
    </tr>
</thead>
<tbody>
    <tr>
      
       
        <td></td>
        <td>Girls</td>   
        <td>Boys</td>
<?  
    foreach($ArrCatId as $Index=>$SingleCate)
    {
?>
        <td></td>   
       <?
    }
?>
        <td></td>   
      
        <td></td>   
       
        <td></td>   
      
        <td>Girls</td>   
        <td>Boys</td>
    </tr>
<?
    foreach($ArrCoYears as $Index => $SingleCoYears)
    {  
        $ArrSingleCoId= $ArrAllCfCoId[$Index];
        $ArrSingleCoName= $ArrAllCoName[$Index];
        $ArrSingleEmId= $ArrAllEmId[$Index];
        $ArrSingleEmName= $ArrAllEmName[$Index];
        if($SingleCoYears==1){$SingleCoYears="One Year Courses";}
        if($SingleCoYears==2){$SingleCoYears="Two Year Courses";}
        if($SingleCoYears==3){$SingleCoYears="Three Year Courses";}
        if($SingleCoYears==4){$SingleCoYears="Four Year Courses";}
        if($SingleCoYears==5){$SingleCoYears="Five Year Courses";}
        if($SingleCoYears==6){$SingleCoYears="Six Year Courses";} 
?>
    <tr>
        <td colspan="38"><?echo $SingleCoYears;?></td>
    </tr>
<?
        $Count=0;

        foreach($ArrSingleEmId as $Key => $SingleEmId)
        {
            $SingleCoId=$ArrSingleCoId[$Key];
            $SingleCoName=$ArrSingleCoName[$Key];
            $SingleEmName=$ArrSingleEmName[$Key];
            $ExamCount=sizeof($SingleEmId);

            foreach($SingleEmId as $Key2 => $EmId)
            {
                $EmName=$SingleEmName[$Key2];
                $FemaleCount=get_val("select count(a.EfId) as Count from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  and b.sex='F'","Count");
                /* echo "<br>select count(a.EfId) as Count from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  and b.sex='M'"; */

                $MaleCount=get_val("select count(a.EfId) as Count from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  and b.sex='M'","Count");
                $CondiPassStud="";
                if(PARAM_CONFIG_MODE!= 'MUHS')
                {
                  //  $CondiPassStud=" and a.EfResult='P'"; 
                }
                $TotF=get_val("select count(a.EfId) as TotF from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId' $CondiPassStud and b.sex='F'","TotF");

                $TotM=get_val("select count(a.EfId) as TotM from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  $CondiPassStud  and b.sex='M'","TotM");

                $PhyCntF=get_val("select count(a.EfId) as TotPhyF from ((Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo) inner join TabStuReservation as r on a.EfRgId=r.StuRgNo) where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  $CondiPassStud and r.StuPhyHand > 0  limit 1","TotPhyF");

                $MinorityCntF=get_val("select count(a.EfId) as MinorityF from   ((Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo) inner join TabStuReservation as r on a.EfRgId=r.StuRgNo) where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  $CondiPassStud   and r.StuMinority!=0","MinorityF");


                $ForeignerF=get_val("select count(a.EfId) as ForeignF from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId'  $CondiPassStud  and b.Nation!='77'","ForeignF");

               
                if($Key2<1)
                {
?>
                    <tr>
                        <td rowspan="<? echo $ExamCount; ?>" style="vertical-align:middle;"><? echo ++$Count; ?></td>
                        <td rowspan="<? echo $ExamCount; ?>" style="vertical-align:middle;"><? echo $SingleCoName; ?></td>
                        <td><? echo $EmName; ?></td>
                        <td><? echo $FemaleCount; ?></td>
                        <td><? echo $MaleCount; ?></td>
                        <?
                        foreach($ArrCatId as $Index=>$SingleCate)
                        {
                            $GetCasteF=get_val("select count(a.EfId) as Fcnt from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId' and b.Caste='$SingleCate'  $CondiPassStud","Fcnt"); 


?>
                            <td><? echo $GetCasteF; ?></td>
                           
<?
                        } 
                             
?>                     <td><?echo $PhyCntF;?></td>
                        <td><?echo $MinorityCntF;?></td>
                        <td><?echo $ForeignerF;?></td>
                        <td><?echo $TotF;?></td>
                       <td><?echo $TotM;?></td>
                    </tr>  
<?
                }
                else
                {
?>
                    <tr>
                        <td><? echo $EmName; ?></td>
                        <td><? echo $FemaleCount; ?></td>
                        <td><? echo $MaleCount; ?></td>
                        <?
                        foreach($ArrCatId as $Index=>$SingleCate)
                        {
                            $GetCasteF=get_val("select count(a.EfId) as Fcnt from Examforms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EfEmId='$EmId' and b.Caste='$SingleCate' $CondiPassStud ","Fcnt");
 
                            
?>
                            <td><? echo $GetCasteF; ?></td>
                           
<?
                        }
                         
?>                      <td><?echo $PhyCntF;?></td>
                        <td><?echo $MinorityCntF;?></td>
                        <td><?echo $ForeignerF;?></td>
                        <td><?echo $TotF;?></td>
                        <td><?echo $TotM;?></td>
                    </tr>
<?
                }
            }
        }
    }
?>
</tbody>
</table>
</body>
</html>