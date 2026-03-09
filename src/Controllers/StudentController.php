<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Repositories\StudentRepository;
use App\Models\Student;
use App\Enums\StudentStatus;
class StudentController {
 private StudentRepository $repository;
 public function __construct() {
 $this->repository = new StudentRepository();
 }
 public function index() {
 $students = $this->repository->findAll();
 echo json_encode($students);
 }
 public function show(int $id) {
    $student = $this->repository->findById($id);
    if (!$student) {
    http_response_code(404);
    echo json_encode(["error" => "Student not found"]);
    return;
    }
    echo json_encode($student);
    }
    public function store(array $data) {
    $student = new Student(
    id: null,
    codigo: $data["codigo"],
    nombre: $data["nombre"],
    apellidoPaterno: $data["apellido_paterno"],
    apellidoMaterno: $data["apellido_materno"],
    email: $data["email"],
    ci: $data["ci"],
    telefono: $data["telefono"],
    semestre: (int)$data["semestre"],
    estado: StudentStatus::from($data["estado"]),
    notas: []
    );
    $id = $this->repository->create($student);
    echo json_encode([
    "message" => "Student created",
    "id" => $id
    ]);
    }
    public function update(int $id, array $data) {
    $student = new Student(
    id: $id,
    codigo: $data["codigo"],
    nombre: $data["nombre"],
    apellidoPaterno: $data["apellido_paterno"],
    apellidoMaterno: $data["apellido_materno"],
    email: $data["email"],
    ci: $data["ci"],
    telefono: $data["telefono"],
    semestre: (int)$data["semestre"],
    estado: StudentStatus::from($data["estado"]),
    notas: []
    );
    $updated = $this->repository->update($id, $student);
    echo json_encode([
    "updated" => $updated
    ]);
    }
    public function delete(int $id) {
    $deleted = $this->repository->delete($id);
    echo json_encode([
    "deleted" => $deleted
    ]);
    }
   }
   