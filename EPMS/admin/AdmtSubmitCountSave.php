<?
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
extract($_POST);
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}


if($_GET['spcl_value']=='Session')
{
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
        <table id="myTable" width="100%" class="table mytable table-hover table-bordered">
        <thead>
            <tr>
                <th width="4%">Sr No</th>
                <th>District</th>
                <th>Taluka</th>
                <th>City</th>
                <th>College Code</th>
                <th>College Name</th>
                <th>Total Admission Submitted</th>
                <th>Total Eligibility Processed</th>
                <th>Eligibility not Processed</th>
            </tr>
        </thead>
        <tbody>
        <?
        $SqlCollege= "select * From Colleges where CgId in (select CfCgId from cocolleges where SnNo='$sel_session')";
        $ResCollege=fexecute($SqlCollege);
        while($GetResult=farray_fetch($ResCollege))
        {
            extract($GetResult);

            $CityName=get_val("select TnName from Towns where CfTnId='$CfTnId' limit 1","TnName");

            $TotAdmitted=get_val("select count(AfId) as cnt from CtAdmsnForm where SnNo='$sel_session' and CgId='$CgId' limit 1","cnt");

            $TotEligible=get_val("select count(AfId) as Eligibl from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.CgId='$CgId' and a.RgNo!='' and b.CfApprovStat='H' limit 1","Eligibl");

            $NotEligible=$TotAdmitted-$TotEligible;

            ?>
                <tr>
                    <td><?echo ++$Count;?></td>
                    <td><?echo $DsName;?></td>
                    <td><?echo $TnName;?></td>
                    <td><?echo $CityName;?></td>
                    <td align="center"><?echo $CgCode;?></td>
                    <td ><?echo $CgName;?></td>
                    <td align="center"><?echo $TotAdmitted;?></td>
                    <td align="center"><?echo $TotEligible;?></td>
                    <td align="center"><?echo $NotEligible;?></td>
                    
                </tr>
            <?
        }
        ?>
        </tbody>
        </table>
    </body>
    </html>
    <?
}

?>