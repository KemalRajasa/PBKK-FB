<?php

namespace App\Controllers;

use App\Libraries\Pemesanan;

class Webhook extends BaseController
{
    /** Callback payment gateway. Header X-Signature = HMAC-SHA256(body, payment.serverKey). */
    public function pembayaran()
    {
        [$status, $hasil] = (new Pemesanan())->terimaCallback((string) $this->request->getBody(), $this->request->getHeaderLine('X-Signature'));

        return $this->response->setStatusCode($status)->setJSON(['ok' => $status === 200, 'result' => $hasil]);
    }
}
