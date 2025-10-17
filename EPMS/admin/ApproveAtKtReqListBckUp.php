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
}
</style>
<table id="abc" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:center">Rg No.</th>
            <th style="text-align:left">College</th>
            <th style="text-align:left">Student Name</th>
            <!-- <th style="text-align:center">Email Id</th> -->
            <th style="text-align:left">Subject</th>
            <th style="text-align:left">Request</th>
            <th style="text-align:center">Action</th>
            <th style="text-align:center">FileUpload</th>
            <th style="text-align:center">Remark</th>
        </tr>
    </thead>
    <tbody>
        <? 
        $UsrRoleId=$_SESSION['UsrRoleId'];
        $UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
        $GetWrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='4' and WrkFlwRole='$UsrRoleAutoId' limit 1","WrkFlwPId");
        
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

                    $GetStud = "select * from ".TABLE_ICRREGN." where RgNo ='$RgNo' limit 1";
                    $ResGetStud = fexecute($GetStud);
                    while($RowGetStud=farray_fetch($ResGetStud))
                    {
                        extract($RowGetStud);
                        $StudentName = $Name." ".$Father." ".$Mother;  
                        $ColgName = get_val("SELECT CgName FROM `Colleges` where CgId='$CgId' limit 1","CgName"); 
                        /*$AtKtReqReason = get_val("select AtKtReqReason from CtStuAtKtReq where RgNo='$RgNo' and AtKtReqStat='1' limit 1","AtKtReqReason");
                        $ExmEsId = get_val("select ExmEsId from CtStuAtKtReq where RgNo='$RgNo' and AtKtReqStat='1' limit 1","ExmEsId");*/
                        $ArrExmEsId = array_filter(explode('|',$ExmEsId));
                        ?> 
                        <tr>
                            <td style="text-align:center"><?echo ++$Count;?></td>
                            <td style="text-align:center"><?echo $RgNo;?></td>
                            <td><?echo $ColgName;?></td>
                            <td><?echo $StudentName;?></td>
                            <!-- <td style="text-align:center"><?//echo $EMail;?></td> -->
                            <td>
                                <?
                                foreach ($ArrExmEsId as $key => $SingleExmEsId) 
                                {
                                    echo $EsName = get_val("select EsName from ExamSub where EsId='$SingleExmEsId'","EsName")."|";
                                }
                                ?>
                            </td>
                            <td><?echo $AtKtReqReason;?></td>
                            <td style="text-align:center; vertical-align:middle;">
                                <?
                                    $comboid="AtKtAppr_".$AtKtReqId;
                                    $OnchangeFuncRemk='AtKtRmk(this.value,'.$AtKtReqId.')';
                                    SelectCodes($condition,"1","",$comboid,$OnchangeFuncRemk,"","",'TCLC_APPRV');
                                    $disabled="";
                                    if ($AtKtVeriStat==1) 
                                    {
                                        $disabled = "disabled";
                                    }
                                ?>
                            </td>
                            <td align="center">
                                <label style="color:blue; margin:0px !important; cursor:pointer;" id="Lbl<? echo $AtKtReqId; ?>">
                                    <input type="file" style="display: none;" name="Doc<? echo $AtKtReqId; ?>" id="Doc<? echo $AtKtReqId; ?>" onchange="return CheckUploaded(this,'<? echo $AtKtReqId; ?>');" />Browse
                                </label>
                                <!-- <input type="file" name="Doc<? echo $AtKtReqId; ?>" id="Doc<? echo $AtKtReqId; ?>" style="" onchange="return CheckUploaded(this,'Doc<? echo $AtKtReqId; ?>');"/> -->
                            </td>
                            <td style="text-align:center; vertical-align:middle;">
                                <input type="text" name="AtKtRemrk_<?echo $AtKtReqId;?>" id="AtKtRemrk_<?echo $AtKtReqId;?>"  <?echo $disabled;?> />
                            </td>
                            <?
                                //if($AtKtVeriStat>0)
                                if ($ApproveStat==1 and $AtKtVeriStat==1) //Approved
                                {
                                    if ($WrkFlwPId>$GetWrkFlwPId) 
                                    {
                                        ?>
                                            <script>
                                                $("#<? echo $comboid; ?>").val("<? echo $AtKtVeriStat; ?>");
                                                $("#AtKtRemrk_<?echo $AtKtReqId;?>").val("<? echo $AtKtVeriRmk; ?>");
                                                $("#<? echo $comboid; ?>").attr('disabled',true);
                                                $("#AtKtRemrk_<?echo $AtKtReqId;?>").attr('disabled',true);
                                            </script>
                                        <?
                                    }
                                }
                                elseif ($ApproveStat==2) //Pending
                                {
                                    if ($WrkFlwPId==$GetWrkFlwPId) 
                                    {
                                        /*echo "<br>".$AtKtVeriStat;*/
                                        if ($AtKtVeriStat==2) 
                                        {
                                            ?>
                                            <script>
                                                $("#<? echo $comboid; ?>").val("<? echo $AtKtVeriStat; ?>");
                                                $("#AtKtRemrk_<?echo $AtKtReqId;?>").val("<? echo $AtKtVeriRmk; ?>");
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
                                                $("#<? echo $comboid; ?>").val("<? echo $AtKtVeriStat; ?>");
                                                $("#AtKtRemrk_<?echo $AtKtReqId;?>").val("<? echo $AtKtVeriRmk; ?>");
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
                                            </script>
                                        <?
                                    } 
                                }
                            ?>
                            <input type="hidden" name="AllStudentList[]" id="AllStudentList[]" value="<? echo $AtKtReqId; ?>" />
                            <input type="hidden" name="AllStudentRgId[]" id="AllStudentRgId[]" value="<? echo $RgNo; ?>" />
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
	    <?}?>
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
		$("#AtKtRemrk_"+AtKtReqId).attr('disabled',true);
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