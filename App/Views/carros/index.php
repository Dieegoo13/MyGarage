<?php require_once '../app/views/layout/header.php'; ?>

<h2>Lista de Carros</h2>
<a href="/novo" class="btn">Adicionar Carro</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Modelo</th>
            <th>Marca</th>
            <th>Ano</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($this->view->carros)): ?>
            <?php foreach ($this->view->carros as $carro): ?>
                <tr>
                    <td data-label="ID"><?= $carro['id'] ?></td>
                    <td data-label="Modelo"><?= $carro['modelo'] ?></td>
                    <td data-label="Marca"><?= $carro['marca'] ?></td>
                    <td data-label="Ano"><?= $carro['ano'] ?></td>
                    <td data-label="Ações">
                        <a href="/editar?id=<?= $carro['id'] ?>" class="btn btn-edit">Editar</a>
                        <a href="/deletar?id=<?= $carro['id'] ?>" class="btn btn-delete"
                            onclick="return confirm('Tem certeza que deseja excluir este carro?')">
                            Excluir
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">Nenhum carro cadastrado.</td>
            </tr>
        <?php endif; ?>
    </tbody>

</table>

<?php require_once '../app/views/layout/footer.php'; ?>