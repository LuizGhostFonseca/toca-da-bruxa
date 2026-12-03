<?php
    class Mesa{
        public function __construct(
            public ?int $id = null,
            public int $numeroDaMesa = 0,
            public ?string $pin_atual = null,
            public string $status = 'livre'
        )
        {}
    }