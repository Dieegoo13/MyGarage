<?php require_once '../app/views/layout/header.php'; ?>

<h2>Adicionar Novo Carro</h2>

<form action="/salvar" method="post">
    <label for="modelo">Modelo:</label>
    <input type="text" name="modelo" id="modelo" required>

    <label for="marca">Marca:</label>
    <input type="text" name="marca" id="marca" required>

    <label for="ano">Ano:</label>
    <input type="number" name="ano" id="ano" required>

    <button type="submit" class="btn">Salvar</button>
</form>

<?php require_once '../app/views/layout/footer.php'; ?>
