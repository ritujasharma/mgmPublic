<style>
	.link {
		padding:5px 10px;
		background:#00b4cc;
		border:white 3px solid;
		/*border-left:0px;*/
		cursor:pointer;
		color:white;
		font-weight:bold;
		font-family: "Times New Roman", Times, serif;
	}
	.link:hover {
		color:white;
	}
	.disabled {
		cursor:not-allowed;
		color:white;
	}
	.current {
		background:#d8d6d4;
		font-weight:bold;
		color:black;
	}
	.current:hover {
		color:black;
	}
	#pagination {
		margin-bottom:20px;
		float:right;
	}
	.dot {
		padding:5px 10px;
		background: transparent;
	}
</style>
<?php
class PerPage {
	public $perpage;
	
	// function __construct() {
	// 	$this->perpage = $PerPage;
	// }

	function PerPage($Limit) {
		$this->perpage = $Limit;
	}
	
	function getAllPageLinks($count,$href,$formid,$responseid,$loaderclass)
	{
		$output = '';
		if(!isset($_REQUEST["page"])) $_REQUEST["page"] = 1;
		if($this->perpage != 0)
			$pages  = ceil($count/$this->perpage);
		if($pages>1) {
			if($_REQUEST["page"] == 1)
				$output = $output . '<span class="link first disabled">First</span><span class="link disabled">Previous</span>';
			else	
				$output = $output . '<a class="link first" onclick="getresult(\'' . $href . (1) . '\',\''.$formid.'\',\''.$responseid.'\',\''.$loaderclass.'\')" >First</a><a class="link" onclick="getresult(\'' . $href . ($_REQUEST["page"]-1) . '\',\''.$formid.'\',\''.$responseid.'\',\''.$loaderclass.'\')" >Previous</a>';
			
			
			if(($_REQUEST["page"]-3)>0) {
				if($_REQUEST["page"] == 1)
					$output = $output . '<span id=1 class="link current">1</span>';
				else				
					$output = $output . '<a class="link" onclick="getresult(\'' . $href . '1\',\''.$formid.'\',\''.$responseid.'\',\''.$loaderclass.'\')" >1</a>';
			}
			if(($_REQUEST["page"]-3)>1) {
					$output = $output . '<span class="dot">...</span>';
			}
			
			for($i=($_REQUEST["page"]-2); $i<=($_REQUEST["page"]+2); $i++)	{
				if($i<1) continue;
				if($i>$pages) break;
				if($_REQUEST["page"] == $i)
					$output = $output . '<span id='.$i.' class="link current">'.$i.'</span>';
				else				
					$output = $output . '<a class="link" onclick="getresult(\'' . $href . $i . '\',\''.$formid.'\',\''.$responseid.'\',\''.$loaderclass.'\')" >'.$i.'</a>';
			}
			
			if(($pages-($_REQUEST["page"]+2))>1) {
				$output = $output . '<span class="dot">...</span>';
			}
			if(($pages-($_REQUEST["page"]+2))>0) {
				if($_REQUEST["page"] == $pages)
					$output = $output . '<span id=' . ($pages) .' class="link current">' . ($pages) .'</span>';
				else				
					$output = $output . '<a class="link" onclick="getresult(\'' . $href .  ($pages) .'\',\''.$formid.'\',\''.$responseid.'\',\''.$loaderclass.'\')" >' . ($pages) .'</a>';
			}
			
			if($_REQUEST["page"] < $pages)
				$output = $output . '<a  class="link" onclick="getresult(\'' . $href . ($_REQUEST["page"]+1) . '\',\''.$formid.'\',\''.$responseid.'\',\''.$loaderclass.'\')" >Next</a><a  class="link" onclick="getresult(\'' . $href . ($pages) . '\',\''.$formid.'\',\''.$responseid.'\',\''.$loaderclass.'\')" >Last</a>';
			else				
				$output = $output . '<span class="link disabled">Next</span><span class="link disabled">Last</span>';
			
			
		}
		return $output;
	}
}
?>