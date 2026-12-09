<?php
// Router sederhana: mencocokkan METHOD + path ke "Controller@method".
class Router
{
    private array $routes = [];

    public function get(string $path, string $handler): void  { $this->add('GET', $path, $handler); }
    public function post(string $path, string $handler): void { $this->add('POST', $path, $handler); }

    private function add(string $method, string $path, string $handler): void
    {
        // "/books/{id}" -> regex "#^/books/(?P<id>[^/]+)$#"
        $pattern = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $path) . '$#';
        $this->routes[] = compact('method', 'pattern', 'handler');
    }

    public function dispatch(string $method, string $path): void
    {
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method || !preg_match($route['pattern'], $path, $m)) {
                continue;
            }

            if ($method === 'POST' && !verify_csrf()) {
                http_response_code(419);
                view('errors/message', [
                    'title' => 'Sesi berakhir',
                    'code'  => '419',
                    'text'  => 'Sesi form sudah kedaluwarsa. Silakan kembali dan coba lagi.',
                ]);
                return;
            }

            [$class, $action] = explode('@', $route['handler']);
            $params = array_values(array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY));
            (new $class())->$action(...$params);
            return;
        }

        http_response_code(404);
        view('errors/message', [
            'title' => 'Halaman tidak ditemukan',
            'code'  => '404',
            'text'  => 'Halaman yang kamu cari tidak ada atau belum dibuat.',
        ]);
    }
}
