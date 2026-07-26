<?php

class Vertebrates {
    public function __construct() {
        $this->printVertebrate(); 
    }
    protected function printVertebrate() {
        echo "Sono un animale Vertebrato\n";
    }
}



class WarmBlooded extends Vertebrates {
    public function __construct() {
        parent::__construct();
        $this->printWarmBlooded();
    }

    protected function printWarmBlooded() {
        echo "Sono un animale a Sangue Caldo\n";
    }
}

class ColdBlooded extends Vertebrates {
    public function __construct() {
        parent::__construct();
        $this->printColdBlooded();
    }

    protected function printColdBlooded() {
        echo "Sono un animale a Sangue Freddo\n";
    }
}


class Mammals extends WarmBlooded {
    public function __construct() {
        parent::__construct();
        $this->printMammals();
    }

    protected function printMammals() {
        echo "Roaar!\n";
    }
}

class Birds extends WarmBlooded {
    public function __construct() {
        parent::__construct();
        $this->printBirds();
    }

    protected function printBirds() {
        echo "Cip Cip!\n";
    }
}



class Fish extends ColdBlooded {
    public function __construct() {
        parent::__construct();
        $this->printFish();
    }

    protected function printFish() {
        echo "Splash!\n";
    }
}

class Reptiles extends ColdBlooded {
    public function __construct() {
        parent::__construct();
        $this->printReptiles();
    }

    protected function printReptiles() {
        echo "Ssssh!\n";
    }
}

class Amphibians extends ColdBlooded {
    public function __construct() {
        parent::__construct();
        $this->printAmphibians();
    }

    protected function printAmphibians() {
        echo "Cra Cra!\n";
    }
}



$magikarp = new Fish();

?>

?>