<?php
    class Pedido{
        public function __construct(
            public ?int $id = null,
            public ?int $comandaId = null,
            public string $nomeDoProduto = '',
            public ?int $produtoId = null,
            public int $quantidade = 0,
            public ?string $observacao = null,
            public string $status = 'pendente',
            public ?string $dataPedido = null,
            public float $preco = 0
            )
        {}
  
    }


