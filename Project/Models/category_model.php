<?php

	require_once( '../Controllers/category_controller.php' );
	// $token=$_POST["token"];
  	$cate_cntrl = new category_controller();
  	if(isset($_POST["token"]))
  		$token = mysqli_real_escape_string($cate_cntrl->db->connect() , $_POST["token"]);
  	// echo $token;

  	if($token == "insert"){
  		$catname=$_POST["catname"];
  		$shortname=$_POST["shortname"];
  		$desc=$_POST["desc"];
      $is_serial = $_POST["is_serial"];
      $assigntype = $_POST["assigntype"];
  		$user=$_POST["user"];

		  $catname = mysqli_real_escape_string($cate_cntrl->db->connect() , $catname);
	  	$shortname = mysqli_real_escape_string($cate_cntrl->db->connect() , $shortname);
	  	$desc = mysqli_real_escape_string($cate_cntrl->db->connect() , $desc);
      $is_serial = mysqli_real_escape_string($cate_cntrl->db->connect() , $is_serial);
      $assigntype = mysqli_real_escape_string($cate_cntrl->db->connect() , $assigntype);
	  	$user = mysqli_real_escape_string($cate_cntrl->db->connect() , $user);

  		if($cate_cntrl->insertCategory($catname, strtoupper($shortname), $desc, $is_serial, $assigntype, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "update") {
  		$id=$_POST["id"];
  		$catname=$_POST["catname"];
  		$shortname=$_POST["shortname"];
  		$desc=$_POST["desc"]; 
      $is_serial = $_POST["is_serial"];
      $assigntype = $_POST["assigntype"];
      $user=$_POST["user"];
  		

		  $catname = mysqli_real_escape_string($cate_cntrl->db->connect() , $catname);
	  	$shortname = mysqli_real_escape_string($cate_cntrl->db->connect() , $shortname);
	  	$desc = mysqli_real_escape_string($cate_cntrl->db->connect() , $desc);
      $is_serial = mysqli_real_escape_string($cate_cntrl->db->connect() , $is_serial);
      $assigntype = mysqli_real_escape_string($cate_cntrl->db->connect() , $assigntype);
	  	$id = mysqli_real_escape_string($cate_cntrl->db->connect() , $id);
      $user = mysqli_real_escape_string($cate_cntrl->db->connect() , $user);

  		if($cate_cntrl->updateCategory($id, $catname, strtoupper($shortname), $desc, $is_serial, $assigntype, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "delete") {
  		$id=$_POST["id"];
	  	$id = mysqli_real_escape_string($cate_cntrl->db->connect() , $id);

  		$delete_data = $cate_cntrl->deleteCategory($id);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}

  	elseif ($token == "view") {


  		$cate_data = $cate_cntrl->categoryInfo();
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$table = "";
  		if($cate_data != false){
  			if(mysqli_num_rows($cate_data)>0)
			{
				while($fetch_cate = mysqli_fetch_array($cate_data,MYSQLI_ASSOC)){
				$table .= "<tr style='text-align: center;'>";
				$table .= "<td>";
				$table .= $fetch_cate['cat_id'];
				$table .= "</td>";
				$table .= "<td><b>";
				$table .= $fetch_cate['cat_name'];
				$table .= "</b></td>";
				$table .= "<td>";
				$table .= $fetch_cate['cat_shortname'];
				$table .= "</td>";
				$table .= "<td>";
				$table .= $fetch_cate['cat_desc'];
				$table .= "</td>";
        $table .= "<td>";
        $table .= $fetch_cate['catserial'];
        $table .= "</td>";
        // $table .= "<td>";
        // $table .= $fetch_cate['assigntype'];
        // $table .= "</td>";
				$table .= "<td>";
				$table .= ($fetch_cate['updated_at'] == "" ? $fetch_cate['created_at'] : $fetch_cate['updated_at']);
				$table .= "</td><td  style='text-align: right;'>";
				$table .= "<button type='button' class='edit' title='Edit' style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i></button>
                  <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button></td></tr>";
	// onclick="return onEdit(this)";
				}
			}
  		}
		
		// $table .= "</tbody></table>";

		// $script = "<script> $(document).ready( function () {
  //       					$('#bootstrap-table').bdt({
		// 			            showEntriesPerPageField: 1,
		// 						showSearchForm: 1,
		// 			        	});
		// 			    	});</script>";
		echo $table;
  	}
  	else{
  		return false;
  	}
?>

