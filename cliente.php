<?php

header("Content-Type: application/json; charset=UTF-8");

header("Access-Control-Allow-Origin: *");

header(
"Access-Control-Allow-Methods:
POST, PUT, GET, DELETE"
);

header(
"Access-Control-Allow-Headers:
Content-Type"
);

include("conexao.php");

global $conn;

$method =
$_SERVER['REQUEST_METHOD'];

$id =
isset($_GET['id'])
? $_GET['id']
: null;


//////////////////////////
// POST
//////////////////////////

if($method == 'POST'){

$data = json_decode(
file_get_contents(
"php://input"
), true);

if(

!empty($data['nome']) &&

!empty($data['sobrenome']) &&

!empty($data['email']) &&

!empty($data['telefone'])

){

$nome =
$data['nome'];

$sobrenome =
$data['sobrenome'];

$email =
$data['email'];

$telefone =
$data['telefone'];

$sql =

"INSERT INTO usuarios

(nome,sobrenome,email,telefone)

VALUES

('$nome',

'$sobrenome',

'$email',

'$telefone')";

$result =
mysqli_query(
$conn,
$sql
);

if($result){

$idCliente =
mysqli_insert_id(
$conn
);

http_response_code(
201
);

echo json_encode([

'message'=>

'Cliente criado com sucesso.',

'id'=>

$idCliente

],

JSON_UNESCAPED_UNICODE);

}else{

http_response_code(
500
);

echo json_encode([

'error'=>

'Erro ao criar cliente.'

]);

}

}else{

http_response_code(400);

echo json_encode([

'error'=>

'Todos os campos são obrigatórios.'

]);

}

exit();

}


//////////////////////////
// GET ALL
//////////////////////////

if(
$method == 'GET'
&&
$id == null
){

$sql =
"SELECT * FROM usuarios";

$result =
mysqli_query(
$conn,
$sql
);

$usuarios = [];

while(

$row =

mysqli_fetch_assoc(
$result
)

){

$usuarios[] =
$row;

}

http_response_code(
200
);

echo json_encode(

$usuarios,

JSON_UNESCAPED_UNICODE

);

exit();

}


//////////////////////////
// GET BY ID
//////////////////////////

if(
$method == 'GET'
&&
$id != null
){

$sql =

"SELECT *

FROM usuarios

WHERE id='$id'";

$result =

mysqli_query(
$conn,
$sql
);

if(

mysqli_num_rows(
$result
)>0

){

$usuario =

mysqli_fetch_assoc(
$result
);

http_response_code(
200
);

echo json_encode(

$usuario,

JSON_UNESCAPED_UNICODE

);

}else{

http_response_code(
404
);

echo json_encode([

'error'=>

'Usuário não encontrado.'

]);

}

exit();

}


//////////////////////////
// PUT
//////////////////////////

if($method == 'PUT'){

if($id == null){

http_response_code(
400
);

echo json_encode([

'error'=>

'ID obrigatório.'

]);

exit();

}

$data = json_decode(

file_get_contents(
"php://input"
),

true

);

if(

!empty(
$data['nome']
)

&&

!empty(
$data['sobrenome']
)

&&

!empty(
$data['email']
)

&&

!empty(
$data['telefone']
)

){

$sqlBusca =

"SELECT *

FROM usuarios

WHERE id='$id'";

$resultBusca =

mysqli_query(

$conn,

$sqlBusca

);

if(

mysqli_num_rows(
$resultBusca
)==0

){

http_response_code(
404
);

echo json_encode([

'error'=>

'Usuário não encontrado.'

]);

exit();

}

$nome =
$data['nome'];

$sobrenome =
$data['sobrenome'];

$email =
$data['email'];

$telefone =
$data['telefone'];

$sql =

"UPDATE usuarios

SET

nome='$nome',

sobrenome='$sobrenome',

email='$email',

telefone='$telefone'

WHERE id='$id'";

$result =

mysqli_query(
$conn,
$sql
);

if($result){

http_response_code(
200
);

echo json_encode([

'message'=>

'Usuário atualizado.',

'id'=>

$id

]);

}else{

http_response_code(
500
);

echo json_encode([

'error'=>

'Erro ao atualizar.'

]);

}

}else{

http_response_code(
400
);

echo json_encode([

'error'=>

'Todos os campos são obrigatórios.'

]);

}

exit();

}


//////////////////////////
// DELETE
//////////////////////////

if($method=='DELETE'){

if($id==null){

http_response_code(
400
);

echo json_encode([

'error'=>

'ID obrigatório.'

]);

exit();

}

$sqlBusca =

"SELECT *

FROM usuarios

WHERE id='$id'";

$resultBusca =

mysqli_query(
$conn,
$sqlBusca
);

if(

mysqli_num_rows(
$resultBusca
)==0

){

http_response_code(
404
);

echo json_encode([

'error'=>

'Usuário não encontrado.'

]);

exit();

}

$sqlDelete =

"DELETE

FROM usuarios

WHERE id='$id'";

mysqli_query(
$conn,
$sqlDelete
);

http_response_code(
200
);

echo json_encode([

'message'=>

'Usuário removido.'

]);

exit();

}

?>