<style type="text/css">
table tr tr {
background-color:#d8d6d4;
}
table tr th {
font-size:12px;
padding:3px !important;
padding-left:05px !important;
}
table tbody td {
font-size:12px;
padding:2px !important;
padding-left:05px !important;
height: 40px;
}
.th-subhead{
    background: #21315e !important;
    color: #fff;
    height: 10px;
}
.th-subhead:hover{
   background: #21315e !important;
}
</style>
<table id="abc" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th style="text-align:left">No.</th>
            <th style="text-align:left">Rg No.</th>
            <th style="text-align:left">Student Name</th>
            <th style="text-align:left">Subject</th>
            <th style="text-align:left">Request</th>
            <th style="text-align:center">FileUpload</th>
            <th style="text-align:center">Action</th>
            <th style="text-align:left">Remark</th>
        </tr>
    </thead>
    <tbody>
        <? 
        $UsrRoleId=$_SESSION['UsrRoleId'];
        $UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
        $GetWrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='4' and WrkFlwRole='$UsrRoleAutoId' limit 1","WrkFlwPId");
        $GetWrkFlwOrder=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='4' and WrkFlwRole='$UsrRoleAutoId' limit 1","WrkFlwOrder");
        
        $sql = "SELECT * FROM `CtStuAtKtReq` WHERE SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and AtKtReqStat='1' and EntryStat='E'";
        $res = fexecute($sql);
        $Count = 0;
        while($row=farray_fetch($res))
            {
                extract($row);
                    $ShowStudRecord=0;

                    if ($ApproveStat==1 and $AtKtVeriStat==1) //Approved
                    {
                        ///echo "<br>".$WrkFlwPId .">".$GetWrkFlwPId ."Approved";
                        if ($WrkFlwPId>$GetWrkFlwPId) 
                        {
                            $ShowStudRecord=1;
                        }   
                    }
                    elseif ($ApproveStat==2) //Pending
                    {
                        ///echo "<br>".$WrkFlwPId ."==".$GetWrkFlwPId ."Pending";
                        if ($WrkFlwPId==$GetWrkFlwPId) 
                        {
                            $ShowStudRecord=1;
                        }   
                    }
                    elseif ($ApproveStat==3 and $AtKtVeriStat==2) //Rejected
                    {
                        //echo "<br>".$WrkFlwPId ."==".$GetWrkFlwPId ."Reject";
                        $ApprWrkFlwPId = get_val("select WrkFlwPId from CtStuAtKtReq where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and AtKtReqStat='1' and AtKtVeriStat='2' and EntryStat='E' limit 1","WrkFlwPId");
                        $RejWrkFlwPId = $ApprWrkFlwPId -1;
                        if ($RejWrkFlwPId==$GetWrkFlwPId) 
                        {
                            $ShowStudRecord=1;
                        } 
                    }
                    //elseif ($ApproveStat ==4 and ($AtKtVeriStat==1 or $AtKtVeriStat==2) )
                    elseif ($ApproveStat==4) //Pending At Lower Level Entity
                    {
                        ///echo "<br>".$WrkFlwPId ."<".$GetWrkFlwPId ."Pending At Lower Level Entity";
                        if ($WrkFlwPId<$GetWrkFlwPId) 
                        {
                            $ShowStudRecord=1;
                        } 
                    }
                
                    if($ShowStudRecord==1)//start if
                    {
                        $SnName=GetSnName($SnNo);
                        $BrName=GetMasterName("branch",$EfStrId);
                        $ExmName=GetExmName($ExmId);
                        $EmName=GetEmName($EfEmId);

                        $GetStud = "SELECT * from ".TABLE_ICRREGN." where RgNo ='$RgNo' limit 1";
                        $ResGetStud = fexecute($GetStud);
                        while($RowGetStud=farray_fetch($ResGetStud))
                        {
                            extract($RowGetStud);
                            $FileNameFinal="../uploads/AtKtUploads/".$RgNo."/";
                            $StudentName = $Name." ".$Father." ".$Mother;  
                            $ColgName = get_val("SELECT CgName FROM `Colleges` where CgId='$CgId' limit 1","CgName"); 
                            $ArrExmEsId = array_filter(explode('|',$ExmEsId));
                            ?> 
                            <tr>
                                <td style="text-align:left;vertical-align: middle;"><?echo ++$Count;?></td>
                                <td style="text-align:left;vertical-align: middle;"><?echo $RgNo;?></td>
                                <td style="text-align:left;vertical-align: middle;"><?echo $StudentName;?></td>
                                <td style="text-align:left;vertical-align: middle;">
                                    <?
                                    foreach ($ArrExmEsId as $key => $SingleExmEsId) 
                                    {
                                        echo $EsName = get_val("select EsName from ExamSub where EsId='$SingleExmEsId'","EsName")."|";
                                    }
                                    ?>
                                </td>
                                <td style="text-align:left;vertical-align: middle;"><?echo $AtKtReqReason;?></td>
                                <td style="text-align:center;vertical-align: middle;">
                                    <?if($GetWrkFlwOrder == '2' and $AtKtFile==''){?>
                                    <label style="color:blue; margin:0px !important; cursor:pointer;" id="Lbl<? echo $AtKtReqId; ?>">
                                        <span id="ImgName"></span>
                                        <input type="file" style="display: none;" name="Doc<? echo $AtKtReqId; ?>" id="Doc<? echo $AtKtReqId; ?>" onchange="return CheckUploaded(this,'Lbl<? echo $AtKtReqId; ?>','ImgName');" />Browse
                                    </label>
                                    <?}
                                    elseif($AtKtFile!='')
                                    {
                                        ?>
                                        <a href="#" class="ModalDocumentViewer" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalView" data-prod-id="Profile" data-id="<? echo $FileNameFinal.$AtKtFile; ?>" title="View Document">View File</a>    
                                        <!-- <a target="_Blank" href="<? ///echo $FileNameFinal.$AtKtFile; ?>" title="View Document">View File</a> --> 
                                        <?
                                    }
                                    ?>
                                </td>
                                <td style="text-align:center;vertical-align: middle;">
                                    <?
                                        $comboid="AtKtAppr_".$AtKtReqId;
                                        $OnchangeFuncRemk='AtKtRmk(this.value,'.$AtKtReqId.')';
                                        SelectCodes($condition,"1","",$comboid,$OnchangeFuncRemk,"","",'TCLC_APPRV');
                                        $disabled="";
                                        if ($AtKtVeriChStat==1) 
                                        {
                                            $disabled = "disabled";
                                        }
                                    ?>
                                    <!-- <br><span id="allaction"></span> -->
                                </td>
                                <?
                                    $sqlchild = "SELECT * FROM `CtStuAtKtReqChild` WHERE WrkFlwChPId <'$GetWrkFlwPId' and AtKtReqId='$AtKtReqId' and AtKtReqChStat='1' and EntryStat='E'  order by WrkFlwChPId DESC";
                                    $reschild = fexecute($sqlchild);
                                    $CountChild = 0;
                                    unset($ArrPrevUsrRole);
                                    unset($ArrVeriChStat);
                                    unset($ArrVeriChRmk);
                                    while($rowchild=farray_fetch($reschild))
                                    {
                                        ///extract($rowchild);
                                        $PrevWrkFlwChPId =$rowchild['WrkFlwChPId'];
                                        $PrevUsrRole = get_val("select role_description from `RoleMaster` where `id` in (select WrkFlwRole from `CtWrkFlwProcess` where `WrkFlwId` = '4' and `WrkFlwPId` ='$PrevWrkFlwChPId') and `role_type`='LOGIN' limit 1","role_description");
                                        $PrevAtKtVeriChStat =$rowchild['AtKtVeriChStat'];
                                        $PrevAtKtVeriChRmk =$rowchild['AtKtVeriChRmk'];
                                        if ($PrevAtKtVeriChStat==1) 
                                        {
                                            $PrevAtKtVeriChStatName = "<i class='fa fa-check' style='color:#32bd32;padding:2px;'></i>Approved";
                                        }
                                        elseif($PrevAtKtVeriChStat==2)
                                        {
                                            $PrevAtKtVeriChStatName ="<i class='fa fa-close' style='color:#fd1a14;padding:2px;'></i>Rejected";
                                        }
                                        ///$PrevAtKtVeriChStatName =get_val("select CdDesc from codes where CdType='TCLC_APPRV' and CdId='$PrevAtKtVeriChStat' limit 1","CdDesc");
                                        $ArrPrevUsrRole[] = $PrevUsrRole;
                                        $ArrVeriChStat[] = $PrevAtKtVeriChStatName;
                                        $ArrVeriChRmk[]= $PrevAtKtVeriChRmk;
                                    }
                                    $ImplodeArrPrevUsrRole =implode('<br>', $ArrPrevUsrRole);
                                    $ImplodeArrVeriChStat =implode('<br>', $ArrVeriChStat);
                                    $ImplodeArrVeriChRmk =implode('<br>', $ArrVeriChRmk);
                                    ?>
                                    <td style="text-align:left;vertical-align: middle;">
                                        <input type="text" name="AtKtRemrk_<?echo $AtKtReqId;?>" id="AtKtRemrk_<?echo $AtKtReqId;?>"  <?///echo $disabled;?> />
                                       <!-- <br><span id="allremark"></span> -->
                                    </td>
                                    <?
                                    $SqlChild = "SELECT * FROM `CtStuAtKtReqChild` WHERE WrkFlwChPId <='$GetWrkFlwPId'  and AtKtReqId='$AtKtReqId' and AtKtReqChStat='1' and EntryStat='E'  order by WrkFlwChPId DESC limit 1";
                                    $ResChild = fexecute($SqlChild);
                                    while($RowChild=farray_fetch($ResChild))//Start while of current id
                                    {
                                        extract($RowChild);
                                        //if($AtKtVeriStat>0)
                                        if ($ApproveStat==1 and $AtKtVeriStat==1) //Approved
                                        {
                                            if ($WrkFlwPId>$GetWrkFlwPId) 
                                            {
                                                ?>
                                                    <script>
                                                        $("#<? echo $comboid; ?>").val("<? echo $AtKtVeriChStat; ?>");
                                                        $("#AtKtRemrk_<?echo $AtKtReqId;?>").val("<? echo $AtKtVeriChRmk; ?>");
                                                        $("#<? echo $comboid; ?>").attr('disabled',true);
                                                        $("#AtKtRemrk_<?echo $AtKtReqId;?>").attr('disabled',true);
                                                        $("#alluser<?echo $AtKtReqId;?>").html("<? echo $ImplodeArrPrevUsrRole; ?>");
                                                        $("#allaction<?echo $AtKtReqId;?>").html("<? echo $ImplodeArrVeriChStat; ?>");
                                                        $("#allremark<?echo $AtKtReqId;?>").html("<? echo $ImplodeArrVeriChRmk; ?>");
                                                    </script>
                                                <?
                                            }
                                        }
                                        elseif ($ApproveStat==2) //Pending
                                        {
                                            if ($WrkFlwPId==$GetWrkFlwPId) 
                                            {
                                                if ($AtKtVeriStat==2) 
                                                {
                                                    ?>
                                                    <script>
                                                        /*$("#<? echo $comboid; ?>").val("<? echo $AtKtVeriChStat; ?>");
                                                        $("#<? echo $comboid; ?>").css('pointer-events','none');
                                                        $("#AtKtRemrk_<?echo $AtKtReqId;?>").val("<? echo $AtKtVeriChRmk; ?>");
                                                        $("#AtKtRemrk_<?echo $AtKtReqId;?>").prop('readonly',true);*/

                                                        $("#<? echo $comboid; ?>").css('display','none');
                                                        $("#AtKtRemrk_<?echo $AtKtReqId;?>").css('display','none');
                                                        $("#alluser<?echo $AtKtReqId;?>").html("<? echo $ImplodeArrPrevUsrRole; ?>");
                                                        $("#allaction<?echo $AtKtReqId;?>").html("<? echo $ImplodeArrVeriChStat; ?>");
                                                        $("#allremark<?echo $AtKtReqId;?>").html("<? echo $ImplodeArrVeriChRmk; ?>");
                                                    </script>
                                                    <?
                                                }
                                                else
                                                {
                                                ?>
                                                    <script>
                                                        $("#<? echo $comboid; ?>").val("");
                                                        $("#AtKtRemrk_<?echo $AtKtReqId;?>").attr('disabled',false);
                                                        $("#AtKtRemrk_<?echo $AtKtReqId;?>").val("");

                                                        $("#alluser<?echo $AtKtReqId;?>").html("<? echo $ImplodeArrPrevUsrRole;?>");
                                                        $("#allaction<?echo $AtKtReqId;?>").html("<? echo $ImplodeArrVeriChStat;?>");
                                                        $("#allremark<?echo $AtKtReqId;?>").html("<? echo $ImplodeArrVeriChRmk;?>");
                                                    </script>
                                                <?
                                                }
                                            }   
                                        }
                                        elseif ($ApproveStat==3 and $AtKtVeriStat==2) //Rejected
                                        {
                                            $ApprWrkFlwPId = get_val("select WrkFlwPId from CtStuAtKtReq where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and AtKtReqStat='1' and AtKtVeriStat='2' and EntryStat='E' limit 1","WrkFlwPId");
                                            $RejWrkFlwPId = $ApprWrkFlwPId -1;
                                            if ($RejWrkFlwPId==$GetWrkFlwPId) 
                                            {
                                                ?>
                                                    <script>
                                                        $("#<? echo $comboid; ?>").val("<? echo $AtKtVeriChStat; ?>");
                                                        $("#AtKtRemrk_<?echo $AtKtReqId;?>").val("<? echo $AtKtVeriChRmk; ?>");
                                                        $("#<? echo $comboid; ?>").attr('disabled',true);
                                                        $("#AtKtRemrk_<?echo $AtKtReqId;?>").attr('disabled',true);
                                                        $("#alluser<?echo $AtKtReqId;?>").html("<? echo $ImplodeArrPrevUsrRole; ?>");
                                                        $("#allaction<?echo $AtKtReqId;?>").html("<p><? echo $ImplodeArrVeriChStat; ?></p>");
                                                        $("#allremark<?echo $AtKtReqId;?>").html("<p><? echo $ImplodeArrVeriChRmk; ?></p>");
                                                    </script>
                                                <?
                                            } 
                                        }
                                        elseif ($ApproveStat==4) //Pending At Lower Level Entity
                                        {
                                            if ($WrkFlwPId<$GetWrkFlwPId) 
                                            {
                                                ?>
                                                    <script>
                                                        $("#<? echo $comboid; ?>").attr('disabled',true);
                                                        $("#AtKtRemrk_<?echo $AtKtReqId;?>").attr('disabled',true);
                                                        $("#alluser<?echo $AtKtReqId;?>").html("<? echo "NA"; ?>");
                                                        $("#allaction<?echo $AtKtReqId;?>").html("<p><? echo "NA"; ?></p>");
                                                        $("#allremark<?echo $AtKtReqId;?>").html("<p><? echo "NA"; ?></p>");
                                                    </script>
                                                <?
                                            } 
                                        }
                                    }

                                ?>
                                <input type="hidden" name="AllStudentList[]" id="AllStudentList[]" value="<? echo $AtKtReqId; ?>" />
                                <input type="hidden" name="AllStudentRgId[]" id="AllStudentRgId[]" value="<? echo $RgNo; ?>" />
                                <input type="hidden" name="HiddGetWrkFlwPId" value="<?echo $GetWrkFlwPId;?>">
                                <input type="hidden" name="HiddGetWrkFlwOrder" value="<?echo $GetWrkFlwOrder;?>">
                            </tr>
                            <?if($GetWrkFlwOrder>2){?>
                            <tr>
                                <td class="th-subhead">User</td>
                                <td class="th-subhead">User</td>
                                <td class="th-subhead">Action</td>
                                <td class="th-subhead">Remark</td>
                            </tr>
                            <?}?>
                            <tr>
                                <td id="alluser<?echo $AtKtReqId;?>"></td>
                                <td id="alluser<?echo $AtKtReqId;?>"></td>
                                <td id="allaction<?echo $AtKtReqId;?>"></td>
                                <td id="allremark<?echo $AtKtReqId;?>"></td>
                            </tr>
                    <?
                        }
                    }//end if  
            }
            if($Count==0)
            {
        ?>
            <tr>
                <td style="text-align:center;color:red; vertical-align:middle;" colspan="11">No Records Found...!</td>
            </tr>
        <?  
            }
        ?>
    </tbody>
</table>
<script type="text/javascript">

function AtKtRmk(AtKtRmkval,AtKtReqId)
{
    if(AtKtRmkval=='2')
    {
        $("#AtKtRemrk_"+AtKtReqId).attr('disabled',false);
        ///$("#TcLcGen_"+AtKtReqId).hide();
    }
    else if(AtKtRmkval=='1')
    {
        ///$("#TcLcGen_"+AtKtReqId).show();
        $("#AtKtRemrk_"+AtKtReqId).attr('disabled',false);
        $("#AtKtRemrk_"+AtKtReqId).val('');
    }
    else
    {
        $("#AtKtRemrk_"+AtKtReqId).attr('disabled',true);
        $("#AtKtRemrk_"+AtKtReqId).val('');
        ///$("#TcLcGen_"+AtKtReqId).hide();
    }
}
</script>