<?php
class Task
{
    public $id;
    public $title;
    public $description;
    public $status;
    public $date;

    public function __construct($data)
    {
        $this->id = $data['id'] ?? uniqid();
        $this->title = trim($data['title'] ?? '');
        $this->description = trim($data['description'] ?? '');
        $this->status = $data['status'] ?? 'pendiente';
        $this->date = $data['date'] ?? date('Y-m-d');
    }

    public static function validate($data)
    {
        $errors = [];
        if (empty(trim($data['title'] ?? ''))) {
            $errors[] = 'El título es obligatorio.';
        }
        if (empty($data['date'] ?? '')) {
            $errors[] = 'La fecha es obligatoria.';
        } else {
            $d = DateTime::createFromFormat('Y-m-d', $data['date']);
            if (!($d && $d->format('Y-m-d') === $data['date'])) {
                $errors[] = 'Fecha no válida (formato YYYY-MM-DD).';
            }
        }
        $valid = ['pendiente','progreso','completada'];
        if (!in_array($data['status'] ?? '', $valid)) {
            $errors[] = 'Estado inválido.';
        }
        return $errors;
    }
}
