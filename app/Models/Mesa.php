<?php
    class Mesa{
        public function __construct(
            public ?int $id = null,
            public int $numeroDaMesa = 0,
            public ?string $pinAtual = null,
            public string $status = 'livre'
        )
        {}
    }