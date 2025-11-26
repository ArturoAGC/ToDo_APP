<?php  include('header.php');?>
<?php  include('dbcon.php');?>


    <div class="toDo_conteiner"><!--Inicio To Do contenedor-->
            <h2>To Do App</h2>
            <div class="avanza row g-3">
                <p class="titulo-avanza col-9">Avanza</p>
                <div class="fractions-circle col-3">2/3</div>
                <progress id="file" value="32" max="100">32%</progress>
            </div>
            <div class="task-input row">
                <input class="col-10" type="text" placeholder="Nueva tarea">
                <button class="col-2 btn-circle">+</button>
            </div>

            <!--Barra de tareas, editar, eliminar, marcador-->
            <div class="list row">
                <input class="col-2" type="radio" id="opcion1" name="grupo" value="opcion1">
                
                <p class="titulo-tarea col-8">Titulo tarea</p>
                <button class="btn-editar col-1">ed</button>
                <button class="btn-eliminar col-1">eli</button> 
                
            </div>


<?php  include('footer.php');?>   