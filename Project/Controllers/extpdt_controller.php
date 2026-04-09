<?php

class extproduct_controller {
	public $db;

	function __construct() {
		require_once '../Controllers/Database/db_connect.php';
		// connecting to database
		$this->db = new DB_Connect();
		$this->db->connect();
	}

	// destructor
	function __destruct() {

	}
	function makeid($table,$field,$catshort)
	{
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		$dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		$dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		$mydate = $dt->format("my");
		$onlymonth = $dt->format("m");
		$onlyy = $dt->format("y");
		$prefix = "EXT-".$mydate."-";

		$query = mysqli_query($this->db->connect(), "SELECT MAX($field) AS `maxid` FROM $table WHERE $field LIKE '$prefix%' ");
		$fetch = mysqli_fetch_array($query,MYSQLI_ASSOC);
		
		$max_id = $fetch['maxid']; // LAP-0917-0001
		//echo $max_id;
		if($max_id != ""){
			$prefix_length= strlen($prefix);// 9
			$max_id_length= strlen($max_id); // 13

			$only_id=substr($max_id,$prefix_length); // 00001
			$new_id=(int)($only_id);  // 1
			$new_id++;  // 2
			
			$zero_count=$max_id_length-$prefix_length-strlen($new_id); // 13-9-1 = 000
			$zero= str_repeat("0",$zero_count);	
			
			$made_id=$prefix.$zero.$new_id;
		}
		else{
			$mnth = (int)$onlymonth-1;
			while ($mnth != 0) {
				if($mnth > 0 && $mnth <10){
					$src = "0".$mnth;
				}
				else{
					$src = $mnth;
					//echo "<br> ".$src;
				}
				$srcprefix = "EXT-".$src.$onlyy."-";
				//echo "<br>".$srcprefix;
				$query1 = mysqli_query($this->db->connect(), "SELECT MAX($field) AS `maxid` FROM $table WHERE $field LIKE '$srcprefix%' ");
				$fetch1 = mysqli_fetch_array($query1,MYSQLI_ASSOC);
				// echo "SELECT MAX($field) AS `maxid` FROM $table WHERE $field LIKE '$src%' ";
				$max_id1 = $fetch1['maxid']; // LAP-0817-0011
				if($max_id1 != ""){

					$prefix_length1= strlen($prefix);// 9
					$max_id_length1= strlen($max_id1); // 13

					$only_id1=substr($max_id1,$prefix_length1); // 00001
					// echo "<br>onlyid:".$only_id1;
					$new_id1=(int)($only_id1);  // 1
					$new_id1++;  // 2
					//echo "<br>onlyid:".$new_id1;
					$zero_count1=$max_id_length1-$prefix_length1-strlen($new_id1); // 13-9-1 = 000
					$zero1= str_repeat("0",$zero_count1);	
					
					$made_id=$prefix.$zero1.$new_id1;

					break;
				}else{
					$mnth --;
					// echo $mnth;
				}
				$made_id=$prefix."0001";
			}
			// $made_id=$prefix."0001";
		}
		return($made_id);
		
	}


