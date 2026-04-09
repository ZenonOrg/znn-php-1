<?php

namespace DigitalSloth\ZnnPhp\Abi;

class Ptlc extends Abi
{
    protected array $abi = [
        [
            'type' => 'function',
            'name' => 'Create',
            'inputs' => [
                [
                    'name' => 'pointLocked',
                    'type' => 'address',
                ],
                [
                    'name' => 'expirationTime',
                    'type' => 'int64',
                ],
                [
                    'name' => 'pointLock',
                    'type' => 'bytes',
                ],
            ],
        ],
        [
            'type' => 'function',
            'name' => 'Reclaim',
            'inputs' => [
                [
                    'name' => 'id',
                    'type' => 'hash',
                ],
            ],
        ],
        [
            'type' => 'function',
            'name' => 'Unlock',
            'inputs' => [
                [
                    'name' => 'id',
                    'type' => 'hash',
                ],
                [
                    'name' => 'scalar',
                    'type' => 'bytes',
                ],
            ],
        ],
        [
            'type' => 'function',
            'name' => 'DenyProxyUnlock',
            'inputs' => [],
        ],
        [
            'type' => 'function',
            'name' => 'AllowProxyUnlock',
            'inputs' => [],
        ],
    ];
}
