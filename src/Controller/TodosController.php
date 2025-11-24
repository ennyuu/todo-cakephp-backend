<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Todos Controller
 *
 * @property \App\Model\Table\TodosTable $Todos
 */
class TodosController extends AppController
{
    // 初期化処理：JSONビューを有効にする
    public function initialize(): void
    {
        $this->viewBuilder()->setClassName('Json');
        parent::initialize();
        // APIとして動作するため、すべてのレスポンスをJSON化する対象変数などを設定
        $this->viewBuilder()->setOption('serialize', ['todos', 'todo', 'message', 'errors']);
    }
    
    /**
     * 一覧取得 (GET /todos.json)
     */
    public function index()
    {
        $todos = $this->Todos->find('all'); 
        $this->set(compact('todos'));
    }

    /**
     * 詳細取得 (GET /todos/1.json)
     */
    public function view($id = null)
    {
        $todo = $this->Todos->get($id, contain: []);
        $this->set(compact('todo'));
    }

    /**
     * 新規作成 (POST /todos.json)
     */
    public function add()
    {
        // 💡 APIなのでリダイレクトせず、作成結果をJSONで返します
        $this->request->allowMethod(['post']); // POSTのみ許可
        
        $todo = $this->Todos->newEmptyEntity();
        $todo = $this->Todos->patchEntity($todo, $this->request->getData());
        
        $message = 'Saved';
        $errors = [];

        if ($this->Todos->save($todo)) {
            // 成功時はそのまま $todo を返します（IDなどが含まれます）
            $message = 'Success';
        } else {
            // 失敗時はステータスコードを400にし、エラー内容を返します
            $this->response = $this->response->withStatus(400);
            $message = 'Error';
            $errors = $todo->getErrors();
        }

        // ビューに渡す変数
        $this->set(compact('todo', 'message', 'errors'));
    }

    /**
     * 更新 (PUT /todos/1.json)
     */
    public function edit($id = null)
    {
        // 💡 APIなのでリダイレクトしません
        $this->request->allowMethod(['put', 'patch', 'post']);
        
        $todo = $this->Todos->get($id);
        $todo = $this->Todos->patchEntity($todo, $this->request->getData());
        
        $message = 'Saved';
        $errors = [];

        if ($this->Todos->save($todo)) {
            $message = 'Success';
        } else {
            $this->response = $this->response->withStatus(400);
            $message = 'Error';
            $errors = $todo->getErrors();
        }

        $this->set(compact('todo', 'message', 'errors'));
    }

    /**
     * 削除 (DELETE /todos/1.json)
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $todo = $this->Todos->get($id);
        
        $message = 'Deleted';
        
        if ($this->Todos->delete($todo)) {
            // 成功
        } else {
            $this->response = $this->response->withStatus(400);
            $message = 'Error';
        }

        $this->set(compact('message'));
    }
}