<?php
class HomeController
{
    public function index(): void
    {
        $books = new Book();
        $user  = auth_user();

        view('home/index', [
            'title'       => 'Beranda',
            'categories'  => (new Category())->all(),
            'latest'      => $books->latest(6),
            'recommended' => $books->recommended(5),
            'nearby'      => ($user && $user['city']) ? $books->nearby($user['city'], 3, $user['id']) : [],
        ]);
    }
}
