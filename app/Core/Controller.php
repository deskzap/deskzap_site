<?php

namespace App\Core;

class Controller {
    public function view($view, $data = []) {
        extract($data);
        
        $viewPath = ROOT_PATH . '/app/Views/' . $view . '.php';
        $layoutPath = ROOT_PATH . '/app/Views/layout.php';
        
        if (file_exists($viewPath)) {
            // Buffer the view content
            ob_start();
            require $viewPath;
            $content = ob_get_clean();
            
            // Render the layout with the view content
            if (file_exists($layoutPath)) {
                require $layoutPath;
            } else {
                echo $content; // Fallback if no layout
            }
        } else {
            die("View does not exist: $view");
        }
    }

    /**
     * Render a standalone view (without layout wrapper)
     * Used for pages like Facebook Embedded Signup that need full control
     */
    public function viewStandalone($view, $data = []) {
        extract($data);
        
        $viewPath = ROOT_PATH . '/app/Views/' . $view . '.php';
        
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            die("View does not exist: $view");
        }
    }
}
