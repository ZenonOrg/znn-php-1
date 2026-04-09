<?php

namespace DigitalSloth\ZnnPhp\Providers;

use DigitalSloth\ZnnPhp\Exceptions\Exception;

class Ptlc extends ProviderBase
{
    /**
     * @param string $id
     * @return array
     * @throws Exception
     */
    public function getById(string $id): array
    {
        $this->makeRequest('embedded.ptlc.getById', [$id])
            ->processResponse();

        return $this->result;
    }

    /**
     * @param string $address
     * @return array
     * @throws Exception
     */
    public function getProxyUnlockStatus(string $address): array
    {
        $this->makeRequest('embedded.ptlc.getProxyUnlockStatus', [$address])
            ->processResponse();

        return $this->result;
    }
}
