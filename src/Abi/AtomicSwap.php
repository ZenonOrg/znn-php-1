<?php

namespace DigitalSloth\ZnnPhp\Abi;

class AtomicSwap extends Abi
{
    protected array $abi = [
        [
            'type' => 'function',
            'name' => 'CreateSwap',
            'inputs' => [
                [
                    'name' => 'counterparty',
                    'type' => 'address',
                ],
                [
                    'name' => 'btcTxHash',
                    'type' => 'bytes',
                ],
                [
                    'name' => 'expirationTime',
                    'type' => 'int64',
                ],
            ],
        ],
        [
            'type' => 'function',
            'name' => 'ClaimSwap',
            'inputs' => [
                [
                    'name' => 'swapId',
                    'type' => 'hash',
                ],
                [
                    'name' => 'blockHeader',
                    'type' => 'bytes',
                ],
                [
                    'name' => 'merkleProof',
                    'type' => 'bytes',
                ],
                [
                    'name' => 'txIndex',
                    'type' => 'uint32',
                ],
            ],
        ],
        [
            'type' => 'function',
            'name' => 'ReclaimSwap',
            'inputs' => [
                [
                    'name' => 'swapId',
                    'type' => 'hash',
                ],
            ],
        ],
    ];
}
