<?php
// if(!isset($_SESSION['login_user'])){
//     header('Location:../invlogin');
// } else{
	try {
	    $db = new PDO('mysql:host=172.17.4.154;dbname=db_inventory_mngt', "root", "1qaz21`");
	} catch (PDOException $e) {
	    print "Error!: " . $e->getMessage() . "<br/>";
	    die();
	}

	$data = $db->query("SELECT * from repair_mng order by id desc")->fetchAll();

	// dd($data);
	$msg_success = '';
	$msg_danger = '';

	if ($_POST) {
		$name = $_POST["name"];
		$description = $_POST["description"];
		$location_dept = $_POST["location_dept"];
		$assign_to = $_POST["assign_to"];
		$remark = $_POST["remark"];
		$receive_date = $_POST["receive_date"];
		$sending_date = $_POST["sending_date"] != "0000-00-00" ? $_POST["sending_date"] : null;
		$status = $_POST["status"];

		$sql_insert = "INSERT INTO repair_mng(name, description, location_dept, assign_to, remark, receive_date, sending_date, status)
	    VALUES('$name', '$description', '$location_dept', '$assign_to', '$remark', '$receive_date', '$sending_date', '$status')";

		if($db->exec($sql_insert) === false){
			 $msg_danger = 'Error inserting the department.';
		}else{
			 $msg_success = "Entry successfully saved";
		}

		$_POST = [];

	}

?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
<!--     <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css" integrity="sha384-GJzZqFGwb1QTTN6wy59ffF1BuGJpLSa9DkKMp0DgiMDm4iYMj70gZWKYbI706tWS" crossorigin="anonymous">

    <link rel="stylesheet" href="//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css"> -->

    <link rel="stylesheet" href="materialasset/bootstrap.min.css" integrity="sha384-GJzZqFGwb1QTTN6wy59ffF1BuGJpLSa9DkKMp0DgiMDm4iYMj70gZWKYbI706tWS" crossorigin="anonymous">
    <link rel="stylesheet" href="materialasset/jquery.dataTables.min.css">

    <title>Material In Out History</title>
  </head>
  <body>

  	<div class="row">
  		
	    <?php if ($msg_success): ?>
	    	<div class="container-fluid" style="padding:20px">
		    	<div class="alert alert-success" role="alert">
				  <?php echo $msg_success; ?>
				</div>
		    </div>
	    <?php endif; ?>

	    <?php if ($msg_danger): ?>
	    	<div class="container-fluid" style="padding:20px">
		    	<div class="alert alert-danger" role="alert">
				  <?php echo $msg_danger; ?>
				</div>
		    </div>
	    <?php endif; ?>

	    <div class="container-fluid" style="padding:20px 20px 20px 36px;">
	    	<div class="logo">
				<a href="../index.php" class="simple-text" style="font-size: 15px">
					<img src="../assets/img/logo.png" height="60" width="60">
					<!-- <img src="../assets/img/logo.png" height="150" width="160"/><br> -->
					<?php  //echo $constants->PROJECTTITLE; ?>
				</a>
		    	<h2>Material In Out History</h2>

			</div>
	    	<button class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">Add</button>
	    </div>

    </div>

    <div class="row">
    	<div class="container-fluid" style="padding:20px">
    		<div class="col-md-12"><table class="table table-bordered table-hover" id="myTable">
    		  <thead>
    		    <tr>
    		      <th scope="col">#</th>
    		      <th scope="col">Name</th>
    		      <th scope="col">Designation</th>
    		      <th scope="col">Location/Dept</th>
    		      <th scope="col">Assign to</th>
    		      <th scope="col">Remark</th>
    		      <th scope="col">Received</th>
    		      <th scope="col">Sent</th>
    		      <th scope="col">Status</th>
    		    </tr>
    		  </thead>
    		  <tbody>
    		  	<?php foreach ($data as $key => $d):
    		  		$d_status = $d["status"];
    		  		$class = '';
    		  		if ($d_status == "pending") $class = "table-primary";
    		  		else if ($d_status == "returned") $class = "table-success";
    		  		else if ($d_status == "damaged") $class = "table-danger";
    		  		else if ($d["sending_date"] == "0000-00-00" || !$d["sending_date"]) $class = "table-dark";
    		  	?>

	    		    <tr class="<?php echo $class; ?>">
	    		      <th scope="row"><?php echo $d["id"] ?></th>
	    		      <th scope="col"><?php echo $d["name"] ?></th>
	    		      <th scope="col"><?php echo $d["description"] ?></th>
	    		      <th scope="col"><?php echo $d["location_dept"] ?></th>
	    		      <th scope="col"><?php echo $d["assign_to"] ?></th>
	    		      <th scope="col"><?php echo $d["remark"] ?></th>
	    		      <th scope="col"><?php echo $d["receive_date"] ?></th>
	    		      <th scope="col"><?php echo $d["sending_date"] ?></th>
	    		      <th scope="col" style="color:<?php echo $class; ?>"><?php echo $d["status"] ?></th>
	    		    </tr>
	    		<?php endforeach; ?>
    		  </tbody>
    		</table></div>
    	</div>
    </div>

	<!-- Modal -->
	<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	  <div class="modal-dialog" role="document">
	    <div class="modal-content">
	    	<form method="POST" action="">
			    <div class="modal-header">
			        <h5 class="modal-title" id="exampleModalLabel">Add</h5>
			        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			          <span aria-hidden="true">&times;</span>
			        </button>
			    </div>
	      		<div class="modal-body">
	        
		        	<div class="form-group">
		        		<input class="form-control" type="text" name="name" placeholder="Name">
		        	</div>

		        	<div class="form-group">
		        		<input class="form-control" type="text" name="description" placeholder="Description">
		        	</div>

		        	<div class="form-group">
		        		<input class="form-control" type="text" name="location_dept" placeholder="Location/Dept">
		        	</div>

		        	<div class="form-group">
		        		<input class="form-control" type="text" name="assign_to" placeholder="Assign to">
		        	</div>

		        	<div class="form-group">
		        		<input class="form-control" type="text" name="remark" placeholder="remark">
		        	</div>

		        	<div class="form-group">
		        		<label for="receive_date">Receive date</label>
		        		<input class="form-control" type="date" name="receive_date" id="receive_date" placeholder="Receive date">
		        	</div>

		        	<div class="form-group">
		        		<label for="sending_date">Sending date</label>
		        		<input class="form-control" type="date" name="sending_date" id="sending_date" placeholder="Sending date">
		        	</div>

		        	<div class="form-group">
		        		<label for="status">Status</label>
		        		<select name="status" id="status" class="form-control">
		        			<option value="pending">Pending</option>
		        			<option value="returned">Rending</option>
		        			<option value="damaged">Damaged</option>
		        		</select>
		        	</div>
	      		</div>
		      	<div class="modal-footer">
			        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
			        <button type="submit" class="btn btn-primary">Save changes</button>
		      	</div>
	      </form>
	    </div>
	  </div>
	</div>



    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
