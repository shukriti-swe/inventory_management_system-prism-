<?php  

//connect to the database 
// $connect = mysql_connect("localhost","username","password"); 
// mysql_select_db("mydatabase",$connect); //select the table 
// 

// $jsonarray = array();


$item1 = array();

define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASSWORD", "");
define("DB_DATABASE", "db_inventory_mngt");
$connect=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE) or die('Database Not Connect');


function make_supplier_id($table,$field,$prefix,$id_length)
	{
		$connect=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE) or die('Database Not Connect');

		$query = mysqli_query($connect, "SELECT MAX($field) AS `maxid` FROM $table");
		$fetch = mysqli_fetch_array($query,MYSQLI_ASSOC);
		
		$max_id= $fetch['maxid'];
		//echo $max_id;
		$prefix_length= strlen($prefix);
		
		$only_id=substr($max_id,$prefix_length);
		$new_id=(int)($only_id);
		$new_id++;
		
		$zero_count=$id_length-$prefix_length-strlen($new_id);
		$zero= str_repeat("0",$zero_count);	
		
		$made_id=$prefix.$zero.$new_id;
		
		return($made_id);
			
	}
$status = 1;
$user = "Default";
if (@$_FILES[csv][size] > 0) { 

    //get the csv file 
    $file = @$_FILES[csv][tmp_name]; 
    $handle = fopen($file,"r"); 
    $c = 1;

	$file = fopen($file,"r");
	
	while(! feof($file))
	{


	    $data = (fgetcsv($file));
	    
	    // $data = (fgetcsv($file));
	  
	    echo "<pre>";
	    print_r($data);
	    // $c ++;
     $sup_id= make_supplier_id('inv_supplier','id','SUP-',7);
     echo $sup_id;
     $ifexits = mysqli_query($connect, "SELECT `id` FROM  `inv_supplier` WHERE `name`='$data[0]' ");
     if(mysqli_num_rows($ifexits)>0)
     {

     }else{
     	$insSup = mysqli_query($connect, "INSERT INTO `inv_supplier` (`id`,`name`,`cn_person`,`contact1`,`contact2`,`address`,`status`,`added_by`) VALUES('$sup_id','$data[0]','$data[1]','$data[3]','$data[4]','$data[2]','$status','$user')");
		 echo "INSERT INTO `inv_supplier` (`id`,`name`,`cn_person`,`contact1`,`contact2`,`address`,`status`,`added_by`) VALUES('$sup_id','$data[0]','$data[1]','$data[3]','$data[4]','$data[2]','$status','$user')";
			
	      if($insSup){
	       	// echo "true";
	           // return true;
	           echo "Affected rows: $sup_id" . mysqli_affected_rows($connect);
	       } else {
	       	// echo "false";
	           // return false;
	       }
     }
	 


    // print json_encode(fgetcsv($file));
		
		// $con =  mysqli_query($connect, "INSERT INTO  `db_inventory_mngt`.`inv_p_brand_info`(`brand`)
		// 			VALUES('$data[0]') ON DUPLICATE KEY UPDATE `brand` = '$data[0]'");
  //       echo "Affected rows: $c" . mysqli_affected_rows($connect);
	}


fclose($file);

    //redirect 
    // header('Location: csv_to_mysql.php?success=1'); die; 

} 

?> 

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"> 
<html xmlns="http://www.w3.org/1999/xhtml"> 
<head> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" /> 
<title>Import a CSV File with PHP and MySQL</title> 
</head> 

<body> 

<?php if (!empty(@$_GET[success])) { echo "<b>Your file has been imported.</b><br><br>"; } //generic success notice ?> 

<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1"> 
  Choose your file: <br /> 
  <input name="csv" type="file" id="csv" /> 
  <input type="submit" name="Submit" value="Submit" /> 
</form> 

</body> 
</html> 