<div class="container-fluid">
    <div class="panel panel-default">
        <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
            <div class="row">
                <div class="form-group col-md-11" style="margin-bottom:0px;">
                    <strong>Marksheet Abbrevations & Margins</strong>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="form-group col-md-6" style="padding-top:5px;">
            <textarea id="MarkSheetAbbr" name="MarkSheetAbbr" class="form-control input-sm" rows="3" cols="50" placeholder="Define Abbrevation Here"> </textarea>
            </div>
            <div class="form-group col-md-6" style="padding-top:5px;">
            <?
            $ArrForMarDet1=array("LFM","RHM","TPM","BOM","HDM","FTM");
            $ArrForMarDet=array("LFM"=>"Left Margin","RHM"=>"Right Margin","TPM"=>"Top Margin","BOM"=>"Bottom Margin","HDM"=>"Header Margin","FTM"=>"Footer Margin");
            $DefaultValueForMarDet=array("LFM"=>"5","RHM"=>"5","TPM"=>"25","BOM"=>"10","HDM"=>"10","FTM"=>"10"); ?>     
            <table class="table table-bordered" style="font-size:13px;margin-bottom: 0px;" width="100%" border="1">
                <thead>
                    <tr><th>Margin Details</th></tr>
                </thead>
            </table>
            <table class="table table-bordered" style="font-size:13px;margin-bottom: 0px;" width="100%" border="1">
                <tbody> <?
                    //foreach($ArrForMarDet as $MdtIndex => $MarDet)
                    for($Abc=0;$Abc<sizeof($ArrForMarDet);$Abc++)
                    {
                       ?>
                        <tr><?php
                            for($z=0;$z<3;$z++)
                            { 
                                $MdtIndex=$Xyz=$ArrForMarDet1[$Abc];
                                $MarDet=$ArrForMarDet[$Xyz];?>
                                <td> <? echo $MarDet;?></td>
                                <td>
                                    <? selectRandomNumberCombo($refresh,$required,'80','',$disabled,$condition,$onclick,$compl,$MdtIndex);?> 
                                    <script> $('#<?echo $MdtIndex;?>').val('<?echo $DefaultValueForMarDet[$MdtIndex];?>');</script>
                                </td>
                                <input type="hidden" name="ArrForMarDet[<? echo $MdtIndex;?>]" id="ArrForMarDet" value="<? echo $MarDet;?>"><?php
                                if($z < 2) {$Abc++;}
                            }?>
                        </tr><?
                    } ?>
            </tbody>
            </table>
            </div>
        </div>
    </div>
</div>