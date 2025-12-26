<div class="row container">
    <h1>Editar Cadastro</h1>
    <div class=" col s12">
        <form action="?router=Site/alterar" method="POST">
        <?php foreach($editarForm as $registro): ?>
            <input type="hidden" name="id" value="<?php echo $registro['id']; ?>">
            <div class="input-field col s12 m6">
                <input type="text" name="nome" value=<?php echo $registro['nome']; ?> required>
                <label for="nome">Digite seu nome</label>
            </div>
            <div class="input-field col s12 m6">
                <input type="text" name="email" value=<?php echo $registro['email']; ?>  required>
                <label for="email">Digite seu email</label>
            </div>

            <div class="input-field col s12">
                <input type="submit" value="enviar" class="btn-small">
                <input type="submit" value="limpar" class="btn-small red">
            </div>
        <?php endforeach; ?>
        </form>
    </div>
</div>