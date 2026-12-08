<?php

namespace App\Services;

use App\Models\MaterialBatch;
use App\Models\ProductionLot;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrService
{
    public function svgForLot(ProductionLot $lot, int $size = 200): string
    {
        return $this->svg($this->url('/qr/'.$lot->qr_token), $size);
    }

    public function svgForMaterial(MaterialBatch $material, int $size = 200): string
    {
        return $this->svg($this->url('/nguyen-lieu/'.$material->qr_token), $size);
    }

    public function dataUriForLot(ProductionLot $lot, int $size = 200): string
    {
        return 'data:image/svg+xml;base64,'.base64_encode($this->svgForLot($lot, $size));
    }

    private function url(string $path): string
    {
        return rtrim((string) config('app.url'), '/').$path;
    }

    private function svg(string $url, int $size): string
    {
        return (string) QrCode::format('svg')
            ->size($size)
            ->margin(1)
            ->errorCorrection('M')
            ->generate($url);
    }
}
