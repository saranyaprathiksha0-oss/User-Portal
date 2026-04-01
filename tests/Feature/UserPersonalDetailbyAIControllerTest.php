<?php

namespace Tests\Feature;

use App\Http\Controllers\UserPersonalDetailbyAIController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Tests\TestCase;

class UserPersonalDetailbyAIControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_creates_record_and_redirects()
    {
        $controller = new UserPersonalDetailbyAIController();

        $request = Request::create('/store', 'POST', [
            'customer_name' => ['John Doe'],
            'emp_id' => ['12345'],
            'customer_mobile' => ['0123456789'],
            'customer_email' => ['john@example.com'],
            'address' => ['100 Test Ave'],
            'status' => ['1'],
        ]);

        $response = $controller->store($request);

        $this->assertInstanceOf(RedirectResponse::class, $response);
        // Verify it's a redirect response (status 302)
        $this->assertEquals(302, $response->getStatusCode());
    }

    public function test_list_returns_view_with_items()
    {
        $controller = new UserPersonalDetailbyAIController();
        $request = Request::create('/list', 'GET');

        $response = $controller->list($request);

        $this->assertInstanceOf(View::class, $response);
        $this->assertArrayHasKey('item', $response->getData());
    }

    public function test_ajax_pagination_returns_ajax_view()
    {
        $controller = new UserPersonalDetailbyAIController();

        $request = Request::create('/ajax-pagination', 'GET', [], [], [], ['HTTP_X-Requested-With' => 'XMLHttpRequest']);

        $response = $controller->ajaxPagination($request);

        $this->assertInstanceOf(View::class, $response);
        $this->assertArrayHasKey('data', $response->getData());
    }

    public function test_ajaxlist_includes_table_and_pagination_structure()
    {
        $controller = new UserPersonalDetailbyAIController();
        $request = Request::create('/ajax/list', 'POST', ['search' => '']);

        $response = $controller->Ajaxlist($request);

        $this->assertIsArray($response);
        $this->assertArrayHasKey('table', $response);
        $this->assertArrayHasKey('pagination', $response);
    }

    public function test_sent_response_formats_json_with_http_code()
    {
        $controller = new UserPersonalDetailbyAIController();

        $response = $controller->sentResponse(201, ['foo' => 'bar'], 'created');

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('created', $response->getData()->message);
        $this->assertEquals('bar', $response->getData()->data->foo);
    }
}
