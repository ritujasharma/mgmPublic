<?
require_once("../shared/shared_files.php");
extract($_POST);
$mode="add";
$SqlAssignEPaper="SELECT * FROM `AssignEPaper` where EntryStat='1' and QpId in ('" . implode($ArrForQpId, "', '") . "') ";
$ResAssignEPaper=fexecute($SqlAssignEPaper);
$NumRows=mysqli_num_rows($ResAssignEPaper);
if($NumRows>0){ $mode="edit";}
$AssignEPaper=array();
while($DataAssignEPaper=farray_fetch($ResAssignEPaper))
{
    extract($DataAssignEPaper);
    $AssignEPaper[$QpId."_".$CgId]=$APId;
}


?>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
    font-size:12px!important;
}
.wrap table {
}
table tr td {
    border-collapse:collapse !important;
    border: 1px solid #c5bfbf !important; 
    font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
}
.block
{
    display: block;
}
</style>
<div class="wrap" style="margin-top:10px;">  
    <table id="myTable" class="table mytable table-hover table-bordered table-inverse">
        <thead>
            <tr>
                <th style="text-align:center" rowspan="2">Sr No.</th>
                <th rowspan="2">College Name</th>
                <th rowspan="2">Incharge Name</th>
                <th rowspan="2">Incharge Email</th>
                <th rowspan="2">Incharge Mobile</th>
                <th rowspan="2" style="text-align:center"> <input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="assn_prg_do_this('toggle','ChkCent[]')" /></th>
                <th style="text-align:center">Resend Mail </th>
                <th rowspan="2" style="text-align:center">Action</th>
            </tr>
            <tr>
            <th style="text-align:center"> <input type="button" style="width:100px;" id="ResendMailToggle" value="Select All" class="btn btn-primary btn-xs" onClick="assn_prg_do_this('ResendMailToggle','ResndMail[]')" /></th>
            </tr>
        </thead>
        <tbody>
        <?
            // echo $SqlColleges="SELECT concat(CgCode,'-',CgName) as Name,CgId,CfCgPrinName,CfCgPrinEmail,CfCgPrinContact FROM `Colleges` where CgId in (SELECT CgId  FROM `CtAssiColgThEx` WHERE `Centre_type`='TH' and SnNo='$sel_session'  and ExmId='$ExmId' and EntryStat='1') and EntryStat='1'";//and FcId='$sel_faculty'
            $SqlColleges="SELECT concat(CgCode,'-',CgName) as Name,concat(Fname,' ',Mname,' ',Lname) as inchargename,EmailId,Id as CgId ,MobNo FROM `Colleges` left join CtUserInfo on CtUserInfo.CgId=Colleges.CgId  where Colleges.CgId in (SELECT CgId FROM `CtAssiColgThEx` WHERE `Centre_type`='TH' and SnNo='$sel_session' and ExmId='$ExmId' and EntryStat='1') and EntryStat='1' and UsrRole='R54'";//and FcId='$sel_faculty'
            $ResColleges=fexecute($SqlColleges); $c=1;
            while($dataColleges=farray_fetch($ResColleges))
            {
                extract($dataColleges);
                //$PassParameter="|".$CfCgPrinEmail."|".$CfCgPrinContact."|".$CfCgPrinName."|".$Name."|";
                $PassParameter="|".$EmailId."|".$MobNo."|".$inchargename."|".$Name."|";
                $IsAssign='No'; unset($IsAssignSchema);
               
                foreach($ArrForQpId as $QId)
                {
                   
                    if(!empty($AssignEPaper[$QId."_".$CgId]) )
                    {
                        $IsAssign='yes';
                        $IsAssignSchema[$QId."_".$CgId]=$SchemaName[$QId];
                    }
                }
                $Size=sizeof($IsAssignSchema);
                $RowspanCount=$Size+1;
                ?>
                <tr>
                    <td align="center" rowspan="<? echo $RowspanCount; ?>"><? echo $c++;?></td>
                    <td rowspan="<? echo $RowspanCount; ?>"><? echo $Name;?></td>
                    <td rowspan="<? echo $RowspanCount; ?>"><? echo $inchargename;?></td>
                    <td rowspan="<? echo $RowspanCount; ?>"><? echo $EmailId;?></td>
                    <td rowspan="<? echo $RowspanCount; ?>"><? echo $MobNo;?></td><?
                    if($IsAssign=='No')
                    {?>
                        <td align="center" ><input type="checkbox" name="ChkCent[]" id="ChkCent<? echo $CgId;?>" value="<? echo $CgId;?>"></td>
                        <td rowspan="<? echo $RowspanCount; ?>"></td><td></td> <?
                    }?>
                   
                </tr>
                <?
                if($IsAssign=='yes')
                {
                    foreach($IsAssignSchema as $key => $Sche)
                    {
                        ?><tr> 
                            <td ><? echo $Sche;?></td>
                            <td align="center"> <input type="checkbox" name="ResndMail[]" id="ResndMail" value="<? echo $key;?>" ></td>
                            <td align="center"> <a href="#" onclick='ajax_combo3("AssignQPaperSchemaSave.php","#AsignSchema","#res","",".body_overlay","ConfirmToDelete","<? echo $AssignEPaper[$key]; ?>");'> <i class="fa fa-trash" style="font-size:14px;color:red;"></i> </a></td>
                        </tr> <?
                    }
                }?>
                
                <input type="hidden" name="ArrCgId[]"  value="<? echo $CgId;?>" >
                <input type="hidden" name="POST_PARA[<? echo $CgId;?>]" value="<? echo $PassParameter;?>" > <?
            }
        ?> <input type="hidden" name="mode" value="<? echo $mode;?>" >
        </tbody>
        
    </table>
<div class="inner_table">
</div>
</div>