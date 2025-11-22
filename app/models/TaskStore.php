<?php
class TaskStore
{
    private $file;

    public function __construct()
    {
        $this->file = __DIR__ . '/../../data/tasks.json';
        if (!file_exists($this->file)) {
            file_put_contents($this->file, json_encode(new stdClass()));
        }
    }

    public function load()
    {
        $raw = file_get_contents($this->file);
        $data = json_decode($raw, true);
        if (!is_array($data)) return [];
        return $data;
    }

    public function save($tasks)
    {
        file_put_contents($this->file, json_encode($tasks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}
