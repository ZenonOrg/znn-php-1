<?php

namespace DigitalSloth\ZnnPhp\Abi;

class BitcoinSpv extends Abi
{
    protected array $abi = [
        [
            'type' => 'function',
            'name' => 'SubmitHeaders',
            'inputs' => [
                [
                    'name' => 'headers',
                    'type' => 'bytes',
                ],
            ],
        ],
        [
            'type' => 'function',
            'name' => 'VerifyTransaction',
            'inputs' => [
                [
                    'name' => 'txHash',
                    'type' => 'bytes',
                ],
                [
                    'name' => 'blockHeight',
                    'type' => 'uint64',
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
    ];
}
