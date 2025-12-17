<html>
<body>
<?php

class Car{
	private $name;
	private $price;
	private $brand;
	public function __construct($name, $price, $brand){
		$this->name = $name;
		$this->price = $price;
		$this->brand = $brand;
	}
		
	public function introFromCar(){
		echo "Name: ".$this->name." - ";
		echo "Price: ".$this->price." - ";
		echo "Brand: ".$this->brand."<br>";
	}
}
	class Honda extends Car{
		public function message(){
			echo "I'm a Honda.<br>";
	}
	public function introFromHonda(){
		$this->introFromCar();
	}
}
	$car = new Honda ("Honda City",15000,"Honda");
	$car->introFromHonda();
	$car->message();
	
?>
</body>
</html>
