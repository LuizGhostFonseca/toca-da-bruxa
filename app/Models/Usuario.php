<?php
    class Usuario{
        public function __construct(
            public ?int $id = null,
            public string $nomeDoUsuario = '',
            public string $email = '',
            public string $senha_hash = '',
            public string $cargo = 'garçom'
            )
        {}
  
    }



