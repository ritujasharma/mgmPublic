<?php
session_start();
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
/* echo $_SESSION['CounterLock']= get_val("select CounterLock from counter where CounterFor='EnrollSrNo' and CSnNo!=0","CounterLock");
echo "<br>";
$CounterLock=123243;
print_r($_SESSION['CounterLock']);  */


/* $CounterLock = 12345;
echo $_SESSION['CounterLock'];
if($_SESSION['CounterLock'] != $CounterLock)
{
    echo "locked";
} */

?>

<html>
<head>
<meta http-equiv="refresh" content="5">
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

h5
{
    color:red;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>

</head>
<body>
<form method="post" name="myform" id="myform" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div id="CounterLock">
<? include ('CounterLockTbl.php');

foreach($ArrCounterfor as $singleVal)
{
    $_SESSION['CounterLock'] = get_val("select CounterLock from counter where CounterFor='$singleVal' and CounterLock!=0 and CSnNo!=0","CounterLock");
    $GetCounterLock=get_val("select CounterLock from counter where CounterFor='$singleVal' and CSnNo!=0 and CounterLock!=0","CounterLock");
    if(($_SESSION['CounterLock']))
    {
        if($_SESSION['CounterLock'] != $GetCounterLock)
        {
            $_SESSION['CounterLock']=$GetCounterLock;
        }
        else
        {
           echo "<h5>Release the lock for ". $singleVal. "</h5>"; 
        }
    }
    else
    {
        $_SESSION['CounterLock'] = $GetCounterLock;
    }
}
?>
</div>

<h4>Total Space on server</h4>
<table id="myTable" width="100%" class="table mytable table-hover table-bordered">
    <tr>
        <td><b>Total Disk Space</b></td>
        <td> <?echo $ds = disk_total_space("C:") . " Bytes";?></td>
        <td> <?echo $ds = disk_total_space("C:")/1024 ." Kb"?></td>
        <td> <?echo $ds = disk_total_space("C:")/(1024*1024) ." Mb"?></td>
        <td> <?echo $ds = disk_total_space("C:")/(1024*1024*1024) ." Gb"?></td>
    </tr>
    <tr>
        <td><b>Total Free Space</b></td>
        <td><?echo $df = disk_free_space("C:") . " Bytes";  ?></td>
        <td><?echo $df = disk_free_space("C:")/1024 . " Kb";  ?></td>
        <td><?echo $df = disk_free_space("C:")/(1024*1024) . " Mb";  ?></td>
        <td><?echo $df = disk_free_space("C:")/(1024*1024*1024) . " Gb";  ?></td>
    </tr>
</table>
<h4>Process List</h4>
<table id="myTable" width="100%" class="table mytable table-hover table-bordered">
<thead>
    <tr>
        <th>Id</th>
        <th>User</th>
        <th>Host</th>
        <th>db</th>
        <th>Command</th>
        <th>Time</th>
        <th>State</th>
        <th>Info</th>
    </tr>
</thead>
<tbody>
    <?
    $SqlShowProcessList="show processlist";
    $ResultProcessList=fexecute($SqlShowProcessList);
    while($GetResultProcessList=farray_fetch($ResultProcessList))
    {
        extract($GetResultProcessList);
        ?>
        <tr>
            <td><?echo $Id;?></td>
            <td><?echo $User;?></td>
            <td><?echo $Host;?></td>
            <td><?echo $db;?></td>
            <td><?echo $Command;?></td>
            <td><?echo $Time;?></td>
            <td><?echo $State;?></td>
            <td><?echo $Info;?></td>
        </tr>
        <?
    }
    ?>
</tbody>
</table><br>
<div id="UpdateLock">
</div>
</form>
</body>
</html>