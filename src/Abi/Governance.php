<?php

namespace DigitalSloth\ZnnPhp\Abi;

class Governance extends Abi
{
    protected array $abi = [
        [
            'type' => 'function',
            'name' => 'CreateProposal',
            'inputs' => [
                [
                    'name' => 'title',
                    'type' => 'string',
                ],
                [
                    'name' => 'description',
                    'type' => 'string',
                ],
                [
                    'name' => 'url',
                    'type' => 'string',
                ],
                [
                    'name' => 'votingPeriod',
                    'type' => 'uint64',
                ],
            ],
        ],
        [
            'type' => 'function',
            'name' => 'CastVote',
            'inputs' => [
                [
                    'name' => 'id',
                    'type' => 'hash',
                ],
                [
                    'name' => 'vote',
                    'type' => 'uint8',
                ],
            ],
        ],
        [
            'type' => 'function',
            'name' => 'Execute',
            'inputs' => [
                [
                    'name' => 'id',
                    'type' => 'hash',
                ],
            ],
        ],
    ];
}
