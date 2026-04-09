<?php

	require_once( '../Controllers/prbltype_controller.php' );
	// $token=$_POST["token"];
  	$topic_cntrl = new prbtopic_controller();
  	if(isset($_REQUEST["token"]))
  		$token = mysqli_real_escape_string($topic_cntrl->db->connect() , $_REQUEST["token"]);
  	// echo $token;

  	if($token == "insert"){

  		$type=$_POST["type"];
      $topic=$_POST["topic"];
      $class=$_POST["class"];
  		$desc=$_POST["desc"];
  		$user=$_POST["user"];

		  $type = mysqli_real_escape_string($topic_cntrl->db->connect() , $type);
      $topic = mysqli_real_escape_string($topic_cntrl->db->connect() , $topic);
	  	$class = mysqli_real_escape_string($topic_cntrl->db->connect() , $class);
	  	$desc = mysqli_real_escape_string($topic_cntrl->db->connect() , $desc);
	  	$user = mysqli_real_escape_string($topic_cntrl->db->connect() , $user);

  		if($topic_cntrl->insertPrbTopic($type, $topic, $class, $desc, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "update") {
  		$id=$_POST["id"];
  		$type=$_POST["type"];
  		$topic=$_POST["topic"];
      $class=$_POST["class"];
  		$desc=$_POST["desc"];
  		$user=$_POST["user"];
  		
      $id = mysqli_real_escape_string($topic_cntrl->db->connect() , $id);
		  $type = mysqli_real_escape_string($topic_cntrl->db->connect() , $type);
	  	$topic = mysqli_real_escape_string($topic_cntrl->db->connect() , $topic);
      $class = mysqli_real_escape_string($topic_cntrl->db->connect() , $class);
	  	$desc = mysqli_real_escape_string($topic_cntrl->db->connect() , $desc);
      	$user = mysqli_real_escape_string($topic_cntrl->db->connect() , $user);

  		if($topic_cntrl->updatePrbtopic($id, $type, $topic, $class, $desc,  $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "delete") {
  		$id=$_POST["id"];
	  	$id = mysqli_real_escape_string($topic_cntrl->db->connect() , $id);

  		$delete_data = $topic_cntrl->deletePrbTpc($id);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}

  	elseif ($token == "countrow") {

  		$user = $_POST["user"];

      	$user = mysqli_real_escape_string($topic_cntrl->db->connect() , $user);

  		$countrow = $topic_cntrl->countprblmtopic($user);
  		
		echo $countrow;
  	}

  	elseif ($token == "view") {

  		$user = $_REQUEST["user"];

      	$user = mysqli_real_escape_string($topic_cntrl->db->connect() , $user);
      	
      	$limit = 15;
	    if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; };  
	    $start_from = ($page-1) * $limit;  


  		$prbtopic_data = $topic_cntrl->prblmtopicinfo($user,$start_from,$limit);
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$table = "";
  		if($prbtopic_data != false){
  			if(mysqli_num_rows($prbtopic_data)>0)
			{
				while($fetch_data = mysqli_fetch_array($prbtopic_data,MYSQLI_ASSOC)){
					$table .= "<tr style='text-align: center;'>";
					$table .= "<td>";
					$table .= $fetch_data['id'];
					$table .= "</td>";
					$table .= "<td><b>";
					$table .= $fetch_data['dept']."<br><span style='display:none'>#".$fetch_data['prblmtype']."</span>";
					$table .= "</b></td>";
          $table .= "<td>";
          $table .= $fetch_data['classify'];
          $table .= "</td>";
          $table .= "<td>";
					$table .= $fetch_data['topic'];
					$table .= "</td>";
					$table .= "<td>";
					$table .= $fetch_data['desc'];
					$table .= "</td>";
					$table .= "<td>";
					$table .= ($fetch_data['updated_at'] == "" ? $fetch_data['created_at'] : $fetch_data['updated_at']);
					$table .= "</td>";
			        $table .= "<td>";
			        $table .= $fetch_data['addedby'];
			        $table .= "</td>";
					$table .= "<td  style='text-align: right;'>";
					$table .= "<button type='button' class='edit' title='Edit' style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i></button>
                  <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button></td></tr>";
				}
			}
  		}

		echo $table;
  	}
  	elseif ($token == "srcview") {

  		$user = $_REQUEST["user"];
  		$srcvalue = $_REQUEST["srcvalue"];

      	$user = mysqli_real_escape_string($topic_cntrl->db->connect() , $user);
      	$srcvalue = mysqli_real_escape_string($topic_cntrl->db->connect() , $srcvalue);

  		$prbtopic_data = $topic_cntrl->srcprbtopic($user,$srcvalue);
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$table = "";
  		if($prbtopic_data != false){
  			if(mysqli_num_rows($prbtopic_data)>0)
			{
				while($fetch_data = mysqli_fetch_array($prbtopic_data,MYSQLI_ASSOC)){
				$table .= "<tr style='text-align: center;'>";
				$table .= "<td>";
				$table .= $fetch_data['id'];
				$table .= "</td>";
				$table .= "<td><b>";
				$table .= $fetch_data['dept']."<br>#".$fetch_data['prblmtype'];
				$table .= "</b></td>";
				$table .= "<td>";
				$table .= $fetch_data['topic'];
				$table .= "</td>";
				$table .= "<td>";
				$table .= $fetch_data['desc'];
				$table .= "</td>";
				$table .= "<td>";
				$table .= ($fetch_data['updated_at'] == "" ? $fetch_data['created_at'] : $fetch_data['updated_at']);
				$table .= "</td>";
		        $table .= "<td>";
		        $table .= $fetch_data['addedby'];
		        $table .= "</td>";
				$table .= "<td  style='text-align: right;'>";
				$table .= "<button type='button' class='edit' title='Edit' style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i></button>
                  <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button></td></tr>";
				}
			}
  		}

		echo $table;
  	}
  	elseif($token == "showdept"){

      $dept_data = $topic_cntrl->allDept();
      $option = "";
      if($dept_data != false){
        if(mysqli_num_rows($dept_data)>0)
        {
          $option .= "<option value='null'>Select Problem Type</option>";
          while($fetch_dept = mysqli_fetch_array($dept_data,MYSQLI_ASSOC)){
            $option .= "<option value='";
            $option .= $fetch_dept['id'];
            $option .= "'>";
            $option .= $fetch_dept['dept'];
            $option .= "</option>";
          
          }
        }
      }
      echo $option;
    }
  	else{
  		return false;
  	}
?>

