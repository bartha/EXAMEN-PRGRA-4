<?php
class Controller {
    protected function render($view, $data = []) {
        extract($data);
        
        // Busca el archivo de la vista (ej: 'catalog.php' o 'views/store/catalog.php')
        $pureViewName = basename($view);
        $viewFile = file_exists("views/$view.php") ? "views/$view.php" : (file_exists("$pureViewName.php") ? "$pureViewName.php" : "$view.php");
        
        // Busca el layout principal
        $layoutFile = file_exists("views/layout.php") ? "views/layout.php" : "layout.php";
        
        require $layoutFile;
    }
}
?>