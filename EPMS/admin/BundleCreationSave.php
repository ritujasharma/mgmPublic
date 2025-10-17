<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
?>
<script>
$("#BtnGenData").prop("disabled",true);
$("#BtnShowData").prop("disabled",true);
</script>
<?
if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("BundleCreationSave.php","#BundleCreation","#TdFaculty","",".body_overlay","Faculty")','','1');
    exit();
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_faculty"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("BundleCreationSave.php","#BundleCreation","#ShowData","",".body_overlay","EnableButton")',"","","","1");
}
elseif($_REQUEST['spcl_value']=='ShowData' and $sel_faculty!='')
{
    ?>
    <script>
    $("#BtnGenData").prop("disabled",false);
    $("#BtnShowData").prop("disabled",false);
    </script>
    <?
    include("BundleCreationTbl.php");
}
elseif($_REQUEST['spcl_value']=='EnableButton' and $sel_faculty!='')
{
    ?>
    <script>
    $("#BtnGenData").prop("disabled",false);
    $("#BtnShowData").prop("disabled",false);
    </script>
    <?
}
elseif($_REQUEST['spcl_value']=='GenerateData' and $sel_faculty!='')
{
    $SqlGetAllFaculty="select CfFacId from Faculty where CfFacId='$sel_faculty' and EntryStat='1'";
    $ResGetAllFaculty=fexecute($SqlGetAllFaculty);
    while($GetAllFaculty=farray_fetch($ResGetAllFaculty))
    {
        extract($GetAllFaculty);
        $SqlCourse="select CfCoId, CoName from Courses where CfFcId='$CfFacId' and EntryStat='1'";
        $ResCourse=fexecute($SqlCourse);
        while($GetCourse=farray_fetch($ResCourse))
        {
            extract($GetCourse);
            $SqlBranch="select CfBrId, branch_name from branch where CfCoId='$CfCoId' and EntryStat='1'";
            $ResBranch=fexecute($SqlBranch);
            while($GetBranch=farray_fetch($ResBranch))
            {
                extract($GetBranch);
                $SqlExams="select EmId, EmName from Exams where CfBrId='$CfBrId' and EntryStat='1'";
                $ResExams=fexecute($SqlExams);
                while($GetExmas=farray_fetch($ResExams))
                {
                    extract($GetExmas);
                    $SqlAnsSub="select EsId, EsPSubId from ExamSub where EsEmId='$EmId' and CfIsAns='1' and EntryStat='1'";
                    $ResAnsSub=fexecute($SqlAnsSub);
                    while($GetAnsSub=farray_fetch($ResAnsSub))
                    {
                        extract($GetAnsSub);
                        $ArrOfSubName[]=get_val("select EsName from ExamSub where EsId='$EsPSubId' and EntryStat='1' limit 1","EsName");
                        $ArrOfAnsCoName[]=$CoName;
                        $ArrOfAnsBrName[]=$branch_name;
                        $ArrOfAnsEmId[]=$EmId;
                        $ArrOfAnsEmName[]=$EmName;
                        $ArrOfAnsEsId[]=$EsPSubId;
                        $ArrOfAnsChldEsId[]=GetChildEsId($EsId);
                    }
                }
            }
        }
    }

    foreach($ArrOfAnsEmId as $EmIdIndex => $SingleEmId)
    {
        $BundleCount=0;
        $StandardBundleSize=20;
        $SingleEsId=$ArrOfAnsEsId[$EmIdIndex];
        $SingleChildEsId=$ArrOfAnsChldEsId[$EmIdIndex];

        //Query To Get Count of Total Answersheets
        $CountAns=get_val("select count(AnsId) as TotAnsCount from AnsExmPrintMaster where ExmId='$ExmId' and EmId='$SingleEmId' and ChildEsId='$SingleChildEsId' and AnsStat='1' and EntryStat='1' and AnsBundleStat='0'","TotAnsCount");

        //Total Bundle Count With Round
        $BundleCount=ceil($CountAns/$StandardBundleSize);
        $GetMaxBundleNo=get_val("select max(BundleNo) as GetMaxBundleNo from BundleMaster where ExmId='$ExmId' and EmId='$SingleEmId' and ChildEsId='$SingleChildEsId' and BundleStat='1' and EntryStat='1' limit 1","GetMaxBundleNo");
        if($GetMaxBundleNo=='' or $GetMaxBundleNo<1)
        {
            $GetMaxBundleNo=1;
        }
        else 
        {
            $GetMaxBundleNo=$GetMaxBundleNo+1;
        }

        $BundleCount=$BundleCount+$GetMaxBundleNo;
        for($BundleNo=$GetMaxBundleNo; $BundleNo<$BundleCount; $BundleNo++)
        {
            $CapId=0;
            InsertBundleData("I", $sel_session, $ExmId, $SingleEmId, $SingleEsId, $SingleChildEsId, $BundleNo, $StandardBundleSize, $CapId, $login_id, $CurrentTime);
        }

        $SqlUpdateBundleStat="update AnsExmPrintMaster set AnsBundleStat='1' where ExmId='$ExmId' and EmId='$SingleEmId' and ChildEsId='$SingleChildEsId' and AnsStat='1' and EntryStat='1' and AnsBundleStat='0' limit $CountAns";
        $ResUpdateBundleStat=fexecute($SqlUpdateBundleStat);
    }

    ?><script>$("#BtnGenData").attr("disabled",true);</script><?
    ?><script>$("#BtnShowData").attr("disabled",true);</script><?
    ?><script>$("#sel_faculty").val("");</script><?
    new_alert('fa fa-check', 'SUCCESS', 'Bundles Created Successfully...!', 'Green', 'close');
}
?>