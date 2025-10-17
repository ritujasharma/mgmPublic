<?
$SqlExamSub = "SELECT EsId,EsType,EsName,EsPSubId FROM `ExamSub` where CfEndOfSub!='N' and EsEmId='$EmId' and EsStrId='$sel_branch' and EntryStat='1'";
$ResExamSub = fexecute($SqlExamSub);
$GetChildEsId = array();
$SubjectName = array();
while ($GetExamSub = farray_fetch($ResExamSub)) {
    extract($GetExamSub);
    $GetChildEsId[$EsId] = GetChildEsId($EsId);
    $ArrToGetSbDetails = array();
    $SqlAllsub = "SELECT EsName as AllEsName,EsId as AllEsId FROM `ExamSub` where EsPSubId='$EsPSubId' ";
    $ResSqlAllsub = fexecute($SqlAllsub);
    while ($GetAllSub = farray_fetch($ResSqlAllsub)) {
        extract($GetAllSub);
        $ArrToGetSbDetails[$AllEsId] = $AllEsName;
    }

    if ($EsType == 'S') {
        $SubjectName[$EsId] = $EsName;
    }
    if ($EsType != 'S') {
        $SLvlSubNAme = '';
        $ArrOfChildEsId = array_filter(explode('|', GetChildEsId($EsId)));
        $Loop = 1;
        foreach ($ArrOfChildEsId as $ChidId) {
            $Dash = " - ";
            if ($Loop == '1') {
                $Dash = '';
            }
            $SLvlSubNAme = $SLvlSubNAme . $Dash . $ArrToGetSbDetails[$ChidId];
            $Loop++;
        }
        $SubjectName[$EsId] = $SLvlSubNAme;
    }
}

$SqlCtLogin = "SELECT login_id,uname FROM `CtLogin` where login_id in (SELECT distinct EntryUser FROM `CtStuMarksMasterLog` where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and RgNo='$RgNo' and ChildEsId in ('" . implode($GetChildEsId, "', '") . "'))";
$ResSqlCtLogin = fexecute($SqlCtLogin);
$NumRows = mysqli_num_rows($ResSqlCtLogin);
if ($NumRows == '0') {
    new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid PR No. ...!', 'Red', 'close');
    exit();
}
$LoginDetails = array();
while ($GetCtLogin = farray_fetch($ResSqlCtLogin)) {
    extract($GetCtLogin);
    $LoginDetails[$login_id] = $uname;
}

$SqlCtUserInfo = "SELECT UsrName,concat(Fname,' ',Mname,' ',Lname) as Name FROM `CtUserInfo` where UsrName in ('" . implode($LoginDetails, "', '") . "')";
$ResCtUserInfo = fexecute($SqlCtUserInfo);
$CtUserInfo = array();
while ($GetCtUserInfo = farray_fetch($ResCtUserInfo)) {
    extract($GetCtUserInfo);
    $CtUserInfo[$UsrName] = $Name;
}

$SqlCtStuMarksMasterLog = "SELECT * FROM `CtStuMarksMasterLog` where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and RgNo='$RgNo' and ChildEsId in ('" . implode($GetChildEsId, "', '") . "') order by MarksId desc";
$ResCtStuMarksMasterLog = fexecute($SqlCtStuMarksMasterLog);
$C = 1;
unset($MarksDetails);

while ($GetCtStuMarksMasterLog = farray_fetch($ResCtStuMarksMasterLog)) {
    extract($GetCtStuMarksMasterLog);
    $LogId = $CtUserInfo[$LoginDetails[$EntryUser]];

    if (($EntryUser == '-3' or $EntryUser == '-1')) {
        $LogId = 'Data Imported';
    }
    $MarksDetails[] = array("ChildEsId" => $ChildEsId, "MaxMarks" => $MaxMarks, "PassMarks" => $PassMarks, "ObtMarks" => $ObtMarks, "EntryTime" => $EntryTime, "EntryUser" => $LogId);
}

foreach ($GetChildEsId as $EsId => $MChildEsId) {
    ?>
    <span><b><? echo $SubjectName[$EsId]; ?></b> </span>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th style="text-align:center" width="10%">Sr No.</th>
                <th style="text-align:center" width="10%">Max Marks</th>
                <th style="text-align:center" width="10%">Min Marks</th>
                <th style="text-align:center" width="10%">Obt Marks</th>
                <th style="text-align:center" width="10%">Entry Time</th>
                <th width="10%">UserName</th>
                <th width="10%">User IP</th>
            </tr>
        </thead>
        <?
        foreach ($MarksDetails as $Key => $MksDetails) {
            if ($MksDetails[ChildEsId] == $MChildEsId) {
                extract($MksDetails);
                $user_ip = get_val("select IpAddress from CtStuMarksMasterLog where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and RgNo='$RgNo' and MaxMarks='$MaxMarks' and PassMarks='$PassMarks' and ObtMarks='$ObtMarks' and EntryTime='$EntryTime' limit 1", "IpAddress");
                ?>
                <tr align="center">
                    <td width="10%"><? echo $C++; ?></td>
                    <td width="10%"><? echo $MaxMarks; ?></td>
                    <td width="10%"><? echo $PassMarks; ?></td>
                    <td width="10%"><? echo $ObtMarks; ?></td>
                    <td width="10%"><? echo $EntryTime; ?></td>
                    <td align="left" width="10%"><? echo $EntryUser; ?></td>
                    <td align="left" width="10%"><? echo $user_ip; ?></td>
                </tr>
            <?
            }
        }
        ?>
    </table>
<?
}
?>