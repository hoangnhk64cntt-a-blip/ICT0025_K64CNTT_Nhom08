<?php
abstract class BaseController {
    public function __construct(protected PDO $pdo) {}

    protected function user(): array {
        return current_user($this->pdo);
    }

    protected function layout(string $title, string $view, array $data = []): void {
        $user = $this->user();
        extract($data);
        $content = __DIR__ . '/../views/' . $view . '.php';
        require __DIR__ . '/../views/bo_cuc.php';
    }

    protected function post(): void {
        verify_csrf();
    }
}
