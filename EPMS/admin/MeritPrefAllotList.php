<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];
?>
<html>
<head>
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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="MeritPrefAllotList" id="MeritPrefAllotList" autocomplete="off">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
    <legend>List Of Allotment Letter</legend>
       <table id="myTable1" class="table table-hover">
            <thead>
                <tr>
                    <th style="text-align:center;">Sr. No.</th>
                    <th style="text-align:left;">Course Name</th>
                    <th style="text-align:left;">College Name</th>
                    <th style="text-align:center;">Merit No</th>
                    <th style="text-align:center;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?
                $SqlFetchPref="select MeritPrefId,CfCOId, CfBrId, CgId,MeritNo,PrefApprStat from CtMeritPrefMaster where StuUniqId='$StuUniqId' and MeritNo>0 and PrefApprStat in ('A','S','V') and PrefStat='1'";
                $ResFetchPref=fexecute($SqlFetchPref);
                $Count=0;
                while($GetFetchPref=farray_fetch($ResFetchPref))
                {
                    extract($GetFetchPref);
                    $CourseNames=get_val("select CoName from Courses where CfCoId='$CfCOId' limit 1","CoName");
                    $BranchNames=get_val("select branch_name from branch where CfBrId='$CfBrId' limit 1","branch_name");
                    $CollegNames=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
                    ?>
                    <tr>
                        <td style="text-align:center;"><? echo ++$Count; ?></td>
                        <td style="text-align:left;"><? echo $CourseNames." ".$BranchNames; ?></td>
                        <td style="text-align:left;"><? echo $CollegNames; ?></td>
                        <td style="text-align:center;"><? echo $MeritNo; ?></td>
                        <td style="text-align:center;">
                            <a style="color:green;text-decoration:none;" href="MeritPrefAllotPdf.php?A=<? echo base64_encode($MeritPrefId); ?>" target="_blank">View Allotment Letter</a>                            
                        </td>
                    </tr>
                    <?
                }
                if($Count==0)
                {
            ?>
                    <tr>
                        <td style="text-align:center;color:red; vertical-align:middle;" colspan="5">No Records Found...!</td>
                    </tr>
            <?
                }
            ?>
            </tbody>
        </table>
    </div>
</form>
</body>
</html>