<!--     <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js" integrity="sha384-wHAiFfRlMFy6i5SRaxvfOCifBUQy1xHdJ/yoi7FRNXMRBu5WHdZYu1hA6ZOblgut" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js" integrity="sha384-B0UglyR+jN6CkvvICOB2joaf5I4l3gm9GU6Hc1og6Ls7i6U/mkkaduKaBhlAXv9k" crossorigin="anonymous"></script>

    <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script> -->
    <script src="materialasset/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="materialasset/popper.min.js" integrity="sha384-wHAiFfRlMFy6i5SRaxvfOCifBUQy1xHdJ/yoi7FRNXMRBu5WHdZYu1hA6ZOblgut" crossorigin="anonymous"></script>
    <script src="materialasset/bootstrap.min.js" integrity="sha384-B0UglyR+jN6CkvvICOB2joaf5I4l3gm9GU6Hc1og6Ls7i6U/mkkaduKaBhlAXv9k" crossorigin="anonymous"></script>

    <script src="materialasset/jquery.dataTables.min.js"></script>
	
	<script>
		$(document).ready(function() {
		    $('#myTable').DataTable( {
		    	// "order": [[ 0, "desc" ]],
		     //    "lengthMenu": [[20, 50, 100, 200, 500, -1], [20, 50, 100, 200, 500, "All"]],
		     //    "dom": 'Bfrtip',
		     //    "buttons": [
		     //        'copy', 'csv', 'excel', 'pdf', 'print'
		     //    ]
		     	buttons: [
                    'copyHtml5', 'csvHtml5', 'excelHtml5', 'pdfHtml5', 'print'
                ],
                keys: true,
                lengthChange: true,
                lengthMenu: [5,10,15,20,25,50,100,"All"],
                pageLength: 15
		    } );
		} );
	</script>

  </body>
</html>
<?php
	// }
?>