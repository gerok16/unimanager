<?php
use App\Controllers\StudentController;
$controller = new StudentController();
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];
$uri = explode("/", trim($uri, "/"));
if ($uri[0] === "api" && $uri[1] === "students") {
 if ($method === "GET" && !isset($uri[2])) {
 $controller->index();
 }
 if ($method === "GET" && isset($uri[2])) {
 $controller->show((int)$uri[2]);
 }
 if ($method === "POST") {
 $data = json_decode(file_get_contents("php://input"),
true);
 $controller->store($data);
 }
 if ($method === "PUT" && isset($uri[2])) {
 $data = json_decode(file_get_contents("php://input"),
true);
$controller->update((int)$uri[2], $data);
 }
 if ($method === "DELETE" && isset($uri[2])) {
 $controller->delete((int)$uri[2]);
 }
}
