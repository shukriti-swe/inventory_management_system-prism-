<?php


	class constants{

		public $PROJECTTITLE ;
		public $Navigation ;

		public function __construct()
	    {
	        // $this->$PROJECTTITLE->"Inventory Management";
	        $this->PROJECTTITLE = "Inventory Management";
	        
	    }

	    public function setTitle($title){
	    	$this->Navigation = $title;
	    }

		public function getTitle(){
    		return $this->Navigation;
	    }


		public function activeStatus(){
			
		}
	}


?>
