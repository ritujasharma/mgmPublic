<?
session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];
$ArrFaculty = explode("|",$CfFcId);
$ArrCourse = explode("|",$CfCoId);
$ArrBranch = explode("|",$CfBrId);
?><script>$(".abc").hide();</script><?
?><script type="text/javascript">$('#OtherUniv').hide();</script><?

if($_REQUEST['spcl_value']=='TcLc_Type')
{
	?><script type="text/javascript">$("#sel_college option[value='-1']").remove();</script><?
	$ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_college","TcLcReason","TcLcOtherUniv"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $GetCdSpFlag = get_val("select CdSpFlag from codes where CdType='TcLc' and CdId='$TcLc_Type' limit 1","CdSpFlag");
    ?>
        <script type="text/javascript">$("#sel_college").prop("disabled",false);</script>
        <script type="text/javascript">$("#btn_save").prop("disabled",false);</script>
    <?
    if ($GetCdSpFlag =='|N|') 
    {
        if ($TcLc_Type=='3') //Migration
        {
            ///$CheckTcReq = get_val("select TcLcMode from TcLcMaster where StuUniqId='$UniqId' and TcLcMode='1' and TcLcStat='1'limit 1","TcLcMode");
        
            echo $CheckTcReq = get_val("select TcLcMode from TcLcMaster where StuUniqId='$UniqId' and TcLcMode='1' and TcLcStat='1' limit 1","TcLcMode");
            if ($CheckTcReq=='') 
            {
                $MigMsg ="For Migration You have to first apply for Transfer Certificate...!";
                new_alert('fa fa-warning', 'WARNING', $MigMsg , 'Red', 'close','','','');
                ?>
                    <script type="text/javascript">$("#btn_save").prop("disabled",true);</script>
                <? 
            }
            else
            {
                $GetStuDestCgId = get_val("select StuDestCgId from TcLcMaster where StuUniqId='$UniqId' and TcLcMode='1' and TcLcStat='1' limit 1","StuDestCgId");
                if ($GetStuDestCgId!='-1') 
                {
                    $MigMsg ="Migration Certificate Not Required...!";
                    new_alert('fa fa-warning', 'WARNING', $MigMsg , 'Red', 'close','','','');
                    ?>
                        <script type="text/javascript">$("#btn_save").prop("disabled",true);</script>
                    <? 
                }
            }  
        }
        ?>
            <script type="text/javascript">$("#sel_college").prop("disabled",true);</script>
        <? 
    }
    ?><script type="text/javascript">$("#GetCdSpFlag").val("<?echo $GetCdSpFlag;?>");</script> <?
    ?><script type="text/javascript">
        $("#TcLcId").val("");
        $("#btn_save").val("Apply");
        // $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","ApplyTcLc")');
        ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
    </script><?
} 
elseif($_REQUEST['spcl_value']=='Faculty')
{
	?><script type="text/javascript">$("#sel_college option[value='-1']").remove();</script><?
	$ArrBlank=["sel_course","sel_branch","EmId","TcLcReason","TcLcOtherUniv"];
    if($GetCdSpFlag=='|Y|')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $condition=" and CfCoId IN ( '" . implode($ArrCourse, "', '") . "' )";
    select_course($condition,"1","","","form-control input-sm","",'ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#DivBranch","", ".body_overlay", "Course")',"","","","1");
    $condition = "";
    ?>
    <script type="text/javascript">
        $("#TcLcId").val("");
        $("#btn_save").val("Apply");
        // $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","ApplyTcLc")');
        ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
    </script>
    <?
} 
elseif($_REQUEST['spcl_value']=='Course')
{
	?><script type="text/javascript">$("#sel_college option[value='-1']").remove();</script><?
	$ArrBlank=["sel_branch","EmId","TcLcReason","TcLcOtherUniv"];
    if($GetCdSpFlag=='|Y|')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $condition = " and CfBrId IN ( '" . implode($ArrBranch, "', '") . "' )";
    select_branch("1","1","","form-control input-sm","",$condition,'ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#DivExam","", ".body_overlay", "Branch")',"","1");
    $condition = "";
    ?>
    <script type="text/javascript">
        $("#TcLcId").val("");
        $("#btn_save").val("Apply");
        // $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","ApplyTcLc")');
        ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
    </script>
    <?
}
elseif($_REQUEST['spcl_value']=='Branch')
{
	?><script type="text/javascript">$("#sel_college option[value='-1']").remove();</script><?
	$ArrBlank=["EmId","TcLcReason","TcLcOtherUniv"];
    if($GetCdSpFlag=='|Y|')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $condition = " and  EmId IN (SELECT distinct(EfEmId) FROM ".TABLE_EXAMFORMS." WHERE EfRgId = '$RgNo' ) ";
    select_exam("1","","","form-control input-sm","",$condition,'ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#DivDestiColg","", ".body_overlay", "Exam")',"","","","1");
    $condition = "";
    ?>
    <script type="text/javascript">
        $("#TcLcId").val("");
        $("#btn_save").val("Apply");
        // $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","ApplyTcLc")');
        ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
    </script>
    <?
}
elseif($_REQUEST['spcl_value']=='Exam')
{
	if (IS_OTHER_THAN_HOME_UNIV=='True') 
    {
        if ($TcLc_Type=='1' and $EmId!='') 
        {
			?>
                <script type="text/javascript">
                $('#sel_college').append($('<option>', {
                    value: -1,
                    text: 'Other Than Home University'
                }));
                </script>
            <?
		}
    }
    ?>
    <script type="text/javascript">$("#sel_college").prop("disabled",true);</script>
    <? 
    $ArrBlank=["TcLcReason","TcLcOtherUniv"];
    if($GetCdSpFlag=='|Y|')
    {
        array_push($ArrBlank,"sel_college");
        ?>
        <script type="text/javascript">$("#sel_college").prop("disabled",false);</script>
        <?
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
    }
    
    $condition = " where CgId!='$CgId'";
    select_college("1","1","","form-control input-sm","",$condition,"Destination College",'ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "College")',"");
    $condition = "";
    ?>
        <script type="text/javascript">
            ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
        </script>
    <?
    ?>
    <script type="text/javascript">
        $("#TcLcId").val("");
        $("#btn_save").val("Apply");
        // $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","ApplyTcLc")');
        ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
    </script>
    <?
}
elseif($_REQUEST['spcl_value']=='College')
{
    $ArrBlank=["TcLcReason","TcLcOtherUniv"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
        <script type="text/javascript">
            ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
        </script>
    <? 
}
elseif($_REQUEST['spcl_value']=='ShowTcLcList')
{
    if($TcLc_Type!="" and $sel_faculty!='' and $sel_course!='' and $sel_branch!='' and $EmId!='')
    {
    	if ($sel_college=='-1') 
		{
		    ?><script type="text/javascript">$('#OtherUniv').show();</script><? 
		}
        ?><script>$(".abc").show();</script><?
        require('ApplyTcLcTbl.php');  
    }  
} 
elseif($_REQUEST['spcl_value']=='ApplyTcLc')
{
    $ValidArray=["TcLc_Type","sel_faculty","sel_course","sel_branch","EmId","TcLcReason"];
    if($GetCdSpFlag=='|Y|')
    {
        array_push($ValidArray,"sel_college");
    }
    elseif (IS_OTHER_THAN_HOME_UNIV=='True' and $TcLc_Type=='1') 
    {
        array_push($ValidArray,"TcLcOtherUniv");
    }
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
	
    if($GetCdSpFlag=='|Y|')
    {
        $DestColgCondi = "and StuDestCgId='$sel_college'";
    }

	$StuSnNo = get_val("select SnNo from Sessions where SnStatus='O' limit 1","SnNo");
    $TcLcId = get_val("select TcLcId from ".TABLE_TCLCMASTER." where TcLcMode='$TcLc_Type' and StuSnNo='$StuSnNo' and StuFacId='$sel_faculty' and StuCoId ='$sel_course' and StuBrId='$sel_branch' and StuEmId='$EmId' and StuSrcCgId='$CgId' and TcLcStat='1' and StuUniqId='$UniqId' $DestColgCondi limit 1","TcLcId");

    if($TcLcId!='')
    {
        new_alert('fa fa-warning', 'WARNING', 'Already Exist...!', 'Red', 'close','','','');
        ?>
        <script type="text/javascript">
            ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
        </script>
        <?
        exit();
    }
    else
    {
        if ($TcLc_Type=='3')//for migration
        {
            $SourceColgVeriStat = '1';
        }
        else
        {
            $SourceColgVeriStat = '0';
        }

        if($TcLc_Type=='1' and $sel_college =='-1')//for tc skip destination approval in case of other univ
        {
            $DestiColgVeriStat = '1';
        }
        else
        {
            $DestiColgVeriStat = '0';
        }

        $InsTcLc="INSERT INTO ".TABLE_TCLCMASTER." (`TcLcMode`, `StuUniqId`, `StuRgNo`,`StuSnNo`, `StuFacId`, `StuCoId`, `StuBrId`, `StuEmId`, `StuSrcCgId`, `StuDestCgId`, `TcLcFile`,`TcLcReason`,`TcLcRemark`,`StuPayStat`,`SrcCgVeriStat`,`DestCgVeriStat`,`TcLcOtherUniv`,`TcLcStat`, `EntryStat`, `EntryBy`, `EntryTime`)values('$TcLc_Type','$UniqId','$RgNo','$StuSnNo','$sel_faculty','$sel_course','$sel_branch','$EmId','$CgId','$sel_college','$TcLcFile','$TcLcReason','','1','$SourceColgVeriStat','$DestiColgVeriStat','$TcLcOtherUniv','1','E', '$login_id', '$CurrentTime')";
        $ResInsTcLc=fexecute($InsTcLc);
        $LastId = $conn->insert_id;
        if($ResInsTcLc)
        {
			if($UniqId!='')
			{
				$path="../uploads/".$UniqId;
				if(!file_exists($path))
				{
					mkdir($path,0777);
				}
				$DocProfile=$_FILES['TcLcFile']['name'];

				if($DocProfile!="")
				{
					$ext=pathinfo($DocProfile, PATHINFO_EXTENSION);
					if($ext!='')
					{
						$FileName="TcLc_".$UniqId.$LastId.".".$ext;
					}
					else
					{
						$FileName='';
					}
					$FileName_Final="../uploads/".$UniqId."/".$FileName;
					move_uploaded_file($_FILES['TcLcFile']['tmp_name'], $FileName_Final);

					$TcLcFile=$FileName;
					
					$UpdTcLcMaster="Update TcLcMaster set TcLcFile='$TcLcFile' where TcLcId='$LastId' limit 1";
					$ResUpd=fexecute($UpdTcLcMaster);
				}
				else
				{
					$StuProfFile=get_val("SELECT TcLcFile FROM TcLcMaster WHERE `StuUniqId`='$UniqId' LIMIT 1","TcLcFile");
					if($StuProfFile=="")
					{
						new_alert('fa fa-warning', 'WARNING', 'Please Upload Doc..!', 'Red', 'close','','','','TcLcFile');
						exit();
					}
				}
			}
			
			
            $ArrBlank=["TcLcFile","TcLcReason","TcLcOtherUniv"];
            if($GetCdSpFlag=='|Y|')
            {
                array_push($ArrBlank,"sel_college");
            }
            foreach($ArrBlank as $Element)
            {
                ?><script>$("#<?echo $Element;?>").val("");</script><?
            }
            ?>
            <script type="text/javascript">
                ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
            </script>
            <?
            new_alert('fa fa-check', 'SUCCESS',' Details Saved Successfully...!', 'green', 'close','','','');
            exit();
        }
        else
        {
            new_alert('fa fa-warning', 'WARNING', 'Unable To Save Details...!', 'Red', 'close','','','');
            exit();
        }
    }
}
elseif($_REQUEST['spcl_value']=='EditTcLc')
{ 
    $SqlTcLc="select * from ".TABLE_TCLCMASTER." where TcLcId='$del_id' limit 1";
    $ResSqlTcLc=fexecute($SqlTcLc);
    $Row=farray_fetch($ResSqlTcLc);
    extract($Row);
    $ArrHtmEle=['TcLc_Type', 'sel_faculty', 'sel_course','sel_branch','EmId',"TcLcReason","TcLcOtherUniv"];
    $ArrDbEle=['TcLcMode', 'StuFacId', 'StuCoId','StuBrId','StuEmId','StuTcLcReason'];
    if($GetCdSpFlag=='|Y|')
    {
        array_push($ArrHtmEle,"sel_college");
        array_push($ArrDbEle,"StuDestCgId");
    }
    foreach ($ArrHtmEle as $key => $Element) 
    {
        $DbElement = $ArrDbEle[$key];
        ?><script>$("#<?echo $Element;?>").val("<? echo $$DbElement; ?>");</script><?
    }
    ?>
    <script type="text/javascript">
        $("#TcLcId").val("<? echo $del_id; ?>");
        $("#btn_save").val("Update");
        $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","UpdateTcLc")');
        ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
    </script>
    <?
}
elseif($_REQUEST['spcl_value']=='UpdateTcLc')
{
    $ChkDup = get_val("select TcLcId from ".TABLE_TCLCMASTER." where StuDestCgId='$sel_college' and TcLcId!='$TcLcId' and StuUniqId='$UniqId' and TcLcStat='1' limit 1","TcLcId");

    if($ChkDup!='')
    {
        new_alert('fa fa-warning', 'WARNING', 'Already Exist...!', 'Red', 'close','','','');
        exit();
    }

    $UpdTcLc = "UPDATE ".TABLE_TCLCMASTER." set StuDestCgId ='$sel_college' where TcLcId='$TcLcId' limit 1";
    $ResUpdTcLc = fexecute($UpdTcLc);
    
    if($ResUpdTcLc)
    {
        $ArrBlank=["TcLc_Type","sel_faculty","sel_course","sel_branch","EmId","TcLcReason","TcLcOtherUniv"];
        if($GetCdSpFlag=='|Y|')
        {
            array_push($ArrBlank,"sel_college");
        }

        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        ?>
        <script type="text/javascript">
            $("#TcLcId").val("");
            $("#btn_save").val("Apply");
            $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","ApplyTcLc")');
            ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
        </script>
        <?
        new_alert('fa fa-check', 'SUCCESS',' Details Updated Successfully...!', 'green', 'close','','','');
        exit(); 
    }    
}
elseif($_REQUEST['spcl_value']=='DeleteTcLc')
{
    $DelTcLc="update ".TABLE_TCLCMASTER." set TcLcStat='0' where TcLcId='$del_id' limit 1";
    $ResDelTcLc=fexecute($DelTcLc);
    if($ResDelTcLc)
    {
        $ArrBlank=["TcLc_Type","sel_faculty","sel_course","sel_branch","EmId","TcLcReason","TcLcOtherUniv"];
        if($GetCdSpFlag=='|Y|')
        {
            array_push($ArrBlank,"sel_college");
        }
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        ?>
        <script type="text/javascript">
            $("#TcLcId").val("");
            $("#btn_save").val("Save");
            $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","ApplyTcLc")');
            ajax_combo3("ApplyTcLcSave.php", "#TcLcForm","#TcLcList","", ".body_overlay", "ShowTcLcList");
        </script>
        <?
        new_alert('fa fa-check', 'SUCCESS', 'Record Deleted Successfully...!', 'green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Record...!', 'Red', 'close','','','');
        exit();
    }
}
?>