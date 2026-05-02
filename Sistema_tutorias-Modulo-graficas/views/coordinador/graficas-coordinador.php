<script src="public/assets/js/grafica.js"></script>

    <form id="form-filtro" method="POST" class="form-filtros">

        <?php
        /**
         * PARAMETROS OCULTOS
         * Mantienen el modulo y la accion al aplicar filtros.
         */
        ?>

        <?php
        /**
         * FILTRO POR SEMESTRE
         */
        ?>

        <!-- Selector de semestre -->
        <select id="semestre" name="semestre" >
            <option value="">Semestre</option>
            <option value="todos" <?= ($_GET['sede'] ?? '') == 'todos' ? 'selected' : '' ?>>
                Todos
            </option>
            <?php for ($i = 1; $i <= 8; $i++): ?>
                <option value="<?= $i ?>" <?= ($_GET['semestre'] ?? '') == $i ? 'selected' : '' ?>>
                    <?= $i ?>
                </option>
            <?php endfor; ?>
        </select>

        <?php
        /**
         * FILTRO POR CARRERA
         */
        ?>

        <!-- Selector de carrera -->
        <select id="carrera" name="carrera">
            <option value="">Carrera</option>
            <option value="todos" <?= ($_GET['sede'] ?? '') == 'todos' ? 'selected' : '' ?>>
                Todos
            </option>
            <option value="Ingenieria en Sistemas Computacionales"
                <?= ($_GET['carrera'] ?? '') == 'Ingenieria en Sistemas Computacionales' ? 'selected' : '' ?>>
                Ingeniería en Sistemas Computacionales
            </option>
            <option value="Otra carrera"
                <?= ($_GET['carrera'] ?? '') == 'Otra carrera' ? 'selected' : '' ?>>
                Otra carrera
            </option>
        </select>

        <?php
        /**
         * FILTRO POR SEDE
         */
        ?>

        <!-- Selector de sede -->
        <select id="sede" name="sede">
            <option value="">Sede</option>
            <option value="Xoyotitla" <?= ($_GET['sede'] ?? '') == 'Xoyotitla' ? 'selected' : '' ?>>
                Xoyotitla
            </option>
            <option value="Alamo" <?= ($_GET['sede'] ?? '') == 'Alamo' ? 'selected' : '' ?>>
                Álamo
            </option>
            <option value="Tuxpan" <?= ($_GET['sede'] ?? '') == 'Tuxpan' ? 'selected' : '' ?>>
                Tuxpan
            </option>
        </select>

        <?php
        /**
         * FILTRO POR Grupo
         */
        ?>

        <!-- Selector de grupo -->
        <select id="grupo" name="grupo">
            <option value="">Grupo</option>
            <?php for ($i = 1; $i <= 8; $i++): ?>
                <option value="0<?= $i ?>UA" <?= ($_GET['semestre'] ?? '') == $i ? 'selected' : '' ?>>
                    0<?= $i ?>UA
                </option>
            <?php endfor; ?>
        </select>

        <?php
        /**
         * BOTON PARA APLICAR FILTROS
         */
        ?>

        <!-- Boton para aplicar los filtros -->
        <button type="button" id="btn-buscar" class="btn btn-primary">Buscar</button>
        <button type="button" id="btn-reset" class="btn btn-outline-secondary">Restablecer</button>
    </form>

    <div id="contenedor-graficas" style="display: flex; flex-direction: column; gap: 30px;">
    </div>

</body>