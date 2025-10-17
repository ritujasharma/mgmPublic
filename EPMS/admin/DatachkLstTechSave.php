<?
require_once("../shared/shared_files.php");
extract($_POST);
if ($_GET['spcl_value']=='Faculty') 
{
    $ValidArray=['sel_faculty'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");$('#<? echo $HtmlEle;?> option:first-child').attr("selected", "selected");</script><?
    }
	select_faculty("","1","1","","form-control input-sm","",'ajax_combo3("DatachkLstTechSave.php","#app_list","#showtable","",".body_overlay","ShowList")');
}
if ($_GET['spcl_value']=='ShowList') 
{
    ?>
    <table border="1">
        <thead>
        <tr>
            <th >Sr.No</th>
            <th>Student Name</th>
            <th>Fisrt Name</th>
            <th>Last Name</th>
            <th>Middle Name</th>
            <th>MothersName</th>
            <th>Gender</th>
            <th>Date of Birth</th>
            <th>Religion</th>
            <th>PRN No</th>
            <th>Category</th>
            <th>Mobile No.</th>
            <th>Phy Handicap</th>
            <th>City</th>
            <th>District name</th>
            <th>Tahsil Name</th>
            <th>State Name</th>
            <th>Enrollment College Name</th>
            <th>College Code</th>
            <th>Course Name</th>
            <th>Course Id</th>
            <th>Course Level</th>
        </tr>
        </thead>
        <tbody>
            <?
                 $SqlPersonal="select * from TabStuPersonal where StuStat='1'";
                 $ResPersonal=fexecute($SqlPersonal);
                 $m_count=0;
                 while($GetRes=farray_fetch($ResPersonal))
                 {
                    extract($GetRes);
                    /* echo "<br>". */$SqlTabStuAcademic="select * from TabStuAcademic where StuUniqId='$StuUniqId' and StuAcadFacId='$sel_faculty' and StuStat='1'";
                    $ResTabStuAcademic=fexecute($SqlTabStuAcademic);
                   
                    while($GetTabStuAcademic=farray_fetch($ResTabStuAcademic))
                    {
                      extract($GetTabStuAcademic); 
                    ?><tr>
                        <td><?echo ++$m_count; ?></td>
                        <td ><?echo $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng; ?></td>
                        <td ><?echo $StuFirstNameEng;?></td>
                        <td ><?echo $StuLastNameEng;?></td>
                        <td ><?echo $StuMidNameEng;?></td>
                    </tr><?
                    }
                 }
            ?>
        </tbody>
    </table>
    <?
}
?>