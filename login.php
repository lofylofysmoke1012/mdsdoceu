<?php
include("conexao.php");

$cpf   = $_POST['cpf'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE cpf = ? AND senha = ?";
$stmt = $conn->prepare($sql);

if($stmt){
    $stmt->bind_param("ss", $cpf, $senha);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if($resultado->num_rows > 0){
        $row = $resultado->fetch_assoc();

        session_start();
        $_SESSION['cpf']   = $row['cpf'];
        $_SESSION['nome']  = $row['nome'];

        header("Location: principal.php");
        exit;
    } else {
        echo "CPF ou senha incorretos!";
    }
} else {
    echo "Erro na consulta SQL!";
}
?>
