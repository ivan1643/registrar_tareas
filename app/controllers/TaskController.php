<?php
require_once __DIR__ . '/../models/TaskStore.php';
require_once __DIR__ . '/../models/Task.php';

class TaskController
{
    private $store;

    public function __construct()
    {
        $this->store = new TaskStore();
    }

    private function render($view, $data = [])
    {
        extract($data);
        require __DIR__ . '/../views/layout.php';
    }

    public function index()
    {
        $tasks = $this->store->load();
        $filter = $_GET['filter'] ?? 'all';
        if ($filter !== 'all') {
            $tasks = array_filter($tasks, fn($t) => ($t['status'] ?? '') === $filter);
        }
        $this->render('tasks/index', compact('tasks','filter'));
    }

    public function detail()
    {
        $id = $_GET['id'] ?? null;
        $tasks = $this->store->load();
        $task = $tasks[$id] ?? null;
        $this->render('tasks/detail', compact('task'));
    }

    public function create()
    {
        $this->render('tasks/form', [
            'action' => 'store',
            'task' => ['title'=>'','description'=>'','date'=>'','status'=>'pendiente'],
            'errors' => []
        ]);
    }

    public function store()
    {
        $errors = Task::validate($_POST);
        if ($errors) {
            return $this->render('tasks/form', [
                'action' => 'store',
                'task' => $_POST,
                'errors' => $errors
            ]);
        }
        $task = new Task($_POST);
        $tasks = $this->store->load();
        $tasks[$task->id] = (array)$task;
        $this->store->save($tasks);
        header('Location: index.php');
        exit;
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        $tasks = $this->store->load();
        $task = $tasks[$id] ?? null;
        if (!$task) {
            $this->render('tasks/form', [
                'action' => 'update&id=' . $id,
                'task' => ['title'=>'','description'=>'','date'=>'','status'=>'pendiente'],
                'errors' => ['Tarea no encontrada.']
            ]);
            return;
        }
        $this->render('tasks/form', [
            'action' => 'update&id=' . $id,
            'task' => $task,
            'errors' => []
        ]);
    }

    public function update()
    {
        $id = $_GET['id'] ?? null;
        $errors = Task::validate($_POST);
        if ($errors) {
            return $this->render('tasks/form', [
                'action' => 'update&id=' . $id,
                'task' => $_POST,
                'errors' => $errors
            ]);
        }
        $tasks = $this->store->load();
        $tasks[$id] = array_merge(['id'=>$id], $_POST);
        $this->store->save($tasks);
        header('Location: index.php');
        exit;
    }

    public function changeStatus()
    {
        $id = $_GET['id'] ?? null;
        $status = $_GET['status'] ?? null;
        $valid = ['pendiente','progreso','completada'];
        if (!$id || !in_array($status, $valid)) {
            header('Location: index.php');
            exit;
        }
        $tasks = $this->store->load();
        if (isset($tasks[$id])) {
            $tasks[$id]['status'] = $status;
            $this->store->save($tasks);
        }
        header('Location: index.php');
        exit;
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        $tasks = $this->store->load();
        if (isset($tasks[$id])) {
            unset($tasks[$id]);
            $this->store->save($tasks);
        }
        header('Location: index.php');
        exit;
    }
}
