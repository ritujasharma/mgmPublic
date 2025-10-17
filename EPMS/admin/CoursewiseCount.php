<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}
?>
<html>
<head>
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
</head>
<body>
    <?
    $SqlCategoy="select * from CtCatMaster where IsActive='1'";
    $ResCategoy=fexecute($SqlCategoy);
    unset($ArrCatId); unset($ArrCatCode);
    while($GetCategoy=farray_fetch($ResCategoy))
    {
        extract($GetCategoy);
        $ArrCatId[]=$CatId;
        $ArrCatCode[]=$CatCode;
    }

    $SqlCollege= "select CgId, CgName From Colleges where CgId in (select CfCgId from cocolleges where CfCoId='$CfCoId')";
    $ResCollege=fexecute($SqlCollege);
    unset($ArrCgId); unset($ArrCgName);
    while($GetCollege=farray_fetch($ResCollege))
    {
            extract($GetCollege);
            $ArrCgId[]=$CgId;
            $ArrCgName[]=$CgName;
    }
   
    $B= $sel_college;
    $A=  explode("|",$B);

   echo "<b>College Name : </b>" . $GetCollegeName=get_val("select CgName from Colleges where CgId in  ('" . implode($A, "', '") . "')","CgName"); echo "<br><br>";
    $GetCourse= get_val("select CoName from Courses where CfCoId='$CfCoId' limit 1","CoName");
    
    ?>
<table id="myTable" width="100%" class="table mytable table-hover table-bordered">
<thead>
    <tr>
        <th width="1%" rowspan="2">Sr No</th>
        <th width="1%" rowspan="2">Course Name</th>
        <th width="1%" colspan="2">Admitted Students</th>
        <?
        foreach($ArrCatId as $Index=>$SingleCate)
        {
            $Category=$ArrCatCode[$Index];
            ?><th width="2%" colspan="2"><?echo $Category;?></th><?
        }
        ?>
    </tr>
</thead>
<tbody>
    <tr>
       <td></td>
       <td></td>
       <td>Girls</td>   
       <td>Boys</td>
       <?
        foreach($ArrCatId as $Index=>$SingleCate)
        {
            ?><td>Girls</td>   
            <td>Boys</td><?
        }  
      $FemaleCount=get_val("select count(a.AfId) as FCount from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.CgId in  ('" . implode($A, "', '") . "') and a.CfCoId='$CfCoId' and b.sex='F' ","FCount");

     // echo "select count(a.AfId) as FCount from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.CgId in  ('" . implode($A, "', '") . "') and a.CfCoId='$CfCoId' and b.sex='F'";

      $MaleCount=get_val("select count(a.AfId) as MCount from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.CgId in  ('" . implode($A, "', '") . "') and a.CfCoId='$CfCoId' and b.sex='M' ","MCount");

       ?>
   </tr>
   <tr>
        <td style="vertical-align:middle;"><? echo ++$Count; ?></td> 
        <td style="vertical-align:middle;"><? echo $GetCourse; ?></td> 
        <td style="vertical-align:middle;"><? echo $FemaleCount; ?></td> 
        <td style="vertical-align:middle;"><? echo $MaleCount; ?></td> 
        <?
         foreach($ArrCatId as $Index=>$SingleCate)
         {
           $GetCasteF=get_val("select count(a.AfId) as Fcnt from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.CfCoId='$CfCoId' and a.CgId in  ('" . implode($A, "', '") . "') and b.sex='F' and b.Caste='$SingleCate' limit 1","Fcnt"); 
         
           $GetCasteM=get_val("select count(a.AfId) as Mcnt from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.CfCoId='$CfCoId' and a.CgId in  ('" . implode($A, "', '") . "') and b.sex='M' and b.Caste='$SingleCate' limit 1","Mcnt");

           ?>
            <td style="vertical-align:middle;"><? echo $GetCasteF; ?></td> 
            <td style="vertical-align:middle;"><? echo $GetCasteM; ?></td> 
           <?
         }
        ?>
       
   </tr>
</tbody>
</table>
<?
    
?>
</body>
</html>