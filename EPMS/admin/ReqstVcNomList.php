<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$SnNo=base64_decode($_REQUEST['a']);
$AdvtId=base64_decode($_REQUEST['b']);
$CgId=base64_decode($_REQUEST['c']);

$WrkFlwId="1";
$RoleId=$_SESSION['UsrRoleId'];

$SqlCtWrkFlwProcess1="select WrkFlwRole from CtWrkFlwProcess where WrkFlwStatus='E'";
$ResCtWrkFlwProcess1=fexecute($SqlCtWrkFlwProcess1);
while($data=farray_fetch($ResCtWrkFlwProcess1))
{
    extract($data);
    $ArrWrkFlwRole[]=$WrkFlwRole;
}

$VcNomStat=get_val("select VcNomStat from CtAdvtMaster where AdvtId='$AdvtId' limit 1","VcNomStat");
$Status=CheckStatus($WrkFlwId,$RoleId,$VcNomStat);
$Display="display:block;";
$BtnClass="btn-primary";
if($Status=="1")
{
    $Display="display:none;";
}
?>
<html>
<head>
    <style>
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
        .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
        .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    </style>
</head>
<body>
<form method="post" name="ReqstVcNomList" id="ReqstVcNomList" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid table-responsive">
    <legend><b>Recruitment List</b></legend>
    <table id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th style="text-align:center">Sr No.</th>
                <th>Designation</th>
                <th>Category</th>
                <th style="text-align:center">No. Of Posts</th>
                <th>Type Of Post</th>
                <th>Department Level</th>
                <th>Department</th>
                <th>Subject</th>
                <th style="text-align:center">Interview Date</th>
                <th>Status</th>
            <?
                if(in_array($RoleId,$ArrWrkFlwRole)){
            ?>
                <th style="text-align:center">Action</th>
            <?  }?>
            </tr>
        </thead>
        <tbody>
        <?
            $sql="select * from ". TABLE_RECRUIT ." where SnNo='$SnNo' and CgId='$CgId' and AdvtId='$AdvtId' $Condition";
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data);
                $DesName=get_val("select DesName from CtDesigMaster where DesId='$DesigId' limit 1","DesName");
                $CasteName=get_val("select CdDesc from codes where CdType='CS' and CdId='$CastId' limit 1","CdDesc");
                if($CasteName==""){$CasteName="-";}
                $PostName=get_val("select AptName from CtAppointMaster where AptId='$PostId' limit 1","AptName");
                $DeptLevel=get_val("select LevelDesc from CtCourseLevel where LevelId='$DeptLvlId' limit 1","LevelDesc");
                if($DeptLevel==""){$DeptLevel="-";}
                $DeptName=get_val("select DeptName from CtDeptMaster where DeptId='$DeptId' limit 1","DeptName");
                if($DeptName==""){$DeptName="-";}
                $EsName=get_val("select EsName from CtAcadSub where Id='$EsId' limit 1","EsName");
                if($EsName==""){$EsName="-";}
                $Status="Approved";
                if($AprovStat!="Y"){$Status="Pending";}
                $HrefViewAdd="AddVcNominee.php?a=".base64_encode($SnNo)."&b=".base64_encode($AdvtId)."&c=".base64_encode($CgId)."&d=".base64_encode($RecId)."";
                ?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td><?echo $DesName;?></td>
                    <td><?echo $CasteName;?></td>
                    <td style="text-align:center"><?echo $PostCount;?></td>
                    <td><?echo $PostName;?></td>
                    <td><?echo $DeptLevel;?></td>
                    <td><?echo $DeptName;?></td>
                    <td><?echo $EsName;?></td>
                    <td style="text-align:center"><?if($IntrvDt!="" and $IntrvDt!="0000-00-00"){ echo date('d-m-Y', strtotime($IntrvDt)); }?></td>
                    <td><?echo $Status;?></td>
                <?
                    if(in_array($RoleId,$ArrWrkFlwRole)){
                ?>
                    <td style="text-align:center"><a href="<?echo $HrefViewAdd;?>" title="Add VC Nominee">Add VC Nominee</a></td>
                <?  }?>

                </tr>
        <? 
            }
            if($count==0)
            {
            ?>
                <tr>
                    <td style="text-align:center;color:red" colspan="11">No Records Found...!</td>
                </tr>
            <?
            }
        ?>
        </tbody>
    </table>

    <legend><b>Panel Representative List</b></legend>
    <table id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th style="text-align:center">Sr No.</th>
                <th>Panel Representative Post</th>
                <th>Name</th>
                <th>Mobile No.</th>
                <th>Email Id</th>
                <th>Address</th>
            </tr>
        </thead>
        <tbody>
            <?
                $sql="select * from ". TABLE_PANEL_LIST ." where AdvtId='$AdvtId'";
                $res=fexecute($sql);
                $count=0;
                while($data=farray_fetch($res))
                {
                    extract($data);
                    $MemberPost=get_val("select MemberPost from CtIntrviwPanelMaster where MemberId='$MemberId' limit 1","MemberPost");
                    $FullName=$FirstName." ".$MidlName." ".$LastName;
                    ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <td><?echo $MemberPost;?></td>
                        <td><?echo $FullName;?></td>
                        <td><?echo $RepMobNo;?></td>
                        <td><?echo $RepEmail;?></td>
                        <td><?echo $RepAdrs;?></td>
                    </tr>
            <?
                }
                if($count==0)
                {
            ?>
                    <tr>
                        <td style="text-align:center;color:red" colspan="7">No Records Found...!</td>
                    </tr>
            <?
                }
            ?>
        </tbody>
    </table>
</div>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-1" style="<?echo $Display;?>">
            <div style="margin-top:12px;">
                <button style="width:100%;" class="btn btn-primary btn-sm" type="button" name="BtnSave" onclick='ajax_combo3("ReqstVcNomListSave.php","#ReqstVcNomList","#SaveMsg","",".body_overlay","Approve")'>Approve</button>
            </div>
        </div>
        <div class="col-md-1">
            <div style="margin-top:12px;">
                <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('ReqstVcNom.php');">Back</button>
            </div>
        </div>
    </div>
    <div id="SaveMsg"></div>
    <input type="hidden" name="SnNo" id="SnNo" value="<?echo $SnNo;?>" />
    <input type="hidden" name="AdvtId" id="AdvtId" value="<?echo $AdvtId;?>" />
    <input type="hidden" name="CgId" id="CgId" value="<?echo $CgId;?>" />
</div>
</form>
</body>
</html>