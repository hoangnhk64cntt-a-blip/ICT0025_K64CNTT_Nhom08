<?php
class LogoutController extends BaseController {
    public function logout(): void {
        $_SESSION = [];
        session_destroy();
        redirect('index.php?page=login');
    }
}
