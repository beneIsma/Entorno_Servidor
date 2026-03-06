<form class="contenedor" method="post">
    <h1>Iniciar sesión</h1>
    <div class="Users">
        <?php
        if (isset($data)) {

        ?>
        <p><?php echo $data["mesage"]?></p>
        <?php
        }
        ?>
        <label for="Usuario" id="cuadro">Usuario</label>
        <input type="text" name="Usuario" id="bordeUser" placeholder="Ingresa el usuario" required>
    </div>
    <div class="password">
        <label for="password">Contraseña:</label>
        <input type="password"  name="password" id="bordePass" placeholder="Contraseña" required>
    </div>
    <div>
        <button type="submit" class="boton">Entrar</button>
    </div>
</form>
