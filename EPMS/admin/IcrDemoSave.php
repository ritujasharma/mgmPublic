<?
require_once("../shared/shared_files.php");
require_once("app_post.php");

extract($_POST);
$login_id=$_SESSION['login_id'];
$date=date('Y-m-d h:i:s');
$del_id=$_REQUEST['del_id'];

if($_REQUEST['spcl_value']=='ActionTyp')
{
    
    if($ActionTyp=='1')
    {
        echo "Faculty";
        ?><script>
            var DivHide=["#DivCourselvl","#DivCourse"];
            var DivShow=["#DivFaculty"];
            for (i = 0; i < DivHide.length; i++) {	$(DivHide[i]).hide();}
            for (i = 0; i < DivShow.length; i++) {	$(DivShow[i]).show();}
        ajax_combo3("IcrDemoSave.php","#IcrFrm","#DivFaculty","",".body_overlay","Faculty");
        </script><?
    }
    elseif($ActionTyp=='2')
    {
        echo "Course Level";
        ?><script>
        var DivHide=["#DivCourse"];
        var DivShow=["#DivFaculty","#DivCourselvl"];
        for (i = 0; i < DivHide.length; i++) {	$(DivHide[i]).hide();}
        for (i = 0; i < DivShow.length; i++) {	$(DivShow[i]).show();}
        ajax_combo3("IcrDemoSave.php","#IcrFrm","#DivCourselvl","",".body_overlay","CourseLevel");
        </script><?
    }
    elseif($ActionTyp=='3')
    {
        echo "Course";
        ?>
        <script>
            ajax_combo3("IcrDemoSave.php","#IcrFrm","#DivCourselvl","",".body_overlay","CourseLevel");
        </script>
        <?
    }
}
if($_REQUEST['spcl_value']=='Faculty')
{
    echo "Faculty";
    ?><script>
    ajax_combo3("IcrDemoSave.php","#IcrFrm","#DivCourselvl","",".body_overlay","CourseLevel");
    </script><?
}
if($_REQUEST['spcl_value']=='CourseLevel')
{
    echo "Course Level";
    ?><script>
    ajax_combo3("IcrDemoSave.php","#IcrFrm","#DivFaculty","",".body_overlay","Faculty");
    //ajax_combo3("IcrDemoSave.php","#IcrFrm","#DivCourse","",".body_overlay","Course");
    </script><?
}
if($_REQUEST['spcl_value']=='Course')
{
    echo "course";
    ?>
    <script>
    var DivHide=[];
    var DivShow=["#DivFaculty","#DivCourselvl","#DivCourse"];
    for (i = 0; i < DivHide.length; i++) {	$(DivHide[i]).hide();}
    for (i = 0; i < DivShow.length; i++) {	$(DivShow[i]).show();}
    ajax_combo3("IcrDemoSave.php","#IcrFrm","#DivFaculty","",".body_overlay","Faculty");
    ajax_combo3("IcrDemoSave.php","#IcrFrm","#DivCourselvl","",".body_overlay","CourseLevel");
    </script>
    <?
}
?>