<?

ob_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
$CurrentDate=date('Y-m-d');
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];
$DirName="../uploads/QPaper";
mkdir($DirName);

function ActionOnFields($HtmlArray,$action,$val)  //1:blank 2=hide 3=show 4 disable
{
    if($action=='1')
    {
        foreach($HtmlArray as $Element)
        {?>
            <script>$("#<?echo $Element;?>").val("");</script><?
        }   
    }
    if($action=='2')
    {
        foreach($HtmlArray as $Element)
        {?>
            <script>$("<?echo $Element;?>").hide();</script><?
        }   
    }
    if($action=='3')
    {
        foreach($HtmlArray as $Element)
        {?>
            <script>$("#<?echo $Element;?>").show();</script><?
        }   
    }
    if($action=='4')
    {
        foreach($HtmlArray as $Element)
        {?>
            <script>$("<?echo $Element;?>").prop("disabled",<? echo $val;?>);</script><?
        }   
    }    
}


if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId"];
    ActionOnFields($ArrBlank,"1");//1:blank 2=hide 3=show

    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("DownloadQPaperSave.php","#downloadPaper","#ShowList","",".body_overlay","ExamName")',"","1");
}

elseif($_REQUEST['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty","sel_course","sel_college","sel_branch","EmId"];
    ActionOnFields($ArrBlank,"1");//1:blank 2=hide 3=show
}

elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_college","sel_branch","EmId"];
    ActionOnFields($ArrBlank,"1");//1:blank 2=hide 3=show
}

elseif($_REQUEST['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch","EmId"];
    ActionOnFields($ArrBlank,"1");//1:blank 2=hide 3=show

    select_course(" and CfLevelId ='$sel_level' and CfFcId ='$sel_faculty' and CfCoId In (select distinct CfCoId from ". TABLE_COCOLLEGES ." where  SnNo='$sel_session' )","1","0","","form-control input-sm",$disabled,'ajax_combo3("DownloadQPaperSave.php","#downloadPaper","#TdBranch","",".body_overlay","Course2")',$label,$name,$value,"1");
}
elseif($_REQUEST['spcl_value']=='Course2')
{  
    $ArrBlank=["sel_branch","EmId"];
    ActionOnFields($ArrBlank,"1");//1:blank 2=hide 3=show
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("DownloadQPaperSave.php","#downloadPaper","#TdExam","",".body_overlay","Branch")',"","1");
}

elseif($_REQUEST['spcl_value']=='Branch')
{
    $ArrBlank=["EmId"];
    ActionOnFields($ArrBlank,"1");//1:blank 2=hide 3=show
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("DownloadQPaperSave.php","#downloadPaper","#ShowList","",".body_overlay","ShowList")',$label,$value,$IsLabel,"1");
}

elseif($_REQUEST['spcl_value']=='ShowList')
{
    include 'DownloadQPaperTbl.php';
}
?>

<script type="text/javascript">
    $(".chosen").chosen();
    $(document).ajaxComplete(function()
{
	$(".body_overlay").css("display", "none");
});
</script>
