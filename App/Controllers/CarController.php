<?php 

namespace App\Controllers;

use App\Models\Car;
use Core\Action;

class CarController extends Action {

    private $carModel;

    public function __construct() {
        parent::__construct();
        $this->carModel = new Car();
    }


    public function index(){

        $carros = $this->carModel->getAll();
        $this->view->carros = $carros;

        $this->render('carros/index');
    }

    public function cadastro()
    {

        $this->render('carros/novo');
    }

    public function salvar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $modelo = $_POST['modelo'] ?? '';
            $marca = $_POST['marca'] ?? '';
            $ano = $_POST['ano'] ?? '';

            $this->carModel->create($modelo, $marca, $ano);

            header('Location: /');
            exit;

        }
    }

    public function editar()
    {
        $id = $_GET['id'] ?? null;

        if(!$id){
            die("ID do carro não informado!");
        }

        $carro = $this->carModel->getById($id);
        if(!$carro){
            die("carro não informado!");
        }

        $this->view->carro = $carro;
        $this->render('carros/editar');
    }

    public function atualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $id = $_POST['id'] ?? '';
            $modelo = $_POST['modelo'] ?? '';
            $marca = $_POST['marca'] ?? '';
            $ano = $_POST['ano'] ?? '';

            $this->carModel->update($id, $modelo, $marca, $ano);

            header('Location: /');
            exit;

        }
    }

    public function deletar()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            die("ID do carro não informado!");
        }

        $this->carModel->delete($id);

        header('Location: /');
        exit;
    }

}


?>