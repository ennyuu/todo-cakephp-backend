<?php
use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {
    $routes->setRouteClass(DashedRoute::class);

    // 💡 重要: スコープの中でルーティングと拡張子設定を行います
    $routes->scope('/', function (RouteBuilder $builder): void {
        
        // 1. このスコープで .json 拡張子を有効にします
        // これにより /todos.json のようなリクエストが処理可能になります
        $builder->setExtensions(['json']);

        // 2. Todosリソースのルーティングを設定します
        // これで index, view, add, edit, delete へのパスが通ります
        $builder->resources('Todos');

        // デフォルトのページ表示用設定（変更なし）
        $builder->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);
        $builder->connect('/pages/*', 'Pages::display');

        // フォールバック（一致しないURLの場合の処理）
        $builder->fallbacks();
    });
};