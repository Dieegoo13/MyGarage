<?php 


namespace Core;

class Action {

    protected $view;

    public function __construct() {
		$this->view = new \stdClass();
	}

    protected function render($view){

        $viewFile = __DIR__ . '/../App/Views/'.$view.'.php';

        if(file_exists($viewFile)){
            include $viewFile;
        }else {
             echo "View $view não encontrada!";
        }

    }
        
}



?>