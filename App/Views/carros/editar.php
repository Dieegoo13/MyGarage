<?php require_once '../app/views/layout/header.php'; ?>

<h2>Editar Carro</h2>

<form action="/atualizar" method="post">
    <input type="hidden" name="id" value="<?= $this->view->carro['id'] ?>">

    <label for="modelo">Modelo:</label>
    <input type="text" name="modelo" id="modelo" required value="<?= $this->view->carro['modelo'] ?>">

    <label for="marca">Marca:</label>
    <input type="text" name="marca" id="marca" required value="<?= $this->view->carro['marca'] ?>">

    <label for="ano">Ano:</label>
    <input type="number" name="ano" id="ano" required value="<?= $this->view->carro['ano'] ?>">

    <button type="submit" class="btn">Atualizar</button>
</form>

<?php require_once '../app/views/layout/footer.php'; ?>