	public function insertPdt($category, $brand, $modelno, $spec, $assignqty, $added_byid){
		$pdt_id = $this->makeid('inv_p_pdt_info','id','');
		$sl = "no".$pdt_id;
		$spec = '[{"item":"Spec","value":"'.$spec.'"}]';
		$insPDT = mysqli_query($this->db->connect(), "INSERT INTO `inv_p_pdt_info` (`id`,`serialno`,`cat_id`,`brand`,`modelno`,`spec`,`recived_date`,`warranty`,`added_by`,`added_byid`) VALUES ('$pdt_id','$sl','$category','$brand','$modelno','$spec',NOW(),'0000-00-00 00:00:0',(SELECT `fullname` from `inv_staff_info` WHERE `id` = '$added_byid'),'$added_byid') ");	


		$this->db->close($this->db->connect());


		if($insPDT){
			$insPDTS = mysqli_query($this->db->connect(), "INSERT INTO `inv_p_stock` (`pdt_id`,`assign_qty`,`qty`) VALUES('$pdt_id','0','$assignqty')");
			if($insPDTS){
				return $pdt_id;
			}
			
		} else {
			// echo "false";

			return "INSERT INTO `inv_p_pdt_info` (`id`,`serialno`,`cat_id`,`brand`,`modelno`,`spec`,`recived_date`,`added_by`,`added_byid`) VALUES ('$pdt_id','$sl','$category','$brand','$modelno','$spec',NOW(),(SELECT `fullname` from `inv_staff_info` WHERE `id` = '$added_byid'),'$added_byid') ";
		}
	}
	public function insextPdtCat($category, $categoryid){
		$insECat = mysqli_query($this->db->connect(), "INSERT INTO `inv_p_extp_cat` VALUES ('$categoryid','$category') ");	


		$this->db->close($this->db->connect());

		if($insECat){

			return true;
		} else {
			// echo "false";
			return false;
		}
	}
	public function updatepdt($pdtid, $category, $brand, $modelno, $added_byid){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		 $dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		 $dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		 $date = $dt->format("Y-m-d H:i:s");

		 
		 $updatePDT = mysqli_query($this->db->connect(), "UPDATE `inv_p_pdt_info` SET `cat_id`='$category',`brand`='$brand',`modelno`='$modelno',`updated_at`='$date',`added_by`=(SELECT `fullname` from `inv_staff_info` WHERE `id` = '$added_byid'),`added_byid`='$added_byid' WHERE `id` = '$pdtid'");

		 $this->db->close($this->db->connect());

		 if($updatePDT){
		 	return true;
		 }
		 else{
			// echo "UPDATE `inv_p_pdt_info` SET `cat_id`='$category',`brand`='$brand',`modelno`='$modelno',`updated_at`='$date',`added_by`=(SELECT `fullname` from `inv_staff_info` WHERE `id` = '$added_byid'),`added_byid`='$added_byid' WHERE `id` = '$pdtid'";
		 	return false;
		 }
		 
		}
		public function upextPdtCat($category, $categoryid){
			$upECat = mysqli_query($this->db->connect(), "REPLACE INTO `inv_p_extp_cat` VALUES ('$categoryid','$category') ");	

			$this->db->close($this->db->connect());

			if($upECat){
				return true;
			} else {
			// echo "false";
				return false;
			}
		}
		public function delExtCat($catid){
			
			$delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_p_extp_cat` WHERE `cat_id`='$catid'");

			$this->db->close($this->db->connect());

			if($delete){
				return true;
			}else {
				echo "DELETE FROM `inv_p_extp_cat` WHERE `categoryid`='$catid'";
				return false;
			}
			
		}
		public function deletedata($pdtid){
			
			$delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_p_pdt_info` WHERE `id`='$pdtid'");

			$this->db->close($this->db->connect());

			if($delete){
				return true;
			}else {
				return false;
			}
			
		}

		public function allCategory(){
			$category = mysqli_query($this->db->connect(), "SELECT `cat_id`,`cat_name` FROM `inv_p_pdt_cat` ORDER BY `cat_name` ASC");

			$this->db->close($this->db->connect());

			if($category){
				return $category;
			} else {
				return false;
			}
		}
		
		public function allBrand(){
			$brand = mysqli_query($this->db->connect(), "SELECT `id`,`brand` FROM `inv_p_brand_info` ORDER BY `brand` ASC");

			$this->db->close($this->db->connect());

			if($brand){
				return $brand;
			} else {
				return false;
			}
		}
		public function extCatInfo(){
			$eCatList = mysqli_query($this->db->connect(), "SELECT `cat_id`,`category` FROM `inv_p_extp_cat` ORDER BY `category` ASC");

			$this->db->close($this->db->connect());

			if($eCatList){
				return $eCatList;
			} else {
				return false;
			}
		}

		public function extPDTInfo(){
			$pdtList = mysqli_query($this->db->connect(), "SELECT `id`,`cat_id`,`brand`,`modelno` FROM `inv_p_pdt_info` WHERE `id` LIKE 'EXT-%' ORDER BY `id` DESC");

			$this->db->close($this->db->connect());
			
			if($pdtList){
				return $pdtList;
			} else {
				return false;
			}
		}
		
	}
	?>