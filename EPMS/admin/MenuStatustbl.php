<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th width="07%" style="text-align:center">Sr No.</th>
            <th width="86%">Menu Name</th>
             <th width="07%" style="text-align:center">
                <input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" />
            </th>
        </tr>
    </thead>
    <tbody id="myTableBody">
        <?
            
            
          $sql="select * from ". TABLE_MENU ." where is_heading!='0'  order by menu_caption";
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data);
			    
        ?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td><?echo $menu_caption;?></td>
                    <td style="text-align:center">
                        <input type="checkbox" name="chk_<?echo $menu_id?>" id="chk_<?echo $menu_id?>" value="1" class="menu_id11" <?if(($menu_stat=="1")){ echo "checked"; }?> />
					</td>
                </tr>
        <?  
            }

			?>
		
		 <?
            if($count==0)
            {
        ?>
                <tr>
                    <td style="text-align:center;color:red" colspan="3">No Records Found...!</td>
                </tr>
        <?
            }
        ?>
    </tbody>
	
</table>