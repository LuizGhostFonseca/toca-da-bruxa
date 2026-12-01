<?php
    class jogo{
        public function __construct(
            public ?int $id = null,
            public string $nomeDoJogo = '',
            public string $categoria = '',
            public string $descricao = '',
            public string $qtdJogadores = '',
            public string $duracaoJogo = '',
            public string $imagem = '',
            public string $status = '',
            public bool $ativo = true
            )
        {}
  
    }



?>