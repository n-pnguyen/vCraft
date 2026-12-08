<?php

namespace Tests\Unit;

use App\Models\MaterialBatch;
use App\Models\ProductionLot;
use App\Services\QrService;
use Tests\TestCase;

class QrServiceTest extends TestCase
{
    public function test_it_generates_svg_for_lot_and_material_tokens(): void
    {
        config(['app.url' => 'https://demo.vcraft.test/']);
        $service = app(QrService::class);

        $lotSvg = $service->svgForLot(new ProductionLot(['qr_token' => 'abc123def4']), 160);
        $materialSvg = $service->svgForMaterial(new MaterialBatch(['qr_token' => 'xyz987wvu6']), 160);

        $this->assertStringContainsString('<svg', $lotSvg);
        $this->assertStringContainsString('<svg', $materialSvg);
        $this->assertNotSame($lotSvg, $materialSvg);
        $this->assertStringStartsWith('data:image/svg+xml;base64,', $service->dataUriForLot(
            new ProductionLot(['qr_token' => 'abc123def4']),
            160,
        ));
    }
}
