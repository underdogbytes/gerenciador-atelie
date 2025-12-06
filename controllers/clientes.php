<?php
  include "views/clientes/header.php";
  function clientes_index(){
    include "views/clientes/list.php";
  }

  function clientes_create(){
    include "views/clientes/form.php";
  }

  function clientes_edit(){
    $id = $_GET['id'] ?? null;

    if(!$id){
      echo "<p>❌ ID não informado.</p>";
      return;
    }

    include "views/clientes/form.php";
  }