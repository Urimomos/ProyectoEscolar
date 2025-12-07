<?php
    // IMPORTANTE: Incluimos las constantes para usar BASE_URL
    // Usamos __DIR__ para asegurar que lo encuentre sin importar quién llame al helper
    require_once(__DIR__ . '/../config/Constants.php');

    function configuracion_menu($pagina = '') {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $rol = isset($_SESSION['id_rol']) ? $_SESSION['id_rol'] : 0;
        
        $menu = array();
        $menu_item = array();
        $sub_menu_item = array();

        // 1. DASHBOARD
        $menu_item['is_active'] = (($pagina == 'DASHBOARD') ? true : false );
        $menu_item['href'] = BASE_URL . 'app/views/panel/dashboard.php'; // <--- RUTA ABSOLUTA
        $menu_item['icon'] = 'fas fa-tachometer-alt';
        $menu_item['text'] = 'Dashboard';
        $menu_item['submenu'] = array();
        $menu['dashboard'] = $menu_item;

        // 2. ADMINISTRADOR
        if($rol == 749){
            // Usuarios
            $menu_item = array();
            $menu_item['is_active'] = (($pagina == 'USUARIOS') ? true : false );
            $menu_item['href'] = BASE_URL . 'app/views/panel/usuarios.php'; // <--- RUTA ABSOLUTA
            $menu_item['icon'] = 'fas fa-users';
            $menu_item['text'] = 'Usuarios';
            $menu_item['submenu'] = array();
            $menu['usuarios'] = $menu_item;

            // Nominaciones
            $menu_item = array();
            $menu_item['is_active'] = (($pagina == 'NOMINACIONES') ? true : false );
            $menu_item['href'] = BASE_URL . 'app/views/panel/nominaciones/index.php'; // <--- RUTA ABSOLUTA
            $menu_item['icon'] = 'fas fa-trophy';
            $menu_item['text'] = 'Nominaciones';
            $menu_item['submenu'] = array();
            $menu['nominaciones'] = $menu_item;
            
            // Categorías (Opcional, si quieres tener acceso directo)
            /*
            $menu_item = array();
            $menu_item['is_active'] = (($pagina == 'CATEGORIAS') ? true : false );
            $menu_item['href'] = BASE_URL . 'app/views/panel/categorias.php';
            $menu_item['icon'] = 'fas fa-list';
            $menu_item['text'] = 'Categorías';
            $menu_item['submenu'] = array();
            $menu['categorias'] = $menu_item;
            */

            // Gestión Musical
            $menu_item = array();
            $menu_item['is_active'] = (in_array($pagina, ['ARTISTAS', 'ALBUMES', 'CANCIONES', 'GENEROS'])) ? true : false ;
            $menu_item['href'] = '#';
            $menu_item['icon'] = 'fas fa-music';
            $menu_item['text'] = 'Gestión Musical';
            $menu_item['submenu'] = array();

                $sub_menu_item = array();
                $sub_menu_item['is_active'] = ($pagina == 'ARTISTAS') ? true : false ;
                $sub_menu_item['href'] = BASE_URL . 'app/views/panel/artistas.php'; // <--- RUTA ABSOLUTA
                $sub_menu_item['icon'] = 'fas fa-microphone-alt';
                $sub_menu_item['text'] = 'Artistas';
                $menu_item['submenu']["artistas"] = $sub_menu_item;

                $sub_menu_item = array();
                $sub_menu_item['is_active'] = ($pagina == 'ALBUMES') ? true : false ;
                $sub_menu_item['href'] = BASE_URL . 'app/views/panel/albumes.php'; // <--- RUTA ABSOLUTA
                $sub_menu_item['icon'] = 'fas fa-compact-disc';
                $sub_menu_item['text'] = 'Álbumes';
                $menu_item['submenu']["albumes"] = $sub_menu_item;

                $sub_menu_item = array();
                $sub_menu_item['is_active'] = ($pagina == 'CANCIONES') ? true : false ;
                $sub_menu_item['href'] = BASE_URL . 'app/views/panel/canciones.php'; // <--- RUTA ABSOLUTA
                $sub_menu_item['icon'] = 'fas fa-play-circle';
                $sub_menu_item['text'] = 'Canciones';
                $menu_item['submenu']["canciones"] = $sub_menu_item;

                $sub_menu_item = array();
                $sub_menu_item['is_active'] = ($pagina == 'GENEROS') ? true : false ;
                $sub_menu_item['href'] = BASE_URL . 'app/views/panel/generos.php'; // <--- RUTA ABSOLUTA
                $sub_menu_item['icon'] = 'fas fa-tags';
                $sub_menu_item['text'] = 'Géneros';
                $menu_item['submenu']["generos"] = $sub_menu_item;

            $menu['gestion_musical'] = $menu_item;
        }

        // 3. MANAGER / ARTISTA
        if($rol == 249 || $rol == 379){
            $menu_item = array();
            $menu_item['is_active'] = (($pagina == 'PERFIL') ? true : false );
            $menu_item['href'] = BASE_URL . 'app/views/panel/perfil.php'; 
            $menu_item['icon'] = 'fas fa-id-card';
            $menu_item['text'] = 'Mi Perfil';
            $menu_item['submenu'] = array();
            $menu['perfil'] = $menu_item;

            $menu_item = array();
            $menu_item['is_active'] = (($pagina == 'ALBUMES') ? true : false );
            $menu_item['href'] = BASE_URL . 'app/views/panel/albumes.php'; 
            $menu_item['icon'] = 'fas fa-compact-disc';
            $menu_item['text'] = 'Mis Álbumes';
            $menu_item['submenu'] = array();
            $menu['albumes'] = $menu_item;

            $menu_item = array();
            $menu_item['is_active'] = (($pagina == 'CANCIONES') ? true : false );
            $menu_item['href'] = BASE_URL . 'app/views/panel/canciones.php'; 
            $menu_item['icon'] = 'fas fa-music';
            $menu_item['text'] = 'Mis Canciones';
            $menu_item['submenu'] = array();
            $menu['canciones'] = $menu_item;
        }

        return $menu;
    }

    function mostrar_menu_lateral($pagina = ''){
        $menu = configuracion_menu($pagina);
        
        $rol_texto = "NAVEGACIÓN";
        if (session_status() === PHP_SESSION_NONE) session_start();
        if(isset($_SESSION['id_rol'])){
            if($_SESSION['id_rol'] == 749) $rol_texto = "ADMINISTRADOR";
            if($_SESSION['id_rol'] == 249) $rol_texto = "MANAGER";
            if($_SESSION['id_rol'] == 379) $rol_texto = "ARTISTA";
        }

        $html = ' <li class="nav-header text-center">==== '.$rol_texto.' ====</li>';
        
        foreach($menu as $item){
            if($item['href'] != "#"){
                $active = $item["is_active"] ? "active" : "";
                $html.= '
                    <li class="nav-item">
                        <a href="'.$item["href"].'" class="nav-link '.$active.'">
                            <i class="'.$item["icon"].' nav-icon"></i>
                            <p>'.$item["text"].'</p>
                        </a>
                    </li>';
            } else {
                $open = $item["is_active"] ? "menu-is-opening menu-open" : "";
                $active_parent = $item["is_active"] ? "active" : "";
                $html.= '
                    <li class="nav-item '.$open.'">
                        <a href="#" class="nav-link '.$active_parent.'">
                            <i class="nav-icon '.$item["icon"].'"></i>
                            <p>'.$item["text"].'<i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">';
                            foreach ($item['submenu'] as $sub) {
                                $active_sub = $sub["is_active"] ? "active" : "";
                                $html .='
                                    <li class="nav-item">
                                        <a href="'.$sub["href"].'" class="nav-link '.$active_sub.'">
                                            <i class="'.$sub["icon"].' nav-icon"></i>
                                            <p>'.$sub["text"].'</p>
                                        </a>
                                    </li>';
                            }
                        $html.='</ul>
                    </li>';
            }
        }
        return $html;
    }
?>