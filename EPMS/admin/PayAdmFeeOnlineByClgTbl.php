<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th style="text-align:center">Academic Year</th>
            <th style="text-align:left">College Name</th>
            <th style="text-align:left">Course Name</th>
            <th style="text-align:left">Branch Name</th>
            <th style="text-align:left">Exam</th>
            <th style="text-align:center">Form No</th>
            <th style="text-align:left">Student Name</th>
            <th style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if($_SESSION['CgId']!="")
        {
            $CgId = $_SESSION['CgId'];
        }
        else
        {
            $CgId = $sel_college;
        }
        echo $SqlStudAcadDetails="SELECT * from ".TABLE_TABACAD." WHERE StuAcadFacId='$sel_faculty' and StuAcadCoId='$sel_course' and StuAcadBrId='$sel_branch' and StuAcadEmId='$EmId' and StuAcadCgId='$CgId' and StuId!='' and StuStat='1' and EntryBy = '$login_id'";
        $ResStudAcadDetails = fexecute($SqlStudAcadDetails);
        $Count = 0;
        while($RowStudAcadDetails = farray_fetch($ResStudAcadDetails))
        {
            extract($RowStudAcadDetails);
            $SqlStudPerDetails = "SELECT StuSnNo , concat(StuFirstNameEng,'  ',StuMidNameEng,'  ',StuLastNameEng) as StuName ,StuAppNo from TabStuPersonal where StuId='$StuId' and StuStat='1' limit 1";
            $ResStudPerDetails = fexecute($SqlStudPerDetails);
            $RowStudPerDetails = farray_fetch($ResStudPerDetails);

            $StuSnNo = $RowStudPerDetails['StuSnNo'];

            $SnSrNo=GetSnSrNo($StuSnNo);
            $SnName=GetSnName($StuSnNo);

            $CgName=GetMasterName("Colleges",$StuAcadCgId);
            $CoName=GetMasterName("Courses",$StuAcadCoId);
            $BrName=GetMasterName("branch",$StuAcadBrId);
            $EmName=GetEmName($StuAcadEmId);

            $GetSchemeId=get_val("SELECT FeeSchmId FROM `AdmFeeMaster` WHERE `SnSrNo`>='$SnSrNo' AND `FcId`='$StuAcadFacId' AND `CfCoId`='$StuAcadCoId' AND `CfBrId`='$StuAcadBrId' AND `EmId`='$StuAcadEmId' AND `AdmFeeStat`='1' AND `EntryStat`='1'","FeeSchmId");
            ?>
            <tr>
                <td align="center"><?echo $Count++?></td>
                <td align="center"><?echo $SnName;?></td>
                <td align="left"><?echo $CgName;?></td>
                <td align="left"><?echo $CoName;?></td>
                <td align="left"><?echo $BrName;?></td>
                <td align="left"><?echo $EmName;?></td>
                <td align="center"><?echo $StuAppNo;?></td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>