<?php
    class Jogo{
        public function __construct(
            public ?int $id = null,
            public string $nomeDoJogo = '',
            public string $categoria = '',
            public string $descricao = '',
            public string $qtdJogadores = '',
            public string $duracaoJogo = '',
            public ?string $imagem = null,
            public string $status = '',
            public bool $ativo = true
            )
        {}
  
    }


