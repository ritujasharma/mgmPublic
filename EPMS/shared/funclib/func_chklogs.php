<?
require_once("../shared/funclib/func_fetch.php");
session_start();
unset($ArrayPhpPages);
$MenusArray=$_SESSION['MenusArray'];

$PhpPagesNotCommon=$_SESSION['SArrayOfChildMenuActions'];
$PhpPagesNotCommons=$_SESSION['SArrayOfChildRelatedPage'];

if(sizeof($PhpPagesNotCommons)==0)
{
    $PhpPagesNotCommons=['0'];
}

if(sizeof($PhpPagesNotCommon)==0)
{
    $PhpPagesNotCommon=['0'];
}

$PhpPagesCommon=['univ_home.php','col_home.php','teacher_dashboard.php','stu_home.php'];
$ArrayPhpPages=array_merge($PhpPagesCommon,$PhpPagesNotCommon,$PhpPagesNotCommons);

$page = basename($_SERVER['PHP_SELF']);

if(!in_array($page,$ArrayPhpPages) and $_GET['Mode']!='Reval' and $AllowThisPageFromOutSide!='true')
{
    header("Location: ../index.php");
    echo "<script type='text/javascript'>window.location.href = '../index.php';</script>";
    exit();
}

function check_user_logged()
{
    if(!(isset($_SESSION['uniq_id']) && $_SESSION['uniq_id'] != ''))
    {
		header("Location: index.php");
		echo "<script type='text/javascript'>window.location.href = '../index.php';</script>";
		exit();
    }
}
?>