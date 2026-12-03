<?php
    class Produto{
        public function __construct(
            public ?int $id = null,
            public string $nomeDoProduto = '',
            public string $categoria = '',
            public string $descricao = '',
            public float $preco = 0,
            public string $imagem = '',
            public bool $ativo = true
            )
        {}
  
    }



