<?php

use App\Exceptions\Handler;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\Container\Container;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpFoundation\HeaderBag;

class ExceptionHandlerTest extends TestCase
{
    private $requestMock;

    private $exceptionHandler;

    /** @before */
    public function instantiateExceptionHandler()
    {

        $this->requestMock = Mockery::mock(Request::class)->makePartial();
        $this->requestMock->headers = new HeaderBag([]);

        $this->exceptionHandler = new Handler($this->createMock(Container::class));
    }

    public function test_render_authorization_exception()
    {
        $response = $this->exceptionHandler->render($this->requestMock, new AuthorizationException('Unauthorized'));

        $this->assertInstanceOf(Response::class, $response);
    }

    public function test_render_token_mismatch_exception()
    {
        $response = $this->exceptionHandler->render($this->requestMock, new TokenMismatchException('Invalid token'));

        $this->assertInstanceOf(RedirectResponse::class, $response);
    }

    public function test_render_authentication_exception()
    {

        $response = $this->exceptionHandler->render($this->requestMock, new AuthenticationException('Unauthenticated'));

        $this->assertInstanceOf(RedirectResponse::class, $response);

        $this->requestMock->headers->set('Accept', 'application/json');
        $this->requestMock->headers->set('Content-Type', 'application/json');
        $this->requestMock->headers->set('X-Requested-With', 'XMLHttpRequest');

        $response = $this->exceptionHandler->render($this->requestMock, new AuthenticationException('Unauthenticated'));

        $this->assertInstanceOf(JsonResponse::class, $response);
    }

    public function test_render_all_exceptions()
    {
        $response = $this->exceptionHandler->render($this->requestMock, new Exception('Any exception'));

        $this->assertInstanceOf(Response::class, $response);
    }

    public function test_render_all_json_exceptions()
    {

        $this->requestMock->headers->set('Accept', 'application/json');
        $this->requestMock->headers->set('Content-Type', 'application/json');

        $response = $this->exceptionHandler->render($this->requestMock, new Exception('Any exception'));

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertJson($response->getContent());
        $this->assertEquals(500, $response->getStatusCode());
    }

    /* public function testReportRuns()
     {
         $this->exceptionHandler->report(new \Exception('Any exception'));
     } */

    /* TODO test dontReport */
    /* public function testReport(){
        $response = $this->exceptionHandler->report(new \Exception('Any exception'));
    }*/
}
