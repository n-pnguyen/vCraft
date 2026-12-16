<?php

namespace Tests\Feature\Public;

use Tests\TestCase;

class PublicApiTest extends TestCase
{
    public function test_product_api_rejects_array_filters_instead_of_throwing_a_server_error(): void
    {
        $this->getJson('/api/v1/products?q[]=x')->assertStatus(422)->assertJsonValidationErrors('q');
        $this->getJson('/api/v1/products?category[]=x')->assertStatus(422)->assertJsonValidationErrors('category');
        $this->getJson('/api/v1/products?workshop[]=x')->assertStatus(422)->assertJsonValidationErrors('workshop');
    }

    public function test_product_api_rejects_invalid_page(): void
    {
        $this->getJson('/api/v1/products?page=0')->assertStatus(422)->assertJsonValidationErrors('page');
        $this->getJson('/api/v1/products?page=abc')->assertStatus(422)->assertJsonValidationErrors('page');
    }

    public function test_new_public_api_routes_are_named_and_reachable(): void
    {
        $this->assertNotNull(route('api.v1.workshops.show', ['slug' => 'missing'], false));
        $this->assertNotNull(route('api.v1.products.index', [], false));
        $this->assertNotNull(route('api.v1.lots.show', ['qrToken' => 'missing'], false));
    }
}
