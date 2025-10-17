<div class="container-fluid">
    <div class="panel panel-default">
        <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
            <div class="row">
                <div class="form-group col-md-11" style="margin-bottom:0px;">
                    <strong>Marksheet Header Configuration</strong>
                </div>
            </div>
        </div>
        <div class="row">
           
            <div class="form-group col-md-2">
                <label> No. of Row</label>
                <? selectRandomNumberCombo($refresh,$required,'100',"form-control input-sm",$disabled,"10",'ajax_combo3("MarkSheetHeaderConfigSave.php","#MarksStatement","#MarkHeader","",".body_overlay","ShowHeaderConfig");',$compl,"HeaderRowNo");?>
            </div>

            <div class="form-group col-md-2">
                <label> No. of Columns</label>
                <? selectRandomNumberCombo($refresh,$required,'100',"form-control input-sm",$disabled,"10",'ajax_combo3("MarkSheetHeaderConfigSave.php","#MarksStatement","#MarkHeader","",".body_overlay","ShowHeaderConfig");',$compl,"HeaderColum");?>
            </div> 
            <div class="form-group col-md-4" style="padding-top:25px !important">
                <input type="button" class="btn btn-primary btn-sm" name="BtnAdd" id="BtnAdd" value="Add" onclick='return ajax_combo3("MarkSheetConfigSave.php","#MarksStatement","#SaveMsg","",".body_overlay","SaveHeaderConfig");'>
            </div>
            <?
            //if(!empty($MarkSheetId))
            {?>
            
                <div class="form-group col-md-2" id="DivMarkSchema">
                    <label> Marksheet Schema</label>
                    <?sel_property("HeaderSchemaId","SELECT MarkSheetId,MarkSheetName FROM `MarkSheetMaster` where MarkSheetStat='1' and MarkSheetHeader!=''","MarkSheetId","MarkSheetName",$HeaderSchemaId,$refresh,$required,$size,"form-control input-sm",$disabled,$onclick,$AllId,$AllLabel,$multicheckbox,$selectAllActive);?>
                </div>
                <div class="form-group col-md-2" style="padding-top:25px !important" id="DivCopyMarkSchema">
                    <input type="button" class="btn btn-primary btn-sm" name="BtnAdd" id="BtnAdd" value="Copy Header Configuration" onclick='return ajax_combo3("MarkSheetHeaderConfigSave.php","#MarksStatement","#SaveMsg","",".body_overlay","CopyHeaderConfigSchema");'>
                </div><?
            } ?>
            
            <div class="col-md-12 form-group" id="MarkHeader">  </div> 
            <div class="col-md-12 form-group" id="HeaderConfigTbl"> </div>
            <?php
                        
            $ArrForCustomColumn=array("NA"=>"Not Applicable","SCN"=>"Show Candidate Name","SMN"=>"Show Mother's Name","SFN"=>"Show Father Name","SFC"=>"Show Faculty","SPC"=>"Show Program / Course","SEXAM"=>"Show Semester / Year","SBRANCH"=>"Show Branch","SPRN"=>"Show PRN","SSEN"=>"Show Seat No.","SCLGNAME"=>"Show College Name With Code","SEXMCENTER"=>"Show Exam Center Name","SSRN"=>"Show Statement.No ","SSPECIALIZATION"=>"Show Specialization","SCLGNAMEONLY"=>"Show Only College Name","SEXMNAME"=>"Show Examination Name","SCLGCODEONLY"=>"Show Only College Code");    
            foreach($ArrForCustomColumn as $IndexForCusCol => $CustomColVal)
            {?>
                <input type="hidden" name="ArrForCustomColumn[<? echo $IndexForCusCol;?>]" id="ArrForCustomColumn" value="<? echo $CustomColVal;?>"><?
            }
            $CorneredColumn=array("NA"=>"Not Applicable","SCPHOTO"=>"Show Candidate Photo","SQRCODE"=>"Show QR-Code");
            foreach($CorneredColumn as $IndexCornerCol => $CornerCol)
            {?>
                <input type="hidden" name="CorneredColumn[<? echo $IndexCornerCol;?>]" id="CorneredColumn" value="<? echo $CornerCol;?>"><?
            }
            ?>  
        </div>
    </div>
</div>
