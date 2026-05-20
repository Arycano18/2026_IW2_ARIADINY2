 <?php
 include 'conecta.php';
 include 'consulta2.php';
 $id = $_POST['id'];
 $sql = "DELETE FROM camiseta WHERE cd_camiseta = '".$id."'";
 if($conn->query($sql)){
    tabela();
 }else{
    echo "erro";
 }


?>
