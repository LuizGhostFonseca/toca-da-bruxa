<?php
    class Comanda{
        public function __construct(
            public ?int $id = null,
            public string $nomeDoCliente = '',
            public string $senhaTemp = '',
            public ?int $mesaId = null,
            public string $status = 'fechada',
            public string $dataAbertura = '',
            public ?string $dataFechamento = null
            )
        {}
  
    }


