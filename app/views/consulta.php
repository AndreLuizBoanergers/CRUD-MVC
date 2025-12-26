<div class="row container">
    <h1>Consulta Site</h1>

    <div class="col s12">
        <table>
            <tr>
                <th>Nome</th>
                <th>Email</th>
                <th>Ações</th>
            </tr>
            <?php foreach($consulta as $registro): ?>
                <tr>
                    <td>
                        <?php echo $registro['nome'] ?>
                    </td>
                    <td>
                        <?php echo $registro['email'] ?>
                    </td>
                    <td>
                        <a href="?router=?Site/editar/&id=<?php echo base64_encode($registro['id']); ?>">Editar</a> | 
                        <a class="red-text" href="?router=?Site/confirmaDelete/&id=<?php echo base64_encode($registro['id']); ?>">Deletar</a>
                    </td>
                </tr>
                
            <?php endforeach; ?>
        </table>
    </div>
</div>