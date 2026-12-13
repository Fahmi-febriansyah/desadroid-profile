<?php
namespace App\Core;

abstract class Controller
{
    protected Request $request;
    protected Response $response;

    public function __construct(Request $request, Response $response)
    {
        $this->request = $request;
        $this->response = $response;
    }

    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        $html = View::render($view, $data, $layout);
        $this->response->setContent($html);
        $this->response->send();
    }

    protected function view(string $view, array $data = []): void
    {
        $html = View::render($view, $data, '');
        $this->response->setContent($html);
        $this->response->send();
    }

    protected function json($data, int $statusCode = 200): void
    {
        $this->response->json($data, $statusCode);
    }

    protected function redirect(string $url, int $statusCode = 302): void
    {
        $this->response->redirect($url, $statusCode);
    }

    protected function back(string $anchor = '', array $params = []): void
    {
        $ref = $_SERVER['HTTP_REFERER'] ?? ($this->request->getBaseDirUrl() ?: '/');
        $cleanRef = strtok($ref, '?#') ?: '/';

        $url = $cleanRef;
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }
        if ($anchor) {
            $url .= (strpos($anchor, '#') === 0 ? '' : '#') . $anchor;
        }

        $this->redirect($url);
    }

    protected function setFlash(string $key, $value): void
    {
        $_SESSION['flash_' . $key] = $value;
    }

    protected function getFlash(string $key)
    {
        $sessionKey = 'flash_' . $key;
        if (isset($_SESSION[$sessionKey])) {
            $value = $_SESSION[$sessionKey];
            unset($_SESSION[$sessionKey]);
            return $value;
        }
        return null;
    }
}